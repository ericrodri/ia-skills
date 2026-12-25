<script setup>
import { ref } from 'vue'

// Respuesta real de una IA al prompt de la ficha (App\Support\SkillExamples).
// El HTML sale de nuestros .md, con las etiquetas HTML quitadas en el servidor.
defineProps({ text: { type: Object, required: true } })
const emit = defineEmits(['open'])

const open = ref(false)
function expand() {
    open.value = true
    emit('open')
}
</script>

<template>
    <section id="ejemplo" class="mt-8 scroll-mt-20" aria-labelledby="example-title">
        <h2 id="example-title" class="font-semibold text-gray-900 dark:text-gray-100">Ejemplo de respuesta</h2>
        <p class="mt-1.5 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
            Lo que contestó {{ text.tool }} a este prompt. Le dimos datos inventados: {{ text.input }}
        </p>
        <div class="relative mt-3 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700" :class="{ 'max-h-80': !open }">
            <div class="guide-content example-answer p-4 sm:p-5" :inert="!open" v-html="text.html"></div>
            <div v-if="!open" class="absolute inset-x-0 bottom-0 flex justify-center bg-gradient-to-t from-white via-white/90 to-transparent pb-4 pt-20 dark:from-gray-900 dark:via-gray-900/90">
                <button type="button" @click="expand" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-800 hover:border-brand-400 hover:text-brand-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 dark:hover:border-brand-500 dark:hover:text-brand-300">
                    Ver el ejemplo entero
                </button>
            </div>
        </div>
        <p class="mt-2.5 text-sm leading-relaxed text-gray-600 dark:text-gray-400">{{ text.note }}</p>
    </section>
</template>
