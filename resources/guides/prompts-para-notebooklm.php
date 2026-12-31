<?php

return [
    'title' => 'Prompts para NotebookLM: 15 ejemplos para estudiar, resumir y hacer audios',
    'navTitle' => 'Prompts para NotebookLM',
    'seoTitle' => 'Prompts para NotebookLM (Gemini Notebook): ejemplos',
    'description' => '15 prompts para NotebookLM (ahora Gemini Notebook) listos para copiar: estudiar, resumir PDF, podcast, presentaciones, infografías, oposiciones y trabajo.',
    'excerpt' => 'NotebookLM responde con lo que subes y enseña de qué página sale. Por eso no se le pregunta como a ChatGPT. Aquí tienes quince peticiones que aprovechan esa diferencia, con lo que hay que escribir para que el audio y las diapositivas no salgan genéricos.',
    'category' => 'Catálogo',
    'published' => '2026-12-31',
    'updated' => '2026-12-31',
    'readingMinutes' => 11,
    'words' => 1814,
    'about' => 'Prompts para NotebookLM (Gemini Notebook): estudio, resúmenes, audio, presentaciones y trabajo con documentos',
    'related' => ['gemini-notebook-antes-notebooklm', 'estudiar-con-ia', 'preparar-oposiciones-con-ia', 'resumir-documentos-largos-con-ia', 'presentaciones-con-ia', 'resumir-videos-de-youtube-con-ia'],
    'toc' => [
        'antes' => 'Lo que cambia respecto a ChatGPT',
        'estudiar' => 'Prompts para estudiar',
        'resumir' => 'Prompts para resumir',
        'audio' => 'Prompts para el audio (el «podcast»)',
        'presentaciones' => 'Prompts para presentaciones e infografías',
        'oposiciones' => 'Prompts para oposiciones y medicina',
        'trabajo' => 'Prompts para el trabajo',
        'mejorar' => 'Si la respuesta no te sirve',
    ],
    'faq' => [
        '¿NotebookLM y Gemini Notebook son lo mismo?' => 'Sí. Google le cambió el nombre en julio de 2026: NotebookLM pasó a llamarse Gemini Notebook. Los cuadernos y las fuentes que ya tenías siguen ahí, y los prompts funcionan igual.',
        '¿Cuántos documentos puedo subir gratis?' => 'Según la ayuda de Google, sin plan de pago puedes tener 100 cuadernos con 50 fuentes cada uno. Cada fuente puede llegar a 500.000 palabras o a un archivo de 200 MB. Los límites pueden cambiar: míralos en la página de ayuda si vas justo.',
        '¿Se puede hacer un podcast en español con NotebookLM?' => 'Sí. El resumen de audio es una conversación entre dos voces a partir de tus documentos. Elige el idioma de salida en los ajustes y, antes de generarlo, abre las opciones para personalizarlo: ahí se pega el prompt que decide el tema, el nivel y la duración.',
        '¿Qué diferencia hay entre preguntar a NotebookLM y a ChatGPT?' => 'NotebookLM trabaja sobre los documentos del cuaderno y pone una cita en cada dato, así que es fácil de comprobar. ChatGPT mezcla lo que le das con lo que ya sabe. Para estudiar un temario o trabajar con un expediente, mejor el primero; para una idea o una opinión de fuera, mejor el segundo.',
        '¿Google usa mis documentos para entrenar su IA?' => 'La ayuda de Google dice que tus datos no se usan para entrenar Gemini Notebook, salvo que envíes comentarios sobre una respuesta: en ese caso pueden revisar esa conversación completa, con lo que has subido. No pulses el pulgar arriba o abajo si el documento es confidencial.',
    ],
    'ctaTitle' => 'Fichas para copiar y seguir',
    'ctaBody' => 'Tienes tres fichas con los prompts ya ordenados: <a href="/skills/prompts-para-notebooklm-para-estudiar-que-fuentes-subir-y-que-pedirle">NotebookLM para estudiar</a>, <a href="/skills/prompts-para-notebooklm-para-oposiciones-temario-test-con-la-ley-delante-y-repaso-en-audio">para oposiciones</a> y <a href="/skills/prompts-para-presentaciones-e-infografias-con-notebooklm-a-partir-de-tus-apuntes">para presentaciones e infografías</a>.',
    'body' => <<<'HTML'
<p>La mayoría de la gente abre NotebookLM (que desde julio de 2026 se llama Gemini Notebook), sube un PDF y escribe «hazme un resumen». Funciona, pero eso lo hace cualquier asistente. Lo que esta herramienta hace mejor que las demás es otra cosa: buscar entre muchos documentos, compararlos y enseñarte la página exacta de donde sale cada dato.</p>

<p>Estos quince prompts están escritos para aprovecharlo. Pégalos en el chat del cuaderno y cambia lo que va entre corchetes.</p>

<h2 id="antes">Lo que cambia respecto a ChatGPT</h2>

<ul>
    <li><strong>No hace falta ponerle un papel.</strong> «Actúa como profesor experto» aporta poco. Lo que manda es qué fuentes tiene y cuáles están seleccionadas.</li>
    <li><strong>Marca solo las fuentes que tocan.</strong> En el panel de fuentes puedes elegir cuáles usa. Con tres documentos seleccionados responde mejor que con cuarenta.</li>
    <li><strong>Pon buenos nombres.</strong> «Tema 4 - diapositivas» se puede citar en una pregunta; «escaneo_0023» no.</li>
    <li><strong>Pide lo que falta.</strong> Es de las pocas herramientas a las que tiene sentido preguntar «¿qué no dicen estos documentos?».</li>
</ul>

<p>Si todavía no has montado ningún cuaderno, empieza por la guía de <a href="/guias/gemini-notebook-antes-notebooklm">qué es Gemini Notebook y cómo organizarlo</a>.</p>

<h2 id="estudiar">Prompts para estudiar</h2>

<h3>1. Por dónde empezar un tema</h3>

<pre><code>Tengo el examen de [asignatura: Biología] el [fecha: 20 de enero]. Mira todas las fuentes y dime:
1. Los conceptos que hay que entender primero porque los demás dependen de ellos, en orden.
2. Cuáles aparecen en más de una fuente.
3. Cuáles puedo dejar para el final si voy mal de tiempo.
Pon la cita de cada uno.</code></pre>

<h3>2. Que me explique lo que no entiendo</h3>

<pre><code>No entiendo [concepto: la fosforilación oxidativa]. Primero, copia la frase de mis apuntes que lo define. Después, explícamela con palabras de todos los días y con un ejemplo que no esté en las fuentes; avísame de que ese ejemplo es tuyo. Termina con una pregunta para comprobar si lo he entendido y espera mi respuesta.</code></pre>

<h3>3. Examen que corrige con tus apuntes</h3>

<pre><code>Hazme un examen de [número: 8] preguntas de [tipo: desarrollo corto] sobre [tema: los temas 3 y 4]. De una en una: pregunta, espera, corrige.

Al corregir dime qué he dicho bien, qué me ha faltado y la página donde está. Si contesto algo cierto que no aparece en las fuentes, dímelo también. Al final, haz la lista de lo que tengo que repasar, de más a menos urgente.</code></pre>

<h3>4. Lo que se confunde</h3>

<pre><code>Busca en las fuentes parejas de conceptos que se parecen y se suelen confundir. Para cada pareja: en qué se parecen, la diferencia que decide, un truco para recordarla y una pregunta trampa.</code></pre>

<p>Para todo lo demás (horarios, técnicas de repaso, trabajos), tienes la guía de <a href="/guias/estudiar-con-ia">estudiar con IA</a>.</p>

<h2 id="resumir">Prompts para resumir</h2>

<h3>5. Resumen que se puede comprobar</h3>

<pre><code>Resume [documento: el informe anual] en diez frases. Cada frase tiene que contener un dato, una decisión o una conclusión, y llevar su cita. Nada de «el documento trata de…».

Después añade: lo más importante que un lector con prisa se perdería, y una pregunta que el documento deja sin contestar.</code></pre>

<h3>6. Varios documentos en una tabla</h3>

<pre><code>Compara estas [número: 5] fuentes en una tabla. Una fila por fuente y estas columnas: [columnas: objetivo, método, resultado principal, limitaciones, año]. Si una fuente no dice algo, escribe «no lo dice». Debajo, explica en qué se contradicen y cuál da más detalles para apoyar lo que afirma.</code></pre>

<p>Este es el prompt que más tiempo ahorra en un trabajo de fin de grado o en una revisión de artículos. Si el documento es solo uno, quizá te baste con lo que contamos en <a href="/guias/resumir-documentos-largos-con-ia">resumir documentos largos</a>.</p>

<h3>7. Resumir un vídeo de YouTube o una clase grabada</h3>

<pre><code>Esta fuente es la transcripción de [vídeo: una clase de una hora]. Haz un índice con las partes y, en cada una, la idea principal y los ejemplos que se usan. Marca con «VER» los momentos en los que se señala algo en la pantalla o en la pizarra, porque en el texto no se entiende.</code></pre>

<p>De YouTube solo se importa la transcripción de vídeos públicos, no la imagen. Lo que el profesor escribe en la pizarra sin decirlo en voz alta se pierde: por eso este prompt pide que lo marque.</p>

<h2 id="audio">Prompts para el audio (el «podcast»)</h2>

<p>El resumen de audio sale genérico si solo pulsas el botón. Antes de generarlo, abre las opciones para personalizarlo y pega una de estas indicaciones.</p>

<h3>8. Audio para repasar</h3>

<pre><code>Es para alguien que ya ha estudiado el tema y quiere repasar en [minutos: 10] minutos. Centraos solo en [tema: las causas y consecuencias]. Haced una pregunta, dejad unos segundos de silencio y después dad la respuesta. Repetid las fechas y las cifras. Sin presentación larga, sin bromas y sin decir lo interesante que es el tema.</code></pre>

<h3>9. Audio para preparar una reunión</h3>

<pre><code>Es para [oyente: la directora financiera], que entra en una reunión dentro de un cuarto de hora y no ha leído nada. Primero, qué hay que decidir. Después, los tres datos que importan y la objeción más fuerte. Terminad con dos preguntas que debería hacer.</code></pre>

<h3>10. Audio con dos posturas</h3>

<pre><code>Una voz defiende [postura A: que el proyecto siga] y la otra [postura B: que se cancele], usando solo argumentos que estén en las fuentes. Que no lleguen a un acuerdo al final: cerrad con lo que tendría que pasar para que cada una cambiara de opinión.</code></pre>

<p>Un aviso: las voces pueden leer mal un número o un nombre. Para aprender algo por primera vez, mejor el texto; el audio va bien para la segunda vuelta.</p>

<h2 id="presentaciones">Prompts para presentaciones e infografías</h2>

<h3>11. Diapositivas con una idea en cada una</h3>

<pre><code>Haz una presentación de [número: 10] diapositivas para [público: mis compañeros de clase], que dura [minutos: 12] minutos.

- El título de cada diapositiva es una frase con la conclusión, no un tema: «El consumo bajó un 12 %», no «Consumo».
- Una sola idea y 25 palabras como máximo en cada una.
- Un gráfico o esquema solo si hay datos en las fuentes.
- Colores [colores: azul oscuro y blanco], sin dibujos de relleno.
- La última diapositiva dice qué tiene que recordar el público, no «gracias».</code></pre>

<h3>12. Infografía que se lee en un minuto</h3>

<pre><code>Haz una infografía [formato: vertical] sobre [tema: cómo se separan los residuos]. Un titular, cinco bloques como máximo, una cifra o un paso en cada bloque y muy poco texto. Usa solo datos de las fuentes. Letra grande, dos colores y mucho espacio en blanco.</code></pre>

<p>Revisa las palabras de la imagen una a una: las letras son lo que más falla. Hay más opciones en la guía de <a href="/guias/hacer-una-infografia-con-ia">hacer una infografía con IA</a> y en la de <a href="/guias/presentaciones-con-ia">presentaciones con IA</a>.</p>

<h2 id="oposiciones">Prompts para oposiciones y medicina</h2>

<h3>13. Test con el artículo delante</h3>

<pre><code>Hazme [número: 20] preguntas tipo test del tema [tema: 5], con cuatro respuestas y una sola correcta, imitando los exámenes de otros años que he subido. Las respuestas falsas tienen que ser creíbles: un plazo parecido, otro órgano, una palabra cambiada. Cuando conteste, corrige con el texto exacto del artículo.</code></pre>

<p>Sube las leyes en su versión consolidada y pon la fecha en el nombre. Si el cuaderno tiene una ley antigua, contestará con ella y con cita, que es la peor forma de equivocarse. El resto de peticiones está en la ficha de <a href="/skills/prompts-para-notebooklm-para-oposiciones-temario-test-con-la-ley-delante-y-repaso-en-audio">NotebookLM para oposiciones</a>.</p>

<h3>14. Estudiar una enfermedad para el examen</h3>

<pre><code>Con mis apuntes y el manual, haz una ficha de [enfermedad: insuficiencia cardíaca] para estudiar: por qué ocurre, cómo se manifiesta y qué lo explica, pruebas y qué se ve en cada una, tratamiento y con qué se confunde. Enlaza cada síntoma con su mecanismo. Si el manual y los apuntes no coinciden, enséñame las dos versiones.</code></pre>

<p>Es para estudiar, no para decidir sobre un paciente ni sobre tu propia salud.</p>

<h2 id="trabajo">Prompts para el trabajo</h2>

<h3>15. Lo que se prometió y lo que se hizo</h3>

<pre><code>En estas fuentes hay actas, correos y el contrato de [proyecto: la obra de la oficina]. Haz una tabla con todo lo que alguien se comprometió a hacer: qué, quién, para cuándo, dónde consta y si algún documento posterior demuestra que se hizo. Ordénala por lo que lleva más tiempo sin cerrar.</code></pre>

<p>Antes de subir documentos de clientes, comprueba qué cuenta usas: no es lo mismo la personal que la de tu empresa. Lo explicamos en <a href="/guias/usar-ia-sin-filtrar-datos-de-clientes">usar IA sin filtrar datos de clientes</a>.</p>

<h2 id="mejorar">Si la respuesta no te sirve</h2>

<figure>
<table>
    <thead>
        <tr><th>Qué pasa</th><th>Qué escribir o hacer</th></tr>
    </thead>
    <tbody>
        <tr><td>Es demasiado general</td><td>Selecciona solo dos o tres fuentes y repite la pregunta</td></tr>
        <tr><td>No te fías de un dato</td><td>«¿En qué fuente y en qué frase exacta lo dice?» Y abre la cita</td></tr>
        <tr><td>Dice que no lo encuentra</td><td>Pregunta con las palabras del documento, no con las tuyas</td></tr>
        <tr><td>Mezcla dos versiones de un documento</td><td>Borra la antigua o pon la fecha en el nombre</td></tr>
        <tr><td>El audio se va por las ramas</td><td>Una sola fuente, un solo tema y «sin introducción»</td></tr>
        <tr><td>Un PDF escaneado da respuestas raras</td><td>Pásalo antes a texto: si no puedes seleccionar una palabra, la IA tampoco la lee bien</td></tr>
    </tbody>
</table>
</figure>

<p>Y una costumbre que vale más que cualquier prompt: cuando un cuaderno esté listo, hazle tres preguntas de las que ya sepas la respuesta. Si falla una, el problema suele estar en las fuentes, y es mejor descubrirlo ese día que la noche antes del examen.</p>
HTML,
];
