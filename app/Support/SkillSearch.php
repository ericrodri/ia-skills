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
        // «foto embarazada» no encontraba la ficha: dice «embarazo» y «premamá».
        'embarazada' => ['embarazo', 'premama'],
        'embarazadas' => ['embarazo', 'premama'],
        'premama' => ['embarazo'],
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
        // «hola. mañana es el cumple de mi niño…» y «aprender a invertir»
        // (30-12-2026): las fichas dicen «cumpleaños», «infantil» o «aprende».
        'cumple' => ['cumpleanos'],
        'nino' => ['infantil'],
        'nina' => ['infantil'],
        'ninos' => ['infantil'],
        'ninas' => ['infantil'],
        'hijo' => ['nino', 'infantil'],
        'hija' => ['nina', 'infantil'],
        'hijos' => ['ninos', 'infantil'],
        'infantil' => ['ninos'],
        // «inversión» no es sinónimo de «invertir»: aquí es la de las startups.
        'inverto' => ['invertir'],
        'aprender' => ['aprende', 'aprendizaje'],
        'playera' => ['camiseta', 'camisetas'],
        'playeras' => ['camiseta', 'camisetas'],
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
        // «Cumple» a secas suele ser el verbo: «cumple con el RGPD».
        'el cumple' => 'cumpleanos',
        'cumple de' => 'cumpleanos',
        'deep search' => 'deep research',
        'deep seach' => 'deep research',
    ];

    /**
     * Palabras distintas que se tienen en cuenta. Sin tope, una búsqueda de
     * cien palabras tenía a la base de datos diez segundos trabajando.
     */
    private const MAX_WORDS = 12;

    /** Signos que se quedan pegados a una palabra: «hola.», «¿cómo», «(gratis)». */
    private const PUNCTUATION = " .,;:!?¿¡\"'()[]{}<>«»/";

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
        // Frases enteras, como se le hablaría a ChatGPT: «hola. mañana es el
        // cumple de mi niño…», «aprender a invertir» (30-12-2026).
        'a', 'e', 'hola', 'buenas', 'es', 'son', 'hay', 'se', 'su', 'lo', 'le', 'te', 'este', 'esta', 'favor', 'ayuda', 'ayudame',
    ];

    /**
     * Palabras que en una frase larga son relleno, pero que solas o en una
     * búsqueda corta sí dicen algo («rutina de mañana»): solo se descartan al
     * buscar lo más parecido (anyWord).
     */
    private const FILLER = [
        'manana', 'hoy', 'dia', 'dias', 'ano', 'anos', 'dice', 'dicen', 'sea', 'ser', 'hacer', 'crear', 'tener', 'tengo',
        'tipo', 'alguna', 'alguno', 'algun', 'algo', 'mucho', 'mucha', 'muy', 'mas', 'sin', 'sobre', 'desde', 'hasta', 'entre',
        'cuando', 'donde', 'cual', 'quien', 'porque', 'pero', 'solo', 'todo', 'todos', 'toda', 'todas', 'primera', 'primero',
        'usar', 'utilizando', 'usando',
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
            fn ($w) => ! in_array(trim(self::normalize($w), self::PUNCTUATION), self::STOPWORDS, true),
        ));
        $words = array_slice(array_values(array_unique($content !== [] ? $content : $words)), 0, self::MAX_WORDS);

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
     * Lo más parecido, para cuando la búsqueda normal no encuentra nada: basta
     * con que coincida una de las palabras (o un sinónimo). Devuelve false si
     * no hay ninguna que sirva.
     *
     * Cada palabra pesa según lo rara que es en el catálogo: en «mensaje para
     * la lápida de mi tío» manda «lápida», no «mensaje». Hasta el 31-12-2026
     * se ordenaba solo con ts_rank, que premia las palabras repetidas, y a
     * quien preguntaba por el cumple de su niño le salía una ficha de UX. En
     * el título, la palabra vale el doble. Se quedan fuera las fichas que no
     * llegan a la mitad del peso de la mejor.
     *
     * @param  Builder  $query
     */
    public static function anyWord($query, ?string $term): bool
    {
        $term = self::replacePhrases(self::normalize((string) $term));
        $words = array_values(array_unique(array_filter(
            array_map(fn ($w) => trim($w, self::PUNCTUATION), preg_split('/[\s\-]+/', $term)),
            fn ($w) => mb_strlen($w) >= 3 && ! in_array($w, self::STOPWORDS, true),
        )));
        $words = array_slice(array_values(array_diff($words, self::FILLER)) ?: $words, 0, self::MAX_WORDS);

        [$matches, $bindings, $weights] = self::weigh($words);

        if ($matches === []) {
            return false;
        }

        $score = implode(' + ', array_map(
            fn (string $match, float $weight) => sprintf('(case when %s then %.4F else 0 end)', $match, $weight),
            $matches,
            $weights,
        ));

        // Primero las que tienen alguna de las palabras, que salen del índice.
        $query->whereRaw('('.implode(' or ', $matches).')', $bindings);

        $best = (float) $query->toBase()
            ->cloneWithout(['columns', 'orders'])
            ->cloneWithoutBindings(['select', 'order'])
            ->selectRaw("max($score) as best", $bindings)
            ->value('best');

        // El umbral va escrito en la consulta: como parámetro, SQLite lo
        // compara como si fuera texto.
        $query->whereRaw(sprintf('(%s) >= %.4F', $score, $best / 2), $bindings)
            ->orderByRaw("($score) DESC", $bindings);

        if (DB::connection()->getDriverName() === 'pgsql') {
            $query->orderByRaw(
                'ts_rank(search_vector, ('.implode(' || ', array_map(fn ($m) => substr($m, strpos($m, '@@') + 2), $matches)).')) DESC',
                $bindings,
            );
        }

        $query->orderByDesc('skills.popularity');

        return true;
    }

    /**
     * La condición de cada palabra que está en el catálogo y su peso: el
     * logaritmo de cuántas veces más fichas hay que fichas con esa palabra.
     * Las que no están se prueban como principio de otra («tik» → «tiktok»),
     * con su raíz («elicitar» → «elicitación») y corregidas («prpiedades»); si
     * tampoco, se descartan. Solo las que no están: «spring» no es «sprint».
     *
     * @param  list<string>  $words
     * @return array{0: list<string>, 1: list<string>, 2: list<float>}
     */
    private static function weigh(array $words): array
    {
        $last = count($words) - 1;
        $exact = array_map(fn ($word, $i) => self::condition($word, prefix: $i === $last), $words, array_keys($words));
        [$total, $counts] = self::countMatches($exact);

        $guesses = [];
        foreach (array_keys($counts, 0, true) as $i) {
            $fixed = self::correct($words[$i]);
            $guesses["$i.0"] = self::condition($words[$i], prefix: true);
            $guesses["$i.1"] = self::stemCondition($words[$i]);
            $guesses["$i.2"] = $fixed !== null ? self::condition($fixed, prefix: false) : null;
        }
        $guesses = array_filter($guesses);
        [, $guessCounts] = self::countMatches($guesses);

        $matches = $bindings = $weights = [];

        foreach ($exact as $i => $condition) {
            $count = $counts[$i];
            $sure = 1;

            foreach (["$i.0", "$i.1", "$i.2"] as $key) {
                if ($count === 0 && ($guessCounts[$key] ?? 0) > 0) {
                    [$condition, $count, $sure] = [$guesses[$key], $guessCounts[$key], 0.5];
                }
            }

            if ($count === 0) {
                continue;
            }

            foreach ([$condition[0], self::inTitle($condition[0])] as $match) {
                $matches[] = $match;
                // El 1 evita un peso cero si la palabra está en todas. Lo que
                // no es la palabra tal cual vale la mitad.
                $weights[] = log(1 + $total / $count) * $sure;
                array_push($bindings, ...$condition[1]);
            }
        }

        return [$matches, $bindings, $weights];
    }

    /**
     * Cuántas fichas publicadas hay y cuántas cumplen cada condición.
     *
     * @param  array<array-key, array{0: string, 1: list<string>}>  $conditions
     * @return array{0: int, 1: array<array-key, int>}
     */
    private static function countMatches(array $conditions): array
    {
        if ($conditions === []) {
            return [0, []];
        }

        $query = Skill::published()->toBase()->selectRaw('count(*) as total');

        foreach (array_values($conditions) as $n => [$sql, $bindings]) {
            $query->selectRaw("sum(case when $sql then 1 else 0 end) as n$n", $bindings);
        }

        $row = array_map(intval(...), array_values((array) $query->first()));

        return [$row[0], array_combine(array_keys($conditions), array_slice($row, 1))];
    }

    /** @return array{0: string, 1: list<string>} */
    private static function condition(string $word, bool $prefix): array
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            [$sql, $bindings] = self::wordQuery($word, $prefix);

            return ["search_vector @@ ($sql)", $bindings];
        }

        $bindings = [];
        foreach (self::variants($word) as $variant) {
            array_push($bindings, '%'.$variant.'%', '%'.$variant.'%');
        }

        return ['('.implode(' or ', array_fill(0, count($bindings) / 2, 'title like ? or description like ?')).')', $bindings];
    }

    /**
     * La misma condición, solo en el título (el peso A del índice). Lleva los
     * mismos datos en el mismo orden.
     */
    private static function inTitle(string $sql): string
    {
        return str_replace(
            ['search_vector @@', 'description like ?'],
            ["ts_filter(search_vector, '{a}') @@", 'title like ?'],
            $sql,
        );
    }

    /**
     * Lo mismo con la raíz aproximada de la palabra: «elicitar» encuentra
     * «elicitación». Con menos de seis letras coincidiría con cualquier cosa.
     *
     * @return array{0: string, 1: list<string>}|null
     */
    private static function stemCondition(string $word): ?array
    {
        $stem = preg_replace('/(aciones|acion|ando|iendo|ados|adas|idos|idas|ado|ada|ido|ida|ar|er|ir|os|as|es|o|a|e)$/', '', $word);

        if (! ctype_alpha($word) || $stem === $word || strlen($stem) < 6) {
            return null;
        }

        return DB::connection()->getDriverName() === 'pgsql'
            ? ["search_vector @@ (to_tsquery('simple', ?))", [$stem.':*']]
            : ['(title like ? or description like ?)', ['%'.$stem.'%', '%'.$stem.'%']];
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

        $seen = 0;

        $words = array_map(function (string $word) use (&$vocabulary, &$changed, &$seen) {
            // Cada palabra se compara con miles: solo las primeras.
            if (++$seen > self::MAX_WORDS || strlen($word) < 6 || ! ctype_alpha($word) || self::synonyms($word) !== [] || in_array($word, self::STOPWORDS, true)) {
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

        // Y al revés: «efecto grunge» no encontraba «efectos». Con el prefijo
        // ya entra; sin él, solo la forma exacta: «tipo:*» daba «tipografía».
        if (! $prefix && ($plural = self::plural($word)) !== null) {
            $parts[] = "plainto_tsquery('simple', unaccent(?))";
            $bindings[] = $plural;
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
     * Plural de una palabra española: «efecto» → «efectos», «imagen» →
     * «imágenes» (sin tilde, como el índice). Null si no es una palabra suelta
     * de letras, si es muy corta o si ya acaba en s.
     */
    public static function plural(string $word): ?string
    {
        $word = self::normalize($word);

        if (strlen($word) < 4 || ! ctype_alpha($word) || str_ends_with($word, 's')) {
            return null;
        }

        return match (true) {
            str_ends_with($word, 'z') => substr($word, 0, -1).'ces',
            (bool) preg_match('/[aeiou]$/', $word) => $word.'s',
            default => $word.'es',
        };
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
