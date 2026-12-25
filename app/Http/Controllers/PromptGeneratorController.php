<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Support\Guides;
use App\Support\PromptGenerator;
use App\Support\Seo;
use App\Support\SiteData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;

/**
 * /generador-de-prompts y sus páginas por tema — herramienta gratuita que
 * funciona en el navegador. Los textos de cada página están en
 * resources/data/prompt-generator-pages.php.
 *
 * Blade puro (layouts/site), como las guías: los formularios, los ejemplos y
 * las preguntas van en el HTML y se leen sin JavaScript. El navegador solo
 * monta el texto (resources/js/prompt-generator.js). La lógica y los
 * contadores están en App\Support\PromptGenerator.
 */
class PromptGeneratorController extends Controller
{
    public function __invoke(string $page = 'generador'): View
    {
        $pages = PromptGenerator::pages();
        $data = $pages[$page];
        $cases = PromptGenerator::casesFor($page);
        $url = route($data['route']);

        Seo::share([
            'title' => $data['title'],
            'description' => $data['description'],
            'canonical' => $url,
            'schema' => [
                Seo::organization(),
                Seo::breadcrumbs([
                    'Inicio' => route('home'),
                    'Generador de prompts' => route('prompt-generator'),
                    ...($page === 'generador' ? [] : [$data['name'] => $url]),
                ]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebApplication',
                    'name' => $data['name'].' de ia-skills',
                    'url' => $url,
                    'applicationCategory' => 'UtilitiesApplication',
                    'operatingSystem' => 'Web',
                    'browserRequirements' => 'Requiere JavaScript',
                    'inLanguage' => 'es',
                    'description' => $data['description'],
                    'featureList' => array_column($cases, 'name'),
                    'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
                    'publisher' => ['@id' => url('/').'#organization'],
                ],
                Seo::faq($data['faq']),
            ],
        ]);

        return view('prompt-generator', [
            'key' => $page,
            'page' => $data,
            'pages' => $pages,
            'groups' => PromptGenerator::groups(),
            'cases' => $cases,
            'links' => $this->links($cases),
            'examples' => collect($data['examples'])
                ->map(fn (string $slug) => PromptGenerator::find($slug))
                ->map(fn (array $c) => ['name' => $c['name'], 'slug' => $c['slug'], 'prompt' => PromptGenerator::build($c, $c['example'])])
                ->all(),
            // JSON_HEX_TAG: va dentro de un <script> del HTML.
            'json' => json_encode(
                array_map(fn (array $c) => Arr::only($c, ['slug', 'image', 'tools', 'fields', 'template', 'audit']), $cases),
                JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'footerProfessions' => SiteData::professions(),
        ]);
    }

    /**
     * Ficha o guía de cada caso. Las fichas pueden no existir (local) o
     * haberse fusionado; entonces se usa la guía, si la hay.
     *
     * @param  list<array<string, mixed>>  $cases
     * @return array<string, array{url: string, title: string}|null>
     */
    private function links(array $cases): array
    {
        $skills = Skill::published()
            ->whereIn('slug', array_filter(array_column($cases, 'skill')))
            ->pluck('title', 'slug');

        return collect($cases)->mapWithKeys(function (array $case) use ($skills) {
            $slug = $case['skill'] ?? null;
            if ($slug !== null && isset($skills[$slug])) {
                return [$case['slug'] => ['url' => route('skills.show', ['skill' => $slug]), 'title' => $skills[$slug]]];
            }
            $guide = isset($case['guide']) ? Guides::find($case['guide']) : null;

            return [$case['slug'] => $guide === null ? null : [
                'url' => route('guides.show', ['slug' => $guide['slug']]),
                'title' => $guide['navTitle'] ?? $guide['title'],
            ]];
        })->all();
    }
}
