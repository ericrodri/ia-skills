<?php

/**
 * Páginas del generador de prompts (App\Support\PromptGenerator::pages).
 *
 * Cada una es la misma herramienta con sus casos y su propio texto. Solo hay
 * página propia para lo que la gente busca por separado y necesita otra
 * explicación (imágenes, vídeo, mejorar un prompt). No hagas una por cada IA
 * («para ChatGPT», «para Claude»…): el contenido sería el mismo.
 *
 * - route/path: la ruta sale de aquí (routes/web.php).
 * - cases: casos que enseña, en orden; el primero sale abierto. null = todos.
 * - examples: casos con `example` que se enseñan ya rellenados.
 * - updated: fecha del último cambio de texto (sitemap y App\Support\IndexNow).
 * - body: HTML propio de la página, con los estilos de .guide-content.
 */
return [
    'generador' => [
        'route' => 'prompt-generator',
        'path' => '/generador-de-prompts',
        'updated' => '2026-12-25',
        'name' => 'Generador de prompts',
        'title' => 'Generador de prompts gratis en español, sin registro',
        'description' => 'Elige qué quieres hacer, marca unas opciones y copia el prompt listo para ChatGPT, Claude, Gemini o Copilot. Para fotos, imágenes, textos, estudio y Excel.',
        'h1' => 'Generador de prompts en español',
        'lead' => 'Elige qué quieres hacer, marca unas opciones y copia el prompt. Gratis, sin registro y para cualquier IA.',
        'card' => 'Todos los casos: fotos, textos, estudio, Excel y más.',
        'cases' => null,
        'examples' => ['mejorar-calidad', 'sin-cambiar-la-cara', 'crear-imagen', 'correo', 'resumir', 'formula-de-excel'],
        'body' => <<<'HTML'
<h2 id="buen-prompt">Qué lleva un buen prompt</h2>
<p>No hace falta aprender trucos. Casi todos los prompts que funcionan responden a estas preguntas:</p>
<ul>
    <li><strong>Qué quieres.</strong> Una sola tarea, dicha con un verbo: resume, corrige, compara, cambia el fondo.</li>
    <li><strong>Qué tiene que saber.</strong> Quién eres, para quién es y los datos del caso. La IA no los adivina: se los inventa.</li>
    <li><strong>Cómo lo quieres.</strong> Tabla, lista o texto, y cómo de largo.</li>
    <li><strong>Qué no debe hacer.</strong> En las fotos es lo que más importa: «no cambies la cara» pesa más que «mejórala».</li>
</ul>
<p>Si quieres ir más allá, la guía <a href="/guias/como-escribir-prompts-efectivos">cómo escribir prompts efectivos</a> lo explica con ejemplos, y en el <a href="/skills">catálogo</a> hay prompts completos por profesión.</p>
HTML,
        'faq' => [
            '¿Es gratis?' => 'Sí. No hay que registrarse ni hay límite de prompts.',
            '¿El generador usa inteligencia artificial?' => 'No. Junta instrucciones ya escritas según lo que eliges, por eso responde al momento. La inteligencia artificial la pones tú al pegar el prompt en ChatGPT, Claude, Gemini o Copilot.',
            '¿Qué pasa con lo que escribo?' => 'Se queda en tu navegador: no se envía ni se guarda en ia-skills. Solo contamos cuántas veces se pulsan los botones. Si usas «Abrir en…», el texto va a la herramienta que elijas y se aplican sus condiciones.',
            '¿Por qué salen palabras entre corchetes?' => 'Son los datos que faltan. Rellénalos en el formulario o cámbialos después en el chat: cuanto más concretos, mejor sale el resultado.',
            '¿Sirve igual para ChatGPT, Claude, Gemini y Copilot?' => 'Sí, los prompts están escritos con instrucciones normales que entienden todos. Para editar o crear imágenes necesitas uno que las genere, como ChatGPT o Gemini.',
            '¿Me asegura que no cambie la cara o que la foto salga en 4K?' => 'No. Estas herramientas vuelven a dibujar la imagen, así que siempre puede haber pequeños cambios, y el tamaño máximo lo pone cada una. El prompt reduce los errores más habituales, pero compara el resultado con tu foto original.',
        ],
    ],

    'imagenes' => [
        'route' => 'prompt-generator.images',
        'path' => '/generador-de-prompts/imagenes',
        'updated' => '2026-12-25',
        'name' => 'Generador de prompts para imágenes',
        'title' => 'Generador de prompts para imágenes con IA, gratis',
        'description' => 'Crea el prompt de tu imagen eligiendo estilo, luz y formato, o sácalo de una foto que te guste. Gratis, sin registro y listo para ChatGPT o Gemini.',
        'h1' => 'Generador de prompts para imágenes',
        'lead' => 'Di qué tiene que salir, elige estilo, luz y formato, y copia el prompt. También puedes sacarlo de una imagen que te guste.',
        'card' => 'Imágenes desde cero, carteles, logos o el prompt de una imagen que te guste.',
        'cases' => ['crear-imagen', 'prompt-desde-imagen', 'cartel', 'logo', 'mejorar-prompt-de-imagen'],
        'examples' => ['crear-imagen', 'prompt-desde-imagen', 'logo', 'mejorar-prompt-de-imagen'],
        'body' => <<<'HTML'
<h2 id="que-lleva">Qué tiene que decir un prompt de imagen</h2>
<p>Lo que no digas lo decide la IA, y suele elegir lo más visto. No hace falta escribir mucho: con estas seis cosas ya controlas casi todo el resultado.</p>
<figure>
<table>
    <thead><tr><th>Qué decir</th><th>Se queda corto</th><th>Funciona mejor</th></tr></thead>
    <tbody>
        <tr><td>Qué sale</td><td>un perro</td><td>un perro mestizo marrón, mojado, sentado</td></tr>
        <tr><td>Dónde y cuándo</td><td>en la playa</td><td>en una playa vacía, al amanecer</td></tr>
        <tr><td>Estilo</td><td>bonito, impactante</td><td>fotografía realista, o acuarela con textura de papel</td></tr>
        <tr><td>Encuadre</td><td>(nada)</td><td>primer plano a la altura de sus ojos, fondo desenfocado</td></tr>
        <tr><td>Luz y color</td><td>buena luz</td><td>luz lateral suave, tonos cálidos</td></tr>
        <tr><td>Formato</td><td>(nada)</td><td>vertical, 9:16, para una historia de Instagram</td></tr>
    </tbody>
</table>
</figure>
<p>Palabras como «8K», «obra maestra» o «ultradetallado» no describen nada. Ese sitio lo aprovecha mejor un detalle concreto de la escena.</p>

<h2 id="corregir">Qué escribir si la imagen no sale como querías</h2>
<p>No empieces de cero. Pide el cambio en el mismo chat, uno cada vez:</p>
<figure>
<table>
    <thead><tr><th>Qué ha pasado</th><th>Qué escribir</th></tr></thead>
    <tbody>
        <tr><td>Ha cambiado cosas que estaban bien</td><td>«Cambia solo el cielo. Deja todo lo demás igual.»</td></tr>
        <tr><td>El texto tiene faltas</td><td>«El texto es “Abierto los domingos”. Cópialo letra por letra.» Si insiste, pide un hueco vacío y escríbelo tú después.</td></tr>
        <tr><td>Una mano o una cara rara</td><td>«Rehaz solo la mano derecha: cinco dedos, sujetando la taza.»</td></tr>
        <tr><td>Se nota que es de IA</td><td>«Quita el brillo de plástico: piel con textura, luz natural y algún detalle imperfecto.»</td></tr>
        <tr><td>No respeta el formato</td><td>«Repítela en horizontal, 16:9, sin cortar a nadie.»</td></tr>
    </tbody>
</table>
</figure>
<p>
    La guía <a href="/guias/crear-imagenes-con-ia">crear imágenes con IA</a> compara las herramientas. Si Gemini se niega a hacer la tuya, mira <a href="/guias/gemini-no-genera-imagenes">por qué Gemini no genera imágenes</a>; y antes de usarla en un negocio, <a href="/guias/imagenes-con-ia-derechos-y-uso-comercial">derechos y uso comercial</a>.
    ¿Lo que quieres es arreglar una foto que ya tienes? Eso está en el <a href="/generador-de-prompts#mejorar-calidad">generador general</a>.
</p>
HTML,
        'faq' => [
            '¿El generador crea la imagen?' => 'No, escribe el texto que tienes que pegar en una IA que haga imágenes, como ChatGPT o Gemini. Es gratis y no hay que registrarse; los límites de imágenes los pone la herramienta que uses.',
            '¿Puedo sacar el prompt a partir de una imagen?' => 'Sí. Elige «Prompt desde una imagen», copia el texto y pégalo en ChatGPT, Gemini o Copilot junto con la imagen. No te dará el prompt exacto con el que se hizo, porque eso no se puede saber, sino uno que la describe para hacer otra parecida.',
            '¿Es mejor escribir el prompt en español o en inglés?' => 'En ChatGPT y Gemini puedes escribir en español sin problema. Algunos generadores que solo hacen imágenes responden mejor en inglés: escribe el prompt en español y pide a cualquier chat que lo traduzca.',
            '¿Puedo pedir el estilo de un artista o de una película?' => 'Es mejor describirlo: técnica, colores, luz y época. Muchas herramientas rechazan los nombres propios, y copiar personajes o marcas puede darte problemas si publicas la imagen.',
            '¿Por qué la misma frase da imágenes distintas cada vez?' => 'Porque la IA dibuja desde cero en cada intento. Si una te gusta, no repitas el prompt: sigue en ese chat y pide solo el cambio que falta.',
        ],
    ],

    'videos' => [
        'route' => 'prompt-generator.videos',
        'path' => '/generador-de-prompts/videos',
        'updated' => '2026-12-25',
        'name' => 'Generador de prompts para vídeos',
        'title' => 'Generador de prompts para vídeos con IA, gratis',
        'description' => 'Escribe el prompt de tu vídeo con IA eligiendo escena, cámara y sonido, anima una foto o prepara el guion. Gratis, en español y sin registro.',
        'h1' => 'Generador de prompts para vídeos',
        'lead' => 'Elige la escena, el movimiento de cámara y el sonido, y copia el prompt. También para animar una foto o escribir el guion.',
        'card' => 'Un clip desde cero, una foto con movimiento o el guion completo.',
        'cases' => ['video', 'animar-foto', 'guion-de-video'],
        'examples' => ['video', 'animar-foto', 'guion-de-video'],
        'body' => <<<'HTML'
<h2 id="como-se-escribe">Cómo se escribe un prompt de vídeo</h2>
<p>Un generador de vídeo no hace películas: hace planos de unos segundos. El prompt que funciona se parece a la nota que un director le daría a un cámara para un solo plano:</p>
<ul>
    <li><strong>Una acción.</strong> «Sirve el café» sí. «Entra, se sienta, sirve el café y sonríe» son cuatro planos.</li>
    <li><strong>Un movimiento de cámara,</strong> o ninguno. Dos a la vez marean y deforman la escena.</li>
    <li><strong>La luz y el aspecto,</strong> igual que en una foto.</li>
    <li><strong>El sonido,</strong> si la herramienta lo genera. Si no dices nada, puede poner música o voces que no quieres.</li>
    <li><strong>Lo que no debe cambiar,</strong> sobre todo si sale una persona.</li>
</ul>

<h2 id="camara">Palabras de cámara que puedes usar</h2>
<figure>
<table>
    <thead><tr><th>Escribe</th><th>Qué hace</th><th>Va bien para</th></tr></thead>
    <tbody>
        <tr><td>Plano fijo</td><td>La cámara no se mueve</td><td>Personas hablando, retratos, producto</td></tr>
        <tr><td>Acercamiento lento</td><td>Avanza poco a poco</td><td>Dar importancia a un detalle o a una cara</td></tr>
        <tr><td>Travelling lateral</td><td>Se desplaza de lado</td><td>Seguir a alguien que camina, enseñar un local</td></tr>
        <tr><td>Giro alrededor</td><td>Rodea lo que se ve</td><td>Objetos, coches, platos de comida</td></tr>
        <tr><td>Vista aérea</td><td>Se ve desde arriba</td><td>Paisajes, ciudades, eventos</td></tr>
        <tr><td>Cámara en mano</td><td>Tiembla un poco</td><td>Que parezca grabado con el móvil</td></tr>
    </tbody>
</table>
</figure>

<h2 id="corregir">Si el vídeo sale mal</h2>
<ul>
    <li><strong>La cara cambia a mitad del clip.</strong> Parte de una foto en vez de un texto y pide menos movimiento.</li>
    <li><strong>Pasan demasiadas cosas.</strong> Divide la escena: un prompt para cada plano.</li>
    <li><strong>Aparecen letras sin sentido.</strong> Añade «sin texto en pantalla» y pon los rótulos después, en el editor.</li>
    <li><strong>Todo se mueve muy deprisa.</strong> Escribe «movimiento lento, a velocidad real».</li>
</ul>
<p>
    Para un vídeo de más de unos segundos, empieza por el guion, haz un plano de cada vez y únelos en un editor. Lo explica la guía <a href="/guias/crear-videos-con-ia">crear vídeos con IA</a>, que también compara las herramientas.
    Para dar vida a un retrato, lee antes <a href="/guias/animar-una-foto-con-ia">animar una foto con IA</a>.
</p>
HTML,
        'faq' => [
            '¿El generador hace el vídeo?' => 'No, escribe el texto que tienes que pegar en un generador de vídeo, como Gemini (con un plan de pago), Kling o Runway. El de «Guion de vídeo» sí se pega en un chat normal, como ChatGPT o Claude.',
            '¿Se puede usar Sora?' => 'Ya no. OpenAI cerró la web y la aplicación de Sora el 26 de abril de 2026. Los prompts de esta página sirven para otros generadores.',
            '¿Cuánto dura el vídeo que sale?' => 'Unos segundos por clip; el máximo depende de la herramienta y del plan. Para algo más largo se hacen varios planos y se unen.',
            '¿Puedo hacer el prompt a partir de un vídeo que me gusta?' => 'Sí, con una IA que admita vídeos o con una captura. Sube un fotograma, usa «Prompt desde una imagen» en el generador para imágenes y añade tú el movimiento de cámara.',
            '¿Puedo animar la foto de otra persona?' => 'Solo con su permiso. Y si publicas un vídeo que parece real, avisa de que está hecho con IA: las redes lo piden y en la Unión Europea hay casos en los que es obligatorio.',
        ],
    ],

    'mejorador' => [
        'route' => 'prompt-generator.improver',
        'path' => '/mejorador-de-prompts',
        'updated' => '2026-12-25',
        'name' => 'Mejorador de prompts',
        'title' => 'Mejorador de prompts gratis: mira qué le falta',
        'description' => 'Pega tu prompt y mira al momento qué le falta: contexto, formato, tono o límites. Complétalo y cópialo mejorado para ChatGPT, Claude o Gemini. Gratis.',
        'h1' => 'Mejorador de prompts',
        'lead' => 'Pega el tuyo y te decimos al momento qué le falta para que la IA acierte. Complétalo y copia la versión mejorada.',
        'card' => 'Pega un prompt que ya tienes y mira qué le falta.',
        'cases' => ['mejorar-mi-prompt', 'mejorar-prompt-de-imagen'],
        'examples' => ['mejorar-mi-prompt', 'mejorar-prompt-de-imagen'],
        'body' => <<<'HTML'
<h2 id="que-mira">Qué mira en tu prompt</h2>
<p>Seis cosas que, cuando faltan, la IA rellena por su cuenta:</p>
<ul>
    <li><strong>Contexto.</strong> Sin él, contesta para una persona cualquiera. «Tienda de ropa infantil sin dinero para anuncios» cambia la respuesta entera.</li>
    <li><strong>Para quién es.</strong> No se explica igual a un cliente que a tu jefa.</li>
    <li><strong>Forma.</strong> Si quieres una tabla, pídela. Si no, saldrán párrafos.</li>
    <li><strong>Extensión.</strong> Un tope de palabras o de puntos evita la mitad del relleno.</li>
    <li><strong>Tono.</strong> Por defecto suena a folleto.</li>
    <li><strong>Límites.</strong> Lo que no debe hacer: inventar datos, usar tecnicismos, cambiar algo que ya está bien.</li>
</ul>
<p>El mejorador busca palabras, no entiende el texto. Puede decirte que falta algo que ya has explicado de otra forma: úsalo como una lista para repasar, no como una nota.</p>

<h2 id="sigue-fallando">Si el prompt está completo y la respuesta sigue sin servir</h2>
<figure>
<table>
    <thead><tr><th>Qué pasa</th><th>Qué probar</th></tr></thead>
    <tbody>
        <tr><td>La respuesta es genérica</td><td>Pega un ejemplo de algo que te guste y di «con este estilo». Un ejemplo vale más que tres adjetivos.</td></tr>
        <tr><td>Se inventa datos</td><td>Pega tú la fuente y añade «usa solo esto; si no está, dilo».</td></tr>
        <tr><td>Se salta una instrucción</td><td>Quita las que sobren y pon esa al final, en una línea sola.</td></tr>
        <tr><td>Cada vez contesta peor</td><td>La conversación es demasiado larga. Abre un chat nuevo y empieza con un resumen: <a href="/guias/ventana-de-contexto-conversaciones-largas">por qué ocurre</a>.</td></tr>
        <tr><td>Aciertas, pero lo repites cada semana</td><td>Guárdalo como instrucción fija: <a href="/guias/gpts-proyectos-y-skills">GPT, proyecto o skill</a>.</td></tr>
    </tbody>
</table>
</figure>
<p>¿Prefieres que lo reescriba la propia IA? Marca «Que lo reescriba primero», o usa este <a href="/skills/prompt-para-mejorar-tus-prompts-en-chatgpt-claude-o-gemini">prompt para mejorar tus prompts</a>, que te hace preguntas antes. Y si quieres aprender a escribirlos, la guía <a href="/guias/como-escribir-prompts-efectivos">cómo escribir prompts efectivos</a> va paso a paso.</p>
HTML,
        'faq' => [
            '¿El mejorador usa inteligencia artificial?' => 'No. Comprueba si tu prompt menciona seis cosas y añade lo que elijas con frases ya escritas. Por eso es gratis, funciona al momento y no necesita registro.',
            '¿Guardáis mi prompt?' => 'No. El texto se queda en tu navegador y no se envía a ia-skills. Solo contamos cuántas veces se pulsan los botones. Si usas «Abrir en…», el texto va a la herramienta que elijas.',
            '¿Sirve para ChatGPT, Claude, Gemini y Copilot?' => 'Sí. Lo que mejora un prompt es lo mismo en todos: decir qué quieres, con qué datos, para quién y con qué forma.',
            '¿Un prompt más largo es mejor?' => 'No por ser largo. Es mejor si lo que añades cambia la respuesta. Las cortesías y las explicaciones de por qué es importante no la cambian.',
            '¿También mejora prompts de imágenes?' => 'Sí. Elige «Mejorar un prompt de imagen»: mira si dices el estilo, la luz, el encuadre, los colores, el formato y lo que no quieres que salga.',
        ],
    ],
];
