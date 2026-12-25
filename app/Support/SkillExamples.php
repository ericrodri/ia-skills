<?php

namespace App\Support;

/**
 * Resultados reales de los prompts de imagen: se ven en la ficha, en su
 * tarjeta (miniatura) y en la portada. Los datos y las reglas están en
 * resources/data/skill-examples.php.
 */
class SkillExamples
{
    /**
     * Cuándo se añadieron los últimos: el sitemap fecha con esto sus fichas,
     * porque añadir un ejemplo no toca updated_at. Súbelo al añadir otro.
     */
    public const UPDATED = '2026-12-25T18:00:00+00:00';

    private const SIZE = [960, 720];

    /** @var array<string, array<string, mixed>>|null */
    private static ?array $data = null;

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return self::$data ??= require resource_path('data/skill-examples.php');
    }

    /**
     * Ejemplo de una ficha, listo para ResultExample.vue.
     *
     * @return array<string, mixed>|null
     */
    public static function for(string $slug): ?array
    {
        $e = self::all()[$slug] ?? null;
        if ($e === null) {
            return null;
        }

        $image = fn (string $suffix, string $alt) => ['src' => asset("ejemplos/{$e['key']}-{$suffix}.webp"), 'alt' => $alt];
        [$width, $height] = $e['size'] ?? self::SIZE;

        return [
            'kind' => $e['kind'],
            'label' => $e['label'],
            'width' => $width,
            'height' => $height,
            'before' => isset($e['before']) ? $image('antes', $e['before']) : null,
            'inputs' => collect($e['inputs'] ?? [])->map(fn (string $alt, int $i) => $image((string) ($i + 1), $alt))->all(),
            'after' => $image('despues', $e['after']),
            'note' => $e['note'],
        ];
    }

    /**
     * slug => miniatura, para las tarjetas. Se comparte con todas las páginas:
     * son pocas y así ningún listado tiene que acordarse de pedirla.
     *
     * @return array<string, string>
     */
    public static function thumbs(): array
    {
        return array_map(fn (array $e) => asset("ejemplos/{$e['key']}-mini.webp"), self::all());
    }

    /**
     * Todas las imágenes de un ejemplo, para el <noscript> y el sitemap.
     *
     * @return list<array{src: string, alt: string}>
     */
    public static function images(string $slug): array
    {
        $e = self::for($slug);

        return $e === null ? [] : array_values(array_filter([$e['before'], ...$e['inputs'], $e['after']]));
    }
}
