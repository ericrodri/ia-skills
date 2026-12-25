<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Support\Guides;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_guias_salen_todas_en_el_html_con_buscador_y_categorias(): void
    {
        $guides = Guides::all();
        $html = $this->get(route('guides.index'))->assertOk()->getContent();

        $this->assertSame(count($guides), substr_count($html, '<article data-guide '));
        foreach ($guides as $guide) {
            $this->assertStringContainsString('href="'.route('guides.show', ['slug' => $guide['slug']]).'"', $html);
        }

        // Los botones solo ofrecen tipos que existen y con más de dos guías.
        preg_match_all('/data-guide-category="([^"]+)"/', $html, $m);
        $totals = array_count_values(array_column($guides, 'category'));
        $this->assertNotEmpty($m[1]);
        foreach ($m[1] as $category) {
            $this->assertGreaterThan(2, $totals[html_entity_decode($category)] ?? 0, $category);
        }
    }

    public function test_cada_herramienta_ensena_sus_fichas_mas_usadas(): void
    {
        $skill = Skill::factory()->create(['tool_name' => 'Gemini', 'status' => 'published', 'popularity' => 9]);
        Skill::factory()->count(6)->create(['tool_name' => 'Gemini', 'status' => 'published', 'popularity' => 1]);
        Skill::factory()->create(['tool_name' => 'Gemini', 'status' => 'draft', 'popularity' => 99]);

        $this->get(route('tools.index'))->assertInertia(function ($page) use ($skill) {
            $gemini = collect($page->toArray()['props']['tools'])->firstWhere('slug', 'gemini');
            $this->assertCount(5, $gemini['top']);
            $this->assertSame(['title' => $skill->title, 'url' => route('skills.show', ['skill' => $skill->slug])], $gemini['top'][0]);
        });
    }

    /** No hay proceso de verificación de autores ni pruebas de los prompts. */
    public function test_la_web_no_afirma_lo_que_no_se_puede_demostrar(): void
    {
        $files = array_merge(
            glob(resource_path('js/Pages/*.vue')), glob(resource_path('js/Pages/*/*.vue')),
            glob(resource_path('js/Components/*.vue')), [resource_path('data/profession-content.json')],
        );

        foreach ($files as $file) {
            $this->assertDoesNotMatchRegularExpression(
                '/experto verificado|✓ Experto|workflows probados|privacidad garantizada/iu',
                (string) file_get_contents($file), basename($file));
        }
    }
}
