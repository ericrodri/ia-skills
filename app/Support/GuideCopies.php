<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Botón «Copiar» de los prompts de las guías, en un contador diario por guía:
 * dice qué guías se usan y cuáles solo se leen. Llega a /hola/accion con `u`.
 * No guarda qué prompt es ni quién lo copia.
 */
class GuideCopies
{
    /** Cada bloque de la guía con su botón. El HTML de las guías es nuestro. */
    public static function withButtons(string $body): string
    {
        return str_replace(
            ['<pre>', '</pre>'],
            ['<div class="guide-copy"><pre>', '</pre><button type="button" class="btn-secondary" data-copy>Copiar</button></div>'],
            $body,
        );
    }

    public static function record(Request $request): bool
    {
        $slug = (string) $request->input('u', '');

        if (Guides::find($slug) === null || Analytics::isBot((string) $request->userAgent()) || $request->user()?->is_admin) {
            return false;
        }

        DB::table('guide_copies')->upsert(
            [['day' => now()->toDateString(), 'guide' => $slug, 'hits' => 1]],
            ['day', 'guide'],
            ['hits' => DB::raw('guide_copies.hits + 1')],
        );

        return true;
    }

    /**
     * Resumen para /admin/analitica. Solo escalares.
     *
     * @return array{total: int, guides: list<array{label: string, hits: int}>}
     */
    public static function report(string $from, string $to): array
    {
        $rows = DB::table('guide_copies')->whereBetween('day', [$from, $to])
            ->selectRaw('guide, sum(hits) as hits')->groupBy('guide')->orderByDesc('hits')->get();

        return [
            'total' => (int) $rows->sum('hits'),
            'guides' => $rows->take(15)->map(fn ($r) => ['label' => Guides::find($r->guide)['title'] ?? $r->guide, 'hits' => (int) $r->hits])->values()->all(),
        ];
    }
}
