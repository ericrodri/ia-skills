@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-brand-50 to-white dark:from-gray-800 dark:to-gray-900 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
            <nav aria-label="Migas de pan" class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-4">
                <a href="{{ route('home') }}" class="hover:text-brand-600 dark:hover:text-brand-400">Inicio</a>
                <span>/</span>
                <span class="text-gray-700 dark:text-gray-300">Guías</span>
            </nav>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">Guías de IA para profesionales</h1>
            <p class="mt-4 max-w-3xl text-lg text-gray-600 dark:text-gray-400">
                Cómo usar la inteligencia artificial en tu trabajo sin humo: qué es un skill, qué es un agente de IA,
                cómo se escribe un prompt que funciona, qué prompts merecen la pena en cada profesión y cómo automatizar
                lo que hoy te come el día. Guías escritas para gente que trabaja, no para gente que colecciona novedades.
            </p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        {{-- El buscador solo aparece con JavaScript (resources/js/guides.js); las
             guías van todas en el HTML para quien no lo tiene y para buscadores. --}}
        <div id="guide-filters" hidden>
            <label for="guide-search" class="sr-only">Buscar una guía</label>
            <input id="guide-search" type="search" autocomplete="off" placeholder="Busca entre {{ count($guides) }} guías: fotos, Excel, correo…"
                   class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-base text-gray-900 dark:text-gray-100 placeholder:text-gray-500 dark:placeholder:text-gray-400 focus:border-brand-500 focus:ring-brand-500">
            <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="Tipo de guía">
                <button type="button" data-guide-category="" aria-pressed="true" class="guide-chip">Todas</button>
                @foreach($categories as $category => $total)
                    <button type="button" data-guide-category="{{ $category }}" aria-pressed="false" class="guide-chip">{{ $category }} <span class="opacity-70">{{ $total }}</span></button>
                @endforeach
            </div>
        </div>
        <p id="guide-empty" hidden class="mt-8 text-gray-600 dark:text-gray-300" role="status">
            No hay ninguna guía con esas palabras. Prueba con otras o búscalo en el <a class="font-medium text-brand-700 dark:text-brand-300 underline" href="{{ route('skills.index') }}">catálogo de prompts</a>.
        </p>

        <div class="mt-6 grid gap-3 md:grid-cols-2 md:gap-4">
            @foreach($guides as $guide)
                <article data-guide data-category="{{ $guide['category'] }}" class="relative flex flex-col [&[hidden]]:hidden rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:border-brand-300 dark:hover:border-brand-500 transition-colors bg-white dark:bg-gray-800">
                    <h2 class="text-lg font-semibold leading-snug text-gray-900 dark:text-white">
                        <a href="{{ route('guides.show', ['slug' => $guide['slug']]) }}" class="hover:text-brand-700 dark:hover:text-brand-300 after:absolute after:inset-0 after:rounded-xl focus:outline-none focus-visible:after:ring-2 focus-visible:after:ring-brand-500">{{ $guide['title'] }}</a>
                    </h2>
                    <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-gray-600 dark:text-gray-400 line-clamp-2">{{ $guide['excerpt'] }}</p>
                    <p class="mt-auto pt-3 text-[0.8125rem] text-gray-600 dark:text-gray-400">
                        {{ $guide['category'] }} · {{ $guide['readingMinutes'] }} min de lectura · {{ \Illuminate\Support\Carbon::parse($guide['updated'])->locale('es')->translatedFormat('j M Y') }}
                    </p>
                </article>
            @endforeach
        </div>
        <button type="button" id="guide-more" hidden class="btn-secondary mt-6">Ver las {{ count($guides) }} guías</button>

        <div class="guide-callout mt-12">
            <p class="font-semibold text-gray-900 dark:text-white">¿Buscas algo listo para copiar?</p>
            <p class="mt-2 text-gray-600 dark:text-gray-300">
                Las guías explican el método. El catálogo tiene el trabajo hecho:
                <a class="font-medium text-brand-700 dark:text-brand-400 underline" href="{{ route('skills.index') }}">más de {{ $skillsCount }} skills y prompts</a>
                organizados por profesión.
            </p>
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach($footerProfessions as $profession)
                    <li>
                        <a href="{{ route('professions.show', ['profession' => $profession['slug']]) }}"
                           class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-300 hover:border-brand-300 dark:hover:border-brand-500">
                            {{ $profession['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-12">
            @include('partials.newsletter-form', ['source' => 'guias'])
        </div>
    </section>

    @vite('resources/js/guides.js')
@endsection
