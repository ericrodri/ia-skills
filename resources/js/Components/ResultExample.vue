<script setup>
import { ref } from 'vue'

// Imagen hecha con el prompt de la ficha (App\Support\SkillExamples).
defineProps({
    example: { type: Object, required: true },
    eager: { type: Boolean, default: false },
})

const at = ref(50)
</script>

<template>
    <!-- Antes y después: dos imágenes superpuestas y un control para compararlas -->
    <div v-if="example.kind === 'compare'" class="relative aspect-[4/3] overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800 select-none">
        <img :src="example.before.src" :alt="example.before.alt" :width="example.width" :height="example.height" :loading="eager ? 'eager' : 'lazy'" class="absolute inset-0 h-full w-full object-cover" draggable="false">
        <img :src="example.after.src" :alt="example.after.alt" :width="example.width" :height="example.height" :loading="eager ? 'eager' : 'lazy'" class="absolute inset-0 h-full w-full object-cover" :style="{ clipPath: `inset(0 0 0 ${at}%)` }" draggable="false">
        <span class="absolute left-3 top-3 rounded-md bg-gray-950/75 px-2 py-1 text-xs font-medium text-white" aria-hidden="true">Antes</span>
        <span class="absolute right-3 top-3 rounded-md bg-gray-950/75 px-2 py-1 text-xs font-medium text-white" aria-hidden="true">Después</span>
        <input v-model.number="at" type="range" min="0" max="100" aria-label="Comparar el antes y el después" class="peer absolute inset-0 z-10 h-full w-full cursor-ew-resize opacity-0 [touch-action:pan-y]">
        <span class="pointer-events-none absolute inset-y-0 w-0.5 -translate-x-1/2 bg-white shadow" :style="{ left: `${at}%` }" aria-hidden="true"></span>
        <span class="pointer-events-none absolute top-1/2 flex h-10 w-10 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-gray-900 shadow-lg peer-focus-visible:ring-4 peer-focus-visible:ring-brand-500" :style="{ left: `${at}%` }" aria-hidden="true">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7l-5 5 5 5M16 7l5 5-5 5"/></svg>
        </span>
    </div>

    <!-- Dos fotos y el resultado: con 1/3 y 2/3 de ancho, las alturas cuadran -->
    <div v-else-if="example.kind === 'merge'" class="grid grid-cols-[1fr_2fr] gap-2">
        <div class="grid gap-2">
            <img v-for="i in example.inputs" :key="i.src" :src="i.src" :alt="i.alt" width="480" height="360" :loading="eager ? 'eager' : 'lazy'" class="h-full w-full rounded-lg object-cover">
        </div>
        <img :src="example.after.src" :alt="example.after.alt" :width="example.width" :height="example.height" :loading="eager ? 'eager' : 'lazy'" class="h-full w-full rounded-lg object-cover">
    </div>

    <!-- Una foto y el resultado, con la misma proporción -->
    <div v-else-if="example.kind === 'pair'" class="grid max-w-xl grid-cols-2 gap-2">
        <div v-for="(i, n) in [example.inputs[0], example.after]" :key="i.src" class="relative">
            <img :src="i.src" :alt="i.alt" :width="example.width" :height="example.height" :loading="eager ? 'eager' : 'lazy'" class="h-auto w-full rounded-lg border border-gray-200 dark:border-gray-700">
            <span class="absolute left-2 top-2 rounded-md bg-gray-950/75 px-2 py-1 text-xs font-medium text-white" aria-hidden="true">{{ n ? 'Después' : 'Antes' }}</span>
        </div>
    </div>

    <img v-else :src="example.after.src" :alt="example.after.alt" :width="example.width" :height="example.height" :loading="eager ? 'eager' : 'lazy'" class="h-auto w-full rounded-xl border border-gray-200 dark:border-gray-700" :class="example.width > example.height ? 'max-w-xl' : 'max-w-[15rem] sm:max-w-xs'">
</template>
