## graphify

This project has a graphify knowledge graph at graphify-out/.

Rules:
- Before answering architecture or codebase questions, read graphify-out/GRAPH_REPORT.md for god nodes and community structure
- If graphify-out/wiki/index.md exists, navigate it instead of reading raw files
- For cross-module "how does X relate to Y" questions, prefer `graphify query "<question>"`, `graphify path "<A>" "<B>"`, or `graphify explain "<concept>"` over grep — these traverse the graph's EXTRACTED + INFERRED edges instead of scanning files
- After modifying code files in this session, run `python3 scripts/graphify_rebuild.py` to keep the graph current (AST-only, no API cost). Follow it with `graphify export html` if you want the visualization refreshed too.

**Never run `graphify update .` or `graphify watch .` on this repo.** Both scan the
whole directory, including `vendor/` and `node_modules/`. Doing so once turned a
160-node graph into 58.659 nodes and a 44 MB `graph.json`, and graphify stopped
emitting `graph.html` because it exceeded the 5.000-node visualization limit.
`scripts/graphify_rebuild.py` exists precisely to pin the corpus to project code —
edit the `DIRS` list there if the scope ever needs to change.

## Caché: nunca guardes objetos de Eloquent

`CACHE_STORE=database` sobre PostgreSQL **corrompe cualquier valor cacheado cuyo
serializado contenga bytes NUL**, que es el caso de todo modelo o colección de
Eloquent (los nombres de propiedades protegidas se serializan como `\0*\0name`).
El síntoma es traicionero: la primera petición funciona porque devuelve el valor
recién calculado, y todas las siguientes fallan con
`__PHP_Incomplete_Class` durante el TTL.

Esto tuvo `/sitemap.xml` devolviendo un 500 en producción durante semanas, con
las ~1.000 fichas de skills sin descubrir por Google.

Regla: en `Cache::remember` guarda solo escalares y arrays de escalares
(`->pluck()`, `->map(fn () => [...])->all()`). Ver `SitemapController`,
`FeedController` y `App\Support\SiteData` como referencia. Las cadenas binarias
(los PNG de `OgImageController`) sí sobreviven, así que ese caso no aplica.

## SEO: los metadatos se renderizan en el servidor

La app es una SPA con Inertia **sin SSR**, así que los `<Head>` de Vue solo
existen tras ejecutar JavaScript. Todo el SEO indexable se emite desde Blade:

- `App\Support\Seo::share([...])` desde el controlador → `partials/seo.blade.php`
  renderiza title, description, canonical, robots, Open Graph y JSON-LD.
- `partials/seo-fallback.blade.php` publica en `<noscript>` el mismo contenido
  visible (H1, descripción, prompt, enlaces) para los crawlers sin JS.
- En los componentes Vue solo debe quedar `<Head><title>` para la navegación
  SPA. **No vuelvas a añadir `<meta>`, canonical ni JSON-LD en los `.vue`**: se
  duplicarían con los del servidor.
- Las guías (`/guias`) no son Inertia: son Blade puro (`layouts/site`), con el
  contenido en `resources/guides/*.php`. Enlázalas con `<a href>`, nunca con
  `<Link>` de Inertia.
- Desde el 20-12-2026, las fichas sin ninguna señal de valor llevan
  `<meta name="googlebot" content="noindex, follow">` (`skills.google_noindex`,
  criterio en `SkillGoogleIndexCommand`). Es solo para Google: el `robots`
  sigue en `index` para Bing y los asistentes de IA, y siguen en el sitemap.
  No lo cambies por un `robots` general ni las borres.
- Esas fichas van en su propio sitemap, `/sitemap-relectura-N.xml`, fechadas el
  día de la marca para que Google las relea. Las fechas de los sitemaps tienen
  que ser las de cambios reales: nada de `now()`.
- **No vuelvas a poner `Vite::prefetch()`** ni quites el archivo `vendor` de
  `vite.config.js`: del 20 al 29-12-2026, el 60 % de las peticiones de Googlebot
  fueron a `/build/`, y eso gasta el cupo de rastreo de la web.
- El copy de las landings por profesión vive en
  `resources/data/profession-content.json` (fuente única para el FAQPage del
  servidor y para el render de `Professions/Show.vue`).

## Orden del catálogo y cifras: solo uso real

Hasta el 24-12-2026 la web mostraba 317.725 votos (uno real) y 129.645
guardados (26 reales) puestos por los seeders, y ordenaba el catálogo con ellos.

- Los listados se ordenan con `Skill::popular()`, que usa `skills.popularity`
  (`App\Support\Popularity`: visitantes, usos, guardados y votos reales;
  `skills:popularity` la recalcula cada día a las 4:30). No es una cifra para
  enseñar.
- **No ordenes por `vote_score` ni vuelvas a sembrar `vote_score`,
  `saves_count` o `views_count`.** Los seeders antiguos aún traen esas cifras:
  no los ejecutes en producción.
- Un contador a cero no se muestra. Nada de «las más votadas» ni «probadas»:
  «las más usadas» es lo que podemos demostrar.
- Los valores antiguos están en la tabla `skill_seeded_counters`, por si hay
  que deshacer la migración.

## Diseño: el prompt, lo primero

- En el móvil, la primera ficha del catálogo y de cada profesión tiene que verse
  sin bajar una pantalla entera: los filtros van plegados, y los textos y el
  pack de email, debajo de la lista.
- Las listas usan `SkillCard` (se pulsa entera; los enlaces de dentro llevan
  `relative z-10`). Los datos van en una línea de texto, no en etiquetas de color.
- La ficha no pide el email ni abre recuadros al copiar: el pack que salía ahí
  dio un alta en 978 vistas (quitado el 25-12-2026). Se ofrece en las
  profesiones y las guías. Al volver de la IA sale una sola línea, «Sigue con:»
  y un enlace, el de `RelatedContent::nextLink()` (el panel anterior: 10 clics en 655 vistas).
- Solo un botón violeta por zona: «Copiar prompt». «Abrir en…» es el segundo.
- Los prompts de las guías van en `<pre><code>` sin atributos y sin cortar las
  líneas a mano: `App\Support\GuideCopies` les pone el botón «Copiar» y el
  ancho lo ajusta el navegador. Cuenta copias por guía (`guide_copies`).
- Las fichas de skills, plugins y MCP son instrucciones, no un prompt: se enseñan
  con formato (`App\Support\SkillDoc`) y un botón «Copiar» por comando. No tienen
  datos que rellenar: sus corchetes son de los ejemplos.
- Si una búsqueda no da nada, `SkillSearch::correct()` prueba a corregir la
  errata y la página dice qué ha cambiado. Sigue apuntándose como fallida.
- Si tampoco así sale nada, `SkillSearch::anyWord()` enseña lo más parecido (web y
  conector): pesa más la palabra menos común. Los tests usan SQLite; al tocar el
  buscador, compáralo también en PostgreSQL con las búsquedas de `search_misses`.
- `/guias` lleva todas las guías en el HTML; `resources/js/guides.js` solo oculta.
- No vuelvas a poner «Experto verificado»: no hay ninguna verificación detrás.

### Ejemplos reales (`resources/data/skill-examples.php`)

Las fichas más visitadas enseñan un resultado real hecho con su propio prompt
en Gemini o Claude: una imagen (encima del prompt), una respuesta escrita
(debajo, plegada, en `resources/data/examples/{key}.md`) o las dos. De ahí salen
la ficha, la miniatura de la tarjeta, la portada (los tres primeros `compare`),
el `<noscript>`, el JSON-LD y las imágenes del sitemap (`App\Support\SkillExamples`).

- El resultado va sin retocar y el pie cuenta lo que no salió bien. Si la foto
  de partida está estropeada a propósito, se dice.
- Las respuestas escritas se copian tal cual; lo que se quita se marca con […].
  Datos, negocios y contratos inventados, y se dice. Nada de «probado» si no se
  ha comprobado de verdad (la de SQL sí: 708 → 93 ms).
- Personas siempre inventadas con IA, nunca reales; nada de menores realistas.
- Imágenes en `public/ejemplos/`, WebP de menos de 150 KB. Al añadir un ejemplo,
  sube `SkillExamples::UPDATED`: es la fecha que ve Google en el sitemap.
- Si cambias el prompt de una ficha con ejemplo, repite el ejemplo.

## Generador de prompts (`/generador-de-prompts`)

Los casos viven en `resources/data/prompt-generator.json` (campos, plantilla,
ficha y guías relacionadas). De ahí salen la página, la muestra de la portada
(`HomeController::HERO_CASES`), el enlace de las fichas y el de las guías.

- Páginas por tema (`/generador-de-prompts/imagenes`, `/videos` y
  `/mejorador-de-prompts`): textos y casos en
  `resources/data/prompt-generator-pages.php`, de donde salen también las rutas,
  el sitemap y el aviso a Bing (sube `updated` al cambiar el texto). No hagas
  una por cada IA («para ChatGPT», «para Claude»): serían copias.
- Enlaza un caso con `PromptGenerator::url($slug)`, no con la ruta a mano.
- El prompt se monta en dos sitios con la misma lógica:
  `App\Support\PromptGenerator` (HTML para buscadores) y
  `resources/js/utils/promptGenerator.js` (al cambiar opciones).
  `PromptGeneratorTest` compara los dos con todos los casos: necesita Node.
- Lo que escribe la gente no sale del navegador; solo se cuenta el caso y el
  botón (`prompt_generator_uses`). Lo dicen la página y la política de
  privacidad: si cambia, hay que cambiar las dos.
- `/acerca-de` solo afirma lo que se puede comprobar en el código. Si cambia el
  orden del catálogo o de qué vive la web, cámbialo también ahí.

## Fuera de la web: GitHub y directorios

- `ericrodri/skills-en-espanol` (repositorio público, MIT) lleva 20 skills
  escritas para agentes a partir de nuestras fichas. Solo textos propios: nada
  de otras cuentas ni de skills de terceros.
- Las guías de temporada van también en `HomeController::SEASONAL_GUIDES` (con
  sus fechas) y en `RelatedContent::SEASONAL_GUIDES`.
- Directorio de ChatGPT: `tools/ia-skills-chatgpt/`. Directorio de Claude:
  `tools/ia-skills-cli/DIRECTORIOS.md`. Las herramientas del conector declaran
  siempre `McpConnector::READ_ONLY`; si alguna deja de ser de solo lectura, hay
  que cambiar también esos textos, `/mcp` y la política de privacidad.

## Skills nuevas y correcciones: `database/imports/`

El deploy importa cada `database/imports/*.json` con `php artisan skills:import`
y **borra el archivo en el servidor**. Máximo 20 entradas por archivo (si hay
más, el archivo entero se rechaza).

- Entrada sin `slug`: crea una skill nueva (se omite si ya existe el título).
- Entrada con `slug` + `changelog`: corrige una skill publicada sin cambiar su
  URL. Si cambia el prompt, sube la versión y el motivo queda en el historial.
- Entrada con `slug` + `merge_into`: fusiona una ficha duplicada en otra
  (`App\Support\SkillMerger`). Deja de publicarse, su URL y su `skill.md`
  redirigen con un 301 y sus comentarios, guardados y votos pasan a la otra.
  Para detectar duplicados en bloque: `php artisan skills:merge-duplicates`
  (sin `--apply` solo lista).
- Una vez desplegado e importado, **quita el JSON del repo** (`git rm`): si no,
  el árbol del servidor acumula archivos borrados sin confirmar.
- Antes de publicar una skill o plugin de terceros, verifica en su README el
  comando de instalación y cómo se autentica: varias fichas antiguas traían
  comandos inventados (`claude install-skill`) o pedían API keys a plugins que
  usan OAuth.
