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
 * /generador-de-prompts — herramienta gratuita que funciona en el navegador.
 *
 * Blade puro (layouts/site), como las guías: los formularios, los ejemplos y
 * las preguntas van en el HTML y se leen sin JavaScript. El navegador solo
 * monta el texto (resources/js/prompt-generator.js). La lógica y los
 * contadores están en App\Support\PromptGenerator.
 */
class PromptGeneratorController extends Controller
{
    /** Preguntas frecuentes: las mismas en la página y en el FAQPage. */
    public const FAQ = [
        '¿Es gratis?' => 'Sí. No hay que registrarse ni hay límite de prompts.',
        '¿El generador usa inteligencia artificial?' => 'No. Junta instrucciones ya escritas según lo que eliges, por eso responde al momento. La inteligencia artificial la pones tú al pegar el prompt en ChatGPT, Claude, Gemini o Copilot.',
        '¿Qué pasa con lo que escribo?' => 'Se queda en tu navegador: no se envía ni se guarda en ia-skills. Solo contamos cuántas veces se pulsan los botones. Si usas «Abrir en…», el texto va a la herramienta que elijas y se aplican sus condiciones.',
        '¿Por qué salen palabras entre corchetes?' => 'Son los datos que faltan. Rellénalos en el formulario o cámbialos después en el chat: cuanto más concretos, mejor sale el resultado.',
        '¿Sirve igual para ChatGPT, Claude, Gemini y Copilot?' => 'Sí, los prompts están escritos con instrucciones normales que entienden todos. Para editar o crear imágenes necesitas uno que las genere, como ChatGPT o Gemini.',
        '¿Me asegura que no cambie la cara o que la foto salga en 4K?' => 'No. Estas herramientas vuelven a dibujar la imagen, así que siempre puede haber pequeños cambios, y el tamaño máximo lo pone cada una. El prompt reduce los errores más habituales, pero compara el resultado con tu foto original.',
    ];

    public function __invoke(): View
    {
        $cases = PromptGenerator::cases();

        // Las fichas enlazadas pueden no existir (local) o haberse fusionado.
        $skills = Skill::published()
            ->whereIn('slug', array_filter(array_column($cases, 'skill')))
            ->pluck('title', 'slug');

        $links = collect($cases)->mapWithKeys(function (array $case) use ($skills) {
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

        Seo::share([
            'title' => 'Generador de prompts gratis en español, sin registro',
            'description' => 'Elige qué quieres hacer, marca unas opciones y copia el prompt listo para ChatGPT, Claude, Gemini o Copilot. Para fotos, imágenes, textos, estudio y Excel.',
            'canonical' => route('prompt-generator'),
            'schema' => [
                Seo::organization(),
                Seo::breadcrumbs([
                    'Inicio' => route('home'),
                    'Generador de prompts' => route('prompt-generator'),
                ]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebApplication',
                    'name' => 'Generador de prompts de ia-skills',
                    'url' => route('prompt-generator'),
                    'applicationCategory' => 'UtilitiesApplication',
                    'operatingSystem' => 'Web',
                    'browserRequirements' => 'Requiere JavaScript',
                    'inLanguage' => 'es',
                    'description' => 'Crea prompts en español para editar fotos, crear imágenes, escribir, estudiar y trabajar con ChatGPT, Claude, Gemini o Copilot.',
                    'featureList' => array_column($cases, 'name'),
                    'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
                    'publisher' => ['@id' => url('/').'#organization'],
                ],
                Seo::faq(self::FAQ),
            ],
        ]);

        return view('prompt-generator', [
            'groups' => PromptGenerator::groups(),
            'cases' => $cases,
            'links' => $links,
            'examples' => collect($cases)->filter(fn (array $c) => isset($c['example']))
                ->map(fn (array $c) => ['name' => $c['name'], 'slug' => $c['slug'], 'prompt' => PromptGenerator::build($c, $c['example'])])
                ->values()->all(),
            // JSON_HEX_TAG: va dentro de un <script> del HTML.
            'data' => json_encode(
                array_map(fn (array $c) => Arr::only($c, ['slug', 'image', 'fields', 'template', 'audit']), $cases),
                JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'faq' => self::FAQ,
            'footerProfessions' => SiteData::professions(),
        ]);
    }
}
