<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use App\Models\Profession;
use App\Models\Skill;
use App\Models\SkillVersion;
use App\Support\Affiliates;
use App\Support\Analytics;
use App\Support\MyPromptData;
use App\Support\ProfessionPack;
use App\Support\PromptGenerator;
use App\Support\RelatedContent;
use App\Support\SearchMisses;
use App\Support\Seo;
use App\Support\SiteData;
use App\Support\SkillContent;
use App\Support\SkillDoc;
use App\Support\SkillExamples;
use App\Support\SkillMarkdown;
use App\Support\SkillSearch;
use App\Support\SkillTemplates;
use App\Support\ThemePack;
use App\Support\WelcomePack;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SkillController extends Controller
{
    private const TOOLS = ['ChatGPT', 'Claude', 'Midjourney', 'Gemini', 'Perplexity', 'Zapier', 'Make', 'Otro'];

    public function index(Request $request): Response
    {
        $skills = $this->searchCatalogue($request, $request->q);

        // Sin resultados: se apunta la búsqueda (qué fichas faltan). Si parece
        // una errata, se enseña lo que sale con la palabra corregida, y si no,
        // fichas cercanas, en vez de una página vacía.
        $corrected = null;
        $suggestions = [];
        $related = false;
        if ($request->filled('q') && $skills->total() === 0) {
            // Con otros filtros, el vacío puede ser culpa del filtro y no del catálogo.
            if (array_filter($request->only(['profession', 'tool', 'difficulty', 'type'])) === []) {
                SearchMisses::record($request, (string) $request->q);
            }

            $corrected = SkillSearch::correct((string) $request->q);
            $found = $corrected !== null ? $this->searchCatalogue($request, $corrected) : null;

            if ($found?->total() > 0) {
                $skills = $found;
            } else {
                $corrected = null;
                [$suggestions, $related] = $this->searchSuggestions((string) $request->q);
            }
        }

        $this->shareIndexSeo($request, $skills);

        return Inertia::render('Skills/Index', [
            'skills' => $skills,
            'professions' => $this->activeProfessions(),
            'filters' => array_merge(['sort' => $request->get('sort', 'top')], $request->only(['profession', 'tool', 'difficulty', 'type', 'q'])),
            // Solo las herramientas con skills publicadas: ofrecer "Midjourney"
            // como filtro para llegar a un listado vacío es un callejón sin salida.
            'tools' => SiteData::tools(),
            'suggestions' => $suggestions,
            'related' => $related,
            'corrected' => $corrected,
        ]);
    }

    /** Una página del catálogo con los filtros de la petición y la búsqueda $term. */
    private function searchCatalogue(Request $request, ?string $term): LengthAwarePaginator
    {
        $query = Skill::published()
            ->with(['profession:id,name,slug', 'author:id,name,username,avatar,is_verified_expert'])
            ->withCount('comments');

        if ($request->filled('profession')) {
            $query->whereHas('profession', fn ($q) => $q->where('slug', $request->profession));
        }

        if ($request->filled('tool')) {
            $query->where('tool_name', $request->tool);
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->filled('type')) {
            $query->where('resource_type', $request->type);
        }

        // El listado global también busca por nombre de profesión, para que
        // escribir "marketing" encuentre sus skills aunque no lo digan.
        $rankedByRelevance = SkillSearch::apply($query, $term, matchProfessionName: true);

        if (! $rankedByRelevance) {
            match ($request->get('sort', 'top')) {
                'new' => $query->orderByDesc('created_at'),
                'saved' => $query->orderByDesc('saves_count')->popular(),
                'trending' => $query->where('created_at', '>=', now()->subDays(30))->popular(),
                default => $query->popular(),
            };
        }

        return $query->paginate(20)->withQueryString();
    }

    /**
     * Fichas para sugerir cuando una búsqueda no encuentra nada: primero las
     * que coinciden con alguna de sus palabras (sin los filtros aplicados) y,
     * si tampoco hay, las más usadas. El segundo valor dice cuáles son, porque
     * la página no puede llamar «parecidas» a las más usadas.
     *
     * @return array{0: Collection, 1: bool}
     */
    private function searchSuggestions(string $term): array
    {
        $base = fn () => Skill::published()
            ->with(['profession:id,name,slug', 'author:id,name,username,avatar,is_verified_expert'])
            ->withCount('comments');

        $related = $base();
        $suggestions = SkillSearch::anyWord($related, $term) ? $related->limit(6)->get() : new Collection;

        return $suggestions->isNotEmpty()
            ? [$suggestions, true]
            : [$base()->popular()->limit(6)->get(), false];
    }

    public function create(): Response
    {
        return Inertia::render('Skills/Create', [
            'professions' => $this->activeProfessions(),
            'tools' => self::TOOLS,
            'templates' => SkillTemplates::all(),
        ]);
    }

    public function store(StoreSkillRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $private = ($data['visibility'] ?? 'public') === 'private';
        unset($data['visibility']);

        $skill = new Skill([
            ...$data,
            'user_id' => $request->user()->id,
            'slug' => $this->uniqueSlug($data['title']),
            'status' => 'draft',
            'resource_type' => $data['resource_type'] ?? 'prompt',
        ]);

        if ($private) {
            $skill->makePrivate();
        }

        $skill->save();

        SkillVersion::create([
            'skill_id' => $skill->id,
            'user_id' => $request->user()->id,
            'version' => 1,
            'prompt_content' => $skill->prompt_content,
            'changelog' => 'Versión inicial',
        ]);

        // skills_count se incrementa solo cuando el admin la aprueba
        return redirect()->route('skills.show', $skill)
            ->with('success', $private
                ? 'Skill guardada. Es privada: solo la ves tú y quien tenga su enlace, que encontrarás arriba.'
                : '¡Skill enviada! La revisaremos y la publicaremos en breve.');
    }

    public function edit(Skill $skill): Response
    {
        $this->authorize('update', $skill);

        return Inertia::render('Skills/Edit', [
            'skill' => $skill->only([
                'id', 'slug', 'profession_id', 'title', 'description', 'prompt_content',
                'tool_name', 'difficulty', 'estimated_minutes', 'use_case', 'resource_type',
                'status', 'version',
            ]),
            'professions' => $this->activeProfessions(),
            'tools' => self::TOOLS,
        ]);
    }

    public function update(UpdateSkillRequest $request, Skill $skill): RedirectResponse
    {
        $data = $request->validated();
        $changelog = $data['changelog'] ?? null;
        $visibility = $data['visibility'] ?? null;
        unset($data['changelog'], $data['visibility']);

        // Versionamos solo cuando cambia el contenido del prompt: editar metadatos
        // (título, dificultad, caso de uso...) no genera una versión nueva.
        $promptChanged = $data['prompt_content'] !== $skill->prompt_content;

        // Cambiar de privada a pública (o al revés) solo mientras nadie más la
        // ve. Hacerla pública la manda a moderación, como una skill nueva.
        $wasPrivate = $skill->isPrivate();
        $visibilityChange = in_array($skill->status, Skill::OWNER_STATUSES, true)
            && $visibility !== null
            && ($visibility === 'private') !== $wasPrivate;

        DB::transaction(function () use ($skill, $data, $changelog, $promptChanged, $request, $visibilityChange, $wasPrivate) {
            // El slug no se toca aunque cambie el título: las URLs ya publicadas,
            // indexadas y compartidas deben seguir resolviendo.
            $skill->fill($data);

            if ($visibilityChange) {
                if ($wasPrivate) {
                    // Los enlaces que se compartieron mientras era privada no
                    // deben volver a abrirla si algún día vuelve a serlo.
                    $skill->status = 'draft';
                    $skill->access_token = null;
                } else {
                    $skill->makePrivate();
                }
            }

            if ($promptChanged) {
                $skill->version = $skill->version + 1;
            }

            $skill->save();

            if ($promptChanged) {
                SkillVersion::create([
                    'skill_id' => $skill->id,
                    'user_id' => $request->user()->id,
                    'version' => $skill->version,
                    'prompt_content' => $skill->prompt_content,
                    'changelog' => $changelog,
                ]);
            }
        });

        $message = match (true) {
            $visibilityChange && $wasPrivate => 'Skill enviada a revisión. La publicaremos en cuanto la aprobemos.',
            $visibilityChange => 'Skill guardada como privada: solo la ves tú y quien tenga su enlace.',
            $promptChanged => "Skill actualizada. Se guardó la versión {$skill->version}.",
            default => 'Skill actualizada.',
        };

        return redirect()->route('skills.show', $skill)->with('success', $message);
    }

    public function show(Request $request, Skill $skill): Response|RedirectResponse
    {
        // Duplicado fusionado en otra ficha: 301 para que Google y los
        // enlaces externos pasen a la que se queda.
        if ($redirect = $skill->mergedRedirect('skills.show')) {
            return $redirect;
        }

        $user = $request->user();

        // Solo el autor o un admin pueden ver skills no publicadas. Una privada
        // también la ve quien tenga su enlace para compartir (?token=).
        $canView = $user ? $user->can('view', $skill) : $skill->status === 'published';
        $viaLink = ! $canView && $skill->hasAccessToken($request->query('token'));

        abort_unless($canView || $viaLink, 404);

        // Los rastreadores no cuentan: son la mayoría de las peticiones.
        if (! Analytics::isBot((string) $request->userAgent())) {
            $skill->bump('views_count');
        }

        $skill->load([
            'profession:id,name,slug',
            'author:id,name,username,avatar,reputation,is_verified_expert',
            'comments.user:id,name,username,avatar',
            'comments.replies.user:id,name,username,avatar',
        ]);

        // Guías por tema: la que mejor encaja va en «Siguiente paso» y las dos
        // siguientes en «Guías relacionadas». Antes estas salían por profesión
        // («Los skills más virales» y «Felicitar la Navidad» en la ficha de
        // mejorar la calidad de una foto); la profesión queda de relleno.
        $topicGuides = RelatedContent::guidesForSkill($skill, 3);
        $professionGuides = RelatedContent::guidesForProfession($skill->profession?->slug, 3);
        $nextGuide = $topicGuides[0] ?? $professionGuides[0] ?? null;
        $guides = collect([...array_slice($topicGuides, 1), ...$professionGuides])
            ->unique('slug')
            ->reject(fn (array $g) => $g['slug'] === ($nextGuide['slug'] ?? null))
            ->take(2)
            ->values()
            ->all();
        $neighbours = RelatedContent::neighbours($skill);
        // «Siguiente paso» bajo el prompt: fichas de la misma tarea y la guía
        // que mejor encaja. Sin repetir las vecinas del final de la página.
        $similar = RelatedContent::similar($skill, 3, array_column($neighbours, 'slug'));
        $nextStep = [
            'skills' => $similar,
            'guide' => $nextGuide,
            'link' => RelatedContent::nextLink($topicGuides, $similar),
        ];

        // En el HTML del servidor van las guías del tema de la ficha (la de
        // «Siguiente paso» incluida), y las de la profesión solo si no hay
        // ninguna. Antes iban las dos de «Guías relacionadas»: unas pocas de
        // relleno se llevaban cientos de enlaces (qué es la IA, 1.058) y 75 de
        // 208 guías no recibían ninguno (diagnóstico del 14-12-2026).
        $this->shareShowSeo($skill, $topicGuides !== [] ? $topicGuides : $guides, $neighbours);

        $from = '/skills/'.$skill->slug;
        $extra = SkillContent::for($skill->slug);
        // Si la ficha recomienda la herramienta dentro de sus pasos, no se
        // repite en el recuadro (prueba de Pixa del 17-11-2026: 0 clics en el
        // recuadro con ~100 visitantes reales en tres días).
        $toolTip = Affiliates::tip($extra['tool_tip'] ?? null, $from);
        $affiliateTools = array_values(array_filter(
            Affiliates::forText(
                implode(' ', [$skill->title, $skill->tool_name, $skill->description, $skill->prompt_content]),
                $from,
                $skill->title,
            ),
            fn (array $tool) => $tool['slug'] !== ($toolTip['slug'] ?? null),
        ));

        // Si se registra después, el pack de bienvenida es el de esta ficha.
        WelcomePack::remember($request, $this->packSource($skill));

        return Inertia::render('Skills/Show', [
            'skill' => $skill,
            // Las skills y los plugins son instrucciones, no un prompt: con formato.
            'contentHtml' => SkillDoc::html($skill),
            'versions' => $this->versionHistory($skill),
            'userVote' => $user ? $user->hasVoted($skill) : null,
            'userSaved' => $user ? $user->hasSaved($skill) : false,
            'canEdit' => $user ? $user->can('update', $skill) : false,
            // Solo su autor y mientras nadie más la ve (SkillController::destroy).
            'canDelete' => $user?->id === $skill->user_id && in_array($skill->status, Skill::OWNER_STATUSES, true),
            'install' => [
                'name' => SkillMarkdown::name($skill),
                'url' => SkillMarkdown::url($skill),
                'command' => SkillMarkdown::installCommand($skill),
                'prompt' => SkillMarkdown::installPrompt([$skill]),
                'mcp' => SkillMarkdown::mcpAvailable() ? SkillMarkdown::mcpCommand() : null,
            ],
            'guides' => $guides,
            'neighbours' => $neighbours,
            'nextStep' => $nextStep,
            // Solo en las fichas que tienen su caso en /generador-de-prompts.
            'generator' => PromptGenerator::forSkill($skill->slug),
            // Respuesta rápida, pasos y preguntas frecuentes de las fichas con
            // más tráfico (resources/data/skill-content.json).
            'extra' => $extra,
            // Resultado real del prompt (imagen, respuesta escrita o las dos)
            'example' => SkillExamples::for($skill->slug),
            // Recuadro de herramientas con enlace de afiliado: las que menciona la
            // ficha o, para las de `match` => 'title', las que encajan con su título.
            'affiliateTools' => $affiliateTools,
            'toolTip' => $toolTip,
            'affiliateDisclosure' => Affiliates::DISCLOSURE,
            'share' => $this->shareData($skill, $user?->id === $skill->user_id, $viaLink),
            // Con cuenta, sus datos para rellenar los huecos solos (App\Support\MyPromptData).
            'myData' => $user ? MyPromptData::forSkill($user, $skill) : null,
        ]);
    }

    /**
     * Pack que encaja con la ficha: el del tema si es de uno (las de fotos,
     * ThemePack) y si no, el de su profesión. A quien copia un prompt para
     * editar una foto, los prompts de Diseño no le sirven.
     *
     * Hasta el 25-12-2026 se ofrecía además tras copiar el prompt, a cambio
     * del email: un alta en 978 vistas. Sigue en las profesiones y las guías.
     */
    private function packSource(Skill $skill): ?string
    {
        if ($theme = ThemePack::forSkill($skill->slug)) {
            return ThemePack::source($theme['key']);
        }

        return $skill->profession ? ProfessionPack::source($skill->profession) : null;
    }

    /**
     * Enlace para compartir una skill privada: el autor lo ve y lo puede
     * cambiar; quien llega con él solo sabe que se la han compartido.
     *
     * @return array{viaLink: bool, url: ?string}|null
     */
    private function shareData(Skill $skill, bool $isOwner, bool $viaLink): ?array
    {
        if (! $skill->isPrivate()) {
            return null;
        }

        return [
            'viaLink' => $viaLink,
            'url' => $isOwner ? SkillMarkdown::shareUrl($skill) : null,
        ];
    }

    /**
     * Borra una skill propia mientras nadie más la ve: privada, borrador o
     * rechazada. Las publicadas no, porque tienen votos, guardados de otras
     * personas y una URL indexada. Versiones, votos, comentarios y guardados
     * se borran en cascada.
     */
    public function destroy(Request $request, Skill $skill): RedirectResponse
    {
        abort_unless(
            $request->user()->id === $skill->user_id && in_array($skill->status, Skill::OWNER_STATUSES, true),
            404,
        );

        $title = $skill->title;
        $skill->delete();

        return redirect()->route('dashboard')->with('success', "Skill «{$title}» eliminada.");
    }

    /**
     * Cambia el enlace secreto de una skill privada: el anterior (el de la
     * ficha y el del SKILL.md) deja de funcionar.
     */
    public function resetShareLink(Request $request, Skill $skill): RedirectResponse
    {
        abort_unless($skill->isPrivate() && $request->user()->id === $skill->user_id, 404);

        $skill->access_token = Str::random(40);
        $skill->save();

        return redirect()->route('skills.show', $skill)
            ->with('success', 'Enlace cambiado. El anterior ya no funciona: compártelo de nuevo con quien quieras que la vea.');
    }

    /**
     * Metadatos del listado.
     *
     * El listado es facetable (?q, ?profession, ?tool, ?difficulty, ?type, ?sort)
     * y cada combinación genera una URL distinta con contenido casi idéntico.
     * Regla aplicada: la búsqueda interna nunca se indexa, un filtro suelto por
     * profesión canonicaliza hacia su landing, y el resto de combinaciones van
     * noindex/follow para que Google siga los enlaces sin inflar el índice.
     *
     * @param  LengthAwarePaginator<Skill>  $skills
     */
    private function shareIndexSeo(Request $request, $skills): void
    {
        $filters = array_filter($request->only(['q', 'profession', 'tool', 'difficulty', 'type']));
        $sort = $request->get('sort', 'top');
        $page = (int) $request->get('page', 1);
        $count = SiteData::skillsCountLabel();

        $canonical = route('skills.index');
        $robots = null;
        $title = "Explorar prompts y skills de IA: {$count} workflows por profesión";
        $description = "Busca entre {$count} prompts y skills de IA por profesión, herramienta y dificultad, listos para copiar.";

        if (isset($filters['q'])) {
            $robots = 'noindex, follow';
            $title = "Resultados para «{$filters['q']}» en skills de IA";
            $description = "Prompts y skills de IA que coinciden con «{$filters['q']}».";
        } elseif (count($filters) === 1 && isset($filters['profession'])) {
            $profession = collect(SiteData::professions())->firstWhere('slug', $filters['profession']);

            if ($profession) {
                $canonical = route('professions.show', ['profession' => $profession['slug']]);
                $title = "Prompts y skills de IA para {$profession['name']}";
                $description = "Los mejores prompts y skills de IA para {$profession['name']}, listos para copiar.";
            }
        } elseif ($filters !== []) {
            $robots = 'noindex, follow';
        } elseif ($sort !== 'top') {
            $robots = 'noindex, follow';
        }

        if ($page > 1 && $canonical === route('skills.index')) {
            $canonical = route('skills.index', ['page' => $page]);
            $title = "Explorar prompts y skills de IA · página {$page}";
        }

        Seo::share([
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'prev' => $skills->currentPage() > 1 ? $skills->previousPageUrl() : null,
            'next' => $skills->hasMorePages() ? $skills->nextPageUrl() : null,
            'fallback' => [
                'heading' => $title,
                'paragraphs' => [$description],
                'links' => collect($skills->items())
                    ->mapWithKeys(fn (Skill $skill) => [
                        $skill->title => route('skills.show', ['skill' => $skill->slug]),
                    ])->all(),
            ],
            'schema' => [
                Seo::organization(),
                Seo::breadcrumbs([
                    'Inicio' => route('home'),
                    'Skills' => route('skills.index'),
                ]),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => $title,
                    'url' => $canonical,
                    'inLanguage' => 'es',
                    'mainEntity' => [
                        '@type' => 'ItemList',
                        'numberOfItems' => $skills->total(),
                        'itemListElement' => collect($skills->items())->values()
                            ->map(fn (Skill $skill, int $i) => [
                                '@type' => 'ListItem',
                                'position' => $skills->firstItem() + $i,
                                'name' => $skill->title,
                                'url' => route('skills.show', ['skill' => $skill->slug]),
                            ])->all(),
                    ],
                ],
            ],
        ]);
    }

    /**
     * Metadatos de la ficha.
     *
     * El JSON-LD se emite desde el servidor: es la única forma de que el prompt
     * completo y sus metadatos lleguen a un crawler que no ejecute JavaScript.
     */
    /**
     * La descripción que enseña Google bajo el título. Antes acababa en
     * «· Prompt de IA para Diseño.», que no le dice nada a quien busca cómo
     * mejorar una foto; ahora remata con lo que encuentra al entrar, si cabe en
     * los ~160 caracteres que muestra Google.
     */
    private function metaDescription(Skill $skill): string
    {
        $description = Seo::clean($skill->description);
        $description .= preg_match('/[.!?…)]$/u', $description) ? '' : '.';
        $tool = Seo::clean($skill->tool_name);
        $endings = $tool !== ''
            ? [" Prompt gratis, listo para copiar y pegar en {$tool}.", " Gratis y listo para pegar en {$tool}.", ' Gratis y listo para copiar.']
            : [' Prompt gratis, listo para copiar y pegar.', ' Gratis y listo para copiar.'];

        foreach ($endings as $ending) {
            if (mb_strlen($description.$ending) <= 160) {
                return $description.$ending;
            }
        }

        return $description;
    }

    /**
     * @param  array<int, array{title: string, url: string}>  $guides
     * @param  array<int, array{slug: string, title: string}>  $neighbours
     */
    private function shareShowSeo(Skill $skill, array $guides = [], array $neighbours = []): void
    {
        $url = route('skills.show', ['skill' => $skill->slug]);

        $howTo = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => $skill->title,
            'description' => Seo::clean($skill->description),
            'disambiguatingDescription' => $skill->use_case ? Seo::clean($skill->use_case) : null,
            'text' => $skill->prompt_content,
            'image' => array_column(SkillExamples::images($skill->slug), 'src'),
            'step' => collect(SkillContent::for($skill->slug)['steps'] ?? [])
                ->map(fn (string $step, int $i) => ['@type' => 'HowToStep', 'position' => $i + 1, 'text' => $step])->all(),
            'inLanguage' => 'es',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'tool' => $skill->tool_name ? [['@type' => 'HowToTool', 'name' => $skill->tool_name]] : null,
            'totalTime' => $skill->estimated_minutes ? "PT{$skill->estimated_minutes}M" : null,
            // La cuenta del equipo es la propia web, no una persona.
            'author' => match (true) {
                $skill->author === null => null,
                $skill->author->name === 'IA Skills Team' => ['@id' => url('/').'#organization'],
                default => ['@type' => 'Person', 'name' => $skill->author->name],
            },
            'publisher' => ['@id' => url('/').'#organization'],
            'datePublished' => $skill->created_at?->toAtomString(),
            'dateModified' => $skill->updated_at?->toAtomString(),
        ]);

        $breadcrumbs = ['Inicio' => route('home')];

        if ($skill->profession) {
            $breadcrumbs[$skill->profession->name] = route('professions.show', ['profession' => $skill->profession->slug]);
        }

        $breadcrumbs[$skill->title] = $url;

        // Lo mismo que muestra la ficha en «Respuesta rápida» y «Preguntas
        // frecuentes», para la versión sin JavaScript.
        $extra = SkillContent::for($skill->slug) ?? [];
        $extraParagraphs = array_merge(
            isset($extra['answer']) ? ['Respuesta rápida: '.$extra['answer']] : [],
            collect($extra['steps'] ?? [])->map(fn (string $step, int $i) => ($i + 1).'. '.$step)->all(),
            collect($extra['faq'] ?? [])->map(fn (array $item) => $item['q'].' '.$item['a'])->all(),
        );

        Seo::share([
            'title' => $skill->title,
            'description' => $this->metaDescription($skill),
            'canonical' => $url,
            'robots' => $skill->status === 'published' ? null : 'noindex, nofollow',
            'googlebot' => $skill->status === 'published' && $skill->google_noindex ? 'noindex, follow' : null,
            'referrer' => $skill->isPrivate() ? 'no-referrer' : null,
            'ogType' => 'article',
            'ogImage' => $skill->isPrivate() ? route('og.default') : route('og.skill', ['skill' => $skill->slug]),
            'ogImageAlt' => $skill->title,
            'fallback' => [
                'heading' => $skill->title,
                'paragraphs' => array_merge(array_filter([
                    Seo::clean($skill->description),
                    $skill->use_case ? 'Cuándo usarlo: '.Seo::clean($skill->use_case) : null,
                    $skill->tool_name ? 'Herramienta recomendada: '.$skill->tool_name : null,
                ]), $extraParagraphs),
                'images' => SkillExamples::images($skill->slug),
                'pre' => $skill->prompt_content,
                'answer' => SkillExamples::for($skill->slug)['text'] ?? null,
                'links' => collect($skill->profession ? [
                    'Más prompts de IA para '.$skill->profession->name => route('professions.show', ['profession' => $skill->profession->slug]),
                ] : [])
                    ->merge(($generator = PromptGenerator::forSkill($skill->slug)) ? [$generator['text'].' Crear mi prompt' => $generator['url']] : [])
                    ->merge(collect($neighbours)->mapWithKeys(fn (array $n) => [$n['title'] => route('skills.show', ['skill' => $n['slug']])]))
                    ->merge(collect($guides)->mapWithKeys(fn (array $g) => ['Guía: '.$g['title'] => $g['url']]))
                    ->all(),
            ],
            'schema' => array_values(array_filter([
                Seo::organization(),
                Seo::breadcrumbs($breadcrumbs),
                $howTo,
                Seo::faq(SkillContent::faqPairs($skill->slug)),
            ])),
        ]);
    }

    /**
     * Historial de versiones sin el prompt de cada una: el contenido completo
     * multiplicaría el peso del payload de la página por cada edición.
     */
    private function versionHistory(Skill $skill): Collection
    {
        return $skill->versions()
            ->select(['id', 'skill_id', 'user_id', 'version', 'changelog', 'created_at'])
            ->with('editor:id,name,username')
            ->get();
    }

    private function activeProfessions(): Collection
    {
        return Profession::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);
    }

    private function uniqueSlug(string $title): string
    {
        $slug = $original = Str::slug($title);
        $counter = 1;

        while (Skill::where('slug', $slug)->exists()) {
            $slug = $original.'-'.$counter++;
        }

        return $slug;
    }
}
