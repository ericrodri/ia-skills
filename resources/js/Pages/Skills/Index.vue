<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import SkillCard from '@/Components/SkillCard.vue'
import RecentPrompts from '@/Components/RecentPrompts.vue'

const props = defineProps({
    skills: Object,
    professions: Array,
    filters: Object,
    tools: Array,
    // Si la búsqueda no encuentra nada: fichas cercanas o las más vistas.
    suggestions: { type: Array, default: () => [] },
    // true si las sugerencias se parecen a lo buscado; false si son las más usadas.
    related: { type: Boolean, default: false },
    // Lo que se ha buscado en realidad cuando lo escrito parecía una errata.
    corrected: { type: String, default: null },
})

const search = ref(props.filters?.q || '')
const selectedProfession = ref(props.filters?.profession || '')
const selectedTool = ref(props.filters?.tool || '')
const selectedDifficulty = ref(props.filters?.difficulty || '')
const selectedType = ref(props.filters?.type || '')
const selectedSort = ref(props.filters?.sort || 'top')
const searching = ref(false)
// En el móvil los filtros ocupaban toda la primera pantalla: van plegados.
const showFilters = ref(false)
const showOrdenar = ref(true)
const showProfesion = ref(true)
const showTipo = ref(true)
const showHerramienta = ref(!!props.filters?.tool)
const showDificultad = ref(!!props.filters?.difficulty)

let searchTimeout = null
watch(search, () => {
    clearTimeout(searchTimeout)
    searching.value = true
    searchTimeout = setTimeout(() => applyFilters(), 300)
})

function applyFilters() {
    showFilters.value = false
    router.get(route('skills.index'), {
        q: search.value || undefined,
        profession: selectedProfession.value || undefined,
        tool: selectedTool.value || undefined,
        difficulty: selectedDifficulty.value || undefined,
        type: selectedType.value || undefined,
        sort: selectedSort.value,
    }, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
        onFinish: () => { searching.value = false },
    })
}

function clearSearch() {
    search.value = ''
    applyFilters()
}

const difficultyOptions = [
    { value: '', label: 'Cualquiera' },
    { value: 'beginner', label: 'Principiante' },
    { value: 'intermediate', label: 'Intermedio' },
    { value: 'advanced', label: 'Avanzado' },
]
const sortOptions = [
    { value: 'top', label: 'Más usadas' },
    { value: 'saved', label: 'Más guardadas' },
    { value: 'new', label: 'Más recientes' },
    { value: 'trending', label: 'Nuevas más usadas' },
]

const typeLabels = { prompt: 'Prompt', claude_skill: 'Skill', claude_plugin: 'Plugin', mcp_server: 'Servidor MCP' }

// Filtros activos como chips que se pueden quitar de uno en uno: con cinco
// facetas combinables, sin esto no se ve de un vistazo por qué salen pocos resultados.
const activeFilters = computed(() => [
    search.value && { key: 'q', label: `«${search.value}»`, clear: () => { search.value = '' } },
    selectedProfession.value && {
        key: 'profession',
        label: props.professions.find(p => p.slug === selectedProfession.value)?.name ?? selectedProfession.value,
        clear: () => { selectedProfession.value = ''; applyFilters() },
    },
    selectedType.value && { key: 'type', label: typeLabels[selectedType.value] ?? selectedType.value, clear: () => { selectedType.value = ''; applyFilters() } },
    selectedTool.value && { key: 'tool', label: selectedTool.value, clear: () => { selectedTool.value = ''; applyFilters() } },
    selectedDifficulty.value && {
        key: 'difficulty',
        label: difficultyOptions.find(o => o.value === selectedDifficulty.value)?.label,
        clear: () => { selectedDifficulty.value = ''; applyFilters() },
    },
].filter(Boolean))

// La búsqueda no cuenta: ya se ve en su campo.
const filterCount = computed(() => activeFilters.value.filter(f => f.key !== 'q').length)
const totalLabel = computed(() => new Intl.NumberFormat('es-ES', { useGrouping: 'always' }).format(props.skills.total))

function clearAll() {
    selectedProfession.value = ''
    selectedTool.value = ''
    selectedDifficulty.value = ''
    selectedType.value = ''
    // Cambiar `search` ya dispara applyFilters() desde su watcher.
    if (search.value) { search.value = '' } else { applyFilters() }
}

</script>

<template>
    <Head>
        <title>Explorar prompts y skills de IA — ia-skills</title>
    </Head>

    <AppLayout>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
            <!-- Quien vuelve encuentra a mano lo que ya usó (utils/myData) -->
            <RecentPrompts class="mb-6" />

            <!-- Header + search -->
            <div class="mb-5 lg:mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">Explorar skills de IA</h1>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        v-model="search"
                        type="search"
                        aria-label="Buscar skills y prompts"
                        placeholder="Busca por tarea: contrato, foto, Excel…"
                        class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 dark:focus:ring-brand-900/30 outline-none text-base [&::-webkit-search-cancel-button]:hidden transition-colors"
                    />
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center">
                        <svg v-if="searching" class="animate-spin w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        <button v-else-if="search" @click="clearSearch" type="button" aria-label="Limpiar búsqueda" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <button
                type="button"
                class="lg:hidden mb-5 w-full flex items-center justify-between rounded-xl border border-gray-300 dark:border-gray-600 px-4 py-2.5 text-sm font-medium text-gray-800 dark:text-gray-200"
                :aria-expanded="showFilters"
                aria-controls="catalog-filters"
                @click="showFilters = !showFilters"
            >
                <span>Filtrar y ordenar<span v-if="filterCount" class="ml-2 rounded-full bg-brand-600 px-2 py-0.5 text-xs text-white">{{ filterCount }}</span></span>
                <svg :class="['w-4 h-4 transition-transform', showFilters ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filtros: columna en el ordenador, plegados en el móvil -->
                <aside id="catalog-filters" class="lg:w-52 shrink-0" :class="showFilters ? '' : 'hidden lg:block'">
                    <div class="space-y-6 lg:sticky lg:top-20">
                        <!-- Sort -->
                        <div>
                            <button @click="showOrdenar = !showOrdenar" class="flex items-center justify-between w-full text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                <span>Ordenar</span>
                                <svg :class="['w-3.5 h-3.5 transition-transform duration-200', showOrdenar ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div v-if="showOrdenar" class="flex flex-col gap-1">
                                <button
                                    v-for="opt in sortOptions"
                                    :key="opt.value"
                                    @click="selectedSort = opt.value; applyFilters()"
                                    :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedSort === opt.value ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']"
                                >{{ opt.label }}</button>
                            </div>
                        </div>

                        <!-- Profession -->
                        <div>
                            <button @click="showProfesion = !showProfesion" class="flex items-center justify-between w-full text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                <span>Profesión</span>
                                <svg :class="['w-3.5 h-3.5 transition-transform duration-200', showProfesion ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div v-if="showProfesion" class="flex flex-col gap-1">
                                <button @click="selectedProfession = ''; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', !selectedProfession ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Todas</button>
                                <button v-for="p in professions" :key="p.id" @click="selectedProfession = p.slug; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedProfession === p.slug ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">{{ p.name }}</button>
                            </div>
                        </div>

                        <!-- Type -->
                        <div>
                            <button @click="showTipo = !showTipo" class="flex items-center justify-between w-full text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                <span>Tipo</span>
                                <svg :class="['w-3.5 h-3.5 transition-transform duration-200', showTipo ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div v-if="showTipo" class="flex flex-col gap-1">
                                <button @click="selectedType = ''; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', !selectedType ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Todos</button>
                                <button @click="selectedType = 'prompt'; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedType === 'prompt' ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Prompt</button>
                                <button @click="selectedType = 'claude_skill'; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedType === 'claude_skill' ? 'bg-violet-50 dark:bg-violet-900/40 text-violet-700 dark:text-violet-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Skill</button>
                                <button @click="selectedType = 'claude_plugin'; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedType === 'claude_plugin' ? 'bg-amber-50 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Plugin</button>
                                <button @click="selectedType = 'mcp_server'; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedType === 'mcp_server' ? 'bg-sky-50 dark:bg-sky-900/40 text-sky-700 dark:text-sky-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Servidor MCP</button>
                            </div>
                        </div>

                        <!-- Tool (collapsed by default) -->
                        <div>
                            <button @click="showHerramienta = !showHerramienta" class="flex items-center justify-between w-full text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                <span>Herramienta</span>
                                <svg :class="['w-3.5 h-3.5 transition-transform duration-200', showHerramienta ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div v-if="showHerramienta" class="flex flex-col gap-1">
                                <button @click="selectedTool = ''; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', !selectedTool ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">Todas</button>
                                <button v-for="t in tools" :key="t" @click="selectedTool = t; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedTool === t ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">{{ t }}</button>
                            </div>
                        </div>

                        <!-- Difficulty (collapsed by default) -->
                        <div>
                            <button @click="showDificultad = !showDificultad" class="flex items-center justify-between w-full text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                <span>Dificultad</span>
                                <svg :class="['w-3.5 h-3.5 transition-transform duration-200', showDificultad ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div v-if="showDificultad" class="flex flex-col gap-1">
                                <button v-for="opt in difficultyOptions" :key="opt.value" @click="selectedDifficulty = opt.value; applyFilters()" :class="['px-3 py-1.5 rounded-lg text-sm text-left transition-colors', selectedDifficulty === opt.value ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50']">{{ opt.label }}</button>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Results -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ totalLabel }} {{ skills.total === 1 ? 'resultado' : 'resultados' }}</p>
                        <Link :href="route('skills.create')" class="btn-secondary">Compartir una skill</Link>
                    </div>

                    <div v-if="activeFilters.length" class="mb-4 flex flex-wrap items-center gap-2">
                        <button
                            v-for="f in activeFilters"
                            :key="f.key"
                            type="button"
                            @click="f.clear()"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 border border-brand-200 dark:border-brand-800 hover:bg-brand-100 dark:hover:bg-brand-900/50 transition-colors"
                            :aria-label="`Quitar filtro ${f.label}`"
                        >
                            {{ f.label }}
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        <button v-if="activeFilters.length > 1" type="button" @click="clearAll" class="text-xs text-gray-500 dark:text-gray-400 hover:text-brand-600 underline">Quitar todos</button>
                    </div>

                    <p v-if="corrected" class="mb-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                        No hay nada para «{{ filters.q }}». Esto es lo que sale con <strong class="font-semibold text-gray-900 dark:text-white">«{{ corrected }}»</strong>.
                    </p>
                    <div v-if="skills.data.length" class="flex flex-col gap-3">
                        <SkillCard v-for="skill in skills.data" :key="skill.id" :skill="skill" />
                    </div>
                    <div v-else-if="suggestions.length">
                        <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 px-4 py-3 text-sm">
                            <p class="font-medium text-gray-800 dark:text-gray-200">
                                No hay nada<template v-if="filters?.q"> para «{{ filters.q }}»</template><template v-if="activeFilters.length > 1"> con esos filtros</template>.
                            </p>
                            <p v-if="related && activeFilters.length <= 1" class="mt-0.5 text-gray-500 dark:text-gray-400">
                                Esto es lo que más se parece:
                            </p>
                            <p v-else class="mt-0.5 text-gray-500 dark:text-gray-400">
                                Prueba con otras palabras<template v-if="activeFilters.length > 1"> o <button type="button" @click="clearAll" class="text-brand-600 dark:text-brand-400 hover:underline">quita los filtros</button></template>. Mientras, quizá te sirvan estas:
                            </p>
                        </div>
                        <div class="mt-4 flex flex-col gap-3">
                            <SkillCard v-for="skill in suggestions" :key="skill.id" :skill="skill" />
                        </div>
                    </div>
                    <div v-else class="text-center py-20 text-gray-500 dark:text-gray-400">
                        <p class="text-lg">No hay skills con esos filtros.</p>
                        <button @click="clearAll" class="mt-4 text-sm text-brand-600 hover:underline">
                            Limpiar filtros
                        </button>
                    </div>

                    <!-- Pagination -->
                    <div v-if="skills.last_page > 1" class="mt-8 flex justify-center gap-2 flex-wrap">
                        <Link
                            v-for="link in skills.links"
                            :key="link.label"
                            :href="link.url || '#'"
                            :class="[
                                'px-3 py-1.5 rounded-lg text-sm border transition-colors',
                                link.active ? 'bg-brand-600 text-white border-brand-600' : 'border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-brand-300',
                                !link.url ? 'opacity-40 pointer-events-none' : ''
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
