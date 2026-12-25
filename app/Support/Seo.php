<?php

namespace App\Support;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/**
 * SEO server-side para una aplicación Inertia sin SSR.
 *
 * El problema que resuelve: los `<Head>` de Inertia solo se aplican en el
 * cliente, así que el HTML que recibe un crawler no tiene title real,
 * description, canonical ni datos estructurados. Aquí los metadatos viajan
 * como variable compartida de la vista raíz (`app.blade.php`), no como prop
 * de Inertia, para no duplicar peso en el JSON de `data-page`.
 */
class Seo
{
    public const SITE_NAME = 'ia-skills';

    /** Perfiles oficiales: van en `sameAs` y en el pie de página. */
    public const INSTAGRAM = 'https://www.instagram.com/ia_skills/';

    public const TITLE_SUFFIX = ' | ia-skills';

    public const TITLE_MAX = 65;

    public const DESCRIPTION_MAX = 158;

    /**
     * Comparte los metadatos con la vista raíz.
     *
     * @param  array<string, mixed>  $data
     */
    public static function share(array $data): void
    {
        View::share('seo', self::normalize($data));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalize(array $data): array
    {
        $title = self::clean($data['title'] ?? config('app.name'));

        // La marca solo se añade si cabe: dos de cada tres fichas tienen títulos
        // de más de 53 caracteres y, con « | ia-skills», Google los cortaba a
        // media frase. Mejor que se lea entero lo que la gente buscó.
        if (! Str::endsWith($title, self::TITLE_SUFFIX)
            && ! Str::contains($title, self::SITE_NAME)
            && mb_strlen($title.self::TITLE_SUFFIX) <= self::TITLE_MAX) {
            $title .= self::TITLE_SUFFIX;
        }

        // `preserveWords` corta por la última palabra entera, no por el
        // carácter 158: sin él, 677 de las 1.103 fichas publicadas servían una
        // description partida a media palabra («...enfoques (emocional, urgen…»),
        // que es lo que Google enseña en el snippet.
        $description = Str::limit(self::clean($data['description'] ?? ''), self::DESCRIPTION_MAX, '…', preserveWords: true);
        $canonical = $data['canonical'] ?? url()->current();

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $data['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            // Solo para Google (Bing y los asistentes de IA no la leen). Ver
            // App\Console\Commands\SkillGoogleIndexCommand.
            'googlebot' => $data['googlebot'] ?? null,
            'ogType' => $data['ogType'] ?? 'website',
            'ogImage' => $data['ogImage'] ?? route('og.default'),
            'ogImageAlt' => self::clean($data['ogImageAlt'] ?? $title),
            'locale' => $data['locale'] ?? 'es_ES',
            // 'no-referrer' en páginas cuya URL lleva un enlace secreto (skills
            // privadas compartidas): así no viaja a las webs que se enlazan.
            'referrer' => $data['referrer'] ?? null,
            'prev' => $data['prev'] ?? null,
            'next' => $data['next'] ?? null,
            // Contenido equivalente para clientes sin JavaScript (Bingbot, GPTBot,
            // ClaudeBot...). Refleja lo que la página muestra, no contenido extra.
            'fallback' => $data['fallback'] ?? null,
            'schema' => array_values(array_filter($data['schema'] ?? [])),
        ];
    }

    /**
     * Limpia saltos de línea y espacios dobles: los metadatos vienen de
     * contenido escrito por usuarios y Markdown multilínea.
     */
    public static function clean(?string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $value));
    }

    /**
     * Migas de pan en JSON-LD. Recibe pares [nombre => url].
     *
     * @param  array<string, string>  $items
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items): array
    {
        // Ojo: aquí no vale una arrow function con un contador externo. `fn` captura
        // por valor, así que cada invocación recibiría su propia copia del contador y
        // todos los ListItem saldrían con position 1, que invalida el BreadcrumbList.
        $position = 0;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->map(function ($url, $name) use (&$position) {
                return [
                    '@type' => 'ListItem',
                    'position' => ++$position,
                    'name' => $name,
                    'item' => $url,
                ];
            })->values()->all(),
        ];
    }

    /**
     * Bloque FAQPage. Recibe pares [pregunta => respuesta].
     *
     * @param  array<string, string>  $pairs
     * @return array<string, mixed>|null
     */
    public static function faq(array $pairs): ?array
    {
        if (empty($pairs)) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($pairs)->map(fn ($answer, $question) => [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ])->values()->all(),
        ];
    }

    /**
     * Identidad del sitio: se emite en todas las páginas para consolidar
     * la entidad "ia-skills" en el Knowledge Graph.
     *
     * @return array<string, mixed>
     */
    public static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => self::SITE_NAME,
            'alternateName' => ['IA Skills', 'iaskills'],
            'url' => url('/'),
            'publishingPrinciples' => route('about'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => url('/favicon.svg'),
            ],
            'description' => 'Biblioteca colaborativa de prompts y skills de IA organizados por profesión.',
            'inLanguage' => 'es',
            'sameAs' => [self::INSTAGRAM],
        ];
    }
}
