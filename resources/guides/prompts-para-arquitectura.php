<?php

return [
    'title' => 'Prompts para arquitectura: 12 ejemplos para renders, planos, memorias y obra',
    'navTitle' => 'Prompts para arquitectura',
    'seoTitle' => 'Prompts para arquitectura: 12 ejemplos para copiar',
    'description' => 'Prompts para arquitectura listos para copiar en ChatGPT, Gemini o Claude: render desde un boceto o un plano, concepto, memoria, normativa y visita de obra.',
    'excerpt' => 'Un render hecho con IA convence en una reunión y engaña en una obra. Estos doce prompts separan las dos cosas: imágenes para decidir y explicar, y textos para adelantar el papeleo sin dejar que la máquina invente medidas ni artículos.',
    'category' => 'Catálogo',
    'published' => '2026-12-31',
    'updated' => '2026-12-31',
    'readingMinutes' => 13,
    'words' => 2189,
    'about' => 'Prompts de inteligencia artificial para arquitectura: renders, plantas, memorias, normativa y seguimiento de obra',
    'related' => ['decorar-tu-casa-con-ia', 'prompts-para-diseno-grafico', 'crear-imagenes-con-ia', 'alucinaciones-de-la-ia', 'como-escribir-prompts-efectivos', 'ia-para-reuniones-y-actas'],
    'toc' => [
        'que-hace-bien' => 'Qué hace bien la IA y qué no',
        'renders' => 'Prompts para renders',
        'plantas' => 'Prompts para plantas y distribuciones',
        'concepto' => 'Prompts para el programa y el concepto',
        'memoria' => 'Prompts para memorias y normativa',
        'obra' => 'Prompts para la obra y el cliente',
        'errores' => 'Errores habituales',
    ],
    'faq' => [
        '¿Qué IA es mejor para hacer renders de arquitectura?' => 'Para partir de una imagen tuya (un boceto, una vista del modelo o una foto), Gemini y ChatGPT son los más cómodos, porque entienden instrucciones como «no muevas las ventanas» y permiten corregir hablando. Midjourney da imágenes con mucho ambiente, pero se toma más libertades con la geometría. Para un render en el que todo tenga que coincidir con el proyecto, sigue haciendo falta un motor de render sobre el modelo 3D.',
        '¿Puede la IA hacer un plano de arquitectura?' => 'Puede proponer distribuciones, hacer listas de superficies y dibujar esquemas, pero no un plano fiable. Las imágenes de plantas suelen traer cotas inventadas, puertas que no abren y tabiques que no cuadran. Sirven para hablar de ideas, y el plano se dibuja después en tu programa.',
        '¿Los prompts para renders van mejor en inglés?' => 'Con ChatGPT y Gemini puedes escribir en español sin problema. En otros generadores de imágenes, el inglés suele dar resultados más previsibles con los términos de cámara, luz y materiales. Por eso el primer prompt de esta guía va en los dos idiomas.',
        '¿Puedo enseñar al cliente un render hecho con IA?' => 'Sí, si le dices lo que es: una imagen para decidir ambiente y materiales, que no respeta medidas exactas. Conviene ponerlo por escrito en la propia lámina. Lo que da problemas es que el cliente crea que ha aprobado algo que después no se puede construir.',
        '¿Sirven estos prompts para la arquitectura de software?' => 'No, son para edificios, reformas e interiores. Si buscas diseñar sistemas o aplicaciones, en la sección de Desarrollo del catálogo hay fichas sobre arquitectura de software.',
    ],
    'ctaTitle' => 'Más prompts para espacios y diseño',
    'ctaBody' => 'En <a href="/profesiones/diseno">Diseño</a> están las fichas para planos, renders, fachadas, jardines y habitaciones, con los datos que hay que rellenar y qué hacer si el resultado no sale bien.',
    'body' => <<<'HTML'
<p>Casi todas las listas de «prompts para arquitectura» son frases para conseguir una casa de cristal al atardecer. Quedan muy bien y no sirven para trabajar, porque en un estudio la imagen parte de algo que ya existe: un boceto, un modelo, un solar o una cocina de 1978.</p>

<p>Aquí tienes doce prompts pensados para ese punto de partida, y para la parte que nadie enseña en las redes: programa, memoria, normativa y visitas de obra. Lo que va entre corchetes es lo que tienes que cambiar. Si lo que buscas es arquitectura de software, esta no es tu página: mira las fichas de <a href="/profesiones/desarrollo">Desarrollo</a>.</p>

<h2 id="que-hace-bien">Qué hace bien la IA y qué no</h2>

<figure>
<table>
    <thead>
        <tr><th>Fase</th><th>Úsala para…</th><th>No te fíes de…</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Imagen</strong></td><td>Probar materiales, luz y ambiente en minutos</td><td>Proporciones, despieces y encuentros</td></tr>
        <tr><td><strong>Planta</strong></td><td>Comparar esquemas y ordenar superficies</td><td>Cotas, muros de carga y anchos de paso</td></tr>
        <tr><td><strong>Memoria</strong></td><td>Redactar a partir de tus datos</td><td>Cualquier cifra que tú no le hayas dado</td></tr>
        <tr><td><strong>Normativa</strong></td><td>Localizar qué hay que mirar en un texto que le pegas</td><td>Artículos y valores «de memoria»</td></tr>
        <tr><td><strong>Obra</strong></td><td>Convertir notas y audios en un acta ordenada</td><td>Decidir quién paga un cambio</td></tr>
    </tbody>
</table>
</figure>

<p>La regla que resume la tabla: que la IA proponga y redacte, y que las medidas y la norma salgan siempre de tus documentos.</p>

<h2 id="renders">Prompts para renders</h2>

<h3>1. De un boceto a mano a una imagen realista</h3>

<pre><code>Convierte este boceto en una imagen realista de arquitectura.

Respeta la forma del edificio, el número y la posición de los huecos, la inclinación de la cubierta y el punto de vista del dibujo. No añadas plantas, volúmenes ni ventanas.

Materiales: [fachada: ladrillo visto claro], [carpintería: aluminio negro mate], [cubierta: zinc].
Entorno: [entorno: calle de pueblo con aceras estrechas y casas de dos plantas].
Luz: [luz: mañana nublada, sombras suaves].
Cámara: altura de los ojos, objetivo de 35 mm, líneas verticales rectas.

Si una parte del boceto no se entiende, dímelo antes de inventarla.</code></pre>

<p>La misma petición en inglés, para generadores que lo entienden mejor:</p>

<pre><code>Turn this sketch into a realistic architectural image. Keep the building shape, the number and position of openings, the roof pitch and the viewpoint of the drawing. Do not add floors, volumes or windows. Materials: [fachada: light exposed brick], [carpintería: matte black aluminium], [cubierta: zinc]. Setting: [entorno: narrow village street with two-storey houses]. Light: [luz: overcast morning, soft shadows]. Camera at eye level, 35 mm lens, straight verticals.</code></pre>

<p>Si el dibujo es de otra cosa (un mueble, un objeto, un logotipo), usa la ficha para <a href="/skills/prompt-para-convertir-un-boceto-o-un-dibujo-en-una-imagen-realista-con-ia">convertir un boceto en una imagen realista</a>.</p>

<h3>2. Vestir una vista del modelo 3D</h3>

<pre><code>Esta imagen es una vista sin materiales de mi modelo 3D. Úsala como base y no cambies ni una arista: misma geometría, misma cámara y mismas proporciones.

Aplica estos materiales: [suelo: terrazo gris], [paredes: revoco blanco], [techo: madera de pino], [mobiliario: el mínimo, en tonos neutros].
Añade luz de [momento del día: media tarde] que entre por [hueco: la ventana de la izquierda] y dos personas de espaldas para dar escala.

Devuélveme una sola imagen. Después, hazme una lista de todo lo que hayas añadido o cambiado y que no estaba en la vista.</code></pre>

<p>La última frase ahorra disgustos: la lista casi siempre descubre algún rodapié, enchufe o lámpara que no habías pedido.</p>

<h3>3. Comparar materiales sin cambiar nada más</h3>

<pre><code>Parte de esta imagen. Haz tres versiones idénticas en todo excepto en [elemento: el revestimiento de la fachada]:
A) [opción A: piedra caliza abujardada]
B) [opción B: panel cerámico en vertical]
C) [opción C: mortero de cal en tono arena]
Mantén la misma luz, el mismo encuadre y el mismo entorno, para que solo se compare el material.</code></pre>

<p>Para una vivienda que ya existe tienes fichas más concretas: <a href="/skills/prompt-para-renovar-la-fachada-de-tu-casa-a-partir-de-una-foto">renovar una fachada a partir de una foto</a>, <a href="/skills/prompt-para-ver-tu-cocina-o-tu-bano-reformados-a-partir-de-una-foto-con-lista-de-obra">ver una cocina o un baño reformados</a> y <a href="/skills/prompt-para-ver-tu-jardin-terraza-o-balcon-reformado-a-partir-de-una-foto-con-gemini">probar cambios en un jardín o una terraza</a>.</p>

<h2 id="plantas">Prompts para plantas y distribuciones</h2>

<h3>4. De la planta a una vista en perspectiva</h3>

<pre><code>Esta es la planta de [espacio: un piso de 70 m²]. El norte está [orientación: arriba] y la altura libre es de [altura: 2,60 m].

Antes de dibujar, descríbeme la planta: estancias, puertas, ventanas y recorrido desde la entrada. Espera a que te diga si es correcto.

Después, haz una vista desde [punto: la entrada, mirando al salón] a la altura de los ojos, con estilo [estilo: sencillo, madera clara y blanco]. Coloca solo los huecos que aparecen en la planta.</code></pre>

<p>Pedirle que describa la planta antes de dibujar es la mejor prueba: si ha confundido una puerta con una ventana, lo ves en el texto y no pierdes una imagen. Hay una versión con más opciones en la ficha de <a href="/skills/prompt-para-render-realista-de-un-espacio-a-partir-de-un-plano-o-una-foto">render realista a partir de un plano o una foto</a>.</p>

<h3>5. Tres distribuciones para el mismo espacio</h3>

<pre><code>Tengo un espacio de [medidas: 9 × 7,5 m] con [condicionantes: ventanas solo al sur, bajante en la esquina noreste, pilar en el centro]. Necesito [programa: dos dormitorios, un baño, cocina abierta y sitio para teletrabajar].

Propón tres distribuciones que partan de ideas distintas, no tres variantes de la misma. Para cada una:
- La idea en una frase.
- Una tabla de estancias con superficie aproximada y a qué fachada dan. Comprueba que la suma no supere la superficie total.
- Lo que gana y lo que sacrifica.
- Qué instalaciones hay que mover.

No digas que cumple la normativa: dime qué tendría que comprobar yo.</code></pre>

<p>Si quien pregunta es un particular que empieza de cero, le vendrá mejor la ficha para <a href="/skills/prompt-para-hacer-planos-de-casas-con-ia-distribucion-y-croquis">hacer planos de casas con distribución y croquis</a>. Y si trabajas con Revit, hay otra para <a href="/skills/prompt-para-revit-scripts-de-dynamo-con-ia-para-automatizar-tareas">automatizar tareas con scripts de Dynamo</a>.</p>

<h2 id="concepto">Prompts para el programa y el concepto</h2>

<h3>6. Convertir la primera reunión en un programa de necesidades</h3>

<pre><code>Te pego las notas de la primera reunión con un cliente que quiere [encargo: rehabilitar una casa de pueblo]. Prepara el programa de necesidades:

1. Quién va a vivir o trabajar ahí y cómo es un día normal.
2. Estancias, con superficie orientativa, prioridad (imprescindible, deseable, prescindible) y relación con las demás.
3. Condicionantes que ha mencionado: presupuesto, plazos, vecinos, objetos que se quedan.
4. Contradicciones: cosas que ha pedido y que no caben juntas en el espacio o en el presupuesto.
5. Diez preguntas para la segunda reunión, de más a menos importante.

No rellenes huecos: si algo no está en las notas, va a las preguntas.

NOTAS: [notas: pégalas aquí, sin nombres ni direcciones]</code></pre>

<h3>7. Buscar la idea del proyecto y ponerla a prueba</h3>

<pre><code>Proyecto: [tipo: biblioteca pequeña de barrio] en [lugar y clima: un solar entre medianeras, interior peninsular, veranos muy secos]. Lo que más importa: [prioridades: luz natural sin calor, poco mantenimiento].

Propón cinco ideas de partida. Cada una tiene que nacer de algo concreto del lugar, del clima o del uso, no de una forma. Explica en tres líneas cómo se nota en la planta, en la sección y en el material.

Después, haz de jurado de un concurso: critica cada idea con la pregunta más incómoda que le harías y quédate con las dos que mejor la resisten.</code></pre>

<p>El segundo párrafo es el que da valor a este prompt. Sin él, cualquier asistente contesta con «conexión con la naturaleza» y «diálogo entre interior y exterior».</p>

<h2 id="memoria">Prompts para memorias y normativa</h2>

<h3>8. Memoria descriptiva a partir de tus datos</h3>

<pre><code>Redacta la memoria descriptiva de un proyecto con estos apartados: agentes, información previa, descripción del proyecto y prestaciones del edificio.

Usa solo los datos que te doy. Donde falte uno, escribe [PENDIENTE: qué falta] y sigue. No cites normas ni valores que yo no haya puesto.

Tono técnico y sobrio, frases cortas, sin adjetivos de revista.

DATOS: [datos: superficies, sistema constructivo, materiales, emplazamiento y uso]

Al final, haz la lista de todo lo que ha quedado pendiente.</code></pre>

<h3>9. Comparar soluciones constructivas</h3>

<pre><code>Compara [solución A: fachada ventilada cerámica], [solución B: aislamiento por el exterior con mortero] y [solución C: ladrillo visto con cámara] para [edificio: un bloque de cuatro plantas en rehabilitación].

Haz una tabla con peso, espesor, mano de obra que necesita, puntos delicados en la ejecución, mantenimiento y qué se puede reparar por partes. No des precios. Marca con un asterisco lo que dependa del fabricante, para que lo busque en su ficha técnica.</code></pre>

<h3>10. Lista de comprobación de una norma, con el texto delante</h3>

<pre><code>Te adjunto [documento: el documento básico de seguridad de utilización y accesibilidad (DB-SUA) del Código Técnico, descargado hoy de su web oficial]. Mi caso: [caso: escalera de uso general en un edificio de oficinas de tres plantas].

Saca solo los requisitos que afectan a mi caso. Tabla con: apartado, qué exige con el texto literal, valor, y qué tengo que medir en mi proyecto. Si un requisito depende de un dato que no te he dado, pregúntamelo.

No uses nada que no esté en el documento adjunto.</code></pre>

<p>Este prompt solo funciona con el documento adjunto. Si preguntas de memoria por un ancho mínimo, el asistente contestará con la misma seguridad un valor correcto, uno derogado o uno de otro país. Es el fallo que explicamos en <a href="/guias/alucinaciones-de-la-ia">por qué la IA se inventa cosas</a>. Y recuerda que las ordenanzas municipales también cuentan.</p>

<h2 id="obra">Prompts para la obra y el cliente</h2>

<h3>11. El acta de la visita de obra</h3>

<pre><code>Convierte estas notas de la visita de obra en un acta.

Apartados: fecha y asistentes, estado de los trabajos por capítulos, decisiones tomadas (quién las tomó), órdenes pendientes con responsable y fecha, e incidencias. Numera las órdenes para poder seguirlas en la próxima acta.

Si una nota se puede entender de dos maneras, no elijas: ponla en «Por confirmar». No suavices las incidencias ni busques culpables.

NOTAS: [notas: pega aquí el texto o la transcripción del audio]</code></pre>

<p>Puedes dictar las notas en el coche y pasarlas a texto después: en la guía sobre <a href="/guias/pasar-audio-a-texto-con-ia">pasar audio a texto</a> están las formas de hacerlo gratis. Antes de grabar a otras personas, avísalas.</p>

<h3>12. Explicar un cambio al cliente</h3>

<pre><code>Tengo que explicar a un cliente que [cambio: al levantar el suelo han aparecido vigas en mal estado] y que eso supone [consecuencia: tres semanas más y un gasto que no estaba en el presupuesto].

Escribe un correo de menos de 200 palabras que diga, por este orden: qué ha pasado, qué opciones tiene (con lo bueno y lo malo de cada una), qué recomiendo yo y por qué, y qué necesito que decida antes del [fecha: viernes].

Sin tecnicismos y sin pedir perdón por algo que no se podía saber. No des cifras que no te haya dado yo.</code></pre>

<h2 id="errores">Errores habituales</h2>

<ul>
    <li><strong>Pedir «una casa moderna».</strong> Sin lugar, programa ni materiales te devolverá la casa que más ha visto: blanca, con voladizo y piscina.</li>
    <li><strong>Cambiarlo todo a la vez.</strong> Pide primero la geometría, después los materiales y al final la luz. Si algo falla, sabrás en qué paso.</li>
    <li><strong>Enseñar la imagen sin avisar.</strong> Escribe en la lámina «imagen orientativa, sin medidas».</li>
    <li><strong>Pedir el estilo de un arquitecto con nombre y apellidos.</strong> Describe lo que te interesa: «hormigón visto, huecos profundos, pocos materiales». El resultado es más tuyo y te evitas problemas en un encargo.</li>
    <li><strong>Subir documentación del cliente a una cuenta personal.</strong> Quita nombres, direcciones y referencias catastrales antes de pegar nada. Tienes los detalles en <a href="/guias/usar-ia-sin-filtrar-datos-de-clientes">usar IA sin filtrar datos de clientes</a>.</li>
</ul>

<p>Si solo vas a probar uno, empieza por el 2 con una vista de un proyecto que ya tengas terminado. Como sabes cómo quedó de verdad, verás enseguida en qué acierta la herramienta y en qué se toma libertades.</p>
HTML,
];
