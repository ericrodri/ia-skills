@extends('layouts.site')

{{--
    Política de privacidad. Describe lo que la aplicación hace de verdad: si
    cambias qué datos se recogen, a quién se envían o cuánto se guardan,
    actualiza este texto y la fecha de config/legal.php.
    Los datos del responsable salen del .env (LEGAL_*), ver config/legal.php.
--}}

@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400">Legal</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">Política de privacidad</h1>
        <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
            Última actualización:
            <time datetime="{{ $legal['updated'] }}">{{ \Illuminate\Support\Carbon::parse($legal['updated'])->locale('es')->translatedFormat('j \d\e F \d\e Y') }}</time>
        </p>

        <div class="guide-content mt-10">
            <p>
                En ia-skills tratamos solo los datos necesarios para que la web funcione. No vendemos datos, no mostramos
                publicidad, no usamos cookies de seguimiento ni herramientas de analítica de terceros: las estadísticas de visitas las calculamos nosotros, sin identificarte. Aquí se explica con detalle qué
                datos tratamos, para qué y cómo puedes controlarlos, conforme al Reglamento General de Protección de Datos
                (RGPD) y a la Ley Orgánica 3/2018 (LOPDGDD).
            </p>

            <h2 id="responsable">1. Quién es el responsable</h2>
            <ul>
                <li><strong>Titular:</strong> {{ $legal['owner'] ?: 'ia-skills' }}</li>
                @if($legal['tax_id'])
                    <li><strong>NIF:</strong> {{ $legal['tax_id'] }}</li>
                @endif
                @if($legal['address'])
                    <li><strong>Domicilio:</strong> {{ $legal['address'] }}</li>
                @endif
                @if($legal['email'])
                    <li><strong>Contacto para temas de privacidad:</strong> <a href="mailto:{{ $legal['email'] }}">{{ $legal['email'] }}</a></li>
                @endif
                <li><strong>Web:</strong> {{ url('/') }}</li>
            </ul>

            <h2 id="datos">2. Qué datos tratamos</h2>
            <p><strong>Si solo navegas</strong>, no te pedimos ningún dato. El servidor registra, como cualquier web, datos técnicos de cada petición (dirección IP, navegador, página solicitada y fecha) para poder funcionar y protegerse de abusos. Además, al abrir cada página tu navegador nos indica qué página es, desde qué web llegaste y si usas móvil, tableta u ordenador, para nuestras estadísticas de visitas (ver más abajo).</p>
            <p><strong>Si creas una cuenta</strong>, tratamos:</p>
            <ul>
                <li>Nombre, email y contraseña. La contraseña se guarda cifrada con un algoritmo irreversible: nadie, tampoco nosotros, puede leerla.</li>
                <li><strong>Si entras con Google</strong>, Google nos envía tu nombre, tu email y un identificador de tu cuenta de Google, que guardamos para reconocerte la próxima vez. No recibimos tu contraseña de Google ni ningún otro dato de tu cuenta.</li>
                <li>Nombre de usuario y, si la escribes, una bio. Ambos aparecen en tu perfil público (<code>/autores/tu-usuario</code>).</li>
                <li>Lo que publicas: skills, comentarios y sus versiones. Son públicos y aparecen con tu nombre.</li>
                <li>Tus skills privadas, si guardas alguna: solo las ves tú. No aparecen en la web, en los buscadores, en la API ni en el resumen semanal, y no las revisamos ni las leemos. Cada una tiene un enlace secreto para compartirla con quien quieras o instalarla en Claude Code: quien tenga ese enlace puede verla y descargarla, aunque no tenga cuenta. Puedes cambiar el enlace cuando quieras desde la propia skill y el anterior deja de funcionar.</li>
                <li>Tus votos y las skills que guardas. No se muestran a otras personas.</li>
                <li><strong>Si conectas una aplicación como Claude</strong> (el conector de ia-skills), qué aplicación es, cuándo le diste permiso y cuándo lo usó por última vez, para enseñártelo en tu perfil. Guardamos sus tokens de acceso solo como un resumen cifrado. Con ese permiso, la aplicación puede leer tus skills, también las privadas, cuando tú se lo pides en una conversación; no puede cambiar ni borrar nada ni ver tu email. Lo que haga con lo que lee se rige por las condiciones de su empresa (en el caso de Claude, Anthropic). Puedes desconectarla cuando quieras desde tu perfil.</li>
                <li>Tus preferencias de email y, si la generas, tu clave de API (solo guardamos un resumen cifrado, no la clave). Esa clave también sirve para conectar Claude con tus skills a través de una dirección que la lleva.</li>
                <li>Mientras tienes la sesión abierta, la dirección IP y el navegador asociados a ella.</li>
            </ul>
            <p><strong>Si te suscribes al resumen semanal sin cuenta</strong>, tratamos tu email, la página desde la que te apuntaste y las fechas de alta, confirmación y baja.</p>

            <h2 id="finalidades">3. Para qué los usamos y con qué base legal</h2>
            <ul>
                <li><strong>Prestar el servicio</strong> (tu cuenta, publicar, votar, guardar, tu perfil público): es necesario para cumplir las condiciones de uso que aceptas al registrarte (art. 6.1.b RGPD).</li>
                <li><strong>Tus prompts y tus datos</strong>: con cuenta, guardamos qué prompts has copiado o abierto en una IA y lo que escribes en sus huecos (por ejemplo, el tipo de empresa o el sector), para mostrarte tu historial y rellenar esos huecos solos la próxima vez. Puedes borrar esos datos cuando quieras desde Guardadas. Forma parte del servicio (art. 6.1.b RGPD).</li>
                <li><strong>Avisos sobre tu actividad</strong> (tu skill se ha aprobado o rechazado, alguien la ha comentado o ha respondido a tu comentario): forman parte del servicio y puedes desactivarlos en cualquier momento desde tu perfil (art. 6.1.b RGPD).</li>
                <li><strong>Resumen semanal por email:</strong> solo si lo pides expresamente. Sin cuenta, además, tienes que confirmarlo desde un email antes de recibir nada. Base legal: tu consentimiento (art. 6.1.a RGPD), que puedes retirar con un clic desde cualquier email. Si pides el pack de skills de una profesión, el formulario te lo avisa: te enviamos el enlace de descarga al confirmar y quedas apuntado al resumen semanal, del que puedes darte de baja cuando quieras sin perder el pack. Guardamos de qué formulario llegaste para saber qué pack enviarte.</li>
                <li><strong>Seguridad y prevención de abusos</strong> (límites de peticiones por IP, protección contra spam y accesos no autorizados): interés legítimo en mantener la web segura (art. 6.1.f RGPD).</li>
                <li><strong>Estadísticas de uso</strong> (contar cuántas veces se instala cada skill, sin identificarte): se guarda durante 24 horas un resumen no reversible de tu IP y tu navegador para no contar dos veces la misma instalación. Interés legítimo en saber qué contenido resulta útil (art. 6.1.f RGPD).</li>
                <li><strong>Estadísticas de visitas</strong> (cuántas personas visitan cada página, desde qué web llegan y con qué tipo de dispositivo): no usamos cookies ni servicios de terceros, y no guardamos tu IP. Para contar visitantes únicos guardamos un resumen de tu IP y tu navegador calculado con una clave aleatoria que cambia cada día y se borra a los dos días; después no hay forma de saber a quién corresponde. También contamos qué botones se pulsan en las fichas, en las guías y en el generador de prompts (no lo que escribes en él, que no sale de tu navegador) y qué búsquedas del catálogo no encuentran nada (solo el texto buscado, sin asociarlo a nadie), para saber qué fichas faltan. Interés legítimo en saber qué contenido resulta útil (art. 6.1.f RGPD).</li>
                <li><strong>Estadísticas del conector</strong> (el servidor MCP que usan Claude y otras aplicaciones de IA): contamos por día cuántas conexiones, búsquedas y lecturas de fichas llegan, con el texto buscado, la ficha pública leída, el nombre de la aplicación que hace la petición y si se usa con cuenta o sin ella. No guardamos tu IP ni tu usuario en esos recuentos, y de las skills privadas no guardamos ni el nombre. Interés legítimo en saber qué contenido resulta útil (art. 6.1.f RGPD).</li>
            </ul>
            <p>No tomamos decisiones automatizadas con efectos sobre ti ni elaboramos perfiles con fines comerciales.</p>

            <h2 id="destinatarios">4. Con quién los compartimos</h2>
            <p>No cedemos datos a terceros. Solo acceden a ellos los proveedores que necesitamos para funcionar, con contrato de encargado del tratamiento:</p>
            <ul>
                <li><strong>Brevo (Sendinblue SAS, Francia, UE)</strong>: envío de los emails de la web. Recibe tu email y el contenido de cada mensaje.</li>
                <li><strong>Alojamiento del servidor</strong>{{ $legal['hosting'] ? ': '.$legal['hosting'] : '' }}. Es donde se guarda la base de datos de la web.</li>
            </ul>
            <p>La tipografía de la web se sirve desde nuestro propio servidor, así que cargar una página no envía tu dirección IP a terceros.</p>
            <p><strong>Enlaces de afiliado.</strong> Algunas fichas y guías recomiendan herramientas (por ejemplo, ElevenLabs) con un enlace de afiliado, marcado como tal junto al botón: si contratas un plan, recibimos una comisión sin que te cueste más. Al hacer clic contamos el clic (herramienta, día y página de origen, sin ningún dato tuyo) y te llevamos a la web de esa empresa, que puede usar sus propias cookies para atribuir la compra según su política de privacidad.</p>
            <p>Lo que publicas en tu perfil, tus skills y tus comentarios es público: cualquiera puede verlo, y los buscadores pueden indexarlo. Tus skills privadas no.</p>

            <h2 id="conservacion">5. Cuánto tiempo los guardamos</h2>
            <ul>
                <li><strong>Cuenta:</strong> hasta que la borres. Al eliminarla desde tu perfil se borran también tus skills (también las privadas), comentarios, votos y guardadas.</li>
                <li><strong>Aplicaciones conectadas:</strong> mientras no las desconectes. Si una no se usa en 60 días, su permiso caduca y se borra.</li>
                <li><strong>Sesiones:</strong> caducan tras {{ $sessionMinutes }} minutos sin actividad, salvo que marques «Recordarme».</li>
                <li><strong>Resumen semanal sin cuenta:</strong> mientras sigas suscrito. Las altas que no se confirman y las bajas se borran a los 30 días.</li>
                <li><strong>Estadísticas de instalación:</strong> el resumen de IP y navegador se descarta a las 24 horas. Solo queda el recuento total de cada skill, que no está asociado a nadie.</li>
                <li><strong>Estadísticas de visitas:</strong> 25 meses. La clave que permite calcular el resumen de IP y navegador se borra a los dos días, así que lo que se conserva no está asociado a nadie.</li>
                <li><strong>Estadísticas del conector:</strong> 25 meses. Son recuentos por día que no están asociados a nadie.</li>
                <li><strong>Registros técnicos del servidor:</strong> el tiempo imprescindible para la seguridad y la resolución de errores.</li>
            </ul>

            <h2 id="derechos">6. Tus derechos</h2>
            <p>Puedes ejercer en cualquier momento tus derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad, y retirar tu consentimiento:</p>
            <ul>
                <li>Buena parte de ello puedes hacerlo tú mismo desde <a href="{{ route('profile.edit') }}">tu perfil</a>: cambiar tus datos, desactivar emails o eliminar tu cuenta.</li>
                <li>Para darte de baja del resumen semanal, usa el enlace que aparece al final de cada email.</li>
                @if($legal['email'])
                    <li>Para cualquier otra solicitud, escríbenos a <a href="mailto:{{ $legal['email'] }}">{{ $legal['email'] }}</a>. Te responderemos en el plazo máximo de un mes.</li>
                @endif
            </ul>
            <p>Si crees que no hemos tratado bien tus datos, puedes presentar una reclamación ante la <a href="https://www.aepd.es" rel="noopener">Agencia Española de Protección de Datos</a>.</p>

            <h2 id="cookies">7. Cookies</h2>
            <p>Solo usamos cookies técnicas, imprescindibles para que la web funcione. No necesitan tu consentimiento y por eso no mostramos un aviso de cookies:</p>
            <ul>
                <li><strong>Cookie de sesión</strong> ({{ config('session.cookie') }}): mantiene tu sesión iniciada y tus mensajes entre páginas. Caduca al cerrar la sesión o tras {{ $sessionMinutes }} minutos sin actividad.</li>
                <li><strong>XSRF-TOKEN</strong>: protege los formularios contra envíos falsificados desde otras webs.</li>
                <li><strong>remember_web_…</strong>: solo si marcas «Recordarme» al iniciar sesión, para no tener que volver a entrar.</li>
            </ul>
            <p>Además, tu navegador guarda en su almacenamiento local si prefieres el modo claro u oscuro y, sin cuenta, tus últimos prompts usados y lo que escribes en sus huecos, para recordártelos la próxima vez. Esos datos no se envían a nuestro servidor; puedes borrarlos desde la página de Guardadas o borrando los datos del sitio en tu navegador.</p>

            <h2 id="menores">8. Menores</h2>
            <p>Para crear una cuenta o suscribirte debes tener al menos 14 años.</p>

            <h2 id="cambios">9. Cambios en esta política</h2>
            <p>Si cambiamos la forma de tratar tus datos, actualizaremos esta página y su fecha. Si el cambio es relevante y tienes cuenta, te avisaremos por email.</p>
        </div>
    </article>
@endsection
