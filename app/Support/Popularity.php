<?php

namespace App\Support;

use App\Console\Commands\SkillGoogleIndexCommand;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Uso real de cada ficha: decide el orden del catálogo (Skill::popular()).
 *
 * Hasta el 24-12-2026 todo se ordenaba por `vote_score`, que venía sembrado:
 * la web mostraba 317.725 votos y solo uno era de una persona. Además de
 * engañar a quien entraba, portada, profesiones y guías enlazaban a fichas
 * que nadie usaba en lugar de a las que sí funcionan.
 *
 * Puntos: 1 por visitante distinto, 3 por cada uso (copiar, abrir en una IA,
 * instalar…) y 10 por cada guardado o voto. Las visitas y los usos cuentan
 * los últimos 90 días, para que lo de temporada baje solo.
 */
class Popularity
{
    public const WINDOW_DAYS = 90;

    private const POINTS_PER_USE = 3;

    private const POINTS_PER_SAVE = 10;

    private const POINTS_PER_VOTE = 10;

    /**
     * Puntos por id de ficha publicada; las que no tienen ninguno no salen.
     *
     * @return array<int, int>
     */
    public static function scores(?Carbon $since = null, bool $withCommunity = true): array
    {
        $day = ($since ?? now()->subDays(self::WINDOW_DAYS))->toDateString();
        $ids = DB::table('skills')->where('status', 'published')->pluck('id', 'slug');
        $published = $ids->flip();
        $scores = [];

        $add = function (int $id, int $points) use (&$scores, $published) {
            if ($published->has($id)) {
                $scores[$id] = ($scores[$id] ?? 0) + $points;
            }
        };

        DB::table('page_views')
            ->where('day', '>=', $day)
            ->where('path', 'like', '/skills/%')
            ->groupBy('path')
            ->select('path')
            ->selectRaw('count(distinct visitor) as visitors')
            ->get()
            ->each(function ($row) use ($ids, $add) {
                $id = $ids->get(substr($row->path, strlen('/skills/')));
                if ($id !== null) {
                    $add((int) $id, (int) $row->visitors);
                }
            });

        DB::table('skill_actions')
            ->where('day', '>=', $day)
            ->whereIn('action', SkillGoogleIndexCommand::USE_ACTIONS)
            ->groupBy('skill_id')
            ->select('skill_id')
            ->selectRaw('sum(hits) as uses')
            ->get()
            ->each(fn ($row) => $add((int) $row->skill_id, (int) $row->uses * self::POINTS_PER_USE));

        if ($withCommunity) {
            DB::table('saved_skills')->groupBy('skill_id')->select('skill_id')->selectRaw('count(*) as n')->get()
                ->each(fn ($row) => $add((int) $row->skill_id, (int) $row->n * self::POINTS_PER_SAVE));

            DB::table('votes')->groupBy('skill_id')->select('skill_id')->selectRaw('sum(value) as n')->get()
                ->each(fn ($row) => $add((int) $row->skill_id, (int) $row->n * self::POINTS_PER_VOTE));
        }

        return array_filter($scores, fn (int $points) => $points > 0);
    }

    /**
     * Guarda la puntuación en skills.popularity y devuelve cuántas cambian.
     * Sin tocar updated_at: no es un cambio de contenido y esa fecha sale en
     * la ficha y en el sitemap.
     */
    public static function refresh(): int
    {
        $scores = self::scores();
        $current = DB::table('skills')->where('popularity', '>', 0)->pluck('popularity', 'id');
        $changes = [];

        foreach ($scores as $id => $points) {
            if ((int) ($current[$id] ?? 0) !== $points) {
                $changes[$points][] = $id;
            }
        }

        foreach ($current->keys() as $id) {
            if (! isset($scores[$id])) {
                $changes[0][] = $id;
            }
        }

        foreach ($changes as $points => $ids) {
            foreach (array_chunk($ids, 500) as $chunk) {
                DB::table('skills')->whereIn('id', $chunk)->update(['popularity' => $points]);
            }
        }

        return array_sum(array_map('count', $changes));
    }
}
