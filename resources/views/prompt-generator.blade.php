@extends('layouts.site')

{{--
    /generador-de-prompts y sus páginas por tema (App\Support\PromptGenerator).
    Los textos están en resources/data/prompt-generator-pages.php.

    Los formularios de todos los casos van en el HTML y el navegador enseña uno.
    Sin JavaScript se ve el primer caso ya escrito, la lista de casos y los
    ejemplos. Lo que se escribe aquí no sale del navegador: si algún día se
    manda algo al servidor, hay que cambiar las preguntas frecuentes
    (las de cada página) y la política de privacidad.
--}}

@section('content')
    @php
        $first = $cases[0];
        $general = $key === 'generador';
        $offers = fn (array $case, string $tool) => ! isset($case['tools']) || in_array($tool, $case['tools'], true);
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-6">
        @unless($general)
            <nav aria-label="Migas de pan" class="mb-3 text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('prompt-generator') }}" class="hover:text-brand-600 dark:hover:text-brand-400">Generador de prompts</a>
                <span aria-hidden="true">/</span>
                <span class="text-gray-700 dark:text-gray-300">{{ $page['name'] }}</span>
            </nav>
        @endunless
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ $page['h1'] }}</h1>
        <p class="mt-3 max-w-2xl text-lg text-gray-600 dark:text-gray-300">{{ $page['lead'] }}</p>
    </div>

    <div id="generador" class="max-w-6xl mx-auto px-4 sm:px-6 scroll-mt-16">
        {{-- 1. Qué quieres hacer --}}
        @if($general)
        <div class="sm:hidden">
            <label for="gen-select" class="gen-label">¿Qué quieres hacer?</label>
            <select id="gen-select" class="gen-input" autocomplete="off">
                @foreach($groups as $group)
                    <optgroup label="{{ $group['name'] }}">
                        @foreach($cases as $case)
                            @continue($case['group'] !== $group['slug'])
                            <option value="{{ $case['slug'] }}">{{ $case['name'] }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <nav aria-label="Qué quieres hacer" class="hidden sm:grid grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-6">
            @foreach($groups as $group)
                <div>
                    <p class="px-3 text-sm font-semibold text-gray-900 dark:text-white">{{ $group['name'] }}</p>
                    <ul class="mt-2 space-y-0.5">
                        @foreach($cases as $case)
                            @continue($case['group'] !== $group['slug'])
                            <li><a href="#{{ $case['slug'] }}" data-case="{{ $case['slug'] }}" class="gen-case" @if($case['slug'] === $first['slug']) aria-current="true" @endif>{{ $case['short'] ?? $case['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
        @else
        <nav aria-label="Qué quieres hacer">
            <ul class="flex flex-wrap gap-2">
                @foreach($cases as $case)
                    <li><a href="#{{ $case['slug'] }}" data-case="{{ $case['slug'] }}" class="gen-case gen-case-pill" @if($loop->first) aria-current="true" @endif>{{ $case['short'] ?? $case['name'] }}</a></li>
                @endforeach
            </ul>
        </nav>
        @endif

        <div class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-10 border-t border-gray-200 dark:border-gray-800 pt-8">
            {{-- 2. Opciones --}}
            <div>
                @foreach($cases as $case)
                    <form data-form="{{ $case['slug'] }}" @if(! $loop->first) hidden @endif autocomplete="off" onsubmit="return false">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $case['name'] }}</h2>
                        <p class="mt-1 text-gray-600 dark:text-gray-400">{{ $case['blurb'] }}</p>
                        @foreach($case['fields'] as $field)
                            @php($id = $case['slug'].'-'.$field['key'])
                            @if($field['type'] === 'text')
                                <div class="mt-5">
                                    <label for="{{ $id }}" class="gen-label">{{ $field['label'] }}</label>
                                    @if($field['long'] ?? false)
                                        <textarea id="{{ $id }}" name="{{ $field['key'] }}" rows="3" class="gen-input" placeholder="{{ $field['placeholder'] }}"></textarea>
                                    @else
                                        <input id="{{ $id }}" name="{{ $field['key'] }}" type="text" class="gen-input" placeholder="{{ $field['placeholder'] }}">
                                    @endif
                                </div>
                                @if(($case['audit']['field'] ?? null) === $field['key'])
                                    <div data-audit class="mt-3" hidden>
                                        <p class="text-sm text-gray-600 dark:text-gray-400" data-audit-summary aria-live="polite"></p>
                                        <ul class="mt-2 grid gap-1 sm:grid-cols-2 text-sm" data-audit-list></ul>
                                    </div>
                                @endif
                            @else
                                <fieldset class="mt-5">
                                    <legend class="gen-label">{{ $field['label'] }}</legend>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($field['options'] as $i => $option)
                                            <label class="gen-opt">
                                                @if($field['type'] === 'choice')
                                                    <input type="radio" name="{{ $field['key'] }}" value="{{ $i }}" @checked($i === $field['default'])>
                                                @else
                                                    <input type="checkbox" name="{{ $field['key'] }}" value="{{ $i }}" @checked($option['on'])>
                                                @endif
                                                <span>{{ $option['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endif
                        @endforeach
                    </form>
                @endforeach
            </div>

            {{-- 3. El prompt --}}
            <div>
                <div class="lg:sticky lg:top-20">
                    <div class="rounded-2xl bg-gray-900 dark:bg-gray-950 ring-1 ring-gray-900/10 dark:ring-white/10 overflow-hidden">
                        <div class="flex items-center justify-between gap-3 px-5 pt-4">
                            <h2 class="text-sm font-semibold text-gray-300">Tu prompt</h2>
                            <p id="gen-missing" class="text-sm text-amber-300" aria-live="polite"></p>
                        </div>
                        <pre id="gen-output" tabindex="0" aria-label="Tu prompt" class="px-5 py-4 max-h-[28rem] overflow-y-auto whitespace-pre-wrap break-words font-sans text-[0.9375rem] leading-relaxed text-gray-100">{{ \App\Support\PromptGenerator::build($first) }}</pre>
                        <div class="flex flex-wrap items-center gap-2 border-t border-white/10 px-5 py-4">
                            <button type="button" id="gen-copy" class="btn-primary px-5 py-2.5">Copiar prompt</button>
                            <span class="ml-1 text-sm text-gray-400">o ábrelo en</span>
                            @foreach(['chatgpt' => 'ChatGPT', 'gemini' => 'Gemini', 'claude' => 'Claude', 'copilot' => 'Copilot'] as $tool => $name)
                                <button type="button" data-open="{{ $tool }}" @if(! $offers($first, $tool)) hidden @endif class="rounded-lg px-2.5 py-2 text-sm font-medium text-gray-200 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">{{ $name }}</button>
                            @endforeach
                        </div>
                    </div>
                    <p id="gen-status" class="mt-3 min-h-[1.5rem] text-sm font-medium text-emerald-700 dark:text-emerald-400" role="status"></p>
                    @foreach($cases as $case)
                        <div data-notes="{{ $case['slug'] }}" @if(! $loop->first) hidden @endif class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            @if($case['image'] ?? false)
                                <p>Sube primero la foto al chat y pega después el prompt en el mismo mensaje.</p>
                            @endif
                            @isset($case['note'])
                                <p>{{ $case['note'] }}</p>
                            @endisset
                            @if($links[$case['slug']])
                                <p>Con variantes y qué hacer si no sale bien: <a class="font-medium text-brand-700 dark:text-brand-400 underline underline-offset-2" href="{{ $links[$case['slug']]['url'] }}">{{ $links[$case['slug']]['title'] }}</a></p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-20">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Ejemplos de prompts ya rellenados</h2>
        <p class="mt-2 max-w-2xl text-gray-600 dark:text-gray-400">Así quedan con datos de verdad. Pulsa en uno para hacer el tuyo.</p>
        <div class="mt-6 grid gap-6 lg:grid-cols-2 items-start">
            @foreach($examples as $example)
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 p-5">
                    <h3 class="font-semibold text-gray-900 dark:text-white"><a href="#{{ $example['slug'] }}" data-case="{{ $example['slug'] }}" class="hover:text-brand-700 dark:hover:text-brand-400">{{ $example['name'] }}</a></h3>
                    <p class="mt-3 whitespace-pre-line text-[0.9375rem] leading-relaxed text-gray-700 dark:text-gray-300">{{ $example['prompt'] }}</p>
                </article>
            @endforeach
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 mt-20 guide-content">
        {!! $page['body'] !!}

        <h2 id="preguntas">Preguntas frecuentes</h2>
        @foreach($page['faq'] as $question => $answer)
            <h3>{{ $question }}</h3>
            <p>{{ $answer }}</p>
        @endforeach
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-16">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $general ? 'Generadores por tema' : 'Otros generadores' }}</h2>
        <ul class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach($pages as $other => $data)
                @continue($other === $key)
                <li>
                    <a href="{{ route($data['route']) }}" class="block h-full rounded-2xl border border-gray-200 dark:border-gray-700 p-5 hover:border-brand-400 dark:hover:border-brand-500 transition-colors">
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $data['name'] }}</span>
                        <span class="mt-1 block text-gray-600 dark:text-gray-400">{{ $data['card'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <script type="application/json" id="gen-data">{!! $json !!}</script>
    @vite('resources/js/prompt-generator.js')
@endsection
