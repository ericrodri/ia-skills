<?php

return [
    'title' => 'Crear música con IA: canciones, descargas y qué puedes publicar',
    'navTitle' => 'Crear música con IA',
    'seoTitle' => 'Crear música con IA: Suno, Udio, descargas y derechos',
    'description' => 'Cómo crear canciones con IA, cuántas puedes descargar con cada plan, cómo pedir el estilo y la letra, y qué puedes publicar o usar en un negocio.',
    'excerpt' => 'Hoy basta una frase para tener una canción con voz, letra y producción. Lo difícil ya no es generarla, sino saber si puedes subirla a Spotify o ponerla en un anuncio. Aquí va el proceso y las reglas.',
    'category' => 'Herramientas',
    'published' => '2026-10-02',
    'updated' => '2027-01-01',
    'readingMinutes' => 10,
    'words' => 1585,
    'about' => 'Generación de música y canciones con inteligencia artificial y sus condiciones de uso comercial',
    'related' => ['crear-un-podcast-con-ia', 'imagenes-con-ia-derechos-y-uso-comercial', 'video-y-audio-con-ia-en-el-trabajo', 'ia-para-redes-sociales', 'crear-imagenes-con-ia', 'herramientas-de-ia-gratis'],
    'toc' => [
        'que-hay' => 'Qué se puede hacer hoy',
        'herramientas' => 'Las herramientas y en qué se diferencian',
        'descargar' => 'Descargar la canción: qué deja cada plan',
        'pedir' => 'Cómo pedir una canción que no suene genérica',
        'letra' => 'La letra: escríbela tú',
        'derechos' => 'Derechos: lo que decide tu plan',
        'publicar' => 'Publicar en Spotify, YouTube o en un anuncio',
    ],
    'faq' => [
        '¿Qué IA sirve para crear música?' => 'Las más conocidas para canciones completas con voz son Suno y Udio: escribes una descripción del estilo y, si quieres, la letra, y devuelven una pista terminada. Si quieres guardar la canción, elige Suno: Udio tiene las descargas desactivadas. Para música instrumental de fondo hay generadores específicos, y algunos editores de vídeo ya incluyen el suyo. Para producir tú mismo, existen herramientas que separan pistas, masterizan o sugieren acordes.',
        '¿Crear música con IA es gratis?' => 'Sí, para uso personal. Suno da 50 créditos al día sin pagar y deja descargar hasta 7 canciones en total, no al mes. Para usarlas en un negocio o descargar más necesitas un plan de pago, desde 9 € al mes (impuestos aparte) a 1 de enero de 2027.',
        '¿Cómo descargo una canción de Suno?' => 'Desde tu biblioteca o desde el menú de la propia canción. Con el plan gratuito puedes descargar hasta 7 en total, solo para uso personal, y no se renuevan. El plan Pro incluye 20 al mes; el Premier, 60, y el Platinum, 120. Las que no gastas no se acumulan. Desconfía de las webs que prometen bajarlas sin pagar: no te dan derecho a usar la canción.',
        '¿Puedo subir a Spotify una canción hecha con IA?' => 'Las distribuidoras aceptan música generada con IA siempre que tengas derecho a explotarla comercialmente, lo que en la práctica exige haberla creado con un plan de pago. Muchas plataformas piden declarar el uso de IA y retiran contenido que imita la voz de artistas reales o que se sube en masa para captar reproducciones.',
        '¿De quién son los derechos de una canción hecha con IA?' => 'Hay dos capas. Por contrato, la herramienta te cede la titularidad si pagas, y se la queda si usas el plan gratuito. Por ley, en España y en la UE la propiedad intelectual protege creaciones humanas, así que lo generado sin aportación creativa tuya difícilmente tiene protección propia. La letra que escribas tú sí está protegida.',
        '¿Puedo pedir a la IA que imite a un cantante famoso?' => 'No conviene. Las herramientas suelen bloquear los nombres de artistas, y aunque consigas un parecido, usar la voz o el estilo reconocible de una persona real sin permiso puede vulnerar sus derechos de imagen y acabar en una retirada o una reclamación. Describe el género, la época y el tipo de voz en lugar del nombre.',
    ],
    'ctaTitle' => 'Prompts para contenido creativo',
    'ctaBody' => 'En el <a href="/skills">catálogo de skills</a> hay instrucciones para guiones, campañas y redes sociales. Mira las de <a href="/profesiones/marketing">marketing</a> o <a href="/profesiones/diseno">diseño</a> y adapta la que te sirva.',
    'body' => <<<'HTML'
<p>Hace dos años, la música hecha con IA sonaba a experimento. Hoy escribes «balada pop en español, voz femenina, piano y cuerdas, sobre volver a casa en verano» y en menos de un minuto tienes dos versiones con estrofas, estribillo y una producción que pasa por profesional en unos auriculares normales. Generar ya no es lo difícil. Lo difícil es saber qué puedes hacer con lo generado, y ahí es donde se equivoca casi todo el mundo.</p>

<h2 id="que-hay">Qué se puede hacer hoy</h2>

<p>Bajo el mismo nombre conviven usos muy distintos:</p>

<ul>
    <li><strong>Canciones completas con voz.</strong> Describes estilo y letra, y la herramienta lo produce todo. Es lo que más se busca y lo que más dudas legales genera.</li>
    <li><strong>Música instrumental de fondo.</strong> Para vídeos, pódcast, presentaciones o una tienda. Aquí las condiciones de uso suelen ser más claras.</li>
    <li><strong>Ayuda a la producción.</strong> Separar voz e instrumentos de una grabación, masterizar, limpiar ruido o proponer acordes. La música sigue siendo tuya; la IA hace de técnico.</li>
</ul>

<p>Si lo que necesitas es voz hablada, doblaje o subtítulos, eso está en la guía de <a href="/guias/video-y-audio-con-ia-en-el-trabajo">vídeo y audio con IA en el trabajo</a>.</p>

<h2 id="herramientas">Las herramientas y en qué se diferencian</h2>

<p>Para canciones con voz, las dos referencias son <strong>Suno</strong> y <strong>Udio</strong>. Las dos funcionan igual por fuera: una descripción, una letra opcional y dos o más versiones para elegir. Las diferencias que importan no están en la calidad del sonido, que cambia con cada versión, sino en tres cosas:</p>

<ol>
    <li><strong>Qué te dejan hacer con la canción</strong> en cada plan (lo vemos abajo).</li>
    <li><strong>Si puedes descargarla</strong> en buena calidad y por pistas separadas, imprescindible si vas a mezclarla o editarla.</li>
    <li><strong>Si permiten editar</strong> un fragmento sin regenerar todo: cambiar una estrofa, alargar el final o sustituir la voz.</li>
</ol>

<p>Hoy la segunda es la que decide, porque las dos han recortado las descargas. Lo vemos en el apartado siguiente.</p>

<p>Ambas han tenido pleitos con las grandes discográficas por cómo entrenaron sus modelos, y han empezado a cerrar acuerdos de licencia con ellas. Eso cambia sus condiciones cada pocos meses, así que lee los términos vigentes el día que vayas a publicar, no los que viste en un vídeo de hace un año.</p>

<h2 id="descargar">Descargar la canción: qué deja cada plan</h2>

<p>Hasta hace poco, lo normal era crear la canción y bajarte el archivo sin más. Ahora hay un tope. Esto es lo que mostraban las páginas oficiales de <a href="https://suno.com/pricing" rel="noopener" target="_blank">Suno</a> y <a href="https://help.udio.com/en/articles/12683565-changes-associated-with-the-universal-music-group-umg-partnership" rel="noopener" target="_blank">Udio</a> el 1 de enero de 2027, con los precios mensuales antes de impuestos:</p>

<table>
    <thead>
        <tr><th>Plan</th><th>Precio al mes</th><th>Descargas</th><th>Uso comercial</th></tr>
    </thead>
    <tbody>
        <tr><td>Suno gratis</td><td>0 €</td><td>Hasta 7 en total, no se renuevan</td><td>No</td></tr>
        <tr><td>Suno Pro</td><td>9 €</td><td>20 al mes</td><td>Sí</td></tr>
        <tr><td>Suno Premier</td><td>28 €</td><td>60 al mes</td><td>Sí</td></tr>
        <tr><td>Udio (todos los planes)</td><td>Desde 0 $</td><td>Desactivadas</td><td>No puedes sacarla de la web</td></tr>
    </tbody>
</table>

<p>El tope de las 7 descargas gratuitas está en la <a href="https://help.suno.com/en/articles/13926209" rel="noopener" target="_blank">ayuda de Suno</a>. Cada canción cuenta una sola vez, aunque la bajes en varios formatos.</p>

<p>Para una canción de cumpleaños te basta el plan gratuito: escucha todas las versiones y descarga solo la buena, o comparte el enlace. Si es para un anuncio, un negocio o una plataforma de música, cuenta con un mes de pago y créala después de suscribirte.</p>

<h2 id="pedir">Cómo pedir una canción que no suene genérica</h2>

<p>El fallo típico es pedir «una canción alegre» y recibir exactamente eso: algo alegre que podría ser cualquier cosa. Funciona mejor describir como lo haría un productor:</p>

<ul>
    <li><strong>Género y época:</strong> «rumba catalana de los setenta», «indie pop de los 2010», «bolero con arreglo moderno».</li>
    <li><strong>Instrumentos:</strong> «guitarra española, palmas y bajo eléctrico», en vez de «instrumentos acústicos».</li>
    <li><strong>Voz:</strong> grave o aguda, rasgada o limpia, en solitario o con coros.</li>
    <li><strong>Tempo y energía:</strong> «lenta, que crezca en el último estribillo».</li>
    <li><strong>Estructura:</strong> muchas herramientas aceptan marcas como [Estrofa], [Estribillo] o [Puente] dentro de la letra.</li>
    <li><strong>Letras con un género muy marcado:</strong> para un <a href="/skills/prompt-para-hacer-un-corrido-con-ia-la-letra-de-una-historia-real-y-la-musica-para-regalar">corrido</a> o para la <a href="/guias/carnaval-con-ia">letra de una chirigota</a> hay prompts aparte.</li>
</ul>

<p>Genera varias versiones, quédate con la mejor base y retoca por partes. Es el mismo método que en la guía de <a href="/guias/crear-imagenes-con-ia">crear imágenes con IA</a>: describir con precisión y repetir sobre lo que ya funciona, en vez de empezar de cero cada vez.</p>

<h2 id="letra">La letra: escríbela tú</h2>

<p>Las letras que generan estas herramientas cumplen, pero tiran de tópicos: corazones, noches eternas y rimas previsibles. Hay dos buenas razones para escribirla tú, aunque te ayudes de un asistente como ChatGPT o Claude para buscar rimas o ajustar la métrica:</p>

<ul>
    <li><strong>Suena mejor.</strong> Un detalle concreto («el autobús de las siete», «la persiana de la tienda de tu padre») hace más por una canción que diez metáforas genéricas.</li>
    <li><strong>Es tuya legalmente.</strong> La letra que escribes es una obra protegida por la propiedad intelectual. La música generada, como verás ahora, lo tiene mucho menos claro.</li>
</ul>

<h2 id="derechos">Derechos: lo que decide tu plan</h2>

<p>Aquí está la parte que conviene leer despacio. Hay dos preguntas distintas que se suelen mezclar:</p>

<p><strong>1. ¿Qué te permite el contrato?</strong> Lo habitual en estas herramientas es que, con el plan gratuito, la canción solo pueda usarse sin fines comerciales y la empresa conserve la titularidad. Con un plan de pago, te ceden la titularidad y puedes venderla, distribuirla y monetizarla. Ojo con dos detalles: el permiso depende del plan que tenías <em>cuando la creaste</em>, no del que tengas después, y suelen no ofrecer garantía de que el resultado no se parezca a algo existente.</p>

<p><strong>2. ¿Qué protege la ley?</strong> En España y en el resto de la UE, la propiedad intelectual protege creaciones humanas. Una canción generada a partir de una frase difícilmente tiene autor en sentido legal. En la práctica, eso significa que otra persona podría reutilizarla y te costaría impedirlo. Cuanto más pongas tú (letra, melodía, arreglos, edición), más sólida es tu posición.</p>

<p>El razonamiento es el mismo que con las imágenes, y lo explicamos con más detalle en <a href="/guias/imagenes-con-ia-derechos-y-uso-comercial">imágenes con IA: derechos y uso comercial</a>.</p>

<h2 id="publicar">Publicar en Spotify, YouTube o en un anuncio</h2>

<p>Antes de publicar, repasa esta lista:</p>

<ol>
    <li><strong>Plan de pago al crearla.</strong> Si la hiciste con el gratuito, regenera con un plan de pago antes de monetizarla.</li>
    <li><strong>Sin voces ni nombres de artistas reales.</strong> Imitar a un cantante reconocible es la vía más rápida a una retirada o una reclamación. Además, puede entrar en el terreno de las <a href="/guias/estafas-con-ia-deepfakes-y-suplantacion">suplantaciones con IA</a>.</li>
    <li><strong>Declara el uso de IA</strong> si la distribuidora o la plataforma lo pide. Muchas ya lo hacen, y el Reglamento europeo de IA exige etiquetar ciertos contenidos sintéticos.</li>
    <li><strong>Nada de subidas masivas.</strong> Las plataformas de streaming persiguen las cuentas que suben cientos de pistas generadas para captar reproducciones, y retienen los pagos.</li>
    <li><strong>Para un anuncio o un cliente,</strong> guarda una copia de las condiciones del plan con la fecha. Si alguien pregunta dentro de un año, tendrás con qué responder.</li>
</ol>

<p>Para música de fondo en vídeos de redes sociales, muchas veces es más sencillo usar la biblioteca de la propia plataforma o un banco de música con licencia clara. La IA compensa cuando necesitas algo a medida: una sintonía, un jingle con el nombre de tu marca o una canción para un evento. Ideas para encajarlo en tu calendario de publicaciones hay en la guía de <a href="/guias/ia-para-redes-sociales">IA para redes sociales</a>.</p>
HTML,
];
