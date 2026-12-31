<?php

return [
    'title' => 'Prompts para abogados: 12 ejemplos y cómo no citar sentencias inventadas',
    'navTitle' => 'Prompts para abogados',
    'seoTitle' => 'Prompts para abogados: 12 ejemplos para copiar',
    'description' => '12 prompts para abogados listos para copiar en ChatGPT, Claude o Gemini: cronología, contratos, escritos, jurisprudencia, interrogatorios y clientes.',
    'excerpt' => 'La IA ordena un expediente en minutos y se inventa una sentencia en segundos. Doce prompts para el trabajo diario de un despacho, escritos para que lo primero ocurra y lo segundo se note antes de firmar.',
    'category' => 'Catálogo',
    'published' => '2026-12-31',
    'updated' => '2026-12-31',
    'readingMinutes' => 12,
    'words' => 1940,
    'about' => 'Prompts de inteligencia artificial para abogados y despachos: expedientes, contratos, escritos, jurisprudencia y comunicación con el cliente',
    'related' => ['revisar-un-contrato-con-ia', 'usar-ia-sin-filtrar-datos-de-clientes', 'gemini-notebook-antes-notebooklm', 'alucinaciones-de-la-ia', 'escribir-una-reclamacion-con-ia', 'politica-de-uso-de-ia-en-la-empresa'],
    'toc' => [
        'antes' => 'Antes de pegar nada: secreto y verificación',
        'expediente' => 'Prompts para el expediente',
        'contratos' => 'Prompts para contratos',
        'escritos' => 'Prompts para escritos',
        'jurisprudencia' => 'Prompts para buscar y comprobar sentencias',
        'juicio' => 'Prompts para preparar la vista',
        'cliente' => 'Prompts para el cliente y el despacho',
        'comprobar' => 'La revisión antes de firmar',
    ],
    'faq' => [
        '¿Puede un abogado usar ChatGPT en su trabajo?' => 'Sí. En España, el Consejo General de la Abogacía no lo prohíbe: la circular sobre inteligencia artificial generativa que aprobó en abril de 2026 la trata como una herramienta auxiliar, sujeta a supervisión humana, y pide revisar por completo los resultados y contrastarlos con fuentes jurídicas fiables. La responsabilidad del escrito es de quien lo firma. En otros países, consulta las normas de tu colegio.',
        '¿Qué IA es mejor para abogados, ChatGPT, Claude o Gemini?' => 'Para redactar y ordenar documentos, cualquiera de las tres va bien. Para preguntar sobre un expediente con muchos documentos, va mejor una herramienta que enseñe de qué página sale cada dato, como Gemini Notebook (antes NotebookLM). Para jurisprudencia, lo que cuenta es la base de datos: comprueba siempre en un buscador oficial o en la que tengas contratada.',
        '¿Puedo subir documentos de un cliente a una IA?' => 'No sin mirar antes tres cosas: qué condiciones tiene tu cuenta sobre el uso de los datos, si hay un contrato de encargado del tratamiento y qué ha autorizado el cliente. En una cuenta personal gratuita, lo prudente es no subirlos. Cambiar los nombres ayuda, pero un asunto se puede reconocer por los hechos.',
        '¿Por qué ChatGPT se inventa sentencias?' => 'Porque genera texto probable, no consulta un registro. Una cita con su tribunal, su fecha y su número tiene una forma muy regular, así que sabe imitarla aunque la sentencia no exista. Pasa menos cuando busca en internet o trabaja con documentos que le das, pero sigue pasando: hay que abrir cada una.',
        '¿Sirven estos prompts fuera de España?' => 'Sí. Todos piden el país y trabajan con los textos que tú pegas, así que valen para México, Argentina, Colombia, Chile, Perú o cualquier otro. Lo que cambia es el buscador oficial de sentencias y las normas de tu colegio profesional.',
    ],
    'ctaTitle' => 'Más prompts para despachos y asesorías',
    'ctaBody' => 'En <a href="/profesiones/legal">Legal</a> están las fichas de contratos, cumplimiento, protección de datos y gestión del despacho. La más útil para empezar es la de <a href="/skills/prompt-para-buscar-jurisprudencia-y-sentencias-con-ia-sin-que-se-invente-ninguna">buscar jurisprudencia sin que se invente ninguna</a>.',
    'body' => <<<'HTML'
<p>En febrero de 2026, el Tribunal Superior de Justicia de Canarias multó con 420 euros a un letrado que había citado en un recurso hasta 48 sentencias falsas sugeridas por una inteligencia artificial. En julio <a href="https://www.poderjudicial.es/cgpj/es/Poder-Judicial/Tribunales-Superiores-de-Justicia/TSJ-Canarias/Noticias-Judiciales-TSJ-Canarias/El-TSJ-de-Canarias-multa-a-un-abogado-por-presentar-un-recurso-con-citas-jurisprudenciales-inexistentes-" rel="noopener">multó a otro</a> por lo mismo.</p>

<p>El problema no fue usar la herramienta, sino pedirle lo que peor hace y no comprobarlo. Estos doce prompts van en la otra dirección: le dan los documentos, le piden que ordene, compare y redacte, y la obligan a enseñar de dónde sale cada cosa. Lo que va entre corchetes es lo que tienes que rellenar.</p>

<h2 id="antes">Antes de pegar nada: secreto y verificación</h2>

<p>Dos decisiones que van antes que cualquier prompt:</p>

<ul>
    <li><strong>Con qué cuenta.</strong> Una cuenta de empresa con contrato de tratamiento de datos no es lo mismo que una personal gratuita. Si solo tienes la segunda, trabaja con textos sin datos: «la arrendadora», «el trabajador», «la sociedad A». La lista de lo que hay que quitar está en <a href="/guias/usar-ia-sin-filtrar-datos-de-clientes">usar IA sin filtrar datos de clientes</a>.</li>
    <li><strong>Quién comprueba.</strong> La <a href="https://www.abogacia.es/wp-content/uploads/2026/04/CIRCULAR-INTERPRETATIVA-DEL-CODIGO-DEONTOLOGICO-3-2026.pdf" rel="noopener">circular 3/2026 del Consejo General de la Abogacía Española</a> pide revisar por completo lo que genera la IA, contrastarlo con fuentes fiables y dejar constancia de cuándo y para qué se ha usado.</li>
</ul>

<p>En asuntos penales, de familia o de salud, el listón es más alto: ahí hay datos que no deberían salir del despacho aunque quites los nombres.</p>

<h2 id="expediente">Prompts para el expediente</h2>

<h3>1. Cronología con la prueba de cada hecho</h3>

<pre><code>Ordena por fechas los hechos que aparecen en estos documentos.

Tabla con: fecha, hecho en una frase neutra, documento y página, y quién lo afirma. Si dos documentos no coinciden en una fecha o en un hecho, pon las dos versiones en filas seguidas y márcalas con «CONTRADICCIÓN».

Al final, haz dos listas: hechos que nadie prueba y periodos sin ningún documento.

No interpretes ni califiques jurídicamente nada.

DOCUMENTOS: [documentos: pégalos o adjúntalos, numerados y sin nombres]</code></pre>

<h3>2. Preparar la primera consulta</h3>

<pre><code>Mañana recibo a una persona que me ha escrito esto: [mensaje: pega aquí el correo sin datos personales]. Materia: [materia: laboral]. País: [país: España].

Prepara:
1. Quince preguntas para la consulta, de lo general a lo concreto. Marca las cinco que no puedo dejar de hacer.
2. Los documentos que tiene que traer.
3. Los plazos que podrían estar corriendo. No me des el número de días de memoria: dime qué plazo es y dónde tengo que comprobarlo.
4. Lo que la persona da por hecho y quizá no sea así.</code></pre>

<p>El punto 3 está escrito así a propósito. Un plazo equivocado es el error más caro de esta profesión, y un asistente lo da con la misma soltura cuando acierta que cuando no.</p>

<h2 id="contratos">Prompts para contratos</h2>

<h3>3. Revisar un contrato desde una de las partes</h3>

<pre><code>Revisa este contrato como abogado de [parte: el proveedor]. País: [país: España].

Tabla con: cláusula, texto literal, riesgo para mi cliente (alto, medio o bajo), por qué, y redacción alternativa que la otra parte podría aceptar.

Después dime:
- Qué falta y sería normal encontrar en un contrato de este tipo.
- Qué cláusulas se contradicen entre sí.
- Qué tres puntos negociarías primero y a cuáles renunciarías a cambio.

Cita siempre el número de cláusula. Si algo depende de una norma, dime cuál tengo que comprobar, sin afirmar lo que dice.

CONTRATO: [contrato: pégalo sin datos de las partes]</code></pre>

<p>Hay una guía completa para esta tarea, también para quien no es abogado: <a href="/guias/revisar-un-contrato-con-ia">revisar un contrato con IA</a>. Para vivienda, usa la ficha de <a href="/skills/prompt-para-revisar-un-contrato-de-alquiler-o-de-compraventa-de-una-vivienda-antes-de-firmar-con-ia">contratos de alquiler y compraventa</a>.</p>

<h3>4. Comparar dos versiones</h3>

<pre><code>Te paso la versión que enviamos (A) y la que nos han devuelto (B). Dime todo lo que ha cambiado, aunque sea una palabra.

Tabla con: cláusula, texto en A, texto en B, efecto práctico y a quién favorece. Pon primero los cambios que no aparecen marcados con el control de cambios.

Si no hay cambios en una cláusula, no la menciones.</code></pre>

<p>Para textos largos, pasa además el comparador del procesador de textos. La IA explica muy bien el efecto de un cambio, pero puede saltarse uno pequeño.</p>

<h2 id="escritos">Prompts para escritos</h2>

<h3>5. Borrador a partir de tus argumentos</h3>

<pre><code>Redacta el borrador de [escrito: una contestación a la demanda] para [órgano: un juzgado de primera instancia]. País: [país: España].

Hechos, por orden: [hechos: pégalos numerados].
Argumentos, por orden de fuerza: [argumentos: los tuyos, en una frase cada uno].
Normas y sentencias que ya he comprobado: [fuentes: pega aquí la referencia y el párrafo que te interesa].

Reglas:
- Un argumento por apartado, con la idea principal en la primera frase.
- Usa solo las normas y sentencias de mi lista. Donde haga falta otra, escribe [BUSCAR: qué necesito].
- Frases de menos de 30 palabras y sin latinismos que se puedan evitar.
- Nada de adjetivos sobre la otra parte.</code></pre>

<p>Los avisos de [BUSCAR] son la clave de este prompt. Un hueco a la vista se rellena; una cita inventada pasa la revisión porque suena bien.</p>

<h3>6. Que ataque tu propio escrito</h3>

<pre><code>Eres el abogado de la parte contraria y acabas de recibir este escrito. Prepara tu respuesta:

1. Los tres puntos más débiles, con la frase exacta donde se ve cada uno.
2. Los hechos que negarías por falta de prueba.
3. El argumento que más te preocupa y cómo intentarías rodearlo.
4. Lo que el escrito ha callado y tú sacarías.

Después, vuelve a ser mi compañero y dime cómo corregirías cada punto débil.</code></pre>

<h2 id="jurisprudencia">Prompts para buscar y comprobar sentencias</h2>

<h3>7. Convertir el caso en una buena búsqueda</h3>

<pre><code>No me cites ninguna sentencia. Ayúdame a encontrarlas yo.

Mi asunto: [asunto: despido disciplinario por mensajes en un grupo de WhatsApp]. País: [país: España].

Dame:
1. La pregunta jurídica exacta, en una frase.
2. Diez combinaciones de palabras para un buscador de jurisprudencia, de más concreta a más amplia, con sinónimos y con los términos que usan los tribunales.
3. Qué órgano y qué años me interesa mirar primero, y por qué.
4. Qué tendría que decir una sentencia para servirme y qué detalle de los hechos la haría inútil.</code></pre>

<p>En España, el buscador del Centro de Documentación Judicial (CENDOJ) es público y gratuito. Con esas combinaciones se encuentra en él lo que la IA se habría inventado.</p>

<h3>8. Comprobar las citas de un texto</h3>

<pre><code>Saca de este escrito todas las citas de sentencias, normas y doctrina.

Tabla con: cita literal, qué se afirma con ella, y tres columnas vacías para que yo las rellene: «existe», «dice eso» y «sigue vigente». Ordénalas poniendo primero las que sostienen los argumentos principales.

No me digas si son correctas: tú no lo sabes. Marca solo las que tengan un formato raro o incompleto.</code></pre>

<h3>9. Resumir una sentencia que ya tienes</h3>

<pre><code>Resume esta sentencia en una página: hechos que importan, pregunta jurídica, qué decide y con qué razonamiento. Copia entre comillas los dos párrafos que mejor lo expresan, con su número de fundamento.

Después, compara sus hechos con los míos: [mis hechos: en cinco líneas]. ¿En qué se parecen, en qué no, y cómo la usaría la otra parte contra mí?

SENTENCIA: [sentencia: pega el texto completo]</code></pre>

<p>Si vas a trabajar con decenas de documentos, monta un cuaderno para cada asunto: en la guía de <a href="/guias/gemini-notebook-antes-notebooklm">Gemini Notebook</a> se explica cómo, y cada respuesta lleva la página de la que sale.</p>

<h2 id="juicio">Prompts para preparar la vista</h2>

<h3>10. Interrogatorio y contradicciones</h3>

<pre><code>Te paso [declaraciones: las dos declaraciones de un testigo], sin nombres. Quiero preparar [turno: el contrainterrogatorio].

1. Tabla con las diferencias entre lo que dijo cada vez, con la cita y la página. Separa las que importan de las que son normales por el paso del tiempo.
2. Para cada diferencia importante, una serie de preguntas cortas, de una sola idea, que se contesten con un sí o un no.
3. Las preguntas que NO debo hacer, porque no sé qué va a contestar o porque le dan ocasión de explicarse.

No supongas mala fe del testigo.</code></pre>

<p>Este prompt es especialmente útil para penalistas y también el que trabaja con el material más delicado. Úsalo solo con una cuenta que te permita tratar esos datos.</p>

<h2 id="cliente">Prompts para el cliente y el despacho</h2>

<h3>11. Explicar una resolución en lenguaje llano</h3>

<pre><code>Explica esta resolución a mi cliente, que es [cliente: una persona de 60 años sin estudios jurídicos]. Menos de 250 palabras y sin tecnicismos; si uno es inevitable, explícalo entre paréntesis.

Orden: qué han decidido, qué significa para él, qué puede hacer ahora, qué cuesta y qué arriesga, y qué necesito que me conteste.

No prometas resultados. Deja en blanco los plazos con [PLAZO] para que los ponga yo.</code></pre>

<h3>12. Hoja de encargo y presupuesto claros</h3>

<pre><code>Escribe la propuesta de servicios para [asunto: una reclamación de cantidad a un antiguo cliente].

Incluye: qué hago y hasta dónde llego, qué no está incluido, fases, honorarios de cada fase ([honorarios: los míos]), gastos que no dependen de mí, qué necesito del cliente y qué puede salir mal. Tono cercano y directo, una página como máximo.

No inventes importes ni porcentajes.</code></pre>

<h2 id="comprobar">La revisión antes de firmar</h2>

<p>Cinco comprobaciones, siempre las mismas, antes de que un texto hecho con ayuda de IA salga del despacho:</p>

<ol>
    <li>He abierto <strong>cada sentencia</strong> en una base de datos y he leído el párrafo que cito.</li>
    <li>He comprobado que <strong>cada artículo</strong> está vigente en la fecha de los hechos.</li>
    <li>Los <strong>plazos</strong> los he contado yo.</li>
    <li>No queda ningún [BUSCAR], [PLAZO] ni corchete sin rellenar.</li>
    <li>He apuntado en el expediente <strong>para qué usé la IA</strong> y quién revisó el resultado.</li>
</ol>

<p>Si solo vas a probar uno, que sea el 6 con un escrito que ya presentaste. No arriesgas nada, conoces el asunto mejor que nadie y en cinco minutos sabrás si la herramienta te aporta algo.</p>

<p><small>Esta guía es información general, no asesoramiento jurídico.</small></p>
HTML,
];
