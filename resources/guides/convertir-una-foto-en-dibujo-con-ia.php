<?php

return [
    'title' => 'Convertir una foto en dibujo con IA: caricatura, anime, acuarela o lápiz sin perder el parecido',
    'navTitle' => 'Convertir una foto en dibujo con IA',
    'seoTitle' => 'Convertir una foto en dibujo con IA, paso a paso',
    'description' => 'Cómo pasar una foto a dibujo con ChatGPT, Gemini o Canva: qué foto elegir, cómo pedir el estilo, cómo conservar el parecido y qué hacer con fotos de otros.',
    'excerpt' => 'Subir una foto y pedir «hazla dibujo» funciona a veces. Para que la persona siga siendo reconocible y el estilo sea el que tenías en la cabeza hace falta elegir bien la foto, nombrar el estilo con precisión y corregir por partes en lugar de empezar de cero.',
    'category' => 'Práctica',
    'published' => '2026-10-21',
    'updated' => '2026-10-21',
    'readingMinutes' => 8,
    'words' => 1340,
    'about' => 'Transformación de fotografías en ilustraciones, caricaturas y otros estilos de dibujo con generadores de imágenes de inteligencia artificial',
    'related' => ['editar-fotos-con-ia', 'crear-un-avatar-con-ia', 'dibujos-para-colorear-con-ia', 'crear-imagenes-con-ia', 'imagenes-con-ia-derechos-y-uso-comercial', 'mejorar-calidad-de-una-foto-con-ia'],
    'toc' => [
        'herramientas' => 'Qué herramienta usar',
        'foto' => 'La foto de partida decide la mitad',
        'estilo' => 'Cómo pedir el estilo',
        'parecido' => 'Conservar el parecido',
        'usos' => 'Usos que funcionan bien',
        'cuidado' => 'Fotos de otras personas y privacidad',
    ],
    'faq' => [
        '¿Qué IA convierte mejor una foto en dibujo?' => 'Los generadores de imagen integrados en ChatGPT y Gemini son hoy los que mejor entienden una petición escrita y mantienen la composición de la foto original. Canva y otros editores tienen filtros de un clic que son más rápidos pero menos flexibles. Lo más práctico es probar la misma foto en dos herramientas y quedarte con la que conserve mejor la cara.',
        '¿Se puede hacer gratis?' => 'Sí. Las versiones gratuitas de ChatGPT, Gemini y Canva permiten generar algunas imágenes al día. El límite suele bastar para un retrato o un regalo; si vas a convertir muchas fotos, como las de un álbum entero, notarás el tope enseguida.',
        '¿Por qué la persona no se parece en el dibujo?' => 'Normalmente por tres motivos: la foto es pequeña o está borrosa, la cara sale de lado o muy lejos, o el estilo pedido exagera rasgos, como pasa con el anime o la caricatura. Usa una foto nítida y de frente, pide expresamente que conserve los rasgos y, si algo falla, corrige solo eso en la misma conversación.',
        '¿Puedo pedir el estilo de un estudio o de un dibujante concreto?' => 'Muchas herramientas rechazan o rebajan las peticiones que nombran a artistas vivos o estudios con estilos reconocibles, y además el resultado queda en una zona dudosa si lo vas a publicar. Funciona mejor describir el estilo con palabras: colores suaves, línea fina, fondos pintados a mano, ojos grandes.',
        '¿Puedo imprimir el dibujo en grande?' => 'Las imágenes generadas suelen salir a una resolución pensada para pantalla. Para una lámina o un lienzo, amplíala antes con un reescalador y exporta a 300 ppp. Por debajo de eso, en tamaños grandes se notan bordes blandos y manchas.',
    ],
    'ctaTitle' => 'Instrucciones listas para ilustrar',
    'ctaBody' => 'Tienes el prompt listo para <a href="/skills/prompt-para-convertir-una-foto-en-pixel-art-de-videojuego-retro-con-chatgpt">convertir una foto en pixel art</a>. En el <a href="/skills">catálogo de skills</a> hay instrucciones para generar ilustraciones con un estilo constante, preparar imágenes para redes y retocar fotos, muchas pensadas para <a href="/profesiones/diseno">diseño</a> y <a href="/profesiones/marketing">marketing</a>.',
    'body' => <<<'HTML'
<p>Convertir una foto en dibujo es de las cosas que más se le piden a la IA: un retrato de la familia en estilo acuarela, la mascota en dibujo animado, una caricatura para una despedida o la foto de perfil en anime. El problema habitual no es que el dibujo quede feo, sino que la persona deja de parecerse a sí misma. Esta guía explica cómo evitarlo, qué foto elegir y cómo describir el estilo para que salga lo que imaginabas.</p>

<h2 id="herramientas">Qué herramienta usar</h2>

<p>Hay dos tipos de herramienta y conviene saber cuál necesitas:</p>

<ul>
    <li><strong>Asistentes con generador de imagen</strong>, como ChatGPT o Gemini. Subes la foto, escribes lo que quieres y puedes pedir cambios en la misma conversación. Son los más flexibles: cualquier estilo, cambios de fondo, añadir objetos.</li>
    <li><strong>Filtros de estilo</strong> de editores como Canva o de aplicaciones de móvil. Un clic y listo, pero solo con los estilos que traen y con poco control sobre el resultado.</li>
</ul>

<p>Para un retrato que te importe, empieza con un asistente. Para convertir veinte fotos de un viaje en el mismo estilo rápido, un filtro te ahorra tiempo. La guía de <a href="/guias/editar-fotos-con-ia">editar fotos con IA</a> repasa el resto de retoques que se pueden hacer antes o después.</p>

<h2 id="foto">La foto de partida decide la mitad</h2>

<p>La IA dibuja a partir de lo que ve. Si la cara ocupa cuarenta píxeles en una foto de grupo, se inventará el resto. Antes de subirla:</p>

<ul>
    <li><strong>Cara grande y de frente o tres cuartos.</strong> Recorta la foto para que la persona ocupe buena parte del encuadre. Los perfiles puros y las caras medio tapadas son los que peor salen.</li>
    <li><strong>Luz uniforme.</strong> Las sombras fuertes se convierten en manchas o en rasgos que no existen.</li>
    <li><strong>Nítida.</strong> Si la foto está borrosa o es antigua, mejórala primero; en <a href="/guias/mejorar-calidad-de-una-foto-con-ia">mejorar la calidad de una foto con IA</a> y <a href="/guias/restaurar-fotos-antiguas-con-ia">restaurar fotos antiguas con IA</a> se explica cómo.</li>
    <li><strong>Pocas personas.</strong> Con una o dos funciona bien. A partir de cuatro, es frecuente que mezcle rasgos entre ellas o que cambie a alguien de sitio.</li>
</ul>

<h2 id="estilo">Cómo pedir el estilo</h2>

<p>«Hazla dibujo» deja demasiado al azar. Lo que funciona es nombrar el estilo con palabras concretas y decir qué debe quedarse igual. Una plantilla:</p>

<blockquote>«Convierte esta foto en [ESTILO]. Mantén la misma pose, la misma ropa, el mismo encuadre y los rasgos de la cara: forma de los ojos, nariz, peinado y expresión. Fondo: [IGUAL QUE EN LA FOTO / LISO DE COLOR / UN PAISAJE]. No añadas texto.»</blockquote>

<p>Algunas formas de describir los estilos más pedidos:</p>

<ul>
    <li><strong>Acuarela</strong>: «acuarela suave sobre papel, colores diluidos, bordes que se difuminan, fondo blanco con manchas de color».</li>
    <li><strong>Lápiz</strong>: «dibujo a lápiz de grafito, sombreado con trazos, sin color, aspecto de boceto en un cuaderno».</li>
    <li><strong>Dibujo animado</strong>: «ilustración de dibujos animados, línea negra gruesa, colores planos y vivos, formas redondeadas».</li>
    <li><strong>Anime</strong>: «ilustración estilo anime, ojos grandes y expresivos, pelo con mechones definidos, colores luminosos, fondo pintado a mano».</li>
    <li><strong>Caricatura</strong>: «caricatura amable, cabeza grande y cuerpo pequeño, exagera un poco la sonrisa y el peinado, sin burlarse de ningún rasgo».</li>
    <li><strong>Óleo</strong>: «retrato al óleo, pinceladas visibles, luz cálida lateral, fondo oscuro».</li>
</ul>

<p>Si no sabes qué estilo quieres, pide primero cuatro versiones pequeñas en estilos distintos y elige. Para describir estilos con más precisión, la guía de <a href="/guias/prompts-para-diseno-grafico">peticiones para diseño gráfico</a> tiene un vocabulario útil.</p>

<h2 id="parecido">Conservar el parecido</h2>

<p>Cuando el resultado casi está pero la persona no se reconoce, no generes de nuevo desde cero: pierdes lo que ya estaba bien. Pide el cambio concreto en la misma conversación:</p>

<ul>
    <li>«Mantén todo igual, pero los ojos más parecidos a la foto original: más rasgados y algo más juntos».</li>
    <li>«Su pelo es más corto y ondulado, como en la foto».</li>
    <li>«Ha quedado más joven de lo que es; respeta la edad de la foto».</li>
</ul>

<p>Tres errores que se repiten: la IA tiende a rejuvenecer, a cambiar el color de ojos y a «embellecer» rasgos hasta que la cara pierde personalidad. Dilo expresamente en la primera petición: «no la rejuvenezcas ni cambies sus rasgos». Los estilos que exageran, como el anime o la caricatura, siempre se alejan algo más; si el parecido es lo importante, la acuarela, el lápiz y el óleo lo conservan mejor.</p>

<p>Si vas a usar el mismo personaje en varias imágenes, por ejemplo en una historia, guarda el mejor resultado y adjúntalo como referencia en cada petición. El método completo está en <a href="/guias/crear-un-comic-con-ia">crear un cómic con IA</a> y en <a href="/guias/crear-un-avatar-con-ia">crear un avatar con IA</a>.</p>

<h2 id="usos">Usos que funcionan bien</h2>

<ul>
    <li><strong>Regalos</strong>: un retrato de pareja, de los abuelos o de la mascota en acuarela, enmarcado o en una taza. Para imprimirlo, amplía la imagen y exporta a 300 ppp. Si es para el 14 de febrero, en <a href="/guias/san-valentin-con-ia">San Valentín con IA</a> hay más ideas.</li>
    <li><strong>Láminas para colorear</strong>: pide «solo contornos en línea negra, sin sombras ni color, fondo blanco» y tendrás la foto familiar convertida en un dibujo para pintar. Más detalles en <a href="/guias/dibujos-para-colorear-con-ia">dibujos para colorear con IA</a>.</li>
    <li><strong>Invitaciones y tarjetas</strong>: los protagonistas en dibujo animado quedan bien en una invitación de cumpleaños o boda, como se explica en <a href="/guias/hacer-invitaciones-con-ia">hacer invitaciones con IA</a>.</li>
    <li><strong>Foto de perfil</strong>: un retrato ilustrado distingue en redes, aunque para un perfil profesional suele ser mejor una foto real; ver <a href="/guias/foto-de-perfil-profesional-con-ia">foto de perfil profesional con IA</a>.</li>
    <li><strong>Tu casa o tu calle</strong>: las fotos de edificios y paisajes se convierten muy bien en acuarela o en dibujo a tinta, y no tienen el problema del parecido.</li>
</ul>

<h2 id="cuidado">Fotos de otras personas y privacidad</h2>

<p>Al subir una foto a un asistente, la foto sale de tu móvil. Revisa en la configuración si la herramienta usa tus imágenes para entrenar y desactívalo si puedes. Con fotos de menores, piensa dos veces si hace falta subirlas y, si lo haces, que sea a una cuenta con esa opción desactivada.</p>

<p>Con fotos de otras personas, pide permiso antes de publicar el dibujo. Una caricatura graciosa para ti puede no serlo para quien sale en ella, y convertir a alguien en un personaje sin su consentimiento puede acabar en un problema serio. Las herramientas rechazan además, con razón, transformar fotos de personas reales en escenas comprometidas; la guía de <a href="/guias/estafas-con-ia-deepfakes-y-suplantacion">estafas y suplantaciones con IA</a> explica por qué.</p>

<p>Si quieres vender los dibujos o usarlos en tu negocio, consulta antes <a href="/guias/imagenes-con-ia-derechos-y-uso-comercial">derechos de las imágenes con IA</a>: la foto original tiene su propio autor, y una imagen generada solo con IA no siempre está protegida.</p>
HTML,
];
