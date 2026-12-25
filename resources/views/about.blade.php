@extends('layouts.site')

{{--
    /acerca-de. Solo lo que se puede comprobar en la web o en el código: si
    cambia cómo se ordena el catálogo (App\Support\Popularity), de qué vive la
    web o qué se mide, cambia este texto. Nada de nombres, clientes ni cifras
    que no haya dado el titular.
--}}

@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">Acerca de ia-skills</h1>
        <p class="mt-4 text-lg text-gray-600 dark:text-gray-300">
            ia-skills es una web independiente en español con prompts, skills y guías para usar la inteligencia artificial
            en tareas concretas: escribir un correo difícil, arreglar una foto, revisar un contrato o hacer una fórmula de Excel.
        </p>

        <div class="guide-content mt-10">
            <h2 id="que-hay">Qué encontrarás</h2>
            <ul>
                <li><strong>Un <a href="{{ route('skills.index') }}">catálogo</a></strong> de más de {{ ltrim($skillsCount, '+') }} fichas, ordenadas por <a href="{{ route('professions.index') }}">profesión</a> y por <a href="{{ route('tools.index') }}">herramienta</a>.</li>
                <li><strong>Un <a href="{{ route('prompt-generator') }}">generador de prompts</a></strong> para hacer el tuyo sin escribirlo desde cero.</li>
                <li><strong><a href="{{ route('guides.index') }}">Guías</a></strong> que explican qué se puede pedir a cada IA, qué falla y qué conviene comprobar.</li>
            </ul>
            <p>Todo se puede leer y copiar gratis y sin cuenta.</p>

            <h2 id="orden">Cómo se ordena el catálogo</h2>
            <p>
                Por uso real: cuánta gente visita cada ficha, la copia, la guarda o la vota. Se recalcula cada día.
                Nadie puede pagar por salir antes, y las fichas con enlace de afiliado no reciben ninguna ventaja.
            </p>

            <h2 id="dinero">De qué vive la web</h2>
            <p>
                De enlaces de afiliado: en algunas páginas recomendamos una herramienta y, si contratas un plan desde ahí,
                recibimos una comisión sin que a ti te cueste más. Siempre va avisado junto al enlace. No hay anuncios ni vendemos datos.
            </p>

            <h2 id="limites">Qué no puede hacer un prompt</h2>
            <p>
                La IA se equivoca con seguridad en sí misma. Usa los resultados como un borrador y comprueba los datos,
                sobre todo en temas legales, fiscales o de salud, donde quien decide tiene que ser un profesional.
                Los programas cambian a menudo: cuando una ficha habla de uno, la referencia que manda es su documentación oficial.
            </p>

            <h2 id="contacto">Errores y contacto</h2>
            <p>
                Si un prompt no funciona, un dato está anticuado o algo tuyo no debería estar aquí,
                @if($email)
                    escribe a <a href="mailto:{{ $email }}">{{ $email }}</a> con la dirección de la página y lo corregimos.
                @else
                    avísanos con la dirección de la página y lo corregimos.
                @endif
                Las fichas guardan su historial de versiones, así que se puede ver qué ha cambiado y por qué.
            </p>
            <p>
                Qué datos guardamos de quien usa la web, y para qué, está en la
                <a href="{{ route('legal.privacy') }}">política de privacidad</a>.
            </p>
        </div>
    </article>
@endsection
