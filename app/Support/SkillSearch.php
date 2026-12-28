<?php

namespace App\Support;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Búsqueda de skills, compartida por el listado global (/skills) y por el
 * buscador dentro de cada profesión (/profesiones/{slug}).
 *
 * Vive aquí y no en el controlador porque la consulta no es trivial: se apoya
 * en la columna generada `search_vector` (tsvector con pesos por campo) y en
 * `unaccent`, ambas exclusivas de PostgreSQL. Duplicarla habría significado
 * mantener dos veces el mismo SQL, incluido el camino de respaldo para SQLite.
 */
class SkillSearch
{
    /**
     * Palabras que la gente escribe y que el catálogo dice de otra forma. El
     * índice no reduce las palabras a su raíz (configuración 'simple'), así
     * que «medicina» no encontraba nada aunque haya decenas de fichas de salud.
     * Salen de las búsquedas reales sin resultados (panel de analítica).
     * Claves y valores en minúsculas y sin tildes; una sola palabra cada uno.
     */
    private const SYNONYMS = [
        'medicina' => ['salud', 'medico', 'clinico', 'sanitario'],
        'medico' => ['salud', 'medicina', 'clinico'],
        'sanidad' => ['salud', 'sanitario'],
        'enfermeria' => ['enfermera', 'enfermero', 'salud', 'paciente'],
        // «skill para generación de vídeos»: ninguna ficha dice «generación».
        'generacion' => ['crear', 'generar', 'hacer'],
        'generar' => ['crear', 'hacer'],
        // «creación de personajes» daba 0: las fichas dicen «crear».
        'creacion' => ['crear', 'disenar', 'hacer'],
        // «lector pdf» daba 0 (16-11-2026): las fichas de PDF dicen resumir,
        // leer o hacer preguntas, nunca «lector».
        'lector' => ['leer', 'lectura', 'resumir', 'analizar', 'preguntas'],
        'vectorizar' => ['vector', 'vectorial', 'svg'],
        'vector' => ['vectorizar', 'vectorial', 'svg'],
        'foto' => ['fotografia', 'imagen'],
        'fotos' => ['foto', 'fotografia', 'imagen'],
        'imagen' => ['foto', 'fotografia'],
        'imagenes' => ['imagen', 'foto'],
        'cara' => ['rostro'],
        'rostro' => ['cara'],
        // «retocar una selfie», «modificar selfie» y «hacer clon de una selfie»
        // salieron como búsquedas sin resultados el 13-11-2026.
        'selfie' => ['selfi', 'autorretrato', 'retrato'],
        'selfi' => ['selfie', 'autorretrato', 'retrato'],
        'retocar' => ['retoque', 'retocado', 'editar', 'mejorar'],
        'modificar' => ['editar', 'cambiar', 'retocar'],
        'clon' => ['clonar', 'clones', 'duplicar'],
        'logo' => ['logotipo'],
        'logotipo' => ['logo'],
        'redaccion' => ['redactar', 'escribir', 'textos', 'copywriting'],
        'redactar' => ['redaccion', 'escribir', 'textos'],
        'qa' => ['testing', 'pruebas', 'tests'],
        'testing' => ['qa', 'pruebas', 'tests'],
        'seguridad' => ['ciberseguridad'],
        'ciberseguridad' => ['seguridad'],
        'abogado' => ['legal', 'juridico', 'derecho'],
        'legal' => ['juridico', 'abogado', 'derecho'],
        'cv' => ['curriculum'],
        'curriculum' => ['cv'],
        'ventas' => ['comercial', 'vender'],
        'profesor' => ['docente', 'educacion', 'clase'],
        'docente' => ['profesor', 'educacion'],
        // Búsquedas de fotos que Google sugiere (15-11-2026): «foto estudio
        // bebé», «poner traje a una foto», «saber si una foto está retocada».
        'bebe' => ['recien', 'nacido', 'newborn'],
        'newborn' => ['bebe', 'recien', 'nacido'],
        'traje' => ['americana', 'formal', 'corbata'],
        'retocada' => ['retoque', 'editada', 'manipulada', 'falsa'],
        'editada' => ['retocada', 'manipulada', 'falsa'],
        'falsa' => ['retocada', 'manipulada', 'montaje', 'fake'],
        'fake' => ['falsa', 'retocada', 'manipulada'],
        // Erratas reales (17-11-2026).
        'carruzel' => ['carrusel'],
        // «eccomerce» en tres intentos sin resultados (25-11-2026).
        'eccomerce' => ['ecommerce', 'tienda'],
        'ecomerce' => ['ecommerce', 'tienda'],
        'eccommerce' => ['ecommerce', 'tienda'],
        'ecommerce' => ['tienda'],
        // Búsquedas sin resultado del 22-11 al 11-12-2026. Las fichas dicen
        // la palabra de la derecha.
        'alquiler' => ['arrendamiento', 'alquilar', 'arrendar'],
        'alquilar' => ['alquiler', 'arrendamiento'],
        'arrendamiento' => ['alquiler'],
        'venta' => ['compraventa', 'vender'],
        'piso' => ['vivienda', 'casa', 'inmueble'],
        'propiedad' => ['vivienda', 'inmueble', 'piso'],
        'propiedades' => ['vivienda', 'inmueble', 'piso'],
        'inquilino' => ['arrendatario', 'alquiler'],
        'casero' => ['arrendador', 'propietario'],
        'manteniendo' => ['mantener', 'mantienen', 'perder', 'conservar'],
        'archivo' => ['documento', 'pdf', 'fichero'],
        'archivos' => ['documento', 'pdf', 'fichero'],
        'informacion' => ['datos'],
        'lapida' => ['epitafio'],
        'epitafio' => ['lapida'],
        'crochet' => ['ganchillo'],
        'ganchillo' => ['crochet'],
        'search' => ['research', 'investigacion'],
        'forecast' => ['prevision', 'forecasting'],
        'finantial' => ['financiero', 'financiera', 'finanzas'],
        'elicitacion' => ['requisitos', 'requerimientos'],
        'requerimientos' => ['requisitos'],
        'requisitos' => ['requerimientos'],
        'critico' => ['critica', 'resena'],
        'resena' => ['critica'],
        'cine' => ['pelicula'],
        'pelicula' => ['cine'],
        // Erratas reales del mismo periodo.
        'vunerabilidades' => ['vulnerabilidades'],
        'vuneravilidades' => ['vulnerabilidades'],
        'ingeneria' => ['ingenieria'],
        'optimazer' => ['optimizar', 'tokens'],
        'token' => ['tokens'],
        'promt' => ['prompt'],
        // «frontend desing», «frontend desgin» y «fronted» (13-12-2026): la
        // ficha de Frontend Design existe, pero las erratas no la encontraban.
        'fronted' => ['frontend'],
        // «front desing» no encontraba nada (24-12-2026).
        'front' => ['frontend'],
        // «class» y «teacher» no encontraban nada (25-12-2026).
        'class' => ['clase', 'aula'],
        'teacher' => ['profesor', 'docente'],
        'desing' => ['design', 'diseno'],
        'desgin' => ['design', 'diseno'],
        // «sfx» y «casación vinculante…» (14-12-2026): las fichas dicen
        // «efectos de sonido» o «jurisprudencia». «vfx» se queda fuera: con
        // «video» salían 80 fichas de vídeo cualquiera, no efectos visuales.
        'sfx' => ['sonido'],
        'casacion' => ['jurisprudencia', 'sentencia'],
        'sentencia' => ['jurisprudencia'],
        'sentencias' => ['jurisprudencia', 'sentencia'],
        'jurisprudencia' => ['sentencia', 'sentencias'],
        // «fondo difuminado» (19-12-2026): las fichas dicen «desenfocado».
        'difuminado' => ['desenfocado', 'desenfoque'],
        'difuminar' => ['desenfocar', 'desenfocado', 'desenfoque'],
        // Palabras corrientes que no daban nada (25-12-2026). «exel» es corta
        // para correct(), que con menos de seis letras se equivoca demasiado.
        'exel' => ['excel'],
        'vintage' => ['retro', 'analogica'],
        'humanizar' => ['humanizer', 'humaniza'],
        'agenda' => ['rutina', 'calendario', 'planificacion'],
        'renuncia' => ['dimision', 'baja'],
        'dimision' => ['renuncia', 'baja'],
        'estampado' => ['camiseta', 'camisetas'],
        // «tarjeta navideña de agradeciemiento para mi jefe» (28-12-2026),
        // cuatro intentos: las fichas dicen «Navidad».
        'navidad' => ['navidena', 'navideno'],
        'navidena' => ['navidad', 'navideno'],
        'navideno' => ['navidad', 'navidena'],
        'navidenas' => ['navidad'],
        'navidenos' => ['navidad'],
        'agradeciemiento' => ['agradecimiento'],
        'agradecer' => ['agradecimiento'],
        'gracias' => ['agradecimiento'],
        // «crear video misterio» (27-12-2026).
        'misterio' => ['terror', 'suspense'],
        // Las fichas dicen «CI/CD», que el índice guarda como una palabra.
        'cicd' => ['ci/cd'],
    ];

    /**
     * Expresiones de varias palabras que el catálogo dice con una sola. Se
     * sustituyen antes de partir la búsqueda en palabras: «hoja de vida»
     * (currículum en Latinoamérica) exigía «hoja» y «vida» y no daba nada.
     * Claves en minúsculas y sin tildes.
     */
    private const PHRASES = [
        'hoja de vida' => 'curriculum',
        'hojas de vida' => 'curriculum',
        'power point' => 'powerpoint',
        'ci cd' => 'ci/cd',
        'dar las gracias' => 'agradecimiento',
        'micro dramas' => 'microdramas',
        'micro drama' => 'microdrama',
        'deep search' => 'deep research',
        'deep seach' => 'deep research',
    ];

    /**
     * Palabras que no aportan: las vacías y las genéricas del catálogo
     * («skill para generación de vídeos» exigía que la ficha dijera «skill»).
     */
    private const STOPWORDS = [
        'de', 'del', 'la', 'las', 'el', 'los', 'un', 'una', 'y', 'o', 'en', 'con', 'para', 'por', 'que', 'mi', 'tu', 'al',
        'skill', 'skills', 'prompt', 'prompts', 'ia', 'ai',
        // Búsquedas escritas como una pregunta o un encargo: «cómo modernizar
        // un logotipo…», «hazme un guion…», «cómo puedo ganar dinero…».
        'como', 'puedo', 'quiero', 'necesito', 'hazme', 'hasme', 'dame', 'me', 'mis', 'sus', 'unos', 'unas',
    ];

    /**
     * Filtra $query por $term y, cuando se puede, la ordena por relevancia.
     *
     * @param  Builder|Relation  $query
     * @param  bool  $matchProfessionName  Amplía la búsqueda al nombre de la
     *                                     profesión. Solo tiene sentido en el listado global: dentro de una
     *                                     profesión la consulta ya está acotada a ella.
     * @return bool true si se aplicó ordenación por relevancia, y por tanto el
     *              llamante NO debe aplicar su propio criterio de orden. En SQLite
     *              devuelve false: el respaldo con LIKE no sabe puntuar relevancia,
     *              así que se mantiene el orden normal.
     */
    public static function apply($query, ?string $term, bool $matchProfessionName = false): bool
    {
        $term = self::replacePhrases(trim((string) $term));
        // Los guiones también separan palabras: «grill-me» se buscaba como un
        // solo término y la ficha «Grill Me» no aparecía (13-12-2026).
        $words = array_values(array_filter(preg_split('/[\s\-]+/', $term)));

        if ($words === []) {
            return false;
        }

        // Las palabras se combinan con AND, así que un «una» o un «de» obligaba
        // a que la ficha lo contuviera: «retocar una selfie» daba 0 resultados
        // aunque hubiera fichas de retocar selfies. Se descartan, salvo que la
        // búsqueda no tenga otra cosa.
        $content = array_values(array_filter(
            $words,
            fn ($w) => ! in_array(self::normalize($w), self::STOPWORDS, true),
        ));
        $words = $content !== [] ? $content : $words;

        // Sinónimos de la búsqueda entera, para el nombre de la profesión:
        // «medicina» también encuentra la profesión Salud.
        $professionTerms = [$term, ...self::synonyms($term)];

        // Los tests usan SQLite, donde no existe search_vector: se degrada a un
        // LIKE sobre título y descripción, sin ranking. Cada palabra debe
        // aparecer, ella o alguno de sus sinónimos.
        if (DB::connection()->getDriverName() !== 'pgsql') {
            foreach ($words as $word) {
                $query->where(function ($q) use ($word) {
                    foreach (self::variants($word) as $variant) {
                        $like = '%'.$variant.'%';
                        $q->orWhere('title', 'like', $like)->orWhere('description', 'like', $like);
                    }
                });
            }

            return false;
        }

        // El último término va como prefijo (`:*`) para que la búsqueda
        // responda mientras se escribe; los anteriores, como palabras completas.
        // Cada palabra se amplía con sus sinónimos (OR) y las palabras se
        // combinan entre sí con AND.
        $lastWord = array_pop($words);
        $parts = [];
        $bindings = [];

        foreach ($words as $word) {
            [$sql, $wordBindings] = self::wordQuery($word, prefix: false);
            $parts[] = $sql;
            array_push($bindings, ...$wordBindings);
        }

        [$sql, $wordBindings] = self::wordQuery($lastWord, prefix: true);
        $parts[] = $sql;
        array_push($bindings, ...$wordBindings);

        $tsQuery = implode(' && ', $parts);

        $query->where(function ($q) use ($tsQuery, $bindings, $professionTerms, $matchProfessionName) {
            $q->whereRaw("search_vector @@ ($tsQuery)", $bindings);

            if ($matchProfessionName) {
                $q->orWhereHas('profession', function ($pq) use ($professionTerms) {
                    $pq->where(function ($names) use ($professionTerms) {
                        foreach ($professionTerms as $name) {
                            $names->orWhereRaw('unaccent(name) ILIKE unaccent(?)', ['%'.$name.'%']);
                        }
                    });
                });
            }
        });

        $query->orderByRaw("ts_rank(search_vector, ($tsQuery)) DESC", $bindings)
            ->orderByDesc('skills.popularity');

        return true;
    }

    /**
     * Búsqueda amplia para cuando la normal no encuentra nada: basta con que
     * coincida una de las palabras (o un sinónimo). Sirve para sugerir algo
     * en vez de una página vacía. Devuelve false si no hay palabras útiles.
     *
     * @param  Builder|Relation  $query
     */
    public static function anyWord($query, ?string $term): bool
    {
        $words = array_values(array_filter(
            preg_split('/[\s\-]+/', self::replacePhrases(self::normalize((string) $term))),
            fn ($w) => mb_strlen($w) >= 3 && ! in_array($w, self::STOPWORDS, true),
        ));

        if ($words === []) {
            return false;
        }

        if (DB::connection()->getDriverName() !== 'pgsql') {
            $query->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    foreach (self::variants($word) as $variant) {
                        $like = '%'.$variant.'%';
                        $q->orWhere('title', 'like', $like)->orWhere('description', 'like', $like);
                    }
                }
            });

            return true;
        }

        $parts = [];
        $bindings = [];

        foreach ($words as $word) {
            [$sql, $wordBindings] = self::wordQuery($word, prefix: true);
            $parts[] = $sql;
            array_push($bindings, ...$wordBindings);
        }

        $tsQuery = implode(' || ', $parts);

        $query->whereRaw("search_vector @@ ($tsQuery)", $bindings)
            ->orderByRaw("ts_rank(search_vector, ($tsQuery)) DESC", $bindings)
            ->orderByDesc('skills.popularity');

        return true;
    }

    /**
     * La búsqueda con las erratas corregidas («curriculun» → «curriculum»), o
     * null si no hay nada que corregir. Solo para cuando no ha salido nada:
     * quien la llama enseña qué se ha cambiado, porque puede equivocarse.
     *
     * Compara cada palabra desconocida con las del propio catálogo: una letra
     * de diferencia (dos a partir de diez letras) y la misma inicial. Las de
     * menos de seis letras no se tocan: «ratón» acababa en «razón».
     */
    public static function correct(string $term): ?string
    {
        $vocabulary = null;
        $changed = false;

        $words = array_map(function (string $word) use (&$vocabulary, &$changed) {
            if (strlen($word) < 6 || ! ctype_alpha($word) || self::synonyms($word) !== [] || in_array($word, self::STOPWORDS, true)) {
                return $word;
            }

            $vocabulary ??= self::vocabulary();
            $fixed = isset($vocabulary[$word]) ? null : self::closest($word, $vocabulary);
            $changed = $changed || $fixed !== null;

            return $fixed ?? $word;
        }, preg_split('/[\s\-]+/', self::normalize($term), -1, PREG_SPLIT_NO_EMPTY));

        return $changed ? implode(' ', $words) : null;
    }

    /** @param  array<string, int>  $vocabulary */
    private static function closest(string $word, array $vocabulary): ?string
    {
        // Dos letras seguidas cambiadas de sitio: «logotpio».
        for ($i = 0; $i < strlen($word) - 1; $i++) {
            $swapped = substr($word, 0, $i).$word[$i + 1].$word[$i].substr($word, $i + 2);
            if (isset($vocabulary[$swapped])) {
                return $swapped;
            }
        }

        $limit = strlen($word) >= 10 ? 2 : 1;
        $best = null;
        $bestDistance = $limit + 1;

        // Va de más a menos frecuente: a igual distancia gana la más usada.
        foreach ($vocabulary as $candidate => $count) {
            $candidate = (string) $candidate;
            if ($candidate[0] !== $word[0] || abs(strlen($candidate) - strlen($word)) > $limit) {
                continue;
            }

            $distance = levenshtein($word, $candidate);
            if ($distance < $bestDistance) {
                $best = $candidate;
                $bestDistance = $distance;
            }
        }

        return $best;
    }

    /**
     * Palabras del catálogo (títulos y descripciones) que salen en dos fichas
     * o más, de más a menos frecuente. Solo escalares: ver CLAUDE.md.
     *
     * @return array<string, int>
     */
    private static function vocabulary(): array
    {
        return Cache::remember('skill_search.vocabulary', now()->addDay(), function () {
            $counts = [];

            foreach (Skill::published()->toBase()->select('title', 'description')->cursor() as $row) {
                $words = preg_split('/[^a-z]+/', self::normalize($row->title.' '.$row->description), -1, PREG_SPLIT_NO_EMPTY);
                foreach (array_unique($words) as $word) {
                    if (strlen($word) >= 5) {
                        $counts[$word] = ($counts[$word] ?? 0) + 1;
                    }
                }
            }

            $counts = array_filter($counts, fn (int $n) => $n >= 2);
            arsort($counts);

            // «promnt» tiene que acabar en «prompt», que luego se descarta, y
            // las palabras con sinónimos también valen como destino.
            return $counts + array_fill_keys([...self::STOPWORDS, ...array_keys(self::SYNONYMS)], 1);
        });
    }

    /**
     * Sinónimos de una palabra (o de una búsqueda entera de una palabra).
     *
     * @return list<string>
     */
    public static function synonyms(string $word): array
    {
        return self::SYNONYMS[self::normalize($word)] ?? [];
    }

    /**
     * Cambia las expresiones de PHRASES por su palabra. Si no hay ninguna,
     * devuelve el texto tal cual (con sus tildes, que el ranking agradece).
     */
    private static function replacePhrases(string $term): string
    {
        $normalized = self::normalize($term);

        foreach (self::PHRASES as $phrase => $word) {
            if (preg_match('/\b'.preg_quote($phrase, '/').'\b/', $normalized)) {
                return trim((string) preg_replace('/\b'.preg_quote($phrase, '/').'\b/', $word, $normalized));
            }
        }

        return $term;
    }

    /** Minúsculas, sin tildes y con los espacios colapsados. */
    public static function normalize(string $text): string
    {
        return trim((string) preg_replace('/\s+/', ' ', Str::lower(Str::ascii($text))));
    }

    /**
     * tsquery de una palabra con sus sinónimos: (palabra || sinónimo…).
     *
     * @return array{0: string, 1: list<string>}
     */
    private static function wordQuery(string $word, bool $prefix): array
    {
        // Con una sola letra como prefijo («c++» se queda en «c») saldría
        // medio catálogo: se busca la palabra exacta.
        $clean = $prefix ? self::tsWord($word) : '';
        // «a/b» se quedaba en «ab» y salían los abogados y los abandonos.
        $clean = mb_strlen($clean) >= ($clean === $word ? 2 : 3) ? $clean : '';
        $parts = [$clean !== ''
            ? "to_tsquery('simple', unaccent(?) || ':*')"
            : "plainto_tsquery('simple', unaccent(?))"];
        $bindings = [$clean !== '' ? $clean : $word];

        // tsWord() quita los signos, pero el índice guarda «CI/CD» y «Node.js»
        // como una sola palabra, con el signo dentro: buscar «cicd:*» no daba
        // nada (28-12-2026). Se busca también tal como se ha escrito.
        if ($clean !== '' && $clean !== $word) {
            $parts[] = "plainto_tsquery('simple', unaccent(?))";
            $bindings[] = $word;
        }

        foreach (self::synonyms($word) as $synonym) {
            $parts[] = "plainto_tsquery('simple', unaccent(?))";
            $bindings[] = $synonym;
        }

        // El índice es 'simple', sin raíces: «productos» no encontraba
        // «producto» ni «propiedades», «propiedad». El singular va como prefijo.
        if (($singular = self::singular($word)) !== null) {
            $parts[] = "to_tsquery('simple', unaccent(?) || ':*')";
            $bindings[] = $singular;
        }

        return [count($parts) === 1 ? $parts[0] : '('.implode(' || ', $parts).')', $bindings];
    }

    /**
     * La palabra, sus sinónimos y su singular, para el respaldo con LIKE.
     *
     * @return list<string>
     */
    private static function variants(string $word): array
    {
        return array_values(array_filter([$word, ...self::synonyms($word), self::singular($word)]));
    }

    /**
     * Singular aproximado de un plural español: «archivos» → «archivo»,
     * «propiedades» → «propiedad», «imágenes» → «imagen». Devuelve null si
     * la palabra no parece plural o el resultado sería tan corto (menos de
     * cuatro letras) que como prefijo traería medio catálogo.
     */
    public static function singular(string $word): ?string
    {
        $word = self::tsWord(self::normalize($word));

        if (mb_strlen($word) < 5 || ! str_ends_with($word, 's') || str_ends_with($word, 'ss')) {
            return null;
        }

        $stem = preg_match('/[^aeiou]es$/', $word) ? mb_substr($word, 0, -2) : mb_substr($word, 0, -1);

        return mb_strlen($stem) >= 4 ? $stem : null;
    }

    /**
     * to_tsquery interpreta & | ! ( ) : como operadores: una búsqueda como
     * «c++» o «a:b» rompería la consulta. Se quedan letras, números y guiones
     * interiores; si queda menos de dos letras, la palabra va sin prefijo
     * (plainto_tsquery acepta cualquier texto).
     */
    private static function tsWord(string $word): string
    {
        return trim((string) preg_replace('/[^\p{L}\p{N}\-]+/u', '', $word), '-');
    }
}
