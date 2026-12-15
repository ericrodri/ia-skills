<?php

namespace App\Support;

use App\Models\Profession;
use App\Models\Skill;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Pack descargable «Las 20 mejores skills de {profesión}», el regalo del
 * formulario de las páginas de profesión.
 *
 * Quien lo pide se apunta al resumen semanal con `source` = "pack:{slug}".
 * El enlace al pack es una URL firmada que solo se entrega después de
 * confirmar el email (o directamente por email si ya estaba suscrito), y la
 * página es imprimible: el navegador la guarda como PDF.
 */
class ProfessionPack
{
    public const SIZE = 20;

    public const SOURCE_PREFIX = 'pack:';

    /** Días que vale el enlace de descarga. */
    public const LINK_DAYS = 30;

    /**
     * Dónde se pidió el pack, además de la página de la profesión, para
     * comparar qué formulario trae más altas: "pack:{slug}:{origen}".
     */
    public const ORIGINS = ['ficha', 'guia'];

    public static function source(Profession $profession, ?string $origin = null): string
    {
        $source = self::SOURCE_PREFIX.$profession->slug;

        return in_array($origin, self::ORIGINS, true) ? "{$source}:{$origin}" : $source;
    }

    /**
     * Profesión del pack pedido, a partir del `source` del suscriptor.
     */
    public static function professionFromSource(?string $source): ?Profession
    {
        if ($source === null || ! Str::startsWith($source, self::SOURCE_PREFIX)) {
            return null;
        }

        return Profession::where('is_active', true)
            ->where('slug', Str::before(Str::after($source, self::SOURCE_PREFIX), ':'))
            ->first();
    }

    /**
     * Origen del pack ("ficha" o "guia"), o null si se pidió desde la página de la profesión.
     */
    public static function originFromSource(?string $source): ?string
    {
        if ($source === null || ! Str::startsWith($source, self::SOURCE_PREFIX)) {
            return null;
        }

        $rest = Str::after($source, self::SOURCE_PREFIX);
        $origin = Str::contains($rest, ':') ? Str::after($rest, ':') : null;

        return in_array($origin, self::ORIGINS, true) ? $origin : null;
    }

    /**
     * Pack que se ofrece al final de una guía: el de su profesión principal
     * (RelatedContent::GUIDES). Antes las guías solo ofrecían «Suscribirme» y
     * en un mes trajeron 2 altas, frente a las decenas de los packs (15-12-2026).
     *
     * @return array{source: string, packTitle: string}|null
     */
    public static function forGuide(string $slug): ?array
    {
        $professionSlug = RelatedContent::professionForGuide($slug);

        $profession = $professionSlug
            ? Profession::where('is_active', true)->where('slug', $professionSlug)->first()
            : null;

        return $profession ? [
            'source' => self::source($profession, 'guia'),
            'packTitle' => 'los '.self::SIZE." mejores prompts de {$profession->name}",
        ] : null;
    }

    public static function url(Profession $profession): string
    {
        return URL::temporarySignedRoute(
            'professions.pack',
            now()->addDays(self::LINK_DAYS),
            ['profession' => $profession->slug],
        );
    }

    /**
     * Las skills más votadas de la profesión, con el prompt completo.
     *
     * @return Collection<int, Skill>
     */
    public static function skills(Profession $profession): Collection
    {
        return Skill::published()
            ->where('profession_id', $profession->id)
            ->orderByDesc('vote_score')
            ->orderByDesc('views_count')
            ->limit(self::SIZE)
            ->get(['id', 'slug', 'title', 'description', 'use_case', 'prompt_content', 'tool_name', 'resource_type']);
    }
}
