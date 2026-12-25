<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Support\SkillExamples;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Resultados reales de los prompts: ficha, tarjeta, portada y buscadores. */
class SkillExamplesTest extends TestCase
{
    use RefreshDatabase;

    private const SLUG = 'prompt-para-que-gemini-no-cambie-la-cara-al-editar-una-foto';

    private const TEXT_SLUG = 'optimizador-de-queries-sql-lentas-con-plan-de-ejecucion';

    public function test_cada_ejemplo_tiene_sus_imagenes_ligeras_y_del_tamano_que_declara(): void
    {
        foreach (SkillExamples::all() as $slug => $e) {
            $example = SkillExamples::for($slug);
            if (! isset($e['kind'])) {
                $this->assertNotNull($example['text'], $slug);
                $this->assertArrayNotHasKey($slug, SkillExamples::thumbs());

                continue;
            }
            $this->assertNotEmpty($example['note'], $slug);
            $this->assertStringEndsWith('.', $example['made'], $slug);

            foreach (SkillExamples::images($slug) as $image) {
                $file = public_path('ejemplos/'.basename($image['src']));
                $this->assertFileExists($file);
                $this->assertLessThan(150_000, filesize($file), basename($file));
                $this->assertNotEmpty($image['alt']);
            }

            [$width, $height] = getimagesize(public_path("ejemplos/{$e['key']}-despues.webp"));
            $this->assertSame([$example['width'], $example['height']], [$width, $height], $slug);
            $this->assertSame([192, 192], array_slice(getimagesize(public_path("ejemplos/{$e['key']}-mini.webp")), 0, 2));
        }
    }

    public function test_la_ficha_ensena_el_resultado_tambien_sin_javascript(): void
    {
        Skill::factory()->create(['slug' => self::SLUG, 'status' => 'published']);

        $this->get(route('skills.show', ['skill' => self::SLUG]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('example.kind', 'compare')->has('example.before.src')->has('example.after.alt'))
            ->assertSee('<img src="'.asset('ejemplos/cambiar-fondo-despues.webp').'" alt="El mismo hombre', false)
            ->assertSee('"image":["'.asset('ejemplos/cambiar-fondo-antes.webp').'"', false);
    }

    public function test_cada_respuesta_escrita_se_lee_y_avisa_de_lo_que_no_ensena(): void
    {
        $texts = array_filter(array_map(fn (string $slug) => SkillExamples::for($slug), array_combine($slugs = array_keys(SkillExamples::all()), $slugs)), fn (array $e) => $e['text'] !== null);
        $this->assertNotEmpty($texts);

        foreach ($texts as $slug => $e) {
            $this->assertContains($e['text']['tool'], ['Claude', 'Gemini'], $slug);
            $this->assertStringEndsWith('.', $e['text']['input'], $slug);
            $this->assertStringEndsWith('.', $e['text']['note'], $slug);
            // Dentro de la ficha el título es un h2: los de la respuesta van por debajo.
            $this->assertDoesNotMatchRegularExpression('/<h[12]>|<script|\*\*|\|---/', $e['text']['html'], $slug);
            $this->assertSame(substr_count($e['text']['html'], '<table>'), substr_count($e['text']['html'], 'class="example-table"'), $slug);
        }

        // Ni un .md suelto sin su ficha.
        $keys = array_map(fn (string $slug) => SkillExamples::all()[$slug]['key'], array_keys($texts));
        $files = array_map(fn (string $f) => basename($f, '.md'), glob(resource_path('data/examples/*.md')));
        $this->assertEqualsCanonicalizing($files, $keys);
    }

    public function test_la_ficha_ensena_la_respuesta_escrita_tambien_sin_javascript(): void
    {
        Skill::factory()->create(['slug' => self::TEXT_SLUG, 'status' => 'published']);

        $this->get(route('skills.show', ['skill' => self::TEXT_SLUG]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('example.kind', null)->where('example.after', null)->where('example.text.tool', 'Claude'))
            ->assertSee('<h2>Ejemplo de respuesta</h2>', false)
            ->assertSee('CREATE INDEX CONCURRENTLY idx_pedidos_enviados_fecha')
            ->assertDontSee('"image":[]', false);
    }

    public function test_una_ficha_sin_ejemplo_no_ensena_nada(): void
    {
        $skill = Skill::factory()->create(['status' => 'published']);

        $this->get(route('skills.show', ['skill' => $skill->slug]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('example', null))
            ->assertDontSee('"image":[]', false);
    }

    public function test_la_portada_solo_ensena_ejemplos_de_fichas_publicadas(): void
    {
        $this->get(route('home'))->assertOk()->assertInertia(fn ($page) => $page->has('examples', 0));

        Skill::factory()->create(['slug' => self::SLUG, 'status' => 'published']);

        $this->get(route('home'))->assertInertia(fn ($page) => $page->has('examples', 1)
            ->where('examples.0.url', route('skills.show', ['skill' => self::SLUG]))
            ->where('nav.thumbs.'.self::SLUG, asset('ejemplos/cambiar-fondo-mini.webp')));
    }

    public function test_el_sitemap_lleva_las_imagenes_y_la_fecha_del_ejemplo(): void
    {
        Skill::factory()->create(['slug' => self::SLUG, 'status' => 'published', 'updated_at' => '2026-10-01 10:00:00']);

        $xml = simplexml_load_string($this->get(route('sitemap.skills', ['page' => 1]))->assertOk()->getContent());

        $this->assertSame(SkillExamples::UPDATED, (string) $xml->url[0]->lastmod);
        $this->assertCount(2, $xml->url[0]->children('image', true)->image);
    }
}
