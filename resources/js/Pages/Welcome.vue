<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import ResultExample from '@/Components/ResultExample.vue'
import SkillCard from '@/Components/SkillCard.vue'
import RecentPrompts from '@/Components/RecentPrompts.vue'

const props = defineProps({
    professions: Array,
    popularSkills: { type: Array, default: () => [] },
    tools: { type: Array, default: () => [] },
    topSkills: Array,
    collections: { type: Array, default: () => [] },
    whatIsASkill: { type: Array, default: () => [] },
    seasonalGuides: { type: Array, default: () => [] },
    lead: { type: String, default: '' },
    // Muestra del generador: [{ slug, label, prompt, url }]
    generator: { type: Array, default: () => [] },
    // Resultados reales (App\Support\SkillExamples)
    examples: { type: Array, default: () => [] },
})

const query = ref('')
const search = () => router.get(route('skills.index'), query.value.trim() ? { q: query.value.trim() } : {})

const sample = ref(props.generator[0] ?? null)
const copied = ref(false)

function pick(item) {
    sample.value = item
    copied.value = false
}

async function copySample() {
    try {
        await navigator.clipboard.writeText(sample.value.prompt)
    } catch {
        return // Sin permiso para copiar: el texto se puede seleccionar.
    }
    copied.value = true
    setTimeout(() => { copied.value = false }, 2500)
    // Cuenta como el generador (App\Support\PromptGenerator::record).
    if (navigator.sendBeacon && !navigator.webdriver) {
        navigator.sendBeacon('/hola/accion', new URLSearchParams({ g: sample.value.slug, a: 'copiar' }))
    }
}

const auth = usePage().props.auth
const shareRoute = computed(() => auth?.user ? route('skills.create') : route('register'))
</script>

<template>
    <Head>
        <title>ia-skills: skills y prompts de IA para profesionales</title>
    </Head>

    <AppLayout>
        <!-- Cabecera: buscar o llevarse un prompt sin salir de la primera pantalla.
             Los prompts de la muestra los monta el servidor (HomeController::HERO_CASES). -->
        <section class="border-b border-gray-200 dark:border-gray-800 bg-gradient-to-b from-brand-50 to-white dark:from-brand-900/20 dark:to-gray-900">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16 grid gap-10 lg:grid-cols-[1fr_minmax(0,30rem)] lg:gap-14 items-center">
                <div>
                    <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 dark:text-white leading-[1.1] tracking-tight text-balance">
                        Skills de IA y prompts en español, <span class="text-brand-600 dark:text-brand-400">listos para usar</span>
                    </h1>
                    <p class="mt-5 text-lg text-gray-600 dark:text-gray-300 max-w-xl">{{ lead }}</p>
                    <form class="mt-7 flex gap-2 max-w-xl" role="search" @submit.prevent="search">
                        <label for="home-search" class="sr-only">Buscar un prompt</label>
                        <input
                            id="home-search"
                            v-model="query"
                            type="search"
                            enterkeyhint="search"
                            placeholder="Por ejemplo: revisar un contrato"
                            class="min-w-0 flex-1 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-base text-gray-900 dark:text-white placeholder:text-gray-500 dark:placeholder:text-gray-400 focus:border-brand-500 focus:ring-brand-500"
                        />
                        <button type="submit" class="btn-primary px-5 text-base">Buscar</button>
                    </form>
                    <p class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-[0.9375rem] font-medium">
                        <Link :href="route('skills.index')" class="text-brand-700 dark:text-brand-300 hover:underline underline-offset-4">Ver todo el catálogo</Link>
                        <!-- Blade, no Inertia: enlace normal -->
                        <a :href="route('prompt-generator')" class="text-brand-700 dark:text-brand-300 hover:underline underline-offset-4">Crear un prompt a medida</a>
                        <Link :href="route('how-it-works')" class="text-brand-700 dark:text-brand-300 hover:underline underline-offset-4">Cómo funciona</Link>
                    </p>
                </div>

                <div v-if="sample" class="min-w-0 rounded-2xl bg-gray-900 dark:bg-gray-950 ring-1 ring-gray-900/10 dark:ring-white/10 shadow-xl shadow-brand-900/10">
                    <div class="flex flex-wrap gap-1.5 px-4 pt-4" role="group" aria-label="Elige un ejemplo de prompt">
                        <button
                            v-for="g in generator"
                            :key="g.slug"
                            type="button"
                            :aria-pressed="g.slug === sample.slug"
                            @click="pick(g)"
                            class="shrink-0 rounded-lg px-3 py-1.5 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                            :class="g.slug === sample.slug ? 'bg-brand-600 text-white' : 'text-gray-300 hover:bg-white/10'"
                        >{{ g.label }}</button>
                    </div>
                    <p class="h-64 overflow-y-auto whitespace-pre-line px-5 py-4 text-[0.9375rem] leading-relaxed text-gray-100" tabindex="0" aria-live="polite">{{ sample.prompt }}</p>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-white/10 px-5 py-4">
                        <button type="button" class="btn-primary" @click="copySample">{{ copied ? '¡Copiado!' : 'Copiar prompt' }}</button>
                        <a :href="sample.url" class="text-sm font-medium text-brand-300 hover:underline underline-offset-4">Adaptarlo a mi caso →</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quien vuelve encuentra a mano lo que ya usó (utils/myData) -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <RecentPrompts class="mt-8" />
            <!-- Guías de temporada (HomeController::SEASONAL_GUIDES). Son Blade, así que <a>, no <Link>. -->
            <p v-if="seasonalGuides.length" class="mt-8 text-sm text-gray-600 dark:text-gray-400">
                <span class="font-semibold text-gray-800 dark:text-gray-200">De temporada:</span>
                <template v-for="(g, i) in seasonalGuides" :key="g.url">
                    <span v-if="i" class="mx-2 text-gray-300 dark:text-gray-600">·</span>
                    <a :href="g.url" class="ml-1 text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">{{ g.title }} →</a>
                </template>
            </p>
        </div>

        <!-- Lo que sale de verdad: en el móvil, dos; las demás, en sus fichas -->
        <section v-if="examples.length" class="max-w-6xl mx-auto px-4 sm:px-6 pt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Así quedan las fotos</h2>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Hechas en Gemini con estos prompts, sin retoques. Mueve el control para comparar.</p>
            <ul class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 max-lg:[&>*:nth-child(n+3)]:hidden">
                <li v-for="e in examples" :key="e.url">
                    <ResultExample :example="e" />
                    <Link :href="e.url" class="mt-3 inline-block font-semibold text-gray-900 dark:text-gray-100 hover:text-brand-700 dark:hover:text-brand-300">{{ e.label }} <span aria-hidden="true">→</span></Link>
                </li>
            </ul>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Las personas de las fotos son inventadas.</p>
        </section>

        <!-- Lo más usado: las fichas con más visitantes en 7 días (HomeController::popularSkills) -->
        <section v-if="popularSkills.length" class="max-w-6xl mx-auto px-4 sm:px-6 pt-12">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Lo más usado esta semana</h2>
                <Link :href="route('skills.index')" class="text-sm text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver catálogo →</Link>
            </div>
            <div class="grid gap-3 lg:grid-cols-2 lg:gap-4">
                <SkillCard v-for="skill in popularSkills" :key="skill.id" :skill="skill" />
            </div>
        </section>

        <!-- Prompts por herramienta -->
        <section v-if="tools.length" class="max-w-6xl mx-auto px-4 sm:px-6 pt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">¿Qué IA usas?</h2>
            <div class="grid gap-3 sm:grid-cols-3">
                <Link
                    v-for="t in tools"
                    :key="t.url"
                    :href="t.url"
                    class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 dark:border-gray-700 p-4 hover:border-brand-300 dark:hover:border-brand-600 hover:bg-brand-50 dark:hover:bg-gray-800/50 transition-all group"
                >
                    <span class="font-semibold text-gray-800 dark:text-gray-200 group-hover:text-brand-700 dark:group-hover:text-brand-400">{{ t.heading }}</span>
                    <span class="shrink-0 text-xs text-gray-500 dark:text-gray-400">{{ t.countLabel }} fichas</span>
                </Link>
            </div>
        </section>

        <!-- Professions grid -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
            <div class="flex items-baseline justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Explora por profesión</h2>
                <Link :href="route('professions.index')" class="text-sm text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver todas →</Link>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <Link
                    v-for="p in professions"
                    :key="p.id"
                    :href="route('professions.show', p.slug)"
                    class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-brand-300 dark:hover:border-brand-600 hover:bg-brand-50 dark:hover:bg-gray-800/50 transition-all group text-center"
                >
                    <span class="text-2xl">{{ p.icon }}</span>
                    <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-brand-700 dark:group-hover:text-brand-400 transition-colors">{{ p.name }}</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ p.skills_count }} skills</span>
                </Link>
            </div>
        </section>

        <!-- Top skills -->
        <section v-if="topSkills?.length" class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Lo más usado en cada profesión</h2>
                <Link :href="route('rankings.index')" class="text-sm text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver ranking →</Link>
            </div>
            <!-- En el móvil, cinco: las demás están en el ranking -->
            <div class="grid gap-3 lg:grid-cols-2 lg:gap-4 max-sm:[&>*:nth-child(n+6)]:hidden">
                <SkillCard v-for="skill in topSkills" :key="skill.id" :skill="skill" />
            </div>
        </section>

        <!-- Qué es una skill de IA -->
        <section v-if="whatIsASkill?.length" class="max-w-3xl mx-auto px-4 sm:px-6 pb-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">¿Qué es una skill de IA?</h2>
            <p v-for="(paragraph, i) in whatIsASkill" :key="i" class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">{{ paragraph }}</p>
            <p class="mt-4 text-sm">
                <!-- La guía es la página que responde a «qué es una skill en IA»; la home solo resume. -->
                <a href="/guias/que-es-un-skill-de-ia" class="text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Qué es una skill de IA y en qué se diferencia de un prompt →</a>
                <span class="mx-2 text-gray-300 dark:text-gray-600">·</span>
                <a href="/guias/que-son-los-skills-de-claude-code" class="text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Qué son los skills de Claude Code →</a>
                <span class="mx-2 text-gray-300 dark:text-gray-600">·</span>
                <a href="/guias/prompts-de-ia-por-profesion" class="text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Prompts de IA por profesión →</a>
            </p>
        </section>

        <!-- Colecciones -->
        <section v-if="collections?.length" class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Colecciones</h2>
                <Link :href="route('collections.index')" class="text-sm text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver todas →</Link>
            </div>
            <ul class="grid gap-4 sm:grid-cols-3">
                <li v-for="c in collections" :key="c.slug">
                    <Link :href="c.url" class="block h-full rounded-2xl border border-gray-200 dark:border-gray-700 p-5 hover:border-brand-300 dark:hover:border-brand-500 transition-colors">
                        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400">{{ c.profession }} · {{ c.count }} skills</p>
                        <p class="mt-2 font-semibold text-gray-900 dark:text-gray-100">{{ c.title }}</p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">{{ c.description }}</p>
                    </Link>
                </li>
            </ul>
        </section>

        <!-- CTA banner -->
        <section class="bg-brand-600 dark:bg-brand-800 py-16">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 text-center">
                <h2 class="text-3xl font-bold text-white">¿Tienes un prompt que te funciona?</h2>
                <p class="mt-3 text-brand-100 text-lg">Publícalo gratis, con tu nombre, para que otros lo encuentren.</p>
                <Link :href="shareRoute" class="mt-8 inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-gray-100 text-brand-700 dark:text-brand-900 font-semibold rounded-lg hover:bg-brand-50 dark:hover:bg-white transition-colors">
                    Compartir mi skill →
                </Link>
            </div>
        </section>
    </AppLayout>
</template>
