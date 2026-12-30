<?php

namespace App\Http\Controllers;

use App\Models\Profession;
use App\Models\Skill;
use App\Models\User;
use App\Support\Collections;
use App\Support\Guides;
use App\Support\ProfessionTasks;
use App\Support\PromptGenerator;
use App\Support\SkillExamples;
use App\Support\SkillMarkdown;
use App\Support\ToolPages;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Sitemap en formato índice.
 *
 * Antes esto era un único XML con las ~1.000 skills dentro y cacheaba
 * colecciones de Eloquent completas; en producción devolvía un 500 y Google
 * no descubría ninguna ficha. Ahora se cachean arrays planos (slug + fecha),
 * las fechas nulas no rompen el render y las skills se parten en bloques.
 *
 * Las fechas tienen que ser ciertas: Google solo hace caso de lastmod si
 * comprueba que coincide con cambios reales. Nada de now().
 */
class SitemapController extends Controller
{
    /** Google admite 50.000 URLs por fichero; 1.000 mantiene el XML ligero. */
    private const CHUNK = 1000;

    private const CACHE_TTL_HOURS = 6;

    /**
     * Despliegue del noindex para Googlebot (skills.google_noindex). Las fichas
     * marcadas cambiaron ese día, pero su updated_at no se tocó: sin esta fecha
     * Google no tiene motivo para releerlas y tardaría meses en ver la marca.
     */
    private const GOOGLE_NOINDEX_SINCE = '2026-12-20T13:03:00+00:00';

    public function index(): Response
    {
        $skills = $this->indexedRows();
        $reread = $this->rereadRows();
        $professions = $this->professionRows();

        $sitemaps = [
            // La portada y los listados cambian cuando cambia alguna ficha.
            ['loc' => route('sitemap.pages'), 'lastmod' => $this->latest($skills)],
            ['loc' => route('sitemap.professions'), 'lastmod' => $this->latest($professions)],
            ['loc' => route('sitemap.guides'), 'lastmod' => Guides::lastModified()],
            ['loc' => route('sitemap.authors'), 'lastmod' => $this->latest($this->authorRows())],
        ];

        foreach (['sitemap.skills' => $skills, 'sitemap.reread' => $reread] as $route => $rows) {
            foreach (array_chunk($rows, self::CHUNK) as $i => $chunk) {
                $sitemaps[] = [
                    'loc' => route($route, ['page' => $i + 1]),
                    'lastmod' => $this->latest($chunk),
                ];
            }
        }

        return $this->xml('sitemaps.index', compact('sitemaps'));
    }

    public function pages(): Response
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('skills.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('professions.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('guides.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('how-it-works'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('rankings.index'), 'changefreq' => 'daily', 'priority' => '0.7'],
            ['loc' => route('collections.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => route('tools.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ...collect(PromptGenerator::pages())->map(fn (array $page) => [
                'loc' => route($page['route']),
                'lastmod' => Carbon::parse($page['updated'])->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ])->values()->all(),
            ['loc' => route('about'), 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => route('legal.privacy'), 'changefreq' => 'yearly', 'priority' => '0.2'],
            ['loc' => route('legal.terms'), 'changefreq' => 'yearly', 'priority' => '0.2'],
        ];

        foreach (ToolPages::all() as $tool) {
            $urls[] = [
                'loc' => route('tools.show', ['slug' => $tool['slug']]),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // /mcp solo existe con el paquete npm disponible: si no, daria 404.
        if (SkillMarkdown::mcpAvailable()) {
            $urls[] = ['loc' => route('mcp'), 'changefreq' => 'monthly', 'priority' => '0.7'];
        }

        foreach (Collections::all() as $collection) {
            $urls[] = [
                'loc' => route('collections.show', ['slug' => $collection['slug']]),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        return $this->xml('sitemaps.urlset', compact('urls'));
    }

    /**
     * Perfiles de autor con al menos una skill publicada: los vacíos son
     * noindex, así que no se anuncian.
     */
    public function authors(): Response
    {
        $urls = collect($this->authorRows())
            ->map(fn (array $row) => [
                'loc' => route('authors.show', ['user' => $row['username']]),
                'lastmod' => $row['lastmod'],
                'changefreq' => 'weekly',
                'priority' => '0.5',
            ])
            ->all();

        return $this->xml('sitemaps.urlset', compact('urls'));
    }

    /**
     * @return array<int, array{username: string, lastmod: string}>
     */
    private function authorRows(): array
    {
        return Cache::remember('sitemap.authors.rows', now()->addHours(self::CACHE_TTL_HOURS), function () {
            return User::query()
                ->whereNotNull('username')
                ->whereHas('skills', fn ($q) => $q->where('status', 'published'))
                ->withMax(['skills as last_skill_at' => fn ($q) => $q->where('status', 'published')], 'updated_at')
                ->get(['id', 'username'])
                ->map(fn (User $user) => ['username' => $user->username, 'lastmod' => $this->atom($user->last_skill_at)])
                ->all();
        });
    }

    public function professions(): Response
    {
        $urls = collect($this->professionRows())
            ->flatMap(fn (array $row) => [
                [
                    'loc' => route('professions.show', ['profession' => $row['slug']]),
                    'lastmod' => $row['lastmod'],
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ],
                // Landings profesión × tarea, solo las que superan el umbral
                // de contenido (las demás son noindex).
                ...collect(ProfessionTasks::for($row['slug']))
                    ->filter(fn (array $task) => ($row['tasks'][$task['slug']] ?? 0) >= ProfessionTasks::MIN_SKILLS)
                    ->map(fn (array $task) => [
                        'loc' => route('professions.task', ['profession' => $row['slug'], 'task' => $task['slug']]),
                        'lastmod' => $row['lastmod'],
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ])
                    ->values()
                    ->all(),
            ])
            ->all();

        return $this->xml('sitemaps.urlset', compact('urls'));
    }

    public function guides(): Response
    {
        $urls = collect(Guides::all())
            ->map(fn (array $guide) => [
                'loc' => route('guides.show', ['slug' => $guide['slug']]),
                'lastmod' => Carbon::parse($guide['updated'])->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ])
            ->all();

        return $this->xml('sitemaps.urlset', compact('urls'));
    }

    public function skills(int $page = 1): Response
    {
        $chunk = $this->page($this->indexedRows(), $page);

        abort_if(empty($chunk) && $page > 1, 404);

        return $this->skillUrls($chunk);
    }

    /**
     * Fichas con noindex para Googlebot, en un sitemap propio y fechadas el día
     * de la marca, para que las relea cuanto antes. Aparte se puede ver en
     * Search Console cuántas ha retirado ya, y cuando acabe basta con quitarlo
     * de aquí. Bing y los demás buscadores las siguen encontrando igual.
     */
    public function reread(int $page = 1): Response
    {
        $chunk = $this->page($this->rereadRows(), $page);

        abort_if(empty($chunk), 404);

        return $this->skillUrls($chunk);
    }

    /**
     * @param  array<int, array{slug: string, lastmod: string}>  $rows
     * @return array<int, array{slug: string, lastmod: string}>
     */
    private function page(array $rows, int $page): array
    {
        return array_slice($rows, (max(1, $page) - 1) * self::CHUNK, self::CHUNK);
    }

    /**
     * @param  array<int, array{slug: string, lastmod: string}>  $chunk
     */
    private function skillUrls(array $chunk): Response
    {
        $urls = collect($chunk)
            ->map(fn (array $row) => [
                'loc' => route('skills.show', ['skill' => $row['slug']]),
                'lastmod' => $row['lastmod'],
                'changefreq' => 'monthly',
                'priority' => '0.7',
                'images' => array_column(SkillExamples::images($row['slug']), 'src'),
            ])
            ->all();

        return $this->xml('sitemaps.urlset', compact('urls'));
    }

    /**
     * @return array<int, array{slug: string, lastmod: string}>
     */
    private function indexedRows(): array
    {
        return array_values(array_filter($this->skillRows(), fn (array $row) => ! ($row['reread'] ?? false)));
    }

    /**
     * @return array<int, array{slug: string, lastmod: string}>
     */
    private function rereadRows(): array
    {
        return array_values(array_filter($this->skillRows(), fn (array $row) => $row['reread'] ?? false));
    }

    /**
     * @return array<int, array{slug: string, lastmod: string, reread: bool}>
     */
    private function skillRows(): array
    {
        return Cache::remember('sitemap.skills.rows', now()->addHours(self::CACHE_TTL_HOURS), function () {
            return Skill::published()
                ->toBase()
                ->get(['slug', 'updated_at', 'google_noindex'])
                ->map(fn ($row) => [
                    'slug' => $row->slug,
                    'reread' => (bool) $row->google_noindex,
                    'lastmod' => max(array_filter([
                        $this->atom($row->updated_at),
                        $row->google_noindex ? self::GOOGLE_NOINDEX_SINCE : null,
                        isset(SkillExamples::all()[$row->slug]) ? SkillExamples::UPDATED : null,
                    ])),
                ])
                ->sortByDesc('lastmod')
                ->values()
                ->all();
        });
    }

    /**
     * @return array<int, array{slug: string, lastmod: string, tasks: array<string, int>}>
     */
    private function professionRows(): array
    {
        return Cache::remember('sitemap.professions.rows', now()->addHours(self::CACHE_TTL_HOURS), function () {
            // La página de una profesión cambia cuando entra una ficha nueva.
            $newest = Skill::published()->toBase()
                ->groupBy('profession_id')
                ->selectRaw('profession_id, max(created_at) as newest')
                ->pluck('newest', 'profession_id');

            return Profession::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'slug', 'updated_at'])
                ->map(fn (Profession $p) => [
                    'slug' => $p->slug,
                    'lastmod' => max($this->atom($p->updated_at), $this->atom($newest[$p->id] ?? $p->updated_at)),
                    'tasks' => ProfessionTasks::counts($p->id, $p->slug),
                ])
                ->all();
        });
    }

    private function atom(mixed $date): string
    {
        if ($date instanceof Carbon) {
            return $date->toAtomString();
        }

        return $date ? Carbon::parse($date)->toAtomString() : now()->toAtomString();
    }

    /**
     * @param  array<int, array{lastmod?: string}>  $rows
     */
    private function latest(array $rows): string
    {
        $dates = array_filter(array_column($rows, 'lastmod'));

        return $dates ? max($dates) : now()->toAtomString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function xml(string $view, array $data): Response
    {
        return response()
            ->view($view, $data)
            ->header('Content-Type', 'application/xml; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=21600');
    }
}
