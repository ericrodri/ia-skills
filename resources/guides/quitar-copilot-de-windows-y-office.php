<?php

return [
    'title' => 'Cómo quitar Copilot de Windows 11, Word, Excel y Outlook',
    'navTitle' => 'Quitar Copilot de Windows y Office',
    'seoTitle' => 'Cómo quitar Copilot de Windows 11, Word y Outlook',
    'description' => 'Cómo desinstalar Copilot de Windows 11, quitarlo de la barra de tareas y de la tecla, y desactivarlo en Word, Excel, PowerPoint y Outlook paso a paso.',
    'excerpt' => 'Copilot no es una sola cosa: es una aplicación de Windows, un botón en Word y Excel, otro en Outlook y otro en Edge. Por eso lo quitas de un sitio y sigue saliendo en otro. Aquí está cada uno con su ajuste.',
    'category' => 'Herramientas',
    'published' => '2027-01-02',
    'updated' => '2027-01-02',
    'readingMinutes' => 8,
    'words' => 1379,
    'about' => 'Desinstalar y desactivar Microsoft Copilot en Windows 11 y en las aplicaciones de Microsoft 365',
    'related' => ['quitar-la-ia-de-google', 'como-usar-copilot', 'desactivar-gemini-en-el-movil', 'quitar-muse-de-whatsapp', 'copilot-vs-chatgpt', 'microsoft-365-copilot-en-el-trabajo', 'ia-local-privada-en-tu-ordenador'],
    'toc' => [
        'donde' => 'Dónde está Copilot y cómo se quita de cada sitio',
        'windows' => 'Quitar Copilot de Windows 11',
        'tecla' => 'La tecla de Copilot y «Hola, Copilot»',
        'office' => 'Desactivarlo en Word, Excel y PowerPoint',
        'outlook' => 'Quitarlo de Outlook',
        'edge' => 'Edge y el Bloc de notas',
        'trabajo' => 'Si es el ordenador del trabajo',
    ],
    'faq' => [
        '¿Se puede desinstalar Copilot de Windows 11?' => 'Sí. Es una aplicación más: Configuración, Aplicaciones, Aplicaciones instaladas, busca Copilot, pulsa los tres puntos y elige Desinstalar. No afecta al resto de Windows y se puede volver a instalar desde Microsoft Store.',
        '¿Por qué sigue saliendo Copilot en Word si ya lo desinstalé?' => 'Porque el Copilot de Word no es la aplicación de Windows. Se apaga dentro de cada programa: Archivo, Opciones, Copilot, y desmarcar «Habilitar Copilot». Hay que hacerlo por separado en Word, Excel y PowerPoint.',
        '¿Cómo quito Copilot de Outlook?' => 'En el Outlook nuevo y en el de la web, en Configuración, Copilot, apaga «Activar Copilot». En el móvil y en Mac, en Configuración rápida, Copilot. El cambio vale para todos los dispositivos donde uses esa cuenta. El Outlook clásico de Windows no tiene ese interruptor.',
        'No me sale la casilla «Habilitar Copilot», ¿por qué?' => 'Por tres motivos habituales: tienes una versión antigua de Office (hace falta la 2412 o posterior en Word, y la 2501 en Excel y PowerPoint), usas una cuenta del trabajo o del centro de estudios, o estás en el móvil o en la web, donde no existe ese ajuste.',
        '¿Se pueden desactivar todas las funciones de IA de Windows a la vez?' => 'No hay un interruptor único. Cada sitio tiene el suyo: la aplicación de Copilot, la barra de tareas, la tecla, cada programa de Office, Outlook, Edge y el Bloc de notas.',
        '¿Quitar Copilot estropea algo?' => 'No. Word, Excel, Outlook y Windows siguen funcionando igual que antes. Solo si apagas las «experiencias que analizan el contenido» pierdes otras cosas, como el diseñador de PowerPoint o las respuestas sugeridas de Outlook.',
    ],
    'ctaTitle' => 'Si lo que no te convence es cómo responde',
    'ctaBody' => 'A veces el problema no es Copilot, sino que le pedimos las cosas a medias. Antes de quitarlo del todo, prueba con uno de los prompts del <a href="/skills">catálogo</a>: sirven igual en Copilot, ChatGPT, Claude o Gemini.',
    'body' => <<<'HTML'
<p>Desinstalas Copilot, abres Word y ahí sigue. No es que no lo hayas hecho bien: Microsoft llama Copilot a varias cosas distintas, y cada una se apaga en un sitio. No existe un botón que las quite todas de golpe.</p>

<h2 id="donde">Dónde está Copilot y cómo se quita de cada sitio</h2>

<figure>
<table>
    <thead>
        <tr><th>Dónde lo ves</th><th>¿Se puede quitar?</th><th>Dónde está el ajuste</th></tr>
    </thead>
    <tbody>
        <tr><td>Aplicación de Windows 11</td><td>Sí, se desinstala</td><td>Configuración, Aplicaciones, Aplicaciones instaladas</td></tr>
        <tr><td>Barra de tareas</td><td>Sí</td><td>Configuración, Personalización, Barra de tareas</td></tr>
        <tr><td>Tecla de Copilot</td><td>Se cambia su función</td><td>Configuración, Bluetooth y dispositivos, Teclado</td></tr>
        <tr><td>Word, Excel, PowerPoint y OneNote</td><td>Sí, uno por uno</td><td>Archivo, Opciones, Copilot</td></tr>
        <tr><td>Outlook nuevo, web, Mac y móvil</td><td>Sí</td><td>Configuración, Copilot</td></tr>
        <tr><td>Outlook clásico de Windows</td><td>Solo en parte</td><td>Privacidad de la cuenta</td></tr>
        <tr><td>Edge</td><td>Se oculta el botón</td><td>Configuración de Edge, apartado de Copilot</td></tr>
    </tbody>
</table>
</figure>

<p>Ve directo al que te moleste. Ninguno de estos cambios rompe nada y todos se pueden deshacer.</p>

<h2 id="windows">Quitar Copilot de Windows 11</h2>

<h3>Desinstalar la aplicación</h3>

<ol>
    <li>Abre <strong>Configuración</strong> (tecla de Windows + I).</li>
    <li>Entra en <strong>Aplicaciones</strong> y luego en <strong>Aplicaciones instaladas</strong>.</li>
    <li>Busca <strong>Copilot</strong>, pulsa los tres puntos de la derecha y elige <strong>Desinstalar</strong>.</li>
</ol>

<p>Puede que veas también <strong>Microsoft 365 Copilot</strong>. Es otra cosa: la aplicación que antes se llamaba Office, la que reúne tus documentos. Si no la usas, puedes desinstalarla igual; Word y Excel seguirán funcionando.</p>

<h3>Con PowerShell</h3>

<p>Si no te deja desde Configuración, o tienes que hacerlo en varios ordenadores, Microsoft documenta estos dos comandos. Abre PowerShell desde el menú Inicio y ejecútalos en este orden:</p>

<pre><code>$packageFullName = Get-AppxPackage -Name "Microsoft.Copilot" | Select-Object -ExpandProperty PackageFullName
Remove-AppxPackage -Package $packageFullName</code></pre>

<p>Si el segundo da un error porque el valor está vacío, es que la aplicación ya no está instalada en tu usuario.</p>

<h3>Solo quitarlo de la barra de tareas</h3>

<p>Si no quieres desinstalarlo, sino dejar de verlo: Configuración, <strong>Personalización</strong>, <strong>Barra de tareas</strong>, y apaga «Preguntar a Copilot». Si lo que tienes es un icono anclado, haz clic derecho sobre él y elige «Desanclar de la barra de tareas».</p>

<p>Una advertencia sobre lo que vas a encontrar por ahí: muchas guías recomiendan tocar el registro o la directiva «Desactivar Windows Copilot» (<code>TurnOffWindowsCopilot</code>). Es un método de cuando Copilot era un panel lateral de Windows. Microsoft avisa de que esa directiva está en vías de retirada, así que hoy lo que funciona es desinstalar la aplicación.</p>

<h2 id="tecla">La tecla de Copilot y «Hola, Copilot»</h2>

<p>Los portátiles recientes traen una tecla con el logotipo de Copilot. No se puede quitar, pero sí darle otro uso: Configuración, <strong>Bluetooth y dispositivos</strong>, <strong>Teclado</strong>, «Personalizar tecla Copilot en el teclado». Puedes hacer que abra la búsqueda de Windows u otra aplicación compatible. Según Microsoft, si tienes Copilot activado en la barra de tareas, ese ajuste manda sobre el de la tecla: apágalo primero.</p>

<p>Si se te abre solo al hablar, es por la frase de activación «Hola, Copilot». Se apaga en la configuración de la propia aplicación de Copilot, o desaparece al desinstalarla.</p>

<h2 id="office">Desactivarlo en Word, Excel y PowerPoint</h2>

<p>En Windows, en cada programa:</p>

<ol>
    <li>Abre <strong>Archivo</strong> y luego <strong>Opciones</strong>.</li>
    <li>En la lista de la izquierda, elige <strong>Copilot</strong>.</li>
    <li>Desmarca <strong>Habilitar Copilot</strong> y pulsa Aceptar.</li>
    <li>Cierra el programa y vuelve a abrirlo.</li>
</ol>

<p>Tres cosas que conviene saber para no volverse loco:</p>

<ul>
    <li><strong>Va por programa.</strong> Quitarlo en Word no lo quita en Excel, ni en PowerPoint, ni en OneNote.</li>
    <li><strong>Va por ordenador.</strong> En otro equipo tendrás que repetirlo. Y afecta a todos los que usen ese.</li>
    <li><strong>Esconder el botón no lo apaga.</strong> Si solo lo quitas de la cinta de opciones, Copilot sigue activo.</li>
</ul>

<p>En un Mac está en el menú del programa (arriba, junto a la manzana), Preferencias, <strong>Herramientas de corrección y creación</strong>, Copilot.</p>

<p>La casilla existe desde la versión 2412 de Word y la 2501 de Excel y PowerPoint. Si no la ves, actualiza Office desde Archivo, Cuenta. En las versiones para móvil y en la web no está: ahí no se puede desactivar.</p>

<h3>El plan B si no aparece la casilla</h3>

<p>Hay un ajuste de privacidad que también apaga Copilot: Archivo, <strong>Cuenta</strong>, Privacidad de la cuenta, <strong>Administrar configuración</strong>, y desmarca «Activar experiencias que analizan el contenido». Vale para todos los programas de una vez, pero se lleva por delante otras funciones: el diseñador de PowerPoint, las predicciones de texto, las respuestas sugeridas de Outlook y el texto alternativo automático de las imágenes. Úsalo solo si no las echas de menos.</p>

<h2 id="outlook">Quitarlo de Outlook</h2>

<p>Outlook va por libre, y aquí el ajuste sí te acompaña: se guarda en la cuenta y vale para todos tus dispositivos.</p>

<ul>
    <li><strong>Outlook nuevo para Windows y Outlook en la web:</strong> Configuración, Copilot, y apaga <strong>Activar Copilot</strong>.</li>
    <li><strong>iPhone, Android y Mac:</strong> Configuración rápida, Copilot, y apágalo.</li>
    <li><strong>Outlook clásico de Windows:</strong> no tiene interruptor. Te queda el plan B del apartado anterior, o hacerlo desde la web.</li>
</ul>

<p>Como va por cuenta, si tienes varias en el mismo Outlook, revísalo en cada una.</p>

<h2 id="edge">Edge y el Bloc de notas</h2>

<p>En <strong>Edge</strong>, el botón de la esquina se oculta desde la configuración del navegador: busca «Copilot» en el buscador de la propia configuración y apaga la opción de mostrar el botón. El nombre y el sitio cambian según la versión, por eso es más rápido buscarlo que seguir una ruta.</p>

<p>En el <strong>Bloc de notas</strong>, pulsa la rueda dentada de la esquina superior y apaga las funciones de IA.</p>

<h2 id="trabajo">Si es el ordenador del trabajo</h2>

<p>Con una cuenta de empresa o de un centro de estudios, la casilla de Word y Excel no te va a aparecer: lo decide quien administra los equipos. Pídelo a tu departamento de informática con una frase concreta, porque «quítame Copilot» puede significar cinco cosas:</p>

<pre><code>Hola:
Me gustaría tener desactivado Copilot en [Word, Excel y Outlook] en mi equipo, [nombre del equipo]. No me aparece la casilla «Habilitar Copilot» en Archivo > Opciones, y entiendo que con la cuenta de la empresa depende de vosotros.
¿Podéis desactivarlo para mi usuario, o decirme si hay algún motivo para que esté activo? El motivo es [me molesta al escribir / trabajo con documentos confidenciales].
Gracias.</code></pre>

<p>Si eres tú quien administra los equipos, Microsoft recomienda AppLocker para impedir que se instale la aplicación, en lugar de la directiva antigua.</p>

<p>Y si tu duda no es cómo quitarlo sino si te conviene, tienes <a href="/guias/como-usar-copilot">cómo usar Copilot</a> y qué aporta la versión de empresa en <a href="/guias/microsoft-365-copilot-en-el-trabajo">Microsoft 365 Copilot en el trabajo</a>. Para quien prefiera una IA que no envíe nada fuera, está la opción de <a href="/guias/ia-local-privada-en-tu-ordenador">una IA local en tu ordenador</a>.</p>

<p>¿También te han colado una IA en el teléfono? Mira cómo <a href="/guias/desactivar-gemini-en-el-movil">desactivar Gemini en el móvil</a> y cómo <a href="/guias/quitar-muse-de-whatsapp">quitar Muse de WhatsApp</a>.</p>

<p><strong>Fuentes oficiales:</strong> <a href="https://support.microsoft.com/es-es/privacy/turn-off-copilot-in-microsoft-365-apps" rel="noopener" target="_blank">desactivar Copilot en las aplicaciones de Microsoft 365</a> y <a href="https://learn.microsoft.com/es-es/windows/client-management/manage-windows-copilot" rel="noopener" target="_blank">administrar Copilot en Windows</a>. Consultadas el 2 de enero de 2027.</p>
HTML,
];
