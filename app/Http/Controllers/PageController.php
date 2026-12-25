<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use App\Support\SiteData;
use Illuminate\Contracts\View\View;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    /** /acerca-de: Blade puro, como las guías. */
    public function about(): View
    {
        Seo::share([
            'title' => 'Acerca de ia-skills: qué es y cómo funciona la web',
            'description' => 'Qué es ia-skills, cómo se ordenan los prompts, de qué vive la web y cómo avisar de un error. Prompts y guías de IA en español, gratis y sin cuenta.',
            'canonical' => route('about'),
            'schema' => [
                Seo::organization(),
                Seo::breadcrumbs(['Inicio' => route('home'), 'Acerca de' => route('about')]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'AboutPage',
                    'url' => route('about'),
                    'name' => 'Acerca de ia-skills',
                    'inLanguage' => 'es',
                    'mainEntity' => ['@id' => url('/').'#organization'],
                ],
            ],
        ]);

        return view('about', [
            'skillsCount' => SiteData::skillsCountLabel(),
            'email' => config('legal.email'),
            'footerProfessions' => SiteData::professions(),
        ]);
    }

    public function howItWorks(): Response
    {
        $count = SiteData::skillsCountLabel();

        Seo::share([
            'title' => 'Cómo usar los prompts y skills de IA de ia-skills',
            'fallback' => [
                'heading' => 'Cómo usar las skills de ia-skills en tres pasos',
                'paragraphs' => [
                    'Cada ficha es un prompt profesional o un skill listo para instalar: lo copias, rellenas tus datos y lo ejecutas en Claude, ChatGPT o Gemini.',
                    '1. Encuentra la skill: busca por profesión o usa el buscador. Filtra por dificultad para encontrar la que encaja con tu situación.',
                    '2. Rellena las variables: sustituye los campos en [CORCHETES] con tu información real. Cuanto más específico seas, mejor será el resultado.',
                    '3. Obtén el resultado: pulsa «Abrir en Claude» o copia el prompt. Revisa el resultado y pide cambios en el mismo chat.',
                ],
                'links' => [
                    'Qué es un skill de IA y en qué se diferencia de un prompt' => route('guides.show', ['slug' => 'que-es-un-skill-de-ia']),
                    'Generador de prompts' => route('prompt-generator'),
                ],
            ],
            'description' => 'Cómo usar las skills de ia-skills en tres pasos: copia el prompt, rellena tus datos y ejecútalo en Claude, ChatGPT o Gemini. Y cómo instalar skills y plugins.',
            'canonical' => route('how-it-works'),
            'schema' => [
                Seo::organization(),
                Seo::breadcrumbs([
                    'Inicio' => route('home'),
                    'Cómo funciona' => route('how-it-works'),
                ]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'HowTo',
                    'name' => 'Cómo usar un prompt o skill de IA de ia-skills',
                    'inLanguage' => 'es',
                    'totalTime' => 'PT3M',
                    'step' => [
                        [
                            '@type' => 'HowToStep',
                            'position' => 1,
                            'name' => 'Elige tu profesión',
                            'text' => "Entra en la categoría de tu profesión y revisa las skills disponibles. Hay {$count} entre las que elegir.",
                            'url' => route('professions.index'),
                        ],
                        [
                            '@type' => 'HowToStep',
                            'position' => 2,
                            'name' => 'Copia el prompt',
                            'text' => 'Cada ficha incluye el prompt completo, la herramienta recomendada, la dificultad y el tiempo estimado. Cópialo con un clic.',
                            'url' => route('skills.index'),
                        ],
                        [
                            '@type' => 'HowToStep',
                            'position' => 3,
                            'name' => 'Rellena los campos entre corchetes',
                            'text' => 'Los campos marcados con [corchetes] son los que debes sustituir por tu contexto: sector, producto, objetivo, público.',
                        ],
                        [
                            '@type' => 'HowToStep',
                            'position' => 4,
                            'name' => 'Ejecútalo en tu herramienta de IA',
                            'text' => 'Pega el prompt en Claude, ChatGPT, Gemini o la herramienta que uses y ajusta el resultado con las preguntas de seguimiento.',
                        ],
                    ],
                ],
            ],
        ]);

        return Inertia::render('HowItWorks');
    }
}
