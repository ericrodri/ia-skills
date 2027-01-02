<?php

return [
    'title' => 'Cómo pasar de ChatGPT a Claude o Gemini sin perder tu memoria ni tus chats',
    'navTitle' => 'Pasar de ChatGPT a Claude o Gemini',
    'seoTitle' => 'Pasar de ChatGPT a Claude o Gemini: memoria y chats',
    'description' => 'Cómo llevar tu memoria, tus chats y tus proyectos de ChatGPT a Claude o Gemini, con el prompt para copiar y lo que en España todavía no se puede hacer.',
    'excerpt' => 'Cambiar de asistente da pereza porque ChatGPT ya te conoce. La buena noticia es que casi todo lo que sabe de ti cabe en una página que puedes llevarte. La mala, que el importador de Gemini no funciona en España.',
    'category' => 'Herramientas',
    'published' => '2027-01-02',
    'updated' => '2027-01-02',
    'readingMinutes' => 10,
    'words' => 1698,
    'about' => 'Trasladar la memoria, las conversaciones y los proyectos de ChatGPT a Claude o a Gemini',
    'related' => ['claude-vs-chatgpt-para-trabajar', 'memoria-e-historial-de-chatgpt', 'como-usar-claude', 'chatgpt-vs-gemini', 'como-usar-gemini', 'vale-la-pena-pagar-chatgpt-plus', 'gpts-proyectos-y-skills'],
    'toc' => [
        'que-se-puede' => 'Qué te puedes llevar y qué no',
        'prompt' => 'El prompt para sacar tu memoria de ChatGPT',
        'claude' => 'Pasar la memoria a Claude',
        'gemini' => 'Pasar la memoria a Gemini desde España',
        'chats' => 'Llevarte las conversaciones',
        'proyectos' => 'Proyectos, GPT e instrucciones',
        'cancelar' => 'Antes de cancelar ChatGPT',
    ],
    'faq' => [
        '¿Se puede pasar la memoria de ChatGPT a Claude?' => 'Sí, y Claude tiene una función para eso, también en el plan gratuito. Pides a ChatGPT que escriba lo que sabe de ti, copias la respuesta y la pegas en Claude, en Configuración, dentro del apartado de memoria, con el botón de importar. Se hace desde la web o la aplicación de ordenador, no desde el móvil.',
        '¿Se pueden pasar los chats de ChatGPT a Gemini en España?' => 'Con el importador de Google, no: su página de ayuda dice que no está disponible en el Espacio Económico Europeo, el Reino Unido ni Suiza. Lo que sí puedes hacer es pegar tu resumen en «Tus instrucciones para Gemini» y subir a mano las conversaciones que te importen.',
        '¿Claude puede importar todo mi historial de ChatGPT?' => 'No como historial. La importación de Claude es de memoria, no de conversaciones. Las que necesites puedes pegarlas o subirlas a un proyecto como documentos de consulta.',
        '¿Cuánto tarda ChatGPT en enviar mis datos exportados?' => 'OpenAI avisa de que puede tardar hasta siete días. Cuando llega el enlace, caduca a las 24 horas, así que pídelo cuando vayas a poder descargarlo. Los chats que borraste antes no vienen.',
        '¿Pierdo algo si cancelo ChatGPT Plus?' => 'Cancelar corta la renovación, no la cuenta: conservas el plan hasta el final del periodo pagado y después pasas al gratuito, con tu historial. Borrar la cuenta es otra cosa, y eso sí elimina los chats.',
        '¿Y para volver de Claude a ChatGPT?' => 'Claude permite exportar su memoria desde la configuración, o puedes pedirle que te la escriba en el chat. ChatGPT no tiene un importador de otras IA: pega el resumen en las instrucciones personalizadas y pídele que recuerde lo importante.',
    ],
    'ctaTitle' => 'Estrena el nuevo asistente con algo útil',
    'ctaBody' => 'Un prompt bien escrito funciona igual en los tres, y es lo único que no tienes que migrar. Tienes los de tu oficio en <a href="/profesiones">profesiones</a> y el resto en el <a href="/skills">catálogo</a>.',
    'body' => <<<'HTML'
<p>Llevas un año con ChatGPT. Sabe a qué te dedicas, cómo quieres los correos y qué le has corregido veinte veces. Ahora quieres probar Claude o Gemini y lo que te frena es empezar de cero.</p>

<p>No hace falta. Lo que un asistente sabe de ti cabe en una página de texto, y el texto se copia. Lo que no viaja tan bien es el historial completo, y ahí conviene saber qué se puede hacer y qué no <strong>desde España</strong>, porque varias guías cuentan pasos que aquí no aparecen.</p>

<h2 id="que-se-puede">Qué te puedes llevar y qué no</h2>

<figure>
<table>
    <thead>
        <tr><th>Qué</th><th>A Claude</th><th>A Gemini (en España)</th></tr>
    </thead>
    <tbody>
        <tr><td>Lo que sabe de ti (memoria)</td><td>Sí, con su importador</td><td>Sí, a mano, en las instrucciones</td></tr>
        <tr><td>Instrucciones personalizadas</td><td>Sí, copiar y pegar</td><td>Sí, copiar y pegar</td></tr>
        <tr><td>Historial completo de chats</td><td>No hay importador de chats</td><td>No: el importador de Google no funciona en la UE</td></tr>
        <tr><td>Un chat concreto</td><td>Sí, como texto o archivo</td><td>Sí, como texto o archivo</td></tr>
        <tr><td>Proyectos</td><td>Se rehacen en Proyectos</td><td>Se rehacen en una habilidad o un cuaderno</td></tr>
        <tr><td>GPT que hayas creado</td><td>Solo sus instrucciones y archivos</td><td>Solo sus instrucciones y archivos</td></tr>
    </tbody>
</table>
</figure>

<p>Si solo vas a hacer una cosa, haz la primera. La memoria es casi todo lo que notas cuando dices «me conoce», y se pasa en un rato.</p>

<h2 id="prompt">El prompt para sacar tu memoria de ChatGPT</h2>

<p>Abre un chat nuevo en ChatGPT, con la memoria activada, y pega esto:</p>

<pre><code>Voy a empezar a usar también otro asistente y quiero llevarme lo que sabes de mí. Revisa tus recuerdos guardados, mis instrucciones personalizadas y lo que recuerdes de conversaciones anteriores, y escríbelo todo en un solo bloque de texto, en español, con estos apartados:

1. Quién soy: a qué me dedico, en qué sector, con qué nivel de experiencia.
2. En qué estoy trabajando: cada proyecto, en qué punto está y las decisiones que ya he tomado.
3. Cómo quiero que me respondan: idioma, tono, longitud y formato, y lo que te he pedido que no hagas.
4. Herramientas, programas y formatos que uso.
5. Correcciones que te he hecho más de una vez.

Reglas:
- Si tienes mis palabras exactas, cópialas en vez de resumirlas.
- Si algo lo has deducido y no te lo he dicho yo, ponle delante (deducido).
- Si un apartado está vacío, escribe «nada». No rellenes.
- Deja fuera contraseñas, datos de salud, datos de dinero y datos de otras personas.</code></pre>

<p>Lee el resultado antes de llevártelo a ningún sitio. Casi siempre hay cosas caducadas (un proyecto que terminó en marzo, un puesto que ya no tienes) y alguna deducción equivocada. Borra todo lo que no quieras que sepa el siguiente. Es el mejor momento para hacer limpieza.</p>

<p>Si quieres comprobar que no se deja nada, compáralo con la lista que ves en ChatGPT, en Configuración, Personalización, al gestionar los recuerdos. Cómo funciona esa memoria por dentro está en <a href="/guias/memoria-e-historial-de-chatgpt">memoria e historial de ChatGPT</a>.</p>

<h2 id="claude">Pasar la memoria a Claude</h2>

<p>Claude tiene un importador, y está en todos los planes, también en el gratuito. Hay que hacerlo desde la web o desde la aplicación de ordenador:</p>

<ol>
    <li>Entra en <strong>Configuración</strong> y busca el apartado de memoria. Según la cuenta se llama «Tu Claude» o «Memoria».</li>
    <li>Pulsa <strong>Importar</strong>. Claude te enseña su propio prompt para que lo pegues en ChatGPT; puedes usar ese o el de arriba.</li>
    <li>Pega el texto que te dio ChatGPT y pulsa <strong>Añadir a memoria</strong>.</li>
    <li>Abre lo que ha aprendido sobre ti y revísalo.</li>
</ol>

<p>Anthropic avisa de dos cosas: la función es experimental, y la memoria de Claude se centra en temas de trabajo, así que puede dejar fuera detalles personales. Si echas algo en falta, díselo en un chat: «recuerda que…».</p>

<p>Para lo demás, desde qué plan elegir hasta qué son los proyectos, empieza por <a href="/guias/como-usar-claude">cómo usar Claude</a>.</p>

<h2 id="gemini">Pasar la memoria a Gemini desde España</h2>

<p>Google tiene una función para importar la memoria y los chats de otras IA, y es la que verás en muchos vídeos. El problema está en la letra pequeña de su ayuda: <strong>no está disponible en el Espacio Económico Europeo, el Reino Unido ni Suiza</strong>. Si vives en España y no encuentras el botón, no es culpa tuya. Para Latinoamérica, la ayuda de Google no pone ese límite.</p>

<p>Aquí se hace a mano, y el resultado es casi el mismo:</p>

<ol>
    <li>En gemini.google.com, abre <strong>Ajustes</strong> y entra en <strong>Contexto personal</strong>.</li>
    <li>Busca <strong>Tus instrucciones para Gemini</strong> y pulsa <strong>Añadir</strong>.</li>
    <li>Pega tu resumen por partes, una instrucción por tema: quién eres, cómo quieres las respuestas, en qué trabajas.</li>
</ol>

<p>Ir por partes tiene su lógica: cuando cambie un proyecto, editas esa línea y no el bloque entero. Escribe cada una como una orden («Responde siempre en español y sin listas salvo que las pida») y no como una descripción.</p>

<p>Si todavía no lo has usado mucho, mira antes <a href="/guias/como-usar-gemini">cómo usar Gemini</a>, y si dudas entre los dos, <a href="/guias/chatgpt-vs-gemini">ChatGPT o Gemini</a>.</p>

<h2 id="chats">Llevarte las conversaciones</h2>

<h3>Una conversación que quieres continuar</h3>

<p>No copies el chat entero: es largo, está lleno de intentos fallidos y el nuevo asistente se pierde. Pide al final de esa conversación un traspaso:</p>

<pre><code>Voy a seguir este trabajo con otro asistente que no ha visto nuestra conversación. Escribe un resumen de traspaso con:
1. Qué intento conseguir y para quién.
2. Lo que ya está decidido y por qué, para que no lo vuelva a discutir.
3. Lo que probamos y no funcionó.
4. La última versión completa del [texto / código / plan], sin recortar.
5. Lo que queda por hacer, en orden.
Escríbelo para alguien que empieza de cero. No añadas ideas nuevas.</code></pre>

<p>Pega el resultado en el asistente nuevo y pídele que te diga qué ha entendido antes de seguir. Si lo cuenta bien, el traspaso ha salido bien.</p>

<h3>Todo el historial, como copia de seguridad</h3>

<ol>
    <li>En ChatGPT, entra en Configuración, <strong>Controles de datos</strong>, <strong>Exportar datos</strong> y confirma.</li>
    <li>Espera el aviso. OpenAI dice que puede tardar hasta siete días.</li>
    <li>Descárgalo en cuanto llegue: el enlace caduca a las 24 horas.</li>
    <li>Descomprime el archivo y abre en el navegador la página <code>.html</code> que trae. Ahí puedes buscar y copiar cualquier conversación.</li>
</ol>

<p>Con las cuentas de empresa (Business y Enterprise) esta exportación no está disponible. Y un consejo: no subas el archivo completo a otra IA. Además de ser enorme, lleva todo lo que has contado en años, incluido lo que ya no recuerdas haber contado.</p>

<h2 id="proyectos">Proyectos, GPT e instrucciones</h2>

<p>Aquí no hay atajo, pero tampoco es mucho trabajo. Un proyecto de ChatGPT son tres cosas: unas instrucciones, unos archivos y unos chats. Copia las instrucciones, descarga los archivos y crea el equivalente:</p>

<ul>
    <li><strong>En Claude</strong>, un proyecto. Pega las instrucciones, sube los archivos y añade como documento el resumen de traspaso de los chats que importen.</li>
    <li><strong>En Gemini</strong>, una habilidad (lo que antes eran los Gems) si lo que usabas eran sobre todo instrucciones, o un cuaderno de <a href="/guias/gemini-notebook-antes-notebooklm">Gemini Notebook</a> si lo que pesaba eran los documentos.</li>
</ul>

<p>Los GPT personalizados ya no se pueden abrir: OpenAI los retiró el 11 de diciembre de 2026. Si habías creado alguno, sus instrucciones pueden venir en la exportación de datos, aunque OpenAI no lo garantiza. Si no están, se pueden reconstruir a partir de tus chats antiguos: lo explicamos en <a href="/guias/gpts-proyectos-y-skills">qué usar en lugar de los GPT</a>.</p>

<h2 id="cancelar">Antes de cancelar ChatGPT</h2>

<p>No canceles el mismo día. Usa los dos durante dos semanas, con tus tareas de verdad, y apunta cuál te obliga a corregir menos. Si al final te cambias, este es el orden:</p>

<ol>
    <li><strong>Pide la exportación</strong> y espera a tenerla descargada.</li>
    <li><strong>Cancela donde pagaste.</strong> Si fue en la web, desde la configuración de ChatGPT, en el apartado de facturación. Si fue en el iPhone, desde las suscripciones de tu cuenta de Apple. Si fue en Android, desde Google Play. Desinstalar la aplicación no cancela nada.</li>
    <li><strong>Deja la cuenta gratuita abierta</strong> un par de meses. Siempre aparece un chat que necesitabas.</li>
    <li><strong>Borra lo que no quieras dejar</strong>, o la cuenta entera, cuando estés seguro. Eso no tiene vuelta atrás.</li>
</ol>

<p>Al cancelar conservas el plan hasta el final del periodo pagado. Lo normal es que no devuelvan la parte que queda, aunque en la Unión Europea las condiciones de OpenAI recogen un plazo de 14 días desde la compra para desistir, con devolución proporcional a lo que no has usado.</p>

<p>Si todavía no tienes claro si el cambio te compensa, la comparación por tareas está en <a href="/guias/claude-vs-chatgpt-para-trabajar">Claude o ChatGPT para trabajar</a>, y lo que da cada plan de pago, en <a href="/guias/vale-la-pena-pagar-chatgpt-plus">¿vale la pena pagar ChatGPT Plus?</a>.</p>

<p><strong>Fuentes oficiales:</strong> <a href="https://support.claude.com/es/articles/12123587-importa-y-exporta-tu-memoria-desde-claude" rel="noopener" target="_blank">importar y exportar la memoria en Claude</a>, <a href="https://support.google.com/gemini/answer/16868299?hl=es" rel="noopener" target="_blank">importar a Gemini desde otras IA</a> y <a href="https://help.openai.com/es-es/articles/7260999" rel="noopener" target="_blank">exportar tus datos de ChatGPT</a>. Consultadas el 2 de enero de 2027.</p>
HTML,
];
