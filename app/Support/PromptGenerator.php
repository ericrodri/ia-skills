<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Generador de prompts (/generador-de-prompts y páginas por tema): se elige qué se quiere hacer,
 * se marcan unas opciones y sale el prompt escrito. No usa ninguna IA ni manda
 * nada al servidor: junta frases de resources/data/prompt-generator.json.
 *
 * El montaje está escrito dos veces a propósito: aquí, para que el HTML del
 * servidor lleve ejemplos y un primer prompt ya hecho, y en
 * resources/js/utils/promptGenerator.js para el navegador. Si cambias la
 * sintaxis, cambia las dos; PromptGeneratorTest compara los resultados.
 *
 * Sintaxis de las plantillas. Cada elemento de `template` es un párrafo; si es
 * una lista, son líneas seguidas:
 *   {clave}         el dato. Si falta y tiene `hole`, sale «[hole]»; si no,
 *                   se quita la línea entera.
 *   {clave:: %}     el dato con ese formato (% es el dato), o nada si falta.
 *   {!clave}        la línea solo sale si ese dato falta.
 *   {*clave}        una línea «- …» por cada opción marcada o cada regla de la
 *                   opción elegida.
 * Un párrafo que se queda solo con su encabezado (acaba en «:») no sale.
 */
class PromptGenerator
{
    /** Acción => nombre en el panel. */
    public const ACTIONS = [
        'copiar' => 'Copiar',
        'copiar_mano' => 'Copiar a mano',
        'abrir_chatgpt' => 'Abrir en ChatGPT',
        'abrir_claude' => 'Abrir en Claude',
        'abrir_gemini' => 'Abrir en Gemini',
        'abrir_copilot' => 'Abrir en Copilot',
    ];

    /** @var array{groups: list<array<string, string>>, cases: list<array<string, mixed>>}|null */
    private static ?array $data = null;

    /** @var array<string, array<string, mixed>>|null */
    private static ?array $pages = null;

    /**
     * Página general y páginas por tema (resources/data/prompt-generator-pages.php).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function pages(): array
    {
        return self::$pages ??= require resource_path('data/prompt-generator-pages.php');
    }

    /**
     * Casos que enseña una página, en su orden.
     *
     * @return list<array<string, mixed>>
     */
    public static function casesFor(string $page): array
    {
        $slugs = self::pages()[$page]['cases'];

        return $slugs === null ? self::cases() : array_map(fn (string $slug) => self::find($slug), $slugs);
    }

    /**
     * Dirección de un caso: su página por tema si la tiene (la primera en la
     * que sale) o la general.
     */
    public static function url(string $caseSlug): string
    {
        $page = collect(self::pages())->first(fn (array $p) => in_array($caseSlug, $p['cases'] ?? [], true))
            ?? self::pages()['generador'];

        return route($page['route']).'#'.$caseSlug;
    }

    /**
     * @return list<array{slug: string, name: string}>
     */
    public static function groups(): array
    {
        return self::load()['groups'];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function cases(): array
    {
        return self::load()['cases'];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return collect(self::cases())->firstWhere('slug', $slug);
    }

    /**
     * Enlace desde una ficha al caso del generador que hace lo mismo.
     *
     * @return array{url: string, text: string}|null
     */
    public static function forSkill(string $skillSlug): ?array
    {
        $case = collect(self::cases())->first(fn (array $c) => ($c['skill'] ?? null) === $skillSlug);

        return $case === null ? null : [
            'url' => self::url($case['slug']),
            'text' => $case['cta'] ?? $case['blurb'],
        ];
    }

    /**
     * Lo mismo desde una guía (`guides` de cada caso).
     *
     * @return array{url: string, name: string, blurb: string}|null
     */
    public static function forGuide(string $guideSlug): ?array
    {
        $case = collect(self::cases())->first(fn (array $c) => in_array($guideSlug, $c['guides'], true));

        return $case === null ? null : [
            'url' => self::url($case['slug']),
            'name' => $case['name'],
            'blurb' => $case['blurb'],
        ];
    }

    /**
     * Monta el prompt. `$values` admite índices para las opciones (choice) y
     * listas de índices para las casillas (checks); lo que falte usa el valor
     * inicial del formulario.
     *
     * @param  array<string, mixed>  $case
     * @param  array<string, mixed>  $values
     */
    public static function build(array $case, array $values = []): string
    {
        $data = [];

        foreach ($case['fields'] as $field) {
            $value = $values[$field['key']] ?? null;

            $data[$field['key']] = match ($field['type']) {
                'choice' => self::choice($field, $value),
                'checks' => ['text' => '', 'bullets' => self::checks($field, $value)],
                default => [
                    'text' => trim((string) $value) !== '' ? trim((string) $value) : (isset($field['hole']) ? '['.$field['hole'].']' : ''),
                    'bullets' => [],
                ],
            };
        }

        $blocks = [];

        foreach ($case['template'] as $block) {
            $lines = [];
            foreach ((array) $block as $line) {
                array_push($lines, ...self::line($line, $data));
            }
            if (is_array($block) && count($lines) === 1 && str_ends_with($lines[0], ':')) {
                continue;
            }
            if ($lines !== []) {
                $blocks[] = implode("\n", $lines);
            }
        }

        return implode("\n\n", $blocks);
    }

    /**
     * Cuenta un botón pulsado en el generador (llega a /hola/accion con `g`).
     * Solo contadores por día y caso: ni el texto ni quién lo pulsa.
     */
    public static function record(Request $request): bool
    {
        $slug = (string) $request->input('g', '');
        $action = (string) $request->input('a', '');

        if (! array_key_exists($action, self::ACTIONS) || self::find($slug) === null) {
            return false;
        }

        if (Analytics::isBot((string) $request->userAgent()) || $request->user()?->is_admin) {
            return false;
        }

        DB::table('prompt_generator_uses')->upsert(
            [['day' => now()->toDateString(), 'task' => $slug, 'action' => $action, 'hits' => 1]],
            ['day', 'task', 'action'],
            ['hits' => DB::raw('prompt_generator_uses.hits + 1')],
        );

        return true;
    }

    /**
     * Resumen para /admin/analitica. Solo escalares.
     *
     * @return array{total: int, tasks: list<array{label: string, hits: int}>, actions: list<array{label: string, hits: int}>}
     */
    public static function report(string $from, string $to): array
    {
        $rows = fn (string $column) => DB::table('prompt_generator_uses')->whereBetween('day', [$from, $to])
            ->selectRaw("{$column} as name, sum(hits) as hits")->groupBy($column)->orderByDesc('hits')->get();

        return [
            'total' => (int) DB::table('prompt_generator_uses')->whereBetween('day', [$from, $to])->sum('hits'),
            'tasks' => $rows('task')->map(fn ($r) => ['label' => self::find($r->name)['name'] ?? $r->name, 'hits' => (int) $r->hits])->all(),
            'actions' => $rows('action')->map(fn ($r) => ['label' => self::ACTIONS[$r->name] ?? $r->name, 'hits' => (int) $r->hits])->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array{text: string, bullets: list<string>}
     */
    private static function choice(array $field, mixed $value): array
    {
        $option = $field['options'][$value ?? $field['default']] ?? $field['options'][$field['default']];

        return ['text' => $option['value'], 'bullets' => $option['rules'] ?? []];
    }

    /**
     * @param  array<string, mixed>  $field
     * @return list<string>
     */
    private static function checks(array $field, mixed $value): array
    {
        return collect($field['options'])
            ->filter(fn (array $o, int $i) => is_array($value) ? in_array($i, $value, true) : $o['on'])
            ->pluck('value')->values()->all();
    }

    /**
     * @param  array<string, array{text: string, bullets: list<string>}>  $data
     * @return list<string>
     */
    private static function line(string $line, array $data): array
    {
        if (preg_match('/^\{\*(\w+)\}$/', $line, $m)) {
            return array_map(fn (string $b) => '- '.$b, $data[$m[1]]['bullets']);
        }

        $drop = false;
        $text = preg_replace_callback('/\{(!?)(\w+)(?::([^}]*))?\}/', function (array $m) use ($data, &$drop) {
            $value = $data[$m[2]]['text'];

            if ($m[1] === '!') {
                $drop = $drop || $value !== '';

                return '';
            }
            if (isset($m[3])) {
                return $value === '' ? '' : str_replace('%', $value, $m[3]);
            }
            $drop = $drop || $value === '';

            return $value;
        }, $line);

        return $drop ? [] : [trim($text)];
    }

    /**
     * @return array{groups: list<array<string, string>>, cases: list<array<string, mixed>>}
     */
    private static function load(): array
    {
        return self::$data ??= json_decode(
            (string) file_get_contents(resource_path('data/prompt-generator.json')), true, 512, JSON_THROW_ON_ERROR);
    }
}
