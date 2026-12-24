<?php

namespace Tests\Feature;

use App\Models\Profession;
use App\Models\Skill;
use App\Models\User;
use App\Models\Vote;
use App\Support\Popularity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * El catálogo se ordena por uso real y no enseña cifras inventadas.
 */
class PopularityTest extends TestCase
{
    use RefreshDatabase;

    private function visit(Skill $skill, string $visitor, ?string $day = null): void
    {
        DB::table('page_views')->insert(['day' => $day ?? today()->toDateString(), 'path' => "/skills/{$skill->slug}", 'visitor' => $visitor, 'device' => 'desktop', 'created_at' => now()]);
    }

    public function test_suma_visitantes_usos_guardados_y_votos(): void
    {
        $skill = Skill::factory()->create();
        $draft = Skill::factory()->create(['status' => 'draft']);
        $user = User::factory()->create();

        $this->visit($skill, 'a');
        $this->visit($skill, 'a');
        $this->visit($skill, 'b');
        $this->visit($skill, 'c', today()->subDays(Popularity::WINDOW_DAYS + 1)->toDateString());
        $this->visit($draft, 'a');
        DB::table('skill_actions')->insert([
            ['day' => today()->toDateString(), 'skill_id' => $skill->id, 'action' => 'copiar', 'hits' => 2],
            ['day' => today()->toDateString(), 'skill_id' => $skill->id, 'action' => 'pack_visto', 'hits' => 50],
        ]);
        DB::table('saved_skills')->insert(['user_id' => $user->id, 'skill_id' => $skill->id, 'created_at' => now(), 'updated_at' => now()]);
        Vote::create(['user_id' => $user->id, 'skill_id' => $skill->id, 'value' => 1]);

        // 2 visitantes + 2 copias × 3 + 1 guardado × 10 + 1 voto × 10.
        $this->assertSame([$skill->id => 28], Popularity::scores());
    }

    public function test_el_comando_actualiza_y_pone_a_cero_sin_mover_la_fecha(): void
    {
        $used = Skill::factory()->create();
        $faded = Skill::factory()->create(['popularity' => 40]);
        DB::table('skills')->update(['updated_at' => '2026-10-01 00:00:00']);
        $this->visit($used, 'a');

        $this->artisan('skills:popularity')->assertSuccessful();

        $this->assertSame(1, $used->fresh()->popularity);
        $this->assertSame(0, $faded->fresh()->popularity);
        $this->assertSame('2026-10-01', $used->fresh()->updated_at->toDateString());
        $this->assertSame(0, Popularity::refresh());
    }

    public function test_los_listados_ponen_primero_lo_usado_y_despues_lo_nuevo(): void
    {
        $profession = Profession::factory()->create();
        $old = Skill::factory()->create(['title' => 'Antigua', 'profession_id' => $profession->id, 'vote_score' => 900]);
        $used = Skill::factory()->create(['title' => 'Usada', 'profession_id' => $profession->id, 'popularity' => 5]);
        $new = Skill::factory()->create(['title' => 'Nueva', 'profession_id' => $profession->id]);
        $order = [$used->slug, $new->slug, $old->slug];

        $titles = fn ($page, string $key) => array_column(data_get($page->toArray()['props'], $key), 'slug');

        $this->get(route('skills.index'))->assertInertia(fn ($page) => $this->assertSame($order, $titles($page, 'skills.data')));
        $this->get(route('professions.show', $profession->slug))->assertInertia(fn ($page) => $this->assertSame($order, $titles($page, 'skills.data')));
        $this->assertSame($order, array_column($this->getJson('/api/v1/skills')->json('data'), 'slug'));
    }

    public function test_la_portada_ensena_la_mas_usada_de_cada_profesion_sin_repetir(): void
    {
        [$legal, $ventas] = Profession::factory()->count(2)->create(['is_active' => true])->all();
        $semana = Skill::factory()->create(['profession_id' => $legal->id, 'popularity' => 90]);
        $contrato = Skill::factory()->create(['profession_id' => $legal->id, 'popularity' => 20]);
        Skill::factory()->create(['profession_id' => $legal->id, 'popularity' => 10]);
        $venta = Skill::factory()->create(['profession_id' => $ventas->id, 'popularity' => 30]);
        Skill::factory()->create(['title' => 'Sin uso']);
        $this->visit($semana, 'a');

        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->has('popularSkills', 1)
            ->where('popularSkills.0.slug', $semana->slug)
            ->has('topSkills', 2)
            ->where('topSkills.0.slug', $venta->slug)
            ->where('topSkills.1.slug', $contrato->slug));
    }

    public function test_las_guardadas_de_una_cuenta_se_ordenan_sin_ambiguedad(): void
    {
        $user = User::factory()->create();
        $a = Skill::factory()->create(['popularity' => 1]);
        $b = Skill::factory()->create(['popularity' => 9]);
        $user->savedSkills()->attach([$a->id, $b->id]);

        $this->assertSame([$b->id, $a->id], $user->savedSkills()->published()->popular()->pluck('skills.id')->all());
    }

    public function test_la_migracion_deja_solo_las_cifras_reales(): void
    {
        $skill = Skill::factory()->create();
        $other = Skill::factory()->create();
        $user = User::factory()->create();
        Vote::create(['user_id' => $user->id, 'skill_id' => $skill->id, 'value' => 1]);
        $user->savedSkills()->attach($skill->id);
        $this->visit($skill, 'a');

        $migration = require database_path('migrations/2026_12_24_000001_replace_seeded_counters_with_real_usage.php');
        $migration->down();
        DB::table('skills')->update(['vote_score' => 300, 'saves_count' => 200, 'views_count' => 9000]);
        $migration->up();

        $this->assertSame([1, 1, 1, 21], array_values($skill->fresh()->only(['vote_score', 'saves_count', 'views_count', 'popularity'])));
        $this->assertSame([0, 0, 0, 0], array_values($other->fresh()->only(['vote_score', 'saves_count', 'views_count', 'popularity'])));

        // Reversible: los valores de antes vuelven tal cual.
        $migration->down();
        $this->assertSame([300, 200, 9000], array_values($other->fresh()->only(['vote_score', 'saves_count', 'views_count'])));
        $migration->up();
    }

    public function test_los_rastreadores_no_suman_vistas(): void
    {
        $skill = Skill::factory()->create();

        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1)')->get(route('skills.show', $skill))->assertOk();
        $this->assertSame(0, $skill->fresh()->views_count);
    }

    public function test_ninguna_pagina_habla_de_las_mas_votadas(): void
    {
        foreach (['resources/js', 'resources/views', 'app/Http', 'app/Mail'] as $dir) {
            foreach (File::allFiles(base_path($dir)) as $file) {
                $this->assertDoesNotMatchRegularExpression('/más (votad|valorad)[ao]/iu', $file->getContents(), $file->getRelativePathname());
            }
        }
    }
}
