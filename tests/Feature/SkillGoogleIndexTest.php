<?php

namespace Tests\Feature;

use App\Models\Profession;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Fichas sin señales de valor fuera de Google (solo Googlebot), ver
 * App\Console\Commands\SkillGoogleIndexCommand.
 */
class SkillGoogleIndexTest extends TestCase
{
    use RefreshDatabase;

    private Profession $profession;

    protected function setUp(): void
    {
        parent::setUp();

        $this->profession = Profession::factory()->create(['slug' => 'marketing', 'is_active' => true]);
    }

    private function skill(string $slug, string $createdAt = '2026-09-15'): Skill
    {
        $skill = Skill::factory()->create([
            'profession_id' => $this->profession->id,
            'slug' => $slug,
            'status' => 'published',
        ]);
        DB::table('skills')->where('id', $skill->id)->update(['created_at' => $createdAt]);

        return $skill->fresh();
    }

    private function pageView(string $slug, string $visitor, ?string $referrer = null): void
    {
        DB::table('page_views')->insert([
            'day' => '2026-12-01', 'path' => '/skills/'.$slug, 'referrer' => $referrer,
            'visitor' => $visitor, 'device' => 'desktop', 'created_at' => now(),
        ]);
    }

    public function test_solo_salen_de_google_las_fichas_sin_ninguna_senal(): void
    {
        $sinNada = $this->skill('ficha-sin-nada');
        $unaVisita = $this->skill('ficha-con-una-sola-visita');
        $google = $this->skill('ficha-que-llega-desde-google');
        $dosVisitantes = $this->skill('ficha-con-dos-visitantes');
        $copiada = $this->skill('ficha-que-alguien-copio');
        $guardada = $this->skill('ficha-guardada-por-alguien');
        $reciente = $this->skill('ficha-reciente-hecha-a-mano', '2026-11-20');

        $this->pageView('ficha-con-una-sola-visita', 'a');
        $this->pageView('ficha-que-llega-desde-google', 'a', 'google');
        $this->pageView('ficha-con-dos-visitantes', 'a', 'bing');
        $this->pageView('ficha-con-dos-visitantes', 'b');
        DB::table('skill_actions')->insert(['day' => '2026-12-01', 'skill_id' => $copiada->id, 'action' => 'copiar', 'hits' => 1]);
        DB::table('saved_skills')->insert(['user_id' => User::factory()->create()->id, 'skill_id' => $guardada->id, 'created_at' => now(), 'updated_at' => now()]);

        $this->artisan('skills:google-index')->assertSuccessful();
        $this->assertFalse($sinNada->fresh()->google_noindex, 'sin --apply no cambia nada');

        $this->artisan('skills:google-index', ['--apply' => true])->assertSuccessful();

        $this->assertTrue($sinNada->fresh()->google_noindex);
        $this->assertTrue($unaVisita->fresh()->google_noindex);
        foreach ([$google, $dosVisitantes, $copiada, $guardada, $reciente] as $skill) {
            $this->assertFalse($skill->fresh()->google_noindex, $skill->slug);
        }
    }

    public function test_una_ficha_que_gana_uso_vuelve_a_google_y_only_include_no_saca_ninguna(): void
    {
        $vuelve = $this->skill('ficha-que-vuelve');
        $sigueFuera = $this->skill('ficha-que-sigue-fuera');
        DB::table('skills')->where('id', $vuelve->id)->update(['google_noindex' => true]);
        DB::table('skill_actions')->insert(['day' => '2026-12-01', 'skill_id' => $vuelve->id, 'action' => 'abrir_chatgpt', 'hits' => 1]);

        $this->artisan('skills:google-index', ['--apply' => true, '--only-include' => true])->assertSuccessful();

        $this->assertFalse($vuelve->fresh()->google_noindex);
        $this->assertFalse($sigueFuera->fresh()->google_noindex, '--only-include no saca fichas nuevas');
    }

    public function test_la_ficha_fuera_de_google_lo_dice_solo_a_googlebot(): void
    {
        $fuera = $this->skill('ficha-fuera-de-google');
        DB::table('skills')->where('id', $fuera->id)->update(['google_noindex' => true]);
        $dentro = $this->skill('ficha-dentro-de-google');

        $this->get(route('skills.show', ['skill' => $fuera->slug]))
            ->assertOk()
            ->assertSee('<meta name="googlebot" content="noindex, follow">', false)
            // Bing y los asistentes de IA siguen viéndola indexable.
            ->assertSee('<meta name="robots" content="index, follow', false);

        $this->get(route('skills.show', ['skill' => $dentro->slug]))
            ->assertOk()
            ->assertDontSee('name="googlebot"', false);
    }

    public function test_las_fichas_marcadas_van_en_su_sitemap_con_la_fecha_de_la_marca(): void
    {
        foreach (['marcada-vieja' => [true, '2026-09-15 10:00:00'], 'marcada-y-editada-despues' => [true, '2026-12-28 10:00:00'], 'sin-marca' => [false, '2026-09-15 10:00:00']] as $slug => [$noindex, $updated]) {
            DB::table('skills')->where('id', $this->skill($slug)->id)->update(['google_noindex' => $noindex, 'updated_at' => $updated]);
        }
        DB::table('professions')->update(['updated_at' => '2026-06-13 14:28:38']);
        Cache::flush();

        $this->assertSame([
            'marcada-y-editada-despues' => '2026-12-28T10:00:00+00:00',
            'marcada-vieja' => '2026-12-20T13:03:00+00:00',
        ], $this->fechas(route('sitemap.reread', ['page' => 1])));

        $this->assertSame(
            ['sin-marca' => '2026-09-15T10:00:00+00:00'],
            $this->fechas(route('sitemap.skills', ['page' => 1])),
        );

        // Dentro de diez años: así no coincide con una guía publicada hoy.
        $this->travel(10)->years();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('sitemap.skills', ['page' => 1]), false)
            ->assertSee(route('sitemap.reread', ['page' => 1]), false)
            // Las fechas son las de los cambios reales, no la de la visita.
            ->assertDontSee('<lastmod>'.now()->format('Y-m-d'), false);
    }

    public function test_sin_fichas_marcadas_no_se_anuncia_su_sitemap(): void
    {
        $this->skill('sin-marca');
        Cache::flush();

        $this->get(route('sitemap'))->assertOk()->assertDontSee('sitemap-relectura', false);
        $this->get(route('sitemap.reread', ['page' => 1]))->assertNotFound();
    }

    /**
     * Al publicar, durante un momento quedan en la caché las filas de la
     * versión anterior, que no decían si la ficha estaba marcada.
     */
    public function test_el_sitemap_aguanta_las_filas_antiguas_de_la_cache(): void
    {
        Cache::put('sitemap.skills.rows', [['slug' => 'antigua', 'lastmod' => '2026-12-20T13:03:00+00:00']], 60);

        $this->get(route('sitemap'))->assertOk();
        $this->get(route('sitemap.skills', ['page' => 1]))->assertOk()->assertSee('antigua', false);
    }

    /**
     * @return array<string, string>
     */
    private function fechas(string $sitemap): array
    {
        $fechas = [];
        foreach (simplexml_load_string($this->get($sitemap)->assertOk()->getContent())->url as $url) {
            $fechas[basename((string) $url->loc)] = (string) $url->lastmod;
        }

        return $fechas;
    }
}
