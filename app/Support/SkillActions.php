<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Qué hace la gente en una ficha. La mayoría entra desde Google, usa el
 * prompt y se va: sin esto, esa visita es indistinguible de alguien que se
 * va sin encontrar nada. El navegador avisa con sendBeacon a /hola/accion al
 * pulsar un botón (Skills/Show.vue).
 *
 * Mismo criterio que las visitas (Analytics): fuera bots y admins. Solo
 * contadores diarios por ficha y acción, sin IP ni datos de nadie.
 */
class SkillActions
{
    /** Acción => nombre en el panel. */
    public const ACTIONS = [
        'copiar' => 'Copiar el prompt',
        'copiar_mano' => 'Copiar el prompt a mano (seleccionar y Ctrl+C)',
        // Desde el 2026-11-17 «Copiar» manda solo el prompt (utils/promptParts.js);
        // estos dos copian lo demás.
        'copiar_en' => 'Copiar la versión en inglés',
        'copiar_todo' => 'Copiar todo el texto (con notas y consejos)',
        // Qué se copia a mano (Skills/Show.vue, manualCopyPart). Para saber si
        // la gente copia a mano porque solo quiere un bloque del prompt.
        'mano_todo' => 'Copia a mano: el prompt entero',
        'mano_es' => 'Copia a mano: solo las instrucciones en español',
        'mano_en' => 'Copia a mano: solo la versión en inglés',
        'mano_variante' => 'Copia a mano: una variante o un arreglo de «Si no sale bien»',
        'mano_trozo' => 'Copia a mano: otro trozo',
        'abrir_claude' => 'Abrir en Claude',
        'abrir_chatgpt' => 'Abrir en ChatGPT',
        'abrir_gemini' => 'Abrir en Gemini',
        'abrir_copilot' => 'Abrir en Copilot',
        'abrir_perplexity' => 'Abrir en Perplexity',
        'abrir_opencode' => 'Abrir en OpenCode',
        'adaptar' => 'Abrir «Rellenar aquí»',
        'rellenar' => 'Rellenar algún dato del prompt',
        'claude_code' => 'Pedírselo a Claude Code',
        'skill_md' => 'Descargar SKILL.md',
        'mcp' => 'Copiar el comando MCP',
        'terminal' => 'Copiar el comando de terminal',
        // Botón «Copiar» de cada bloque en las fichas de skills y plugins (28-12-2026).
        'comando' => 'Copiar un comando de instalación',
        // Enlaces del bloque «Siguiente paso» bajo el prompt: si sirve para
        // que quien llega desde Google vea una segunda ficha.
        'siguiente' => 'Ir a una ficha o guía de «Siguiente paso»',
        'generador' => 'Ir al generador de prompts desde la ficha',
        'ejemplo' => 'Desplegar el ejemplo de respuesta',
        // «Sigue con» al volver a la pestaña tras usar el prompt (2026-11-29).
        // Desde el 2026-12-25 es una línea con un solo enlace.
        'vuelta_visto' => 'Ver «Sigue con» al volver de la IA',
        'vuelta_clic' => 'Ir a una ficha o guía desde «Sigue con»',
        'vuelta_cerrar' => 'Cerrar «Sigue con»',
        // Fase 2 de las cuentas (13-12-2026, App\Support\MyPromptData).
        'autorrelleno' => 'Ficha rellenada sola con datos de otra visita',
        'autorrelleno_quitar' => 'Quitar los datos rellenados solos',
        'reciente' => 'Abrir un prompt de «Tus últimos prompts»',
        // Embudo de «Guardar» sin cuenta (App\Support\PendingSave), desde el
        // 2026-11-26. Los tres últimos los apunta el servidor, no el navegador.
        'guardar_sin_cuenta' => 'Pulsar «Guardar» sin cuenta',
        'registro_guardar' => 'Crear cuenta para guardar la ficha',
        'entrar_guardar' => 'Entrar con su cuenta para guardar la ficha',
        'google_guardar' => 'Entrar con Google para guardar la ficha',
    ];

    /**
     * Botones que ya no existen (retirados el 2026-12-25): solo dan nombre en
     * el panel a lo que se contó mientras estaban.
     */
    private const RETIRED = [
        'pack_visto' => 'Ver la oferta del pack tras copiar (retirada)',
        'pack_cerrar' => 'Cerrar la oferta del pack (retirada)',
        'vuelta_arreglo' => 'Copiar una corrección al volver de la IA (retirada)',
    ];

    /** Las que solo apunta el servidor: el navegador no puede inventarlas. */
    private const SERVER_ONLY = ['registro_guardar', 'entrar_guardar', 'google_guardar'];

    public static function record(Request $request): bool
    {
        $action = (string) $request->input('a', '');
        $slug = (string) $request->input('s', '');

        if (! array_key_exists($action, self::ACTIONS) || in_array($action, self::SERVER_ONLY, true) || $slug === '' || strlen($slug) > 255) {
            return false;
        }

        if (Analytics::isBot((string) $request->userAgent())) {
            return false;
        }

        $skillId = DB::table('skills')->where('slug', $slug)->where('status', 'published')->value('id');

        if ($skillId === null) {
            return false;
        }

        // Con cuenta, el prompt usado entra en su historial (/guardadas),
        // también el de los admins: es su historial, no una estadística.
        $user = $request->user();
        if ($user && in_array($action, MyPromptData::USE_ACTIONS, true)) {
            MyPromptData::recordUse($user, $skillId);
        }

        if ($user?->is_admin) {
            return false;
        }

        self::count($skillId, $action);

        return true;
    }

    /** Suma una acción a la ficha (también desde el servidor). Los admins no cuentan. */
    public static function count(int $skillId, string $action, ?User $user = null): void
    {
        if ($user?->is_admin) {
            return;
        }

        DB::table('skill_actions')->upsert(
            [['day' => now()->toDateString(), 'skill_id' => $skillId, 'action' => $action, 'hits' => 1]],
            ['day', 'skill_id', 'action'],
            ['hits' => DB::raw('skill_actions.hits + 1')],
        );
    }

    /**
     * Resumen para el panel: acciones por tipo, y por ficha frente a sus
     * visitas. Solo escalares.
     *
     * @return array<string, mixed>
     */
    public static function report(string $from, string $to): array
    {
        $range = fn () => DB::table('skill_actions')->whereBetween('skill_actions.day', [$from, $to]);

        $byAction = $range()->selectRaw('action, sum(hits) as hits')->groupBy('action')->orderByDesc('hits')->get()
            ->map(fn ($r) => ['label' => self::ACTIONS[$r->action] ?? self::RETIRED[$r->action] ?? $r->action, 'hits' => (int) $r->hits])->all();

        // Visitantes de cada ficha en el periodo, para ver qué parte la usa.
        $visitors = DB::table('page_views')
            ->whereBetween('day', [$from, $to])
            ->where('path', 'like', '/skills/%')
            ->selectRaw('path, count(distinct day || visitor) as visitors')
            ->groupBy('path');

        $skills = $range()
            ->join('skills', 'skills.id', '=', 'skill_actions.skill_id')
            ->leftJoinSub($visitors, 'v', 'v.path', '=', DB::raw("'/skills/' || skills.slug"))
            ->selectRaw('skills.slug, skills.title, sum(skill_actions.hits) as hits, max(v.visitors) as visitors')
            ->groupBy('skills.slug', 'skills.title')
            ->orderByDesc('hits')
            ->limit(15)
            ->get()
            ->map(fn ($r) => [
                'slug' => $r->slug,
                'label' => $r->title,
                'hits' => (int) $r->hits,
                'visitors' => (int) $r->visitors,
            ])->all();

        $skillVisitors = (int) DB::query()->fromSub($visitors, 'v')->sum('visitors');

        return [
            'total' => (int) $range()->sum('hits'),
            'skillVisitors' => $skillVisitors,
            'actions' => $byAction,
            'skills' => $skills,
        ];
    }
}
