@extends('layouts.site')

{{--
    Condiciones de uso. Solo lo que la web hace de verdad: si cambia de qué
    vive la web, cómo se revisa lo publicado o qué permite el conector,
    actualiza este texto y config('legal.terms_updated').
    Los datos del responsable salen del .env (LEGAL_*), ver config/legal.php.
--}}

@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400">Legal</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">Condiciones de uso</h1>
        <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
            Última actualización:
            <time datetime="{{ $legal['terms_updated'] }}">{{ \Illuminate\Support\Carbon::parse($legal['terms_updated'])->locale('es')->translatedFormat('j \d\e F \d\e Y') }}</time>
        </p>

        <div class="guide-content mt-10">
            <p>
                Estas condiciones se aplican cuando usas ia-skills.com, su API y su conector para asistentes de IA como
                Claude o ChatGPT. Si no estás de acuerdo con ellas, no uses el servicio. Cómo tratamos tus datos está en la
                <a href="{{ route('legal.privacy') }}">política de privacidad</a>.
            </p>

            <h2 id="titular">1. Quién está detrás</h2>
            <ul>
                <li><strong>Titular:</strong> {{ $legal['owner'] ?: 'ia-skills' }}</li>
                @if($legal['tax_id'])
                    <li><strong>NIF:</strong> {{ $legal['tax_id'] }}</li>
                @endif
                @if($legal['address'])
                    <li><strong>Domicilio:</strong> {{ $legal['address'] }}</li>
                @endif
                @if($legal['email'])
                    <li><strong>Contacto:</strong> <a href="mailto:{{ $legal['email'] }}">{{ $legal['email'] }}</a></li>
                @endif
            </ul>

            <h2 id="servicio">2. Qué ofrecemos</h2>
            <p>
                Un catálogo de prompts y skills en español, guías, un generador de prompts y un conector que permite a un
                asistente de IA buscar y leer ese catálogo. Se puede usar gratis y, salvo para publicar, comentar o votar, sin cuenta.
            </p>
            <p>
                ia-skills no es una IA: los resultados los genera la herramienta que tú uses (ChatGPT, Claude, Gemini u otra),
                con sus propias condiciones y precios.
            </p>

            <h2 id="uso">3. Qué puedes hacer con el contenido</h2>
            <ul>
                <li><strong>Sí:</strong> copiar, adaptar y usar los prompts y skills para ti, para tu empresa y para tus clientes, también si cobras por ese trabajo. Lo que obtengas con ellos no es nuestro.</li>
                <li><strong>Sí:</strong> citarlos o enlazarlos, y que un asistente de IA los lea y los use para responderte.</li>
                <li><strong>No:</strong> republicar el catálogo, o una parte importante de él, como si fuera tuyo.</li>
                <li>Si una ficha describe una herramienta o una skill de otra persona, o indica su propia licencia, manda la de su autor.</li>
            </ul>

            <h2 id="cuenta">4. Tu cuenta</h2>
            <p>
                Debes tener al menos 14 años y dar un email tuyo. Cuida tu contraseña y avísanos si crees que alguien ha entrado en
                tu cuenta. Puedes borrarla cuando quieras desde tu perfil.
            </p>

            <h2 id="publicar">5. Lo que publicas</h2>
            <ul>
                <li>Sigue siendo tuyo. Nos das permiso, gratuito y no exclusivo, para mostrarlo y distribuirlo en la web, la API y el conector, y permites que otros lo usen como dice el apartado 3.</li>
                <li>Ese permiso termina cuando lo borras o borras tu cuenta. Las copias que otras personas ya hayan hecho no se pueden recuperar.</li>
                <li>Publica solo lo que tengas derecho a publicar, sin datos personales ni secretos de nadie.</li>
                <li>Revisamos las skills antes de publicarlas y podemos rechazarlas, corregirlas o retirarlas si incumplen estas condiciones, están mal o repiten otra.</li>
                <li>Tus skills privadas no se publican. Solo las ve quien tenga su enlace.</li>
            </ul>

            <h2 id="prohibido">6. Qué no se permite</h2>
            <ul>
                <li>Usar el servicio para algo ilegal o para dañar, engañar o acosar a otras personas.</li>
                <li>Publicar programas dañinos, instrucciones ocultas para la IA o contenido que infrinja derechos ajenos.</li>
                <li>Intentar entrar en cuentas de otros, saltarse los límites de uso o sobrecargar la web, la API o el conector.</li>
            </ul>
            <p>Si ocurre, podemos retirar el contenido o cerrar la cuenta. Te explicaremos el motivo, salvo que la ley lo impida, y podrás responder por email.</p>

            <h2 id="limites">7. Lo que no podemos garantizar</h2>
            <p>
                La IA se equivoca, y un prompt no lo evita. Comprueba los resultados antes de usarlos. Nada de lo que hay en la web es
                asesoramiento legal, fiscal, médico ni financiero.
            </p>
            <p>
                Intentamos que la web funcione siempre y que el contenido esté al día, pero no podemos asegurarlo: puede haber cortes,
                errores o fichas que se hayan quedado antiguas. No respondemos del uso que cada persona haga de los prompts ni de lo que
                hagan las herramientas de terceros. Nada de esto limita la responsabilidad que la ley no permite excluir ni tus derechos como consumidor.
            </p>

            <h2 id="afiliados">8. Enlaces a otras webs</h2>
            <p>
                Algunas páginas enlazan a herramientas de otras empresas. Cuando es un enlace de afiliado, lo indicamos al lado: si
                contratas un plan, recibimos una comisión sin que te cueste más. La contratación es entre esa empresa y tú.
            </p>

            <h2 id="derechos">9. Si algo tuyo está aquí sin permiso</h2>
            <p>
                @if($legal['email'])
                    Escribe a <a href="mailto:{{ $legal['email'] }}">{{ $legal['email'] }}</a> con la dirección de la página y el motivo.
                @else
                    Avísanos con la dirección de la página y el motivo.
                @endif
                Lo revisaremos y, si es así, lo retiraremos.
            </p>

            <h2 id="cambios">10. Cambios y ley aplicable</h2>
            <p>
                Si cambiamos estas condiciones, actualizaremos esta página y su fecha. Si el cambio es importante y tienes cuenta, te
                avisaremos por email antes de que se aplique.
            </p>
            <p>
                Se aplica la ley española. Si eres consumidor, conservas la protección de las normas de tu país y puedes acudir a los
                tribunales de tu domicilio.
            </p>
        </div>
    </article>
@endsection
