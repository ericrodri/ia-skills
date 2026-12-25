<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\GuideCopies;
use App\Support\Guides;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Botón «Copiar» de los prompts de las guías (App\Support\GuideCopies). */
class GuideCopiesTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36';

    public function test_cada_prompt_de_una_guia_lleva_su_boton(): void
    {
        $html = $this->get('/guias/prompts-para-diseno-grafico')->assertOk()->getContent();
        $this->assertSame(10, substr_count($html, 'data-copy>'));
        $this->assertStringContainsString('guide-copy-status', $html);

        $this->get('/guias/cual-es-la-mejor-ia')->assertOk()->assertDontSee('guide-copy-status', false);
    }

    public function test_los_prompts_de_las_guias_no_llevan_atributos_en_el_bloque(): void
    {
        // withButtons() busca «<pre>» a secas: con atributos se quedaría sin botón.
        foreach (Guides::all() as $slug => $guide) {
            $this->assertStringNotContainsString('<pre ', $guide['body'], $slug);
        }
    }

    public function test_cuenta_las_copias_por_guia_sin_decir_que_se_copia(): void
    {
        $press = fn (array $data, string $agent = self::BROWSER) => $this->withHeaders(['User-Agent' => $agent])
            ->post(route('analytics.action'), $data)->assertNoContent();

        $press(['u' => 'prompts-para-diseno-grafico', 'texto' => 'secreto']);
        $press(['u' => 'prompts-para-diseno-grafico']);
        $press(['u' => 'no-existe']);
        $press(['u' => 'prompts-para-diseno-grafico'], 'Mozilla/5.0 (compatible; bingbot/2.0)');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $press(['u' => 'prompts-para-diseno-grafico']);

        $this->assertSame(['id', 'day', 'guide', 'hits'], array_keys((array) DB::table('guide_copies')->first()));
        $report = GuideCopies::report(now()->toDateString(), now()->toDateString());
        $this->assertSame(2, $report['total']);
        $this->assertCount(1, $report['guides']);
    }

    public function test_como_funciona_se_lee_sin_javascript(): void
    {
        $this->get('/como-funciona')->assertOk()
            ->assertSee('<h1>Cómo usar las skills de ia-skills en tres pasos</h1>', false)
            ->assertSee('/guias/que-es-un-skill-de-ia', false);
    }
}
