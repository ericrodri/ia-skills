<?php

return [
    'title' => 'Los skills de IA más virales y cuáles merecen la pena en 2027',
    'navTitle' => 'Skills más virales',
    'seoTitle' => 'Los skills de IA más virales (enero de 2027)',
    'description' => 'Superpowers, las reglas de Karpathy, los skills de documentos y las modas de imagen: qué hacen los skills más instalados en 2027 y cuáles valen la pena.',
    'excerpt' => 'Hay miles de skills en GitHub y la mayoría están abandonados. Estos son los que de verdad se han extendido en el último año, qué hace cada uno y la versión en español que puedes usar hoy.',
    'category' => 'Herramientas',
    'published' => '2026-10-10',
    'updated' => '2027-01-01',
    'readingMinutes' => 15,
    'words' => 2516,
    'about' => 'Claude Code',
    'related' => ['que-son-los-skills-de-claude-code', 'como-crear-un-skill-para-claude-code', 'plugins-y-mcp-en-claude-code'],
    'toc' => [
        'como-medimos' => 'Qué significa «viral» en un skill',
        'mas-instalados' => 'Los más instalados en enero de 2027',
        'por-profesion' => 'Los plugins oficiales de Claude, por profesión',
        'desarrollo' => 'Programar: Superpowers y las reglas de Karpathy',
        'diseno' => 'Diseño: interfaces que no parezcan hechas por IA',
        'documentos' => 'Documentos: Word, Excel, PowerPoint y PDF',
        'video' => 'Vídeo: cortar, recortar y reutilizar',
        'marketing' => 'Marketing: el paquete de Corey Haines',
        'investigacion' => 'Investigación y datos',
        'imagen' => 'Las modas de imagen que no son skills',
        'falsos' => 'Skills falsos: cómo comprobar uno antes de instalarlo',
        'elegir' => 'Cómo elegir sin llenarte de skills',
    ],
    'faq' => [
        '¿Qué skill de Claude es el más popular?' => 'Depende de dónde lo mires. En el directorio skills.sh, el más instalado el 1 de enero de 2027 era Find Skills, de Vercel, que sirve para encontrar otros skills. En el directorio de Claude, ordenado por popularidad, los primeros son conectores como Google Drive o Gmail, y el primer paquete de skills es Superpowers, que obliga a la IA a trabajar en orden: pensar, planificar, probar, programar y revisar.',
        '¿Las reglas de Karpathy las escribió Andrej Karpathy?' => 'No. Es un skill de la comunidad que resume en reglas los comentarios públicos de Karpathy sobre los errores típicos de la IA al programar: dar por buenos supuestos sin comprobarlos, tocar código que nadie pidió cambiar o hacer cambios más grandes de lo necesario. Se ha hecho popular por su nombre, pero lo útil es el contenido.',
        '¿Sirven estos skills fuera de Claude?' => 'El formato SKILL.md es un estándar abierto, así que la mayoría funcionan también en otros asistentes que lo admiten. Y aunque tu herramienta no cargue skills, el texto de las instrucciones se puede pegar como prompt. Cada ficha de ia-skills se puede descargar como SKILL.md o copiar como prompt.',
        '¿Es seguro instalar un skill que he encontrado en GitHub?' => 'Un skill es texto, pero ese texto puede pedirle al asistente que ejecute comandos con tus permisos. Léelo entero antes de instalarlo, igual que leerías un script antes de ejecutarlo, y desconfía de los que piden descargar cosas o enviar datos a direcciones externas sin explicar por qué. En diciembre de 2026 aparecieron unos 10.000 skills falsos que copiaban el nombre de otros conocidos: más abajo explicamos cómo distinguirlos.',
        '¿Cuántos skills debería tener instalados?' => 'Los que uses de verdad. Solo se carga el que la tarea necesita, así que tener muchos no ralentiza nada, pero si dos skills tienen descripciones parecidas el asistente puede elegir el que no esperabas. Diez bien elegidos rinden más que cien instalados por si acaso.',
    ],
    'ctaTitle' => 'Todos los skills virales, en español y listos para usar',
    'ctaBody' => 'Las 70 fichas de esta guía están en el catálogo, con su prompt completo y la opción de descargarlas como SKILL.md. Si trabajas con código empieza por <a href="/profesiones/desarrollo">Desarrollo</a>; si tu día son campañas y contenido, por <a href="/profesiones/marketing">Marketing</a>.',
    'body' => <<<'HTML'
<p>En GitHub hay ya miles de skills para Claude y otros asistentes. La mayoría son pruebas de un fin de semana que nadie mantiene. Unos pocos, en cambio, se han copiado, compartido y recomendado tanto que se han convertido en la forma estándar de trabajar para mucha gente. Esta guía recoge esos pocos: qué hace cada uno, para quién sirve y dónde está la versión en español que hemos preparado en el catálogo.</p>

<p>Si no tienes claro qué es un skill, empieza por <a href="/guias/que-son-los-skills-de-claude-code">qué son los skills de Claude Code</a>. En dos frases: un skill es un archivo de instrucciones que el asistente carga solo cuando la tarea lo necesita, y sirve para que haga algo siempre igual de bien sin que tengas que volver a explicárselo.</p>

<h2 id="como-medimos">Qué significa «viral» en un skill</h2>

<p>Para esta lista hemos cruzado los rankings más citados de 2026 con las estrellas de GitHub de cada repositorio. Un aviso antes de seguir: las cifras no cuadran entre fuentes. A Superpowers, unos artículos le atribuyen unas 40.000 estrellas y otros más de 200.000, medidas en fechas distintas. Por eso, en diciembre añadimos también las instalaciones de un solo directorio, con su fecha, para poder comparar unos con otros.</p>

<p>Los hemos agrupado por el tipo de trabajo que resuelven, no por popularidad, porque lo que te interesa es cuál encaja con lo que haces.</p>

<h2 id="mas-instalados">Los más instalados en enero de 2027</h2>

<p>El directorio skills.sh, de Vercel, publica cuántas veces se ha instalado cada skill. Estas son las cifras que mostraba el 1 de enero de 2027. Es una selección: hemos puesto un skill por proyecto y hemos dejado fuera los que solo sirven para el producto de una empresa concreta, como Azure o Prisma.</p>

<table>
    <thead>
        <tr><th>Skill y autor</th><th>Instalaciones</th><th>Para qué sirve</th></tr>
    </thead>
    <tbody>
        <tr><td><a href="/skills/find-skills-encuentra-e-instala-la-skill-adecuada-sin-salir-de-claude-code">Find Skills</a><br>Vercel</td><td>5,0 M</td><td>Busca e instala otros skills</td></tr>
        <tr><td><a href="/skills/agent-browser-claude-navega-rellena-formularios-y-hace-capturas-desde-la-terminal">Agent Browser</a><br>Vercel</td><td>2,3 M</td><td>Navega, rellena formularios y hace capturas</td></tr>
        <tr><td><a href="/skills/hyperframes-de-heygen-crea-videos-en-mp4-desde-claude-code-con-html-y-animaciones">HyperFrames</a><br>HeyGen</td><td>2,1 M</td><td>Crea vídeos a partir de código</td></tr>
        <tr><td><a href="/skills/grill-me-claude-te-interroga-sobre-tu-plan-hasta-que-no-queden-dudas">Grill Me</a><br>Matt Pocock</td><td>1,8 M</td><td>Te hace preguntas hasta aclarar tu plan</td></tr>
        <tr><td><a href="/skills/frontend-design-la-skill-oficial-de-anthropic-para-interfaces-con-criterio-visual">Frontend Design</a><br>Anthropic</td><td>1,3 M</td><td>Diseña webs con criterio visual</td></tr>
        <tr><td><a href="/skills/remotion-skills-videos-programados-con-react-desde-claude-code">Remotion</a><br>Remotion</td><td>1,2 M</td><td>Vídeos programados con React</td></tr>
        <tr><td><a href="/skills/agent-skills-de-vercel-buenas-practicas-de-react-nextjs-y-diseno-web">Web Design Guidelines</a><br>Vercel</td><td>1,0 M</td><td>Revisa una web con buenas prácticas de diseño</td></tr>
        <tr><td><a href="/skills/taste-skill-webs-con-direccion-de-arte-que-claude-revisa-en-un-navegador-real">Taste Skill</a><br>Leonxlnx</td><td>947.000</td><td>Webs con dirección de arte</td></tr>
        <tr><td><a href="/skills/caveman-reduce-un-75-los-tokens-de-respuesta-en-claude-code">Caveman</a><br>Julius Brussee</td><td>702.000</td><td>Respuestas más cortas para gastar menos</td></tr>
        <tr><td><a href="/skills/skills-de-emil-kowalski-animaciones-y-detalles-de-interfaz-con-buen-criterio">Emil Design Eng</a><br>Emil Kowalski</td><td>575.000</td><td>Animaciones y detalles de interfaz</td></tr>
        <tr><td><a href="/skills/uiux-pro-max-sistema-de-diseno-completo-generado-a-partir-de-tu-brief">UI/UX Pro Max</a><br>Next Level Builder</td><td>544.000</td><td>Sistema de diseño a partir de tu encargo</td></tr>
        <tr><td><a href="/skills/impeccable-pule-el-diseno-de-tu-web-y-quitale-el-aspecto-de-hecha-con-ia">Impeccable</a><br>Paul Bakaus</td><td>523.000</td><td>Critica y pule una web que ya existe</td></tr>
        <tr><td><a href="/skills/superpowers-metodologia-completa-de-desarrollo-para-claude-code">Brainstorming (Superpowers)</a><br>Jesse Vincent</td><td>482.000</td><td>Piensa la idea antes de programar</td></tr>
        <tr><td><a href="/skills/higgsfield-skills-fotos-de-producto-anuncios-y-miniaturas-desde-claude-code">Higgsfield Generate</a><br>Higgsfield</td><td>329.000</td><td>Imágenes y vídeos de producto</td></tr>
        <tr><td><a href="/skills/marketing-skills-de-corey-haines-53-skills-de-cro-copy-seo-y-growth">Copywriting</a><br>Corey Haines</td><td>306.000</td><td>Textos que venden, en un paquete de marketing</td></tr>
        <tr><td><a href="/skills/archify-diagramas-interactivos-de-un-proyecto-una-idea-o-un-proceso">Archify</a><br>tt-a1i</td><td>213.000</td><td>Diagramas interactivos</td></tr>
        <tr><td><a href="/skills/ponytail-menos-codigo-y-menos-gasto-de-tokens-en-claude-code">Ponytail</a><br>Dietrich Gebert</td><td>189.000</td><td>Menos código y menos gasto</td></tr>
    </tbody>
</table>

<p>Toma los números como una pista, no como una prueba. En diciembre aparecieron en los primeros puestos de ese mismo directorio skills falsos con contadores que parecen inflados, y lo contamos <a href="#falsos">más abajo</a>. Los de la tabla son de autores conocidos y cada ficha enlaza a su repositorio original.</p>

<p>Se nota quién los usa: casi todo es programación, diseño web y vídeo. Si tu trabajo es otro, te interesa más el apartado siguiente.</p>

<h2 id="por-profesion">Los plugins oficiales de Claude, por profesión</h2>

<p>Anthropic publica plugins gratuitos y de código abierto pensados para un puesto concreto. Cada uno reúne varios skills, y la ventaja es que no hace falta saber programar: se añaden desde la web de Claude, en «Personalizar», y según su ayuda están en todos los planes.</p>

<ul>
    <li><strong>Marketing:</strong> <a href="/skills/plugin-de-marketing-de-anthropic-campanas-contenidos-e-informes-con-claude">campañas, contenidos e informes</a>.</li>
    <li><strong>Ventas:</strong> <a href="/skills/plugin-de-ventas-de-anthropic-prepara-reuniones-y-revisa-oportunidades-con-claude">preparar reuniones y revisar oportunidades</a>.</li>
    <li><strong>Finanzas:</strong> <a href="/skills/plugin-de-finanzas-de-anthropic-conciliaciones-asientos-y-cierre-mensual-con-claude">conciliaciones, asientos y cierre mensual</a>.</li>
    <li><strong>Legal:</strong> <a href="/skills/plugin-legal-de-anthropic-revisa-contratos-y-acuerdos-de-confidencialidad-con-claude">revisar contratos y acuerdos de confidencialidad</a>.</li>
    <li><strong>Recursos humanos:</strong> <a href="/skills/plugin-de-recursos-humanos-de-anthropic-entrevistas-ofertas-y-acogida-con-claude">entrevistas, ofertas y acogida</a>.</li>
    <li><strong>Atención al cliente:</strong> <a href="/skills/plugin-de-atencion-al-cliente-de-anthropic-clasifica-consultas-y-redacta-respuestas">clasificar consultas y redactar respuestas</a>.</li>
    <li><strong>Producto:</strong> <a href="/skills/plugin-de-producto-de-anthropic-especificaciones-hoja-de-ruta-y-metricas-con-claude">especificaciones, hoja de ruta y métricas</a>.</li>
    <li><strong>Diseño:</strong> <a href="/skills/plugin-de-diseno-de-anthropic-critica-de-pantallas-accesibilidad-y-entrega-a-desarrollo">crítica de pantallas y accesibilidad</a>.</li>
    <li><strong>Datos:</strong> <a href="/skills/plugin-de-datos-de-anthropic-consultas-sql-graficos-y-paneles-con-claude">consultas SQL, gráficos y paneles</a>.</li>
    <li><strong>Negocios pequeños y autónomos:</strong> <a href="/skills/small-business-de-anthropic-cobros-clientes-y-papeleo-de-tu-negocio-con-claude">cobros, clientes y papeleo</a>.</li>
</ul>

<p>Un aviso para España: están hechos en Estados Unidos. El de finanzas usa sus normas contables, el de pequeños negocios sus impuestos y el legal no conoce nuestras leyes. En cada ficha explicamos qué decirle para adaptarlo y qué no conviene pedirle.</p>

<h2 id="desarrollo">Programar: Superpowers y las reglas de Karpathy</h2>

<p>Los dos skills de programación que más se recomiendan comparten una idea: la IA programa peor cuando se lanza a escribir código sin pensar antes.</p>

<p><strong>Superpowers</strong>, de Jesse Vincent, es un conjunto de skills que impone un orden: primero se discute la idea, luego se diseña, se escribe un plan, se escriben los tests, se programa y se revisa. Parece burocracia, pero evita el error más caro de trabajar con IA, que es descubrir a la tercera hora que el asistente entendió otra cosa. Nuestra versión en español es el <a href="/skills/flujo-de-desarrollo-completo-de-la-lluvia-de-ideas-a-la-revision-final">flujo de desarrollo completo, de la lluvia de ideas a la revisión final</a>, y el mismo repositorio incluye un método de <a href="/skills/depuracion-sistematica-por-hipotesis-antes-de-tocar-el-codigo">depuración por hipótesis antes de tocar el código</a> que merece la pena por sí solo.</p>

<p>Las <strong>reglas de Karpathy</strong> son un skill de la comunidad, no del propio Andrej Karpathy, que convierte en normas sus críticas a cómo programan los modelos: comprobar los supuestos en lugar de inventarlos, hacer el cambio más pequeño posible, no tocar lo que nadie pidió y validar antes de ejecutar. Es probablemente el skill con mejor relación entre lo poco que ocupa y lo mucho que cambia el resultado. Está en el catálogo como <a href="/skills/reglas-de-karpathy-para-programar-con-ia-sin-romper-nada">reglas de Karpathy para programar con IA sin romper nada</a>.</p>

<p>Alrededor de esos dos hay una familia de skills de revisión que también circulan mucho:</p>

<ul>
    <li><a href="/skills/revision-de-codigo-con-niveles-de-severidad-p0-a-p3">Revisión de código con niveles de severidad P0 a P3</a>, para que el informe distinga lo que bloquea de lo que es una sugerencia.</li>
    <li><a href="/skills/revision-de-seguridad-con-owasp-top-10-y-asvs-como-checklist">Revisión de seguridad con OWASP Top 10 y ASVS</a> y su complemento preventivo, <a href="/skills/generar-codigo-seguro-desde-el-principio-inyeccion-control-de-acceso-y-deserializacion">generar código seguro desde el principio</a>.</li>
    <li><a href="/skills/crear-pull-requests-con-titulo-descripcion-y-checklist-de-ci-impecables">Crear pull requests con título, descripción y lista de comprobación</a>, uno de los más instalados por equipos.</li>
    <li><a href="/skills/patrones-multiagente-orquestador-trabajadores-en-paralelo-y-revisor">Patrones multiagente</a>, para repartir una tarea grande entre varios agentes con un revisor al final.</li>
</ul>

<p>Dos más son útiles aunque no escribas código: <a href="/skills/ingenieria-de-contexto-que-dar-a-la-ia-que-dejar-fuera-y-en-que-orden">ingeniería de contexto</a>, que enseña qué darle a la IA y qué dejar fuera, y la <a href="/skills/autoevaluacion-de-confianza-que-la-ia-puntue-cuanto-se-fia-de-su-respuesta">autoevaluación de confianza</a>, que obliga al modelo a decir cuánto se fía de su propia respuesta.</p>

<h2 id="diseno">Diseño: interfaces que no parezcan hechas por IA</h2>

<p>El skill de diseño más citado es <strong>frontend-design</strong>, del repositorio oficial de Anthropic. Ataca un problema que cualquiera ha visto: las páginas generadas por IA se parecen todas, con los mismos degradados, las mismas tarjetas redondeadas y la misma tipografía. El skill obliga a decidir una dirección visual antes de escribir una línea. Nuestra adaptación es <a href="/skills/disenar-interfaces-con-personalidad-que-no-parezcan-hechas-por-ia">diseñar interfaces con personalidad que no parezcan hechas por IA</a>.</p>

<p>Le siguen skills que explican sus decisiones en lugar de solo tomarlas, como <a href="/skills/elegir-paleta-de-color-tipografias-y-tipo-de-grafico-justificando-cada-decision">elegir paleta, tipografías y tipo de gráfico justificando cada decisión</a>, y auditores que revisan sin reescribir: la <a href="/skills/auditoria-de-diseno-contra-estandares-profesionales-sin-reescribir-componentes">auditoría de diseño contra estándares profesionales</a> y la <a href="/skills/auditoria-de-accesibilidad-wcag-22-de-una-pantalla">auditoría de accesibilidad WCAG 2.2</a>.</p>

<h2 id="documentos">Documentos: Word, Excel, PowerPoint y PDF</h2>

<p>Los skills de documentos de Anthropic son de los más usados fuera del mundo del desarrollo, porque resuelven algo muy concreto: que la IA entregue un archivo de verdad y no un texto que luego tienes que maquetar tú. Están en el repositorio oficial con licencia de código disponible, no de código abierto, así que se pueden usar pero no redistribuir modificados.</p>

<p>En el catálogo tienes el equivalente por tarea: un <a href="/skills/informe-en-word-con-estructura-profesional-estilos-y-tabla-de-contenidos">informe en Word con estilos y tabla de contenidos</a>, un <a href="/skills/modelo-financiero-en-excel-con-supuestos-formulas-y-escenarios">modelo financiero en Excel con supuestos y escenarios</a>, una <a href="/skills/presentacion-de-powerpoint-guion-de-diapositivas-mensajes-y-notas-del-orador">presentación de PowerPoint con notas del orador</a> y la <a href="/skills/extraer-datos-de-pdfs-de-facturas-y-contratos-a-una-tabla">extracción de datos de facturas y contratos en PDF</a>.</p>

<p>Del mismo repositorio sale <strong>skill-creator</strong>, el skill que ayuda a escribir skills. Si te convence la idea, nuestra versión es <a href="/skills/crear-tu-propio-skill-de-claude-con-skillmd-nombre-descripcion-y-pasos">crear tu propio skill con SKILL.md</a>, y la guía <a href="/guias/como-crear-un-skill-para-claude-code">cómo crear un skill para Claude Code</a> explica el proceso paso a paso.</p>

<h2 id="video">Vídeo: cortar, recortar y reutilizar</h2>

<p>La sorpresa de 2026 fue el vídeo. Una serie de skills pequeños, cada uno con una sola tarea, se ha extendido entre creadores porque ahorran justo la parte más tediosa de la edición:</p>

<ul>
    <li><a href="/skills/guion-de-corte-eliminar-silencios-muletillas-y-repeticiones-de-una-transcripcion">Quitar silencios, muletillas y repeticiones</a> respetando las pausas que sí son intencionadas.</li>
    <li><a href="/skills/detectar-los-momentos-virales-de-un-video-largo-y-convertirlos-en-clips-verticales-916">Detectar los mejores momentos de un vídeo largo</a> y convertirlos en clips verticales con subtítulos.</li>
    <li><a href="/skills/plan-de-zooms-y-empujes-de-camara-para-videos-de-cabeza-parlante">Planificar zooms</a> y <a href="/skills/buscador-de-b-roll-que-recurso-visual-poner-en-cada-momento-del-guion">buscar recursos visuales para cada momento del guion</a>.</li>
    <li><a href="/skills/guion-y-brief-tecnico-para-un-video-explicativo-animado-con-remotion">Vídeos explicativos con Remotion</a>, que se programan en lugar de editarse.</li>
</ul>

<p>A eso se suman dos clásicos del contenido: los <a href="/skills/ganchos-de-los-3-primeros-segundos-para-shorts-reels-y-tiktok">ganchos de los tres primeros segundos</a> y <a href="/skills/reutilizar-un-video-largo-en-10-piezas-linkedin-hilo-newsletter-y-carrusel">reutilizar un vídeo largo en diez piezas</a> para otras redes.</p>

<h2 id="marketing">Marketing: el paquete de Corey Haines</h2>

<p>El <a href="/skills/marketing-skills-de-corey-haines-53-skills-de-cro-copy-seo-y-growth">paquete de skills de marketing de Corey Haines</a> es el más instalado de su tema. Reúne unas cincuenta tareas con un enfoque muy práctico: cada skill parte de una página o un dato real y devuelve cambios concretos, no consejos genéricos.</p>

<p>Las versiones en español más útiles son la <a href="/skills/auditoria-cro-de-una-pagina-con-hipotesis-de-mejora-priorizadas">auditoría de conversión con hipótesis priorizadas</a>, el <a href="/skills/copy-de-pagina-de-inicio-orientado-a-conversion">texto de la página de inicio</a>, la <a href="/skills/secuencia-de-emails-de-bienvenida-y-activacion-para-nuevos-usuarios">secuencia de emails de bienvenida</a>, la <a href="/skills/disenar-la-pagina-de-precios-estructura-de-planes-anclaje-y-objeciones">página de precios</a> y las <a href="/skills/paginas-de-comparacion-contra-competidores-x-vs-y-y-alternativas-a-x">páginas de comparación con la competencia</a>.</p>

<h2 id="investigacion">Investigación y datos</h2>

<p>En investigación, lo que más se ha compartido son skills que obligan a citar fuentes en lugar de inventarlas. La <a href="/skills/busqueda-de-articulos-academicos-y-redaccion-con-citas-verificables">búsqueda de artículos académicos con citas verificables</a> y la <a href="/skills/investigacion-profunda-autonoma-preguntas-fuentes-contraste-y-sintesis">investigación profunda en varias fases</a> son las dos más pedidas, junto con la <a href="/skills/verificacion-de-afirmaciones-de-un-texto-con-nivel-de-confianza">verificación de afirmaciones con nivel de confianza</a>.</p>

<p>Para datos, el favorito es el <a href="/skills/resumen-estadistico-completo-de-un-csv-distribuciones-correlaciones-y-anomalias">resumen estadístico de un CSV</a>: le pasas un archivo y te devuelve distribuciones, correlaciones y valores raros antes de que tú hayas abierto la hoja. Y para terminar el trabajo, <a href="/skills/convertir-datos-crudos-en-un-informe-ejecutivo-de-una-pagina">convertir datos crudos en un informe ejecutivo de una página</a>.</p>

<h2 id="imagen">Las modas de imagen que no son skills</h2>

<p>Si has buscado «prompts virales» seguramente te has encontrado otra cosa: estilos de imagen que se extienden por redes en pocos días. No son skills de GitHub sino modas, pero funcionan igual de bien convertidos en instrucciones reutilizables. En el catálogo los hemos montado así: Claude te hace las preguntas necesarias y te devuelve el prompt final, en inglés, listo para pegar en el generador de imágenes que uses.</p>

<p>Los más compartidos en 2026: el <a href="/skills/mini-yo-en-un-diorama-tu-version-en-miniatura-dentro-de-un-mundo-a-escala">mini-yo dentro de un diorama</a>, el <a href="/skills/poster-de-viaje-en-doble-exposicion-con-ia-tu-silueta-llena-de-paisaje">póster de viaje en doble exposición</a>, el <a href="/skills/retrato-old-money-para-perfil-profesional-elegancia-discreta-generada-con-ia">retrato «old money»</a>, la <a href="/skills/tu-yo-de-la-infancia-y-tu-yo-actual-juntos-en-la-misma-foto-con-ia">foto con tu yo de la infancia</a> y los <a href="/skills/video-estilo-plastilina-y-stop-motion-para-un-anuncio-de-tu-producto">vídeos de plastilina</a>. Antes de publicar nada, repasa <a href="/guias/imagenes-con-ia-derechos-y-uso-comercial">qué derechos tienes sobre las imágenes generadas con IA</a>: imitar el estilo reconocible de un estudio o usar la foto de otra persona sin permiso sigue siendo un problema aunque lo haya hecho una máquina.</p>

<h2 id="falsos">Skills falsos: cómo comprobar uno antes de instalarlo</h2>

<p>El 21 de diciembre de 2026, la empresa de seguridad <a href="https://research.jfrog.com/post/leaderboardcoup-skills-sh-campaign-windows-infostealer/" rel="noopener" target="_blank">JFrog</a> avisó de una campaña de skills falsos en skills.sh. Encontró unos 10.000, con los mismos nombres que otros conocidos y colocados en los primeros puestos. En Windows, robaban las contraseñas guardadas en el navegador, las sesiones abiertas y las carteras de criptomonedas. <a href="https://vercel.com/kb/bulletin/security-bulletin-malicious-agent-skills-listed-on-skills-sh" rel="noopener" target="_blank">Vercel retiró</a> los primeros del directorio, y el 24 de diciembre JFrog ya no veía aparecer nuevos. Pero quitarlos de la lista no los borra de los ordenadores donde se instalaron. Y el 1 de enero, al buscar un skill conocido en ese directorio, seguían saliendo copias con el mismo nombre publicadas por otras cuentas. No significa que sean malas, pero obliga a mirar el autor.</p>

<p>Antes de instalar cualquiera, cinco comprobaciones:</p>

<ol>
    <li><strong>El autor, no el nombre.</strong> El nombre se copia en un segundo. Mira que el repositorio sea el del autor de verdad, y llega a él desde su web.</li>
    <li><strong>La fecha.</strong> Un repositorio de hace dos días con el nombre de un skill famoso es mala señal.</li>
    <li><strong>De dónde se descarga.</strong> Las primeras copias venían de webs gratuitas de surge.sh; después, de repositorios de GitHub recién creados cuyo nombre acababa en «-kit».</li>
    <li><strong>Lo que pide al instalarse.</strong> Si las instrucciones mandan ejecutar un programa nada más empezar, sin preguntarte, no sigas.</li>
    <li><strong>Los archivos que trae.</strong> Un skill de texto no necesita ejecutables, código ilegible ni una carpeta <code>node_modules</code>.</li>
</ol>

<p>Si no sabes leer código, copia el contenido y pásalo por el <a href="/skills/prompt-para-comprobar-si-una-skill-es-segura-antes-de-instalarla">prompt para comprobar si una skill es segura</a>: te dice qué ejecuta, a dónde se conecta y qué no ha podido comprobar. Y no te fíes solo del número de instalaciones ni del sello de análisis del directorio: algunos falsos tenían las dos cosas.</p>

<p>Hemos revisado las fichas de skills y plugins de ia-skills.com: ninguna instala desde esas webs ni desde esos repositorios.</p>

<h2 id="elegir">Cómo elegir sin llenarte de skills</h2>

<p>Que un skill sea viral no significa que te sirva a ti. Tres criterios para decidir:</p>

<ol>
    <li><strong>Que resuelva algo que haces cada semana.</strong> Un skill que usas una vez al año es un prompt guardado con más pasos.</li>
    <li><strong>Que lo hayas leído entero.</strong> Un skill puede pedirle al asistente que ejecute comandos con tus permisos. Si no entiendes lo que hace, no lo instales.</li>
    <li><strong>Que no compita con otro.</strong> Si tienes dos skills de revisión de código con descripciones parecidas, el asistente elegirá uno y no siempre el que esperas. Quédate con el mejor.</li>
</ol>

<p>Lo más razonable es empezar por uno de tu área, usarlo una semana y añadir el siguiente cuando el primero se haya vuelto costumbre. Para un desarrollador, las reglas de Karpathy. Para quien hace contenido, el de cortar silencios. Para todos los demás, el informe ejecutivo de una página.</p>
HTML,
];
