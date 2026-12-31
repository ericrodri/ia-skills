<?php

namespace Tests\Feature;

use App\Models\Profession;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Enlaces a las guías que ve Google sin ejecutar JavaScript (diagnóstico del
 * 14-12-2026): la guía del tema de cada ficha en su HTML, las guías de
 * temporada en la portada y robots.txt sin skill.md para Googlebot.
 */
class GuideLinksTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_el_html_de_la_ficha_enlaza_la_guia_de_su_tema(): void
    {
        $profession = Profession::factory()->create(['slug' => 'marketing', 'name' => 'Marketing']);
        $skill = Skill::factory()->create([
            'profession_id' => $profession->id,
            'title' => 'Prompt para cumplir tus propósitos de año nuevo',
            'description' => 'Elige pocos propósitos de año nuevo y conviértelos en un plan semanal.',
            'status' => 'published',
        ]);

        $html = $this->get(route('skills.show', ['skill' => $skill->slug]))->assertOk()->getContent();

        $this->assertStringContainsString(
            '<a href="'.route('guides.show', ['slug' => 'propositos-de-ano-nuevo-con-ia']).'">',
            $html,
        );
    }

    public function test_la_portada_enlaza_cada_guia_de_temporada_solo_en_sus_fechas(): void
    {
        $url = route('guides.show', ['slug' => 'propositos-de-ano-nuevo-con-ia']);

        foreach (['2026-12-14', '2027-01-15'] as $day) {
            Carbon::setTestNow($day.' 12:00:00');
            $this->get('/')
                ->assertOk()
                ->assertSee('<a href="'.$url.'">', false)
                ->assertInertia(fn ($page) => $page->where('seasonalGuides.0.url', $url));
        }

        // Fuera de su ventana deja sitio a la siguiente, y sin ninguna no hay hueco.
        $sanValentin = route('guides.show', ['slug' => 'san-valentin-con-ia']);

        foreach (['2027-01-16', '2027-02-14'] as $day) {
            Carbon::setTestNow($day.' 12:00:00');
            $this->get('/')
                ->assertOk()
                ->assertDontSee('<a href="'.$url.'">', false)
                ->assertInertia(fn ($page) => $page->where('seasonalGuides.0.url', $sanValentin));
        }

        // Carnaval convive con San Valentín hasta el Miércoles de Ceniza.
        $carnaval = route('guides.show', ['slug' => 'carnaval-con-ia']);

        foreach (['2027-01-15' => false, '2027-01-16' => true, '2027-02-10' => true, '2027-02-11' => false] as $day => $visible) {
            Carbon::setTestNow($day.' 12:00:00');
            $html = $this->get('/')->assertOk()->getContent();
            $this->assertSame($visible, str_contains($html, '<a href="'.$carnaval.'">'), $day);
        }

        Carbon::setTestNow('2027-02-15 12:00:00');
        $this->get('/')
            ->assertOk()
            ->assertDontSee('<a href="'.$sanValentin.'">', false)
            ->assertInertia(fn ($page) => $page->where('seasonalGuides', []));
    }

    public function test_robots_txt_cierra_los_skill_md_solo_a_googlebot_y_repite_las_reglas_generales(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        // Un grupo va de su User-agent (y los que lo siguen pegados) al
        // siguiente User-agent o al Sitemap; las líneas en blanco no lo cortan.
        $group = function (string $agent) use ($robots) {
            $start = strpos($robots, "User-agent: {$agent}\n");
            $this->assertNotFalse($start, "Falta el grupo {$agent}");
            $rest = preg_replace('/^(User-agent: [^\n]*\n)+/', '', substr($robots, $start));

            return preg_split('/\nUser-agent: |\nSitemap: /', $rest)[0];
        };
        $rules = fn (string $block) => array_values(array_filter(
            explode("\n", $block),
            fn (string $line) => str_starts_with($line, 'Disallow:') || str_starts_with($line, 'Allow:'),
        ));

        $googlebot = $rules($group('Googlebot'));
        $this->assertContains('Disallow: /skills/*/skill.md', $googlebot);
        // Google necesita /build/ para pintar las páginas.
        $this->assertNotContains('Disallow: /build/', $googlebot);

        // Un grupo propio sustituye al de «*»: tiene que repetir todas sus reglas.
        foreach ($rules($group('*')) as $rule) {
            $this->assertContains($rule, $googlebot);
        }

        // Al resto, incluidos los agentes de IA, no se les cierra nada nuevo.
        foreach (['*', 'GPTBot', 'ClaudeBot', 'PerplexityBot', 'ShapBot'] as $agent) {
            $this->assertNotContains('Disallow: /skills/*/skill.md', $rules($group($agent)), $agent);
        }
    }
}
