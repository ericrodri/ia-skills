<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import SkillCard from '@/Components/SkillCard.vue'
import RecentPrompts from '@/Components/RecentPrompts.vue'

defineProps({
    professions: Array,
    popularSkills: { type: Array, default: () => [] },
    tools: { type: Array, default: () => [] },
    topSkills: Array,
    collections: { type: Array, default: () => [] },
    whatIsASkill: { type: Array, default: () => [] },
    seasonalGuides: { type: Array, default: () => [] },
})

const auth = usePage().props.auth
const shareRoute = computed(() => auth?.user ? route('skills.create') : route('register'))
</script>

<template>
    <Head>
        <title>ia-skills: skills y prompts de IA para profesionales</title>
    </Head>

    <AppLayout>
        <!-- Hero -->
        <section class="bg-gradient-to-b from-brand-50 to-white dark:from-gray-900 dark:to-gray-900 pt-16 pb-20">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-100 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 text-xs font-semibold mb-6">
                    Únete a la comunidad
                </div>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight tracking-tight">
                    Skills de IA y prompts<br class="hidden sm:block" />
                    <span class="text-brand-600 dark:text-brand-500">que usan los mejores profesionales</span>
                </h1>
                <p class="mt-5 text-lg text-gray-600 dark:text-gray-400 max-w-xl mx-auto">
                    Skills, workflows y prompts de IA organizados por profesión, listos para copiar o instalar en Claude Code.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    <Link :href="route('skills.index')" class="btn-primary text-base px-6 py-3">
                        Explorar skills →
                    </Link>
                    <Link :href="shareRoute" class="btn-secondary text-base px-6 py-3">
                        Compartir mi skill
                    </Link>
                    <Link :href="route('how-it-works')" class="btn-secondary text-base px-6 py-3">
                        ¿Cómo funciona?
                    </Link>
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
                    <a :href="g.url" class="ml-1 text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">{{ g.title }} →</a>
                </template>
            </p>
        </div>

        <!-- Lo más usado: las fichas con más visitantes en 7 días (HomeController::popularSkills) -->
        <section v-if="popularSkills.length" class="max-w-6xl mx-auto px-4 sm:px-6 pt-12">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Lo más usado esta semana</h2>
                <Link :href="route('skills.index')" class="text-sm text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver catálogo →</Link>
            </div>
            <div class="flex flex-col gap-3">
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
                    class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 dark:border-gray-800 p-4 hover:border-brand-300 dark:hover:border-brand-600 hover:bg-brand-50 dark:hover:bg-gray-800/50 transition-all group"
                >
                    <span class="font-semibold text-gray-800 dark:text-gray-200 group-hover:text-brand-700 dark:group-hover:text-brand-400">{{ t.heading }}</span>
                    <span class="shrink-0 text-xs text-gray-400 dark:text-gray-500">{{ t.countLabel }} fichas</span>
                </Link>
            </div>
        </section>

        <!-- Professions grid -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
            <div class="flex items-baseline justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Explora por profesión</h2>
                <Link :href="route('professions.index')" class="text-sm text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver todas →</Link>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <Link
                    v-for="p in professions"
                    :key="p.id"
                    :href="route('professions.show', p.slug)"
                    class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-200 dark:border-gray-800 hover:border-brand-300 dark:hover:border-brand-600 hover:bg-brand-50 dark:hover:bg-gray-800/50 transition-all group text-center"
                >
                    <span class="text-2xl">{{ p.icon }}</span>
                    <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-brand-700 dark:group-hover:text-brand-400 transition-colors">{{ p.name }}</span>
                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ p.skills_count }} skills</span>
                </Link>
            </div>
        </section>

        <!-- Top skills -->
        <section v-if="topSkills?.length" class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Lo más usado en cada profesión</h2>
                <Link :href="route('rankings.index')" class="text-sm text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver ranking →</Link>
            </div>
            <div class="flex flex-col gap-3">
                <SkillCard v-for="skill in topSkills" :key="skill.id" :skill="skill" />
            </div>
        </section>

        <!-- Qué es una skill de IA -->
        <section v-if="whatIsASkill?.length" class="max-w-3xl mx-auto px-4 sm:px-6 pb-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">¿Qué es una skill de IA?</h2>
            <p v-for="(paragraph, i) in whatIsASkill" :key="i" class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">{{ paragraph }}</p>
            <p class="mt-4 text-sm">
                <!-- La guía es la página que responde a «qué es una skill en IA»; la home solo resume. -->
                <a href="/guias/que-es-un-skill-de-ia" class="text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Qué es una skill de IA y en qué se diferencia de un prompt →</a>
                <span class="mx-2 text-gray-300 dark:text-gray-600">·</span>
                <a href="/guias/que-son-los-skills-de-claude-code" class="text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Qué son los skills de Claude Code →</a>
                <span class="mx-2 text-gray-300 dark:text-gray-600">·</span>
                <a href="/guias/prompts-de-ia-por-profesion" class="text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Prompts de IA por profesión →</a>
            </p>
        </section>

        <!-- Colecciones -->
        <section v-if="collections?.length" class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Colecciones</h2>
                <Link :href="route('collections.index')" class="text-sm text-brand-600 dark:text-brand-500 hover:text-brand-700 dark:hover:text-brand-400 font-medium">Ver todas →</Link>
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
                <h2 class="text-3xl font-bold text-white">¿Tienes una skill que funciona?</h2>
                <p class="mt-3 text-brand-200 text-lg">Compártela con la comunidad y ayuda a miles de profesionales a trabajar mejor con IA.</p>
                <Link :href="shareRoute" class="mt-8 inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-gray-100 text-brand-700 dark:text-brand-900 font-semibold rounded-lg hover:bg-brand-50 dark:hover:bg-white transition-colors">
                    Compartir mi skill →
                </Link>
            </div>
        </section>
    </AppLayout>
</template>
