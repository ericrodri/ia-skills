<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Support\SkillDoc;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Las fichas de skills y plugins se enseñan con formato, no en una caja de código. */
class SkillDocTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_plugin_llega_con_formato_y_un_boton_por_comando(): void
    {
        $skill = Skill::factory()->create([
            'resource_type' => 'claude_plugin',
            'prompt_content' => "## Qué hace\n\nAlgo **útil**.\n\n```\n/plugin install x@y\n```\n\n- Repositorio: [el suyo](https://github.com/a/b)\n",
        ]);

        $this->get("/skills/{$skill->slug}")->assertOk()->assertInertia(fn ($page) => $page
            ->where('contentHtml', fn (string $html) => str_contains($html, '<h2>Qué hace</h2>')
                && str_contains($html, '<strong>útil</strong>')
                && substr_count($html, 'data-copy') === 1
                && str_contains($html, 'rel="noopener nofollow" href="https://github.com/a/b"')));
    }

    public function test_un_prompt_sigue_igual(): void
    {
        $skill = Skill::factory()->create(['prompt_content' => '## Esto es un prompt']);

        $this->get("/skills/{$skill->slug}")->assertOk()->assertInertia(fn ($page) => $page->where('contentHtml', null));
    }

    public function test_no_deja_pasar_html_ni_enlaces_peligrosos(): void
    {
        $html = SkillDoc::html(new Skill([
            'resource_type' => 'claude_skill',
            'prompt_content' => "<script>alert(1)</script>\n\n<img src=x onerror=alert(1)>\n\n[pulsa](javascript:alert(1))",
        ]));

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('&lt;img', $html);
    }
}
