<?php

namespace App\Support;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

/**
 * Rankings de /ranking: tendencia de la semana, más usadas, más guardadas,
 * novedades y autores destacados. Todo sale del uso real (Popularity).
 *
 * Cinco consultas agregadas por visita serían caras, así que se cachean una
 * hora. Como siempre en este proyecto, solo arrays de escalares: los modelos
 * de Eloquent no sobreviven a la caché de base de datos sobre PostgreSQL.
 *
 * SkillObserver invalida el ranking global al guardar una skill; los filtrados
 * por profesión caducan solos con el TTL.
 */
class Rankings
{
    public const LIMIT = 10;

    private const TTL_MINUTES = 60;

    /**
     * @return array{trending: array<int, array<string, mixed>>, saved: array<int, array<string, mixed>>, top: array<int, array<string, mixed>>, newest: array<int, array<string, mixed>>, authors: array<int, array<string, mixed>>}
     */
    public static function for(?int $professionId = null): array
    {
        $key = 'rankings.data'.($professionId ? '.'.$professionId : '');

        return Cache::remember($key, now()->addMinutes(self::TTL_MINUTES), fn () => [
            'trending' => self::trending($professionId),
            'saved' => self::rows(self::base($professionId)->where('saves_count', '>', 0)->orderByDesc('saves_count')->popular()),
            'top' => self::rows(self::base($professionId)->where('popularity', '>', 0)->popular()),
            'newest' => self::rows(self::base($professionId)->orderByDesc('created_at')),
            'authors' => self::authors($professionId),
        ]);
    }

    /**
     * Las más usadas en los últimos 7 días. Sin guardados ni votos, que no
     * llevan ventana y favorecen a las antiguas.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function trending(?int $professionId): array
    {
        $weekly = Popularity::scores(now()->subDays(7), withCommunity: false);

        if ($weekly === []) {
            return [];
        }

        arsort($weekly);

        // Se filtra por profesión antes de recortar: sus fichas pueden estar
        // lejos de los primeros puestos generales.
        $ids = $professionId
            ? Skill::published()->where('profession_id', $professionId)->whereIn('id', array_keys($weekly))->pluck('id')->flip()->all()
            : $weekly;

        $top = array_slice(array_intersect_key($weekly, $ids), 0, self::LIMIT, true);

        return collect(self::rows(self::base($professionId)->whereIn('id', array_keys($top))))
            ->sortByDesc(fn (array $row) => $top[$row['id']])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{name: string, username: string, is_verified_expert: bool, skills: int}>
     */
    private static function authors(?int $professionId): array
    {
        return User::query()
            ->whereNotNull('username')
            ->join('skills', 'skills.user_id', '=', 'users.id')
            ->where('skills.status', 'published')
            ->when($professionId, fn ($q) => $q->where('skills.profession_id', $professionId))
            ->groupBy('users.id', 'users.name', 'users.username', 'users.is_verified_expert')
            ->selectRaw('users.name, users.username, users.is_verified_expert, count(skills.id) as skills, coalesce(sum(skills.popularity), 0) as uses')
            ->orderByDesc('uses')
            ->orderByDesc('skills')
            ->limit(self::LIMIT)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->name,
                'username' => $row->username,
                'is_verified_expert' => (bool) $row->is_verified_expert,
                'skills' => (int) $row->skills,
            ])
            ->all();
    }

    /**
     * @return Builder<Skill>
     */
    private static function base(?int $professionId): Builder
    {
        return Skill::published()
            ->when($professionId, fn ($q) => $q->where('profession_id', $professionId))
            ->with(['profession:id,name,slug', 'author:id,name,username,is_verified_expert']);
    }

    /**
     * Mismo formato que espera SkillCard.vue.
     *
     * @param  Builder<Skill>  $query
     * @return array<int, array<string, mixed>>
     */
    private static function rows(Builder $query, int $limit = self::LIMIT): array
    {
        return $query->limit($limit)
            ->get()
            ->map(fn (Skill $skill) => [
                'id' => $skill->id,
                'slug' => $skill->slug,
                'title' => $skill->title,
                'description' => $skill->description,
                'tool_name' => $skill->tool_name,
                'difficulty' => $skill->difficulty,
                'resource_type' => $skill->resource_type,
                'estimated_minutes' => $skill->estimated_minutes,
                'vote_score' => (int) $skill->vote_score,
                'saves_count' => (int) $skill->saves_count,
                'profession' => $skill->profession ? ['name' => $skill->profession->name, 'slug' => $skill->profession->slug] : null,
                'author' => $skill->author ? [
                    'name' => $skill->author->name,
                    'username' => $skill->author->username,
                    'is_verified_expert' => (bool) $skill->author->is_verified_expert,
                ] : null,
            ])
            ->all();
    }
}
