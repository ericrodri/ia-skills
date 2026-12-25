<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
    skill: { type: Object, required: true },
})

// La herramienta enlaza a /herramientas/{slug} cuando existe esa página.
const page = usePage()
const toolSlug = computed(() => page.props.nav?.tools?.[props.skill.tool_name] ?? null)

// Un color por IA para distinguirlas de un vistazo al recorrer la lista.
const toolDots = [
    [/chatgpt|openai/i, 'bg-emerald-500'],
    [/gemini|notebooklm/i, 'bg-blue-500'],
    [/claude/i, 'bg-orange-400'],
]
const toolDot = computed(() => toolDots.find(([re]) => re.test(props.skill.tool_name))?.[1] ?? 'bg-gray-400')

// Miniatura del resultado, en los prompts de imagen que la tienen.
const thumb = computed(() => page.props.nav?.thumbs?.[props.skill.slug] ?? null)

const difficultyLabel = { beginner: 'Principiante', intermediate: 'Intermedio', advanced: 'Avanzado' }

const resourceTypeLabel = { claude_skill: 'Skill', claude_plugin: 'Plugin', mcp_server: 'MCP' }
const resourceTypeClass = {
    claude_skill:  'bg-violet-100 dark:bg-violet-900/50 text-violet-800 dark:text-violet-200',
    claude_plugin: 'bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-200',
    mcp_server:    'bg-sky-100 dark:bg-sky-900/40 text-sky-800 dark:text-sky-200',
}
</script>

<template>
    <!-- Se pulsa toda la tarjeta (el enlace del título la cubre con ::after); los
         enlaces de la línea de datos quedan por encima con z-10. -->
    <article class="skill-card group" :class="thumb ? 'min-h-[8rem] pr-28 sm:pr-36' : ''">
        <!-- Antes del título para que el enlace que cubre la tarjeta quede encima -->
        <img v-if="thumb" :src="thumb" alt="" width="192" height="192" loading="lazy" class="absolute right-4 top-4 h-20 w-20 sm:h-24 sm:w-24 rounded-lg object-cover">
        <h2 class="font-semibold text-gray-900 dark:text-gray-100 leading-snug line-clamp-2">
            <Link
                :href="route('skills.show', skill.slug)"
                class="group-hover:text-brand-700 dark:group-hover:text-brand-300 transition-colors focus:outline-none after:absolute after:inset-0 after:rounded-xl focus-visible:after:ring-2 focus-visible:after:ring-brand-500"
            >{{ skill.title }}</Link>
        </h2>

        <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-gray-600 dark:text-gray-400 line-clamp-2">{{ skill.description }}</p>

        <div class="mt-auto pt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[0.8125rem] text-gray-600 dark:text-gray-400">
            <span class="inline-flex items-center gap-1.5 font-medium text-gray-800 dark:text-gray-200">
                <span class="h-2 w-2 shrink-0 rounded-full" :class="toolDot" aria-hidden="true"></span>
                <Link v-if="toolSlug" :href="route('tools.show', toolSlug)" class="relative z-10 hover:text-brand-700 dark:hover:text-brand-300">{{ skill.tool_name }}</Link>
                <template v-else>{{ skill.tool_name }}</template>
            </span>
            <span
                v-if="skill.resource_type && skill.resource_type !== 'prompt'"
                :class="resourceTypeClass[skill.resource_type]"
                class="rounded px-1.5 py-0.5 text-xs font-medium"
            >{{ resourceTypeLabel[skill.resource_type] }}</span>
            <Link v-if="skill.profession" :href="route('professions.show', skill.profession.slug)" class="relative z-10 hover:text-brand-700 dark:hover:text-brand-300">{{ skill.profession.name }}</Link>
            <span>{{ difficultyLabel[skill.difficulty] }}</span>
            <span v-if="skill.estimated_minutes">{{ skill.estimated_minutes }} min</span>
            <!-- Solo con votos o comentarios: un cero en cada tarjeta no dice nada -->
            <span v-if="skill.vote_score > 0">{{ skill.vote_score }} {{ skill.vote_score === 1 ? 'voto' : 'votos' }}</span>
            <span v-if="skill.comments_count > 0">{{ skill.comments_count }} {{ skill.comments_count === 1 ? 'comentario' : 'comentarios' }}</span>
            <span v-if="skill.author">
                por
                <Link v-if="skill.author.username" :href="route('authors.show', skill.author.username)" class="relative z-10 hover:text-brand-700 dark:hover:text-brand-300">{{ skill.author.name }}</Link>
                <template v-else>{{ skill.author.name }}</template>
            </span>
        </div>
    </article>
</template>
