<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use App\Support\Guides;
use App\Support\PromptGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Tests\TestCase;

/**
 * /generador-de-prompts (App\Support\PromptGenerator).
 */
class PromptGeneratorTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36';

    public function test_la_pagina_lleva_los_casos_los_ejemplos_y_el_seo_en_el_html(): void
    {
        $html = $this->get('/generador-de-prompts')->assertOk()->getContent();

        foreach (PromptGenerator::cases() as $case) {
            $this->assertStringContainsString('data-form="'.$case['slug'].'"', $html);
        }
        $this->assertStringContainsString('<title inertia>Generador de prompts gratis en español, sin registro', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.route('prompt-generator').'">', $html);
        $this->assertStringContainsString('"WebApplication"', $html);
        $this->assertStringContainsString('"FAQPage"', $html);
        $this->assertStringContainsString('mi abuela en la cocina', $html);

        // Los datos para el navegador son JSON válido.
        preg_match('#<script type="application/json" id="gen-data">(.*?)</script>#s', $html, $m);
        $this->assertCount(count(PromptGenerator::cases()), json_decode($m[1], true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_las_paginas_por_tema_son_paginas_propias(): void
    {
        $titles = $bodies = [];

        foreach (PromptGenerator::pages() as $key => $page) {
            $html = $this->get($page['path'])->assertOk()->getContent();
            $this->assertStringContainsString('<title inertia>'.$page['title'].' | ia-skills', $html, $key);
            $this->assertStringContainsString('<link rel="canonical" href="'.route($page['route']).'">', $html);
            $this->assertSame(1, substr_count($html, '<h1'), $key);
            $this->assertSame(count(PromptGenerator::casesFor($key)), substr_count($html, 'data-form="'), $key);
            $this->assertLessThanOrEqual(158, mb_strlen($page['description']), $key);
            foreach ($page['examples'] as $slug) {
                $this->assertArrayHasKey('example', PromptGenerator::find($slug), $slug);
            }
            // Cada una enlaza a las demás.
            foreach (PromptGenerator::pages() as $other) {
                $this->assertStringContainsString('href="'.route($other['route']).'"', $html, $key);
            }
            // Los enlaces del texto existen.
            preg_match_all('#href="(/guias/([^"\#]+))#', $page['body'], $m);
            foreach ($m[2] as $guide) {
                $this->assertNotNull(Guides::find($guide), "{$key}: no existe la guía {$guide}");
            }
            $titles[] = $page['title'];
            $bodies[] = $page['body'];
        }

        $this->assertSame($titles, array_unique($titles));
        $this->assertSame($bodies, array_unique($bodies));
    }

    public function test_solo_ofrece_las_ia_que_sirven_para_el_caso(): void
    {
        $this->assertMatchesRegularExpression('/data-open="claude" +hidden/', $this->get(route('prompt-generator.images'))->getContent());
        $this->assertDoesNotMatchRegularExpression('/data-open="claude" +hidden/', $this->get(route('prompt-generator.improver'))->getContent());
    }

    public function test_cada_caso_esta_bien_escrito(): void
    {
        $groups = array_column(PromptGenerator::groups(), 'slug');

        foreach (PromptGenerator::cases() as $case) {
            $slug = $case['slug'];
            $keys = array_column($case['fields'], 'key');
            $this->assertContains($case['group'], $groups, $slug);
            $this->assertLessThanOrEqual(40, strlen($slug), 'No cabe en prompt_generator_uses.task');
            $this->assertTrue(isset($case['skill']) || isset($case['guide']), "{$slug} no enlaza a ningún sitio");
            foreach (array_filter([$case['guide'] ?? null, ...$case['guides']]) as $guide) {
                $this->assertNotNull(Guides::find($guide), "{$slug}: no existe la guía {$guide}");
            }

            preg_match_all('/\{[!*]?(\w+)/', json_encode($case['template']), $m);
            $this->assertSame([], array_values(array_diff($m[1], $keys)), "{$slug}: la plantilla usa un campo que no existe");
            $this->assertSame([], array_values(array_diff($keys, $m[1])), "{$slug}: hay un campo que no se usa");

            foreach ([[], $case['example'] ?? []] as $values) {
                $prompt = PromptGenerator::build($case, $values);
                $this->assertDoesNotMatchRegularExpression('/[{}]|\.\.|  | \.|:\n\n/', $prompt, "{$slug}:\n{$prompt}");
            }
        }
    }

    public function test_monta_el_prompt_con_lo_elegido(): void
    {
        $case = PromptGenerator::find('mejorar-calidad');

        $document = PromptGenerator::build($case, ['que' => 2, 'problema' => [2], 'tamano' => 1]);
        $this->assertStringContainsString('Es una foto de un documento con texto.', $document);
        $this->assertStringContainsString('- No cambies ni una palabra.', $document);
        $this->assertStringContainsString('- Amplíala hacia 4K', $document);
        $this->assertStringNotContainsString('No cambies la cara', $document);
        $this->assertStringNotContainsString('pixeladas', $document);

        // Lo obligatorio que falta se ve entre corchetes; lo opcional desaparece.
        $remove = PromptGenerator::find('quitar-de-una-foto');
        $this->assertStringContainsString('[qué quieres quitar', PromptGenerator::build($remove));
        $this->assertStringNotContainsString('sin cambiar caras', PromptGenerator::build($remove));
        $this->assertStringContainsString('- mi hermana: sin cambiar caras', PromptGenerator::build($remove, ['quedan' => 'mi hermana']));

        // Sin nada marcado, el encabezado no se queda solo.
        $image = PromptGenerator::find('crear-imagen');
        $this->assertStringContainsString('- No pongas texto', PromptGenerator::build($image));
        $this->assertStringNotContainsString('- No pongas texto', PromptGenerator::build($image, ['texto' => 'Hola']));
        $improve = PromptGenerator::find('mejorar-mi-prompt');
        $this->assertSame('hazme un plan', PromptGenerator::build($improve, ['prompt' => 'hazme un plan', 'extras' => []]));
    }

    public function test_el_navegador_monta_lo_mismo_que_el_servidor(): void
    {
        $node = (new ExecutableFinder)->find('node');
        if ($node === null) {
            $this->markTestSkipped('Hace falta Node.');
        }

        $jobs = [];
        foreach (PromptGenerator::cases() as $case) {
            $filled = $odd = [];
            foreach ($case['fields'] as $field) {
                $filled[$field['key']] = match ($field['type']) {
                    'choice' => count($field['options']) - 1,
                    'checks' => array_keys($field['options']),
                    default => 'dato con $& y 100 %',
                };
                $odd[$field['key']] = match ($field['type']) {
                    'choice' => 1, 'checks' => [], default => '',
                };
            }
            foreach ([(object) [], $case['example'] ?? (object) [], $filled, $odd] as $values) {
                $jobs[] = ['task' => $case, 'values' => $values, 'php' => PromptGenerator::build($case, (array) $values)];
            }
        }

        $process = new Process([$node, '--input-type=module', '-e', <<<'JS'
            import { readFileSync } from 'node:fs'
            const { build } = await import(process.argv[1])
            const jobs = JSON.parse(readFileSync(0, 'utf8'))
            console.log(JSON.stringify(jobs.map((j) => build(j.task, j.values))))
            JS, 'file://'.resource_path('js/utils/promptGenerator.js')]);
        $process->setInput(json_encode($jobs, JSON_THROW_ON_ERROR));
        $process->mustRun();

        $this->assertSame(array_column($jobs, 'php'), json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_cuenta_los_usos_sin_guardar_el_texto(): void
    {
        $press = fn (array $data, string $agent = self::BROWSER) => $this->withHeaders(['User-Agent' => $agent])
            ->post(route('analytics.action'), $data)->assertNoContent();

        $press(['g' => 'correo', 'a' => 'copiar', 'texto' => 'secreto']);
        $press(['g' => 'correo', 'a' => 'copiar']);
        $press(['g' => 'logo', 'a' => 'abrir_gemini']);
        $press(['g' => 'no-existe', 'a' => 'copiar']);
        $press(['g' => 'correo', 'a' => 'borrar']);
        $press(['g' => 'correo', 'a' => 'copiar'], 'Mozilla/5.0 (compatible; bingbot/2.0)');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $press(['g' => 'correo', 'a' => 'copiar']);

        $this->assertSame(['day', 'task', 'action', 'hits'], array_values(array_diff(array_keys((array) DB::table('prompt_generator_uses')->first()), ['id'])));
        $report = PromptGenerator::report(now()->toDateString(), now()->toDateString());
        $this->assertSame(3, $report['total']);
        $this->assertSame(['label' => 'Correo electrónico', 'hits' => 2], $report['tasks'][0]);
        $this->assertSame(0, DB::table('skill_actions')->count());
    }

    public function test_las_fichas_las_guias_y_la_portada_enlazan_a_su_caso(): void
    {
        $slug = PromptGenerator::find('restaurar-foto-antigua')['skill'];
        $photo = Skill::factory()->create(['slug' => $slug]);
        $other = Skill::factory()->create();

        $this->get(route('skills.show', $photo))->assertInertia(fn ($page) => $page
            ->where('generator.url', route('prompt-generator').'#restaurar-foto-antigua'));
        $this->get(route('skills.show', $other))->assertInertia(fn ($page) => $page->where('generator', null));

        $this->get(route('guides.show', 'escribir-correos-con-ia'))->assertSee(route('prompt-generator').'#correo', false);
        $this->get(route('guides.show', 'como-escribir-prompts-efectivos'))->assertSee(route('prompt-generator.improver').'#mejorar-mi-prompt', false);
        $this->get(route('guides.show', 'chatgpt-no-funciona'))->assertDontSee('Crear mi prompt');

        $this->get('/')->assertInertia(fn ($page) => $page->has('generator', 6)
            ->where('generator.0.prompt', fn (string $p) => str_contains($p, 'mi abuela en la cocina')));

        $sitemap = $this->get(route('sitemap.pages'))->assertSee(route('about'), false);
        $llms = $this->get('/llms.txt');
        foreach (PromptGenerator::pages() as $page) {
            $sitemap->assertSee('<loc>'.route($page['route']).'</loc>', false);
            $llms->assertSee('('.route($page['route']).')', false);
        }
    }

    public function test_acerca_de_responde_y_no_promete_lo_que_no_se_puede_demostrar(): void
    {
        $this->get('/acerca-de')->assertOk()
            ->assertSee('Cómo se ordena el catálogo')
            ->assertSee('enlaces de afiliado')
            ->assertDontSee('mejores profesionales');
    }
}
