<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    tools: { type: Array, default: () => [] },
})
</script>

<template>
    <Head>
        <title>Prompts por herramienta — ia-skills</title>
    </Head>

    <AppLayout>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Prompts por herramienta</h1>
            <p class="mt-3 max-w-3xl text-lg text-gray-600 dark:text-gray-400">
                Cada prompt está escrito pensando en un asistente. Elige el que usas y verás los que mejor funcionan en él.
            </p>

            <ul class="mt-10 grid gap-10 lg:grid-cols-3 lg:gap-8">
                <li v-for="t in tools" :key="t.slug">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
                        <Link :href="t.url" class="hover:text-brand-700 dark:hover:text-brand-300">{{ t.heading }}</Link>
                    </h2>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">{{ t.description }}</p>
                    <ul v-if="t.top.length" class="mt-4 divide-y divide-gray-200 dark:divide-gray-800 border-y border-gray-200 dark:border-gray-800">
                        <li v-for="s in t.top" :key="s.url">
                            <Link :href="s.url" class="block py-2.5 text-[0.9375rem] leading-snug text-gray-800 dark:text-gray-200 hover:text-brand-700 dark:hover:text-brand-300">{{ s.title }}</Link>
                        </li>
                    </ul>
                    <Link :href="t.url" class="mt-4 inline-block font-medium text-brand-700 dark:text-brand-300 hover:underline underline-offset-4">Ver las {{ t.countLabel }} fichas</Link>
                </li>
            </ul>

            <p class="mt-12 text-sm text-gray-500 dark:text-gray-400">
                ¿Buscas por tarea? Mira las <Link :href="route('professions.index')" class="text-brand-600 dark:text-brand-400 hover:underline">profesiones</Link>
                o las <Link :href="route('collections.index')" class="text-brand-600 dark:text-brand-400 hover:underline">colecciones</Link>.
            </p>
        </div>
    </AppLayout>
</template>
