<?php

namespace App\Http\Controllers;

use App\Models\Profession;
use App\Models\Skill;
use App\Support\Collections;
use App\Support\Guides;
use App\Support\PromptGenerator;
use App\Support\Seo;
use App\Support\SiteData;
use App\Support\SkillExamples;
use App\Support\ToolPages;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Bloque «¿Qué es una skill de IA?»: responde a la intención informativa
     * de «skill ia» con un resumen corto. La explicación completa es la guía
     * que-es-un-skill-de-ia, y el bloque la enlaza: en noviembre de 2026 la
     * home y la guía se repartían las búsquedas «qué es una skill en IA» (la
     * guía en el puesto 8 con 1.400 impresiones al mes). Se pasa como prop
     * para que el texto visible y el del fallback sean el mismo.
     */
    private const WHAT_IS_A_SKILL = [
        'Una skill de IA es un procedimiento reutilizable que le explica a un asistente como Claude, ChatGPT o Gemini cómo hacer una tarea concreta de tu trabajo: qué contexto necesita, qué pasos seguir y qué formato debe tener el resultado. Un prompt resuelve una petición; una skill convierte esa petición en un método que puedes repetir cada semana con el mismo nivel de calidad.',
        'En ia-skills reunimos skills y prompts para marketing, desarrollo, diseño, ventas, RRHH, finanzas o legal. Los que más se usan salen primero. Puedes copiarlos gratis y sin registro, o descargarlos como SKILL.md para usarlos en Claude Code.',
    ];

    /**
     * Casos del generador que enseña la cabecera de la portada, con su
     * `example` (resources/data/prompt-generator.json).
     */
    private const HERO_CASES = [
        'mejorar-calidad' => 'Mejorar una foto',
        'sin-cambiar-la-cara' => 'Cambiar el fondo',
        'crear-imagen' => 'Crear una imagen',
        'correo' => 'Escribir un correo',
        'resumir' => 'Resumir un texto',
        'formula-de-excel' => 'Fórmula de Excel',
    ];

    private static function lead(string $count): string
    {
        return 'Más de '.ltrim($count, '+').' prompts gratis para ChatGPT, Claude y Gemini, ordenados por profesión. Búscalo, cópialo y úsalo, sin registrarte.';
    }

    /**
     * Guías de temporada que la portada enlaza solo dentro de su ventana
     * (mes-día, se repite cada año; si «hasta» es menor que «desde», la
     * ventana cruza el cambio de año). En diciembre de 2026 la guía de
     * propósitos no estaba en Google en plena temporada: ninguna ficha la
     * enlazaba y Googlebot la había visitado dos veces en 14 días.
     */
    private const SEASONAL_GUIDES = [
        ['slug' => 'propositos-de-ano-nuevo-con-ia', 'from' => '12-01', 'until' => '01-15'],
        ['slug' => 'san-valentin-con-ia', 'from' => '01-07', 'until' => '02-14'],
        // Carnaval cambia de fecha: en 2027, el martes es el 9 de febrero.
        ['slug' => 'carnaval-con-ia', 'from' => '01-16', 'until' => '02-10'],
    ];

    /**
     * Las guías de temporada vigentes hoy, con su título y su URL.
     *
     * @return list<array{title: string, url: string}>
     */
    public static function seasonalGuides(): array
    {
        $today = now()->format('m-d');

        return collect(self::SEASONAL_GUIDES)
            ->filter(fn (array $s) => $s['from'] <= $s['until']
                ? $today >= $s['from'] && $today <= $s['until']
                : $today >= $s['from'] || $today <= $s['until'])
            ->map(fn (array $s) => Guides::find($s['slug']))
            ->filter()
            ->map(fn (array $g) => [
                'title' => $g['navTitle'] ?? $g['title'],
                'url' => route('guides.show', ['slug' => $g['slug']]),
            ])
            ->values()
            ->all();
    }

    public function __invoke(): Response
    {
        $seasonal = self::seasonalGuides();

        $professions = Profession::where('is_active', true)
            ->withCount(['skills as skills_count' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'icon']);

        $popular = $this->popularSkills();
        $topSkills = $this->topByProfession($popular->pluck('id')->all());

        $tools = collect(ToolPages::all())->map(fn (array $p) => [
            'name' => $p['name'],
            'heading' => $p['heading'],
            'url' => route('tools.show', ['slug' => $p['slug']]),
            'countLabel' => number_format(ToolPages::count($p), 0, ',', '.'),
        ])->values()->all();

        $count = SiteData::skillsCountLabel();

        // La home es la que recibe las búsquedas de marca y sus variantes
        // («ia skills», «skills ia», «skill ia», «skills de ia»): el title y
        // el H1 empiezan por el término exacto, y el title lleva el nombre del
        // sitio para que Seo::normalize no le añada el sufijo por duplicado.
        Seo::share([
            'title' => 'ia-skills: skills y prompts de IA para profesionales',
            'description' => "IA Skills: {$count} skills de IA y prompts gratis para tu profesión. Instálalos en Claude Code o úsalos en ChatGPT y Gemini, sin registrarte.",
            'canonical' => route('home'),
            'fallback' => [
                'heading' => 'Skills de IA y prompts en español, listos para usar',
                'paragraphs' => [
                    self::lead($count),
                    ...self::WHAT_IS_A_SKILL,
                ],
                // toBase(): merge() de una colección Eloquent espera modelos y
                // falla con los pares [texto => url].
                'links' => $professions->toBase()->mapWithKeys(fn (Profession $p) => [
                    "Prompts de IA para {$p->name}" => route('professions.show', ['profession' => $p->slug]),
                ])->merge(
                    $popular->concat($topSkills)->mapWithKeys(fn (Skill $skill) => [
                        $skill->title => route('skills.show', ['skill' => $skill->slug]),
                    ])
                )->merge([
                    'Qué es una skill de IA y en qué se diferencia de un prompt' => route('guides.show', ['slug' => 'que-es-un-skill-de-ia']),
                    'Generador de prompts' => route('prompt-generator'),
                    'Qué son los skills de Claude Code' => route('guides.show', ['slug' => 'que-son-los-skills-de-claude-code']),
                    'Prompts de IA por profesión' => route('guides.show', ['slug' => 'prompts-de-ia-por-profesion']),
                ])->merge(
                    collect($seasonal)->mapWithKeys(fn (array $g) => ['De temporada: '.$g['title'] => $g['url']])
                )->all(),
            ],
            'schema' => [
                Seo::organization(),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    '@id' => url('/').'#website',
                    'name' => Seo::SITE_NAME,
                    // Variantes con las que la gente busca la marca: ayudan a
                    // Google a asociarlas con el nombre del sitio en la SERP.
                    'alternateName' => ['IA Skills', 'iaskills', 'ia-skills.com'],
                    'url' => url('/'),
                    'inLanguage' => 'es',
                    'description' => 'Biblioteca colaborativa de prompts y skills de IA para profesionales, organizada por profesión.',
                    'publisher' => ['@id' => url('/').'#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => route('skills.index').'?q={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'ItemList',
                    'name' => 'Skills de IA más usadas',
                    'itemListOrder' => 'https://schema.org/ItemListOrderDescending',
                    'numberOfItems' => $topSkills->count(),
                    'itemListElement' => $topSkills->values()->map(fn (Skill $skill, int $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'name' => $skill->title,
                        'url' => route('skills.show', ['skill' => $skill->slug]),
                    ])->all(),
                ],
            ],
        ]);

        $professionNames = $professions->pluck('name', 'slug');

        return Inertia::render('Welcome', [
            'professions' => $professions,
            'popularSkills' => $popular,
            'tools' => $tools,
            'topSkills' => $topSkills,
            'whatIsASkill' => self::WHAT_IS_A_SKILL,
            'lead' => self::lead($count),
            // Prompts ya montados para la muestra de la cabecera.
            'generator' => collect(self::HERO_CASES)
                ->map(fn (string $label, string $slug) => [
                    'slug' => $slug,
                    'label' => $label,
                    'prompt' => PromptGenerator::build($case = PromptGenerator::find($slug), $case['example']),
                    'url' => PromptGenerator::url($slug),
                ])->values()->all(),
            'examples' => $this->examples(),
            'seasonalGuides' => $seasonal,
            'collections' => collect(Collections::all())
                ->take(3)
                ->map(fn (array $c) => [
                    'slug' => $c['slug'],
                    'title' => $c['title'],
                    'description' => $c['description'],
                    'url' => route('collections.show', ['slug' => $c['slug']]),
                    'count' => count($c['skills'] ?? []),
                    'profession' => $professionNames[$c['profession'] ?? ''] ?? null,
                ])
                ->values()
                ->all(),
        ]);
    }

    /**
     * Tres resultados reales para la portada. Solo de fichas publicadas.
     *
     * @return list<array<string, mixed>>
     */
    private function examples(): array
    {
        $slugs = array_keys(array_filter(SkillExamples::all(), fn (array $e) => ($e['kind'] ?? null) === 'compare'));
        $published = Skill::published()->whereIn('slug', $slugs)->pluck('slug')->all();

        return collect($slugs)
            ->filter(fn (string $slug) => in_array($slug, $published, true))
            ->take(3)
            ->map(fn (string $slug) => SkillExamples::for($slug) + ['url' => route('skills.show', ['skill' => $slug])])
            ->values()
            ->all();
    }

    /**
     * La ficha más usada de cada profesión (Skill::popular), sin repetir las
     * del bloque de la semana. Una por profesión: por uso a secas serían casi
     * todas de editar fotos, y la portada es la entrada a todo el catálogo.
     *
     * @param  array<int, int>  $exclude
     */
    private function topByProfession(array $exclude): Collection
    {
        $ids = Skill::published()
            ->where('popularity', '>', 0)
            ->whereNotIn('id', $exclude)
            ->popular()
            ->get(['id', 'profession_id'])
            ->unique('profession_id')
            ->take(10)
            ->modelKeys();

        return Skill::published()
            ->whereIn('id', $ids)
            ->with(['profession:id,name,slug', 'author:id,name,username,is_verified_expert'])
            ->withCount('comments')
            ->popular()
            ->get();
    }

    /**
     * Las fichas con más visitantes en los últimos 7 días (Analytics).
     * La caché guarda solo los slugs (ver CLAUDE.md: nunca modelos).
     */
    private function popularSkills(int $limit = 6): Collection
    {
        $slugs = Cache::remember('home:popular-slugs', now()->addHour(), fn () => DB::table('page_views')
            ->where('day', '>=', now()->subDays(7)->toDateString())
            ->where('path', 'like', '/skills/%')
            ->selectRaw('path, count(distinct visitor) as visitors')
            ->groupBy('path')
            ->orderByDesc('visitors')
            ->limit(30)
            ->pluck('path')
            ->map(fn (string $path) => substr($path, strlen('/skills/')))
            ->filter(fn (string $slug) => $slug !== '' && ! str_contains($slug, '/'))
            ->values()
            ->all());

        if ($slugs === []) {
            return collect();
        }

        $order = array_flip($slugs);

        // published() deja fuera las privadas (tienen su propio estado).
        return Skill::published()
            ->whereIn('slug', $slugs)
            ->with(['profession:id,name,slug', 'author:id,name,username,is_verified_expert'])
            ->withCount('comments')
            ->get()
            ->sortBy(fn (Skill $skill) => $order[$skill->slug])
            ->take($limit)
            ->values();
    }
}
