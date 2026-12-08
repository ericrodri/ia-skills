<?php

namespace Tests\Feature;

use App\Models\PageView;
use App\Models\Profession;
use App\Models\Skill;
use App\Models\User;
use App\Support\RelatedContent;
use App\Support\SkillActions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Uso de las fichas (App\Support\SkillActions) y bloque «siguiente paso»
 * (RelatedContent::similar y guideForSkill).
 */
class SkillActionsTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36';

    private function press(array $data, string $agent = self::BROWSER)
    {
        return $this->withHeaders(['User-Agent' => $agent])->post(route('analytics.action'), $data);
    }

    public function test_cuenta_los_botones_por_dia_ficha_y_accion_sin_csrf(): void
    {
        $skill = Skill::factory()->create();

        $this->press(['s' => $skill->slug, 'a' => 'copiar'])->assertNoContent();
        $this->press(['s' => $skill->slug, 'a' => 'copiar'])->assertNoContent();
        $this->press(['s' => $skill->slug, 'a' => 'abrir_chatgpt'])->assertNoContent();
        $this->press(['s' => $skill->slug, 'a' => 'copiar_mano'])->assertNoContent();
        $this->press(['s' => $skill->slug, 'a' => 'rellenar'])->assertNoContent();

        $rows = DB::table('skill_actions')->orderBy('action')->get();
        $this->assertCount(4, $rows);
        $this->assertSame(['abrir_chatgpt' => 1, 'copiar' => 2, 'copiar_mano' => 1, 'rellenar' => 1], $rows->pluck('hits', 'action')->map(fn ($v) => (int) $v)->all());
    }

    public function test_descarta_bots_admins_acciones_desconocidas_y_fichas_no_publicadas(): void
    {
        $skill = Skill::factory()->create();
        $draft = Skill::factory()->create(['status' => 'draft']);

        $this->press(['s' => $skill->slug, 'a' => 'copiar'], 'Mozilla/5.0 (compatible; bingbot/2.0)')->assertNoContent();
        $this->press(['s' => $skill->slug, 'a' => 'borrar'])->assertNoContent();
        $this->press(['s' => 'no-existe', 'a' => 'copiar'])->assertNoContent();
        $this->press(['s' => $draft->slug, 'a' => 'copiar'])->assertNoContent();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->press(['s' => $skill->slug, 'a' => 'copiar']);

        $this->assertSame(0, DB::table('skill_actions')->count());
    }

    public function test_el_informe_compara_usos_con_visitantes_de_la_ficha(): void
    {
        $skill = Skill::factory()->create();
        $this->press(['s' => $skill->slug, 'a' => 'copiar']);
        $this->press(['s' => $skill->slug, 'a' => 'abrir_gemini']);
        PageView::create(['day' => now()->toDateString(), 'path' => '/skills/'.$skill->slug, 'visitor' => str_repeat('a', 16), 'device' => 'desktop']);
        PageView::create(['day' => now()->toDateString(), 'path' => '/skills/'.$skill->slug, 'visitor' => str_repeat('b', 16), 'device' => 'mobile']);

        $report = SkillActions::report(now()->subDays(6)->toDateString(), now()->toDateString());

        $this->assertSame(2, $report['total']);
        $this->assertSame(2, $report['skillVisitors']);
        $this->assertSame($skill->slug, $report['skills'][0]['slug']);
        $this->assertSame(2, $report['skills'][0]['hits']);
        $this->assertSame(2, $report['skills'][0]['visitors']);
        $this->assertSame('Copiar el prompt', collect($report['actions'])->firstWhere('label', 'Copiar el prompt')['label']);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.analytics', ['dias' => 7]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('report.skillActions.total', 2));
    }

    public function test_siguiente_paso_propone_fichas_de_la_misma_tarea(): void
    {
        $diseno = Profession::factory()->create(['slug' => 'diseno']);
        $otra = Profession::factory()->create();

        // La parecida va antes por id: las cuatro siguientes son las vecinas
        // del final de la página, que el bloque no repite.
        $parecida = Skill::factory()->for($diseno)->create(['title' => 'Prompt para restaurar fotos antiguas', 'vote_score' => 1]);
        $skill = Skill::factory()->for($diseno)->create(['title' => 'Prompt para quitar personas de una foto con ChatGPT']);
        foreach (['Diseñar un logo con ChatGPT', 'Paleta de colores para una marca', 'Tipografías para una web', 'Moodboard de un proyecto'] as $title) {
            Skill::factory()->for($diseno)->create(['title' => $title, 'vote_score' => 50]);
        }
        // Las fichas «Prompt para…» buscan parecidas del mismo tipo en
        // cualquier profesión; las demás, solo en la suya.
        $otraFoto = Skill::factory()->for($otra)->create(['title' => 'Prompt para mejorar una foto de producto', 'vote_score' => 0]);
        Skill::factory()->for($otra)->create(['title' => 'Auditoría de fotos de producto para un ecommerce']);

        $similar = RelatedContent::similar($skill);

        $this->assertSame([$parecida->slug, $otraFoto->slug], array_column($similar, 'slug'));
        $this->assertSame([$otraFoto->slug], array_column(RelatedContent::similar($skill, 3, [$parecida->slug]), 'slug'));

        $tecnica = Skill::factory()->for($diseno)->create(['title' => 'Auditoría de fotos para un catálogo']);
        $this->assertNotContains($otraFoto->slug, array_column(RelatedContent::similar($tecnica), 'slug'));

        // Una guía de otra profesión necesita dos palabras en común
        // (auditoria-seo-tecnica es de marketing y desarrollo, no de ventas).
        $ventas = Skill::factory()->for(Profession::factory()->create(['slug' => 'ventas']))->create(['title' => 'Auditoría de un pitch comercial']);
        $this->assertNull(RelatedContent::guideForSkill($ventas));

        $this->get(route('skills.show', $skill->slug))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('nextStep.skills.0.slug', $parecida->slug)
                ->where('nextStep.guide.slug', 'borrar-personas-de-una-foto-con-ia')
                // «Guías relacionadas» va por tema y no repite la de arriba.
                ->has('guides', 2)
                ->where('guides', fn ($guides) => ! collect($guides)->contains('slug', 'borrar-personas-de-una-foto-con-ia')));
    }

    public function test_la_guia_enlaza_primero_las_fichas_de_su_tema_aunque_sean_de_otra_profesion(): void
    {
        $diseno = Profession::factory()->create(['slug' => 'diseno']);
        $freelancers = Profession::factory()->create(['slug' => 'freelancers']);

        // La guía del menú de Navidad busca «planific» en autónomos; su
        // ficha es de diseño y no tiene votos.
        $menu = Skill::factory()->for($diseno)->create(['title' => 'Prompt para hacer el menú de Navidad con ChatGPT', 'vote_score' => 0]);
        foreach (range(1, 6) as $i) {
            Skill::factory()->for($freelancers)->create(['title' => "Planificar la semana {$i}", 'vote_score' => 50]);
        }

        // borrar-personas-de-una-foto busca en diseño y marketing: las dos
        // fichas de autónomos solo pueden entrar por su tema. «Quitar» vale
        // por «borrar»; «unir a dos personas en una foto» no es de la guía.
        $quitar = Skill::factory()->for($freelancers)->create(['title' => 'Prompt para quitar personas de una foto con ChatGPT', 'vote_score' => 0]);
        $unir = Skill::factory()->for($freelancers)->create(['title' => 'Prompt para unir a dos personas en una foto con IA', 'vote_score' => 90]);

        $this->assertSame($menu->slug, RelatedContent::skillsForGuide('menu-de-navidad-con-ia')[0]['slug']);
        $this->assertNotContains($menu->slug, array_column(RelatedContent::skillsForGuide('menu-semanal-con-ia'), 'slug'));

        $borrar = array_column(RelatedContent::skillsForGuide('borrar-personas-de-una-foto-con-ia'), 'slug');
        $this->assertSame($quitar->slug, $borrar[0]);
        $this->assertNotContains($unir->slug, $borrar);

        // La guía más concreta se queda la ficha.
        $youtube = Skill::factory()->for($freelancers)->create(['title' => 'Prompt para resumir un vídeo de YouTube con Gemini', 'vote_score' => 0]);
        $this->assertSame($youtube->slug, RelatedContent::skillsForGuide('resumir-videos-de-youtube-con-ia')[0]['slug']);
        $this->assertNotContains($youtube->slug, array_column(RelatedContent::skillsForGuide('crear-videos-con-ia'), 'slug'));

        $this->get(route('guides.show', 'menu-de-navidad-con-ia'))->assertOk()->assertSee($menu->title);
    }
}
