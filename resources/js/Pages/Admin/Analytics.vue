<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import AdminNav from '@/Components/AdminNav.vue'

// Panel de la analítica propia (App\Support\Analytics::report).
const props = defineProps({
    report: { type: Object, required: true },
    ranges: { type: Array, required: true },
})

const fmt = new Intl.NumberFormat('es-ES')
const n = (v) => fmt.format(v)

function change(current, previous) {
    if (!previous) return null
    return Math.round(((current - previous) / previous) * 100)
}

const tiles = computed(() => {
    const t = props.report.totals
    return [
        { label: 'Visitantes', value: n(t.visitors), change: change(t.visitors, t.prevVisitors), hint: 'Suma de visitantes únicos de cada día' },
        { label: 'Páginas vistas', value: n(t.views), change: change(t.views, t.prevViews) },
        { label: 'Páginas por visitante', value: String(t.perVisitor).replace('.', ',') },
    ]
})

// Gráfico de barras: visitantes por día.
const W = 720
const H = 180
const PAD_B = 22
const series = computed(() => props.report.series)
const maxVisitors = computed(() => Math.max(1, ...series.value.map((d) => d.visitors)))
const bars = computed(() => {
    const count = series.value.length
    const slot = W / count
    const width = Math.max(2, slot - 2)
    return series.value.map((d, i) => {
        const h = Math.round((d.visitors / maxVisitors.value) * (H - PAD_B - 8))
        return { ...d, x: i * slot + 1, y: H - PAD_B - h, w: width, h, slotX: i * slot, slot }
    })
})
const tickEvery = computed(() => Math.ceil(series.value.length / 8))
const hovered = ref(null)

function dayLabel(iso, long = false) {
    const d = new Date(iso + 'T00:00:00')
    return d.toLocaleDateString('es-ES', long ? { weekday: 'short', day: 'numeric', month: 'short' } : { day: 'numeric', month: 'short' })
}

const share = (part, rows) => {
    const total = rows.reduce((s, r) => s + r.views, 0)
    return total ? Math.round((part / total) * 100) : 0
}

const deviceNames = { mobile: 'Móvil', desktop: 'Ordenador', tablet: 'Tableta' }

const aiGroups = [
    { key: 'asistente', label: 'Lecturas de asistentes', hint: 'ChatGPT, Claude, Perplexity… leyendo una página para responder a alguien' },
    { key: 'agente', label: 'Instalaciones y agentes', hint: 'skill.md, CLI y MCP de ia-skills, Claude Code' },
    { key: 'indice', label: 'Rastreos para IA y buscadores', hint: 'Google, Bing, OpenAI, Anthropic, Amazon… indexando o entrenando' },
]
const groupNames = { asistente: 'asistente', agente: 'agente', indice: 'rastreo' }
const kindNames = { skill_md: 'skill.md', llms: 'llms.txt', api: 'API', guia: 'Guías', ficha: 'Fichas', otra: 'Otras páginas' }

const mcpCards = [
    { key: 'conectar', label: 'Conexiones', value: (m) => m.actions.conectar },
    { key: 'buscar', label: 'Búsquedas', value: (m) => m.actions.buscar },
    { key: 'leer', label: 'Fichas leídas', value: (m) => m.actions.leer },
    { key: 'cuenta', label: 'Con cuenta', value: (m) => m.access.cuenta },
]
</script>

<template>
    <AppLayout>
        <Head title="Analítica" />

        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
            <AdminNav />
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Analítica</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Solo cuentan visitas con señal de una persona (ratón, toque, scroll o tecla), sin cookies. Tus visitas como admin no cuentan. Datos fiables desde el 7 de noviembre de 2026 por la tarde.</p>
                </div>
                <nav class="flex gap-1 rounded-xl bg-gray-100 dark:bg-gray-800 p-1 text-sm" aria-label="Periodo">
                    <Link
                        v-for="r in ranges"
                        :key="r"
                        :href="route('admin.analytics', { dias: r })"
                        preserve-scroll
                        :class="[
                            'px-3 py-1.5 rounded-lg',
                            r === report.days ? 'bg-white dark:bg-gray-700 font-semibold text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white',
                        ]"
                    >{{ r }} días</Link>
                </nav>
            </div>

            <!-- Cifras -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div v-for="t in tiles" :key="t.label" class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5" :title="t.hint">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ t.label }}</p>
                    <p class="mt-1 text-3xl font-bold text-gray-900 dark:text-white tabular-nums">{{ t.value }}</p>
                    <p v-if="t.change !== null && t.change !== undefined" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        <span :class="t.change >= 0 ? 'text-green-700 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                            {{ t.change >= 0 ? '▲' : '▼' }} {{ Math.abs(t.change) }} %
                        </span>
                        frente a los {{ report.days }} días anteriores
                    </p>
                </div>
            </div>

            <!-- Uso por IA: la métrica de producto (App\Support\AiUsage) -->
            <section class="rounded-2xl border border-brand-200 dark:border-brand-800/60 bg-brand-50/50 dark:bg-brand-900/10 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Uso por IA</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Asistentes, agentes y rastreadores que consumen ia-skills. Solo los que se identifican; registro desde el 7 de noviembre de 2026.</p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div v-for="g in aiGroups" :key="g.key" class="rounded-xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 p-4" :title="g.hint">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ g.label }}</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white tabular-nums">{{ n(report.ai.groups[g.key]) }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ g.hint }}</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-3">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Por asistente o rastreador</h3>
                        <ul class="mt-2 space-y-1.5 text-sm">
                            <li v-for="a in report.ai.agents" :key="a.label" class="flex justify-between gap-3">
                                <span class="text-gray-700 dark:text-gray-300">{{ a.label }} <span class="text-xs text-gray-400">· {{ groupNames[a.grp] }}</span></span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(a.hits) }}</span>
                            </li>
                            <li v-if="!report.ai.agents.length" class="text-gray-400">Sin datos en este periodo.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Páginas que leen los asistentes</h3>
                        <ul class="mt-2 space-y-1.5 text-xs">
                            <li v-for="p in report.ai.pages" :key="p.label" class="flex justify-between gap-3">
                                <a :href="p.label" target="_blank" rel="noopener" class="truncate text-gray-600 dark:text-gray-400 hover:text-brand-600" :title="p.label">{{ p.label }}</a>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(p.hits) }}</span>
                            </li>
                            <li v-if="!report.ai.pages.length" class="text-gray-400">Todavía ninguna lectura de asistentes.</li>
                        </ul>
                        <h3 class="mt-5 text-sm font-semibold text-gray-900 dark:text-white">Qué piden asistentes y agentes</h3>
                        <ul class="mt-2 space-y-1.5 text-sm">
                            <li v-for="k in report.ai.kinds" :key="k.label" class="flex justify-between">
                                <span class="text-gray-700 dark:text-gray-300">{{ kindNames[k.label] ?? k.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(k.hits) }}</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Skills más instaladas <span class="font-normal text-gray-400">(histórico: {{ n(report.ai.installsTotal) }})</span></h3>
                        <ul class="mt-2 space-y-1.5 text-xs">
                            <li v-for="s in report.ai.topInstalled" :key="s.slug" class="flex justify-between gap-3">
                                <a :href="`/skills/${s.slug}`" target="_blank" rel="noopener" class="truncate text-gray-600 dark:text-gray-400 hover:text-brand-600" :title="s.label">{{ s.label }}</a>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(s.hits) }}</span>
                            </li>
                            <li v-if="!report.ai.topInstalled.length" class="text-gray-400">Aún no hay instalaciones.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Conector MCP remoto (App\Support\McpUsage) -->
            <section v-if="report.mcp" class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Conector MCP</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Uso de /api/mcp sin contar el nuestro (administradores: {{ n(report.mcp.access.propio) }}). Registro desde el 15 de noviembre de 2026.</p>

                <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div v-for="m in mcpCards" :key="m.key" class="rounded-xl border border-gray-100 dark:border-gray-800 p-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ m.label }}</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white tabular-nums">{{ n(m.value(report.mcp)) }}</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-3">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Por cliente</h3>
                        <ul class="mt-2 space-y-1.5 text-sm">
                            <li v-for="c in report.mcp.clients" :key="c.label" class="flex justify-between gap-3">
                                <span class="text-gray-700 dark:text-gray-300">{{ c.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(c.hits) }}</span>
                            </li>
                            <li v-if="!report.mcp.clients.length" class="text-gray-400">Sin uso externo en este periodo.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Qué buscan</h3>
                        <ul class="mt-2 space-y-1.5 text-xs">
                            <li v-for="s in report.mcp.searches" :key="s.label" class="flex justify-between gap-3">
                                <span class="truncate text-gray-600 dark:text-gray-400" :title="s.label">{{ s.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(s.hits) }}</span>
                            </li>
                            <li v-if="!report.mcp.searches.length" class="text-gray-400">Todavía ninguna búsqueda.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Fichas que leen</h3>
                        <ul class="mt-2 space-y-1.5 text-xs">
                            <li v-for="r in report.mcp.reads" :key="r.label" class="flex justify-between gap-3">
                                <a :href="`/skills/${r.label}`" target="_blank" rel="noopener" class="truncate text-gray-600 dark:text-gray-400 hover:text-brand-600" :title="r.label">{{ r.label }}</a>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(r.hits) }}</span>
                            </li>
                            <li v-if="!report.mcp.reads.length" class="text-gray-400">Todavía ninguna lectura.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Cuentas: si vuelven (App\Support\AccountActivity) -->
            <section v-if="report.accounts" class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Cuentas</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Si la gente usa su cuenta después de crearla: en la web con la sesión iniciada o desde el conector. Registro desde el 30 de noviembre de 2026; las cuentas anteriores solo cuentan desde entonces.
                </p>
                <dl class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div><dt class="text-gray-500 dark:text-gray-400">Nuevas</dt><dd class="text-xl font-semibold tabular-nums text-gray-900 dark:text-white">{{ n(report.accounts.new) }}</dd></div>
                    <div><dt class="text-gray-500 dark:text-gray-400" title="De las nuevas, las que han vuelto otro día">Han vuelto otro día</dt><dd class="text-xl font-semibold tabular-nums text-gray-900 dark:text-white">{{ n(report.accounts.returned) }}</dd></div>
                    <div><dt class="text-gray-500 dark:text-gray-400" title="De las nuevas, a las que se mandó el pack de bienvenida">Con pack de bienvenida</dt><dd class="text-xl font-semibold tabular-nums text-gray-900 dark:text-white">{{ n(report.accounts.welcomed) }}</dd></div>
                    <div><dt class="text-gray-500 dark:text-gray-400" title="Cuentas de cualquier fecha con actividad en el periodo">Activas</dt><dd class="text-xl font-semibold tabular-nums text-gray-900 dark:text-white">{{ n(report.accounts.active) }}</dd></div>
                    <div><dt class="text-gray-500 dark:text-gray-400" title="Cuentas que han copiado o abierto un prompt con la sesión iniciada en el periodo (desde el 13-12-2026)">Usan prompts con cuenta</dt><dd class="text-xl font-semibold tabular-nums text-gray-900 dark:text-white">{{ n(report.accounts.using ?? 0) }}</dd></div>
                    <div><dt class="text-gray-500 dark:text-gray-400" title="Cuentas con datos guardados para rellenar prompts (total)">Con datos guardados</dt><dd class="text-xl font-semibold tabular-nums text-gray-900 dark:text-white">{{ n(report.accounts.withData ?? 0) }}</dd></div>
                </dl>
            </section>

            <!-- /generador-de-prompts (App\Support\PromptGenerator) -->
            <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Generador de prompts</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ n(report.generator.total) }} prompts copiados o abiertos en una IA. Registro desde el 25 de diciembre de 2026.</p>
                <div v-if="report.generator.total" class="mt-4 grid gap-6 lg:grid-cols-2">
                    <ul v-for="(list, i) in [report.generator.tasks, report.generator.actions]" :key="i" class="space-y-1.5 text-sm">
                        <li v-for="r in list" :key="r.label" class="flex justify-between gap-3">
                            <span class="text-gray-700 dark:text-gray-300">{{ r.label }}</span>
                            <span class="tabular-nums text-gray-900 dark:text-white">{{ n(r.hits) }}</span>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Botón «Copiar» de las guías (App\Support\GuideCopies) -->
            <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Prompts copiados en las guías</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ n(report.guideCopies.total) }} copias con el botón. Registro desde el 25 de diciembre de 2026.</p>
                <ul v-if="report.guideCopies.total" class="mt-4 space-y-1.5 text-sm">
                    <li v-for="r in report.guideCopies.guides" :key="r.label" class="flex justify-between gap-3">
                        <span class="text-gray-700 dark:text-gray-300">{{ r.label }}</span>
                        <span class="tabular-nums text-gray-900 dark:text-white">{{ n(r.hits) }}</span>
                    </li>
                </ul>
            </section>

            <!-- Uso de las fichas: botones pulsados (App\Support\SkillActions) -->
            <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Uso de las fichas</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Botones pulsados en las fichas: copiar, abrir en una IA, rellenar los datos del prompt o instalar. Registro desde el 8 de noviembre de 2026.
                    <template v-if="report.skillActions.skillVisitors">
                        {{ n(report.skillActions.total) }} usos para {{ n(report.skillActions.skillVisitors) }} visitas a fichas.
                    </template>
                </p>
                <div class="mt-4 grid gap-6 lg:grid-cols-3">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Por botón</h3>
                        <ul class="mt-2 space-y-1.5 text-sm">
                            <li v-for="a in report.skillActions.actions" :key="a.label" class="flex justify-between gap-3">
                                <span class="text-gray-700 dark:text-gray-300">{{ a.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(a.hits) }}</span>
                            </li>
                            <li v-if="!report.skillActions.actions.length" class="text-gray-400">Sin datos en este periodo.</li>
                        </ul>
                    </div>
                    <div class="lg:col-span-2">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Fichas más usadas</h3>
                        <table class="mt-2 w-full text-xs">
                            <thead class="text-left text-gray-500 dark:text-gray-400">
                                <tr><th class="py-1.5 font-medium">Ficha</th><th class="py-1.5 font-medium text-right">Usos</th><th class="py-1.5 font-medium text-right" title="Visitantes de la ficha en el periodo">Visitantes</th></tr>
                            </thead>
                            <tbody>
                                <tr v-for="s in report.skillActions.skills" :key="s.slug" class="border-t border-gray-100 dark:border-gray-800">
                                    <td class="py-1.5 pr-3 max-w-0 w-full">
                                        <a :href="`/skills/${s.slug}`" target="_blank" rel="noopener" class="block truncate text-gray-600 dark:text-gray-400 hover:text-brand-600" :title="s.label">{{ s.label }}</a>
                                    </td>
                                    <td class="py-1.5 text-right tabular-nums text-gray-900 dark:text-white">{{ n(s.hits) }}</td>
                                    <td class="py-1.5 pl-3 text-right tabular-nums text-gray-500 dark:text-gray-400">{{ n(s.visitors) }}</td>
                                </tr>
                                <tr v-if="!report.skillActions.skills.length"><td colspan="3" class="py-4 text-center text-gray-400">Todavía nadie ha usado un botón.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Búsquedas sin resultados (App\Support\SearchMisses) -->
            <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Búsquedas sin resultados</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Lo que la gente busca en el catálogo y no encuentra: fichas por escribir o sinónimos que faltan en la búsqueda. Registro desde el 12 de noviembre de 2026.
                </p>
                <ul v-if="report.searchMisses?.length" class="mt-3 grid gap-x-8 gap-y-1.5 text-sm sm:grid-cols-2">
                    <li v-for="m in report.searchMisses" :key="m.label" class="flex justify-between gap-3">
                        <a :href="`/skills?q=${encodeURIComponent(m.label)}`" target="_blank" rel="noopener" class="truncate text-gray-700 dark:text-gray-300 hover:text-brand-600">{{ m.label }}</a>
                        <span class="tabular-nums text-gray-900 dark:text-white">{{ n(m.hits) }}</span>
                    </li>
                </ul>
                <p v-else class="mt-3 text-sm text-gray-400">Ninguna en este periodo.</p>
            </section>

            <!-- Visitantes por día -->
            <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <h2 class="font-semibold text-gray-900 dark:text-white">Visitantes por día</h2>
                <div class="relative mt-4">
                    <svg :viewBox="`0 0 ${W} ${H}`" class="w-full h-auto" role="img" :aria-label="`Visitantes por día en los últimos ${report.days} días`" @mouseleave="hovered = null">
                        <line :x1="0" :x2="W" :y1="H - PAD_B" :y2="H - PAD_B" class="stroke-gray-200 dark:stroke-gray-700" stroke-width="1" />
                        <g v-for="(b, i) in bars" :key="b.day">
                            <rect :x="b.x" :y="b.y" :width="b.w" :height="b.h" rx="2" :class="hovered === i ? 'fill-brand-700 dark:fill-brand-300' : 'fill-brand-500 dark:fill-brand-400'" />
                            <rect :x="b.slotX" :y="0" :width="b.slot" :height="H - PAD_B" fill="transparent" @mouseenter="hovered = i" @focus="hovered = i" tabindex="0" />
                            <text v-if="i % tickEvery === 0" :x="b.slotX + b.slot / 2" :y="H - 6" text-anchor="middle" class="fill-gray-400 text-[10px]">{{ dayLabel(b.day) }}</text>
                        </g>
                    </svg>
                    <div
                        v-if="hovered !== null"
                        class="pointer-events-none absolute -top-2 rounded-lg bg-gray-900 dark:bg-gray-100 px-3 py-2 text-xs text-white dark:text-gray-900 shadow-lg"
                        :style="{ left: `${((bars[hovered].slotX + bars[hovered].slot / 2) / W) * 100}%`, transform: 'translate(-50%, -100%)' }"
                    >
                        <p class="font-semibold capitalize">{{ dayLabel(bars[hovered].day, true) }}</p>
                        <p>{{ n(bars[hovered].visitors) }} visitantes · {{ n(bars[hovered].views) }} páginas</p>
                    </div>
                </div>
            </section>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Páginas -->
                <section class="lg:col-span-2 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Páginas más vistas</h2>
                    <table class="mt-3 w-full text-sm">
                        <thead class="text-left text-xs text-gray-500 dark:text-gray-400">
                            <tr><th class="py-2 font-medium">Página</th><th class="py-2 font-medium text-right">Visitantes</th><th class="py-2 font-medium text-right">Vistas</th></tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in report.pages" :key="p.label" class="border-t border-gray-100 dark:border-gray-800">
                                <td class="py-2 pr-3 max-w-0 w-full">
                                    <a :href="p.label" target="_blank" rel="noopener" class="block truncate text-gray-700 dark:text-gray-300 hover:text-brand-600" :title="p.label">{{ p.label }}</a>
                                </td>
                                <td class="py-2 text-right tabular-nums text-gray-900 dark:text-white">{{ n(p.visitors) }}</td>
                                <td class="py-2 pl-3 text-right tabular-nums text-gray-500 dark:text-gray-400">{{ n(p.views) }}</td>
                            </tr>
                            <tr v-if="!report.pages.length"><td colspan="3" class="py-6 text-center text-gray-400">Todavía no hay visitas registradas.</td></tr>
                        </tbody>
                    </table>
                </section>

                <div class="space-y-6">
                    <!-- Procedencia -->
                    <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                        <h2 class="font-semibold text-gray-900 dark:text-white">De dónde llegan</h2>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li v-for="s in report.sources" :key="s.label ?? 'directo'">
                                <div class="flex justify-between gap-3">
                                    <span class="truncate text-gray-700 dark:text-gray-300">{{ s.label ?? 'Directo o desconocido' }}</span>
                                    <span class="tabular-nums text-gray-900 dark:text-white">{{ share(s.views, report.sources) }} %</span>
                                </div>
                                <div class="mt-1 h-1.5 rounded-full bg-gray-100 dark:bg-gray-800"><div class="h-1.5 rounded-full bg-brand-500 dark:bg-brand-400" :style="{ width: share(s.views, report.sources) + '%' }" /></div>
                            </li>
                        </ul>
                    </section>

                    <!-- Dispositivos -->
                    <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Dispositivos</h2>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li v-for="d in report.devices" :key="d.label" class="flex justify-between">
                                <span class="text-gray-700 dark:text-gray-300">{{ deviceNames[d.label] ?? d.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ share(d.views, report.devices) }} %</span>
                            </li>
                        </ul>
                    </section>

                    <!-- Afiliados -->
                    <section class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Clics en afiliados</h2>
                        <ul v-if="report.affiliates.tools.length" class="mt-3 space-y-2 text-sm">
                            <li v-for="a in report.affiliates.tools" :key="a.label" class="flex justify-between">
                                <span class="text-gray-700 dark:text-gray-300">{{ a.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(a.clicks) }}</span>
                            </li>
                        </ul>
                        <p v-else class="mt-3 text-sm text-gray-400">Sin clics en este periodo.</p>
                        <template v-if="report.affiliates.pages.length">
                            <p class="mt-4 text-xs font-medium text-gray-500 dark:text-gray-400">Desde qué páginas</p>
                            <ul class="mt-2 space-y-1.5 text-xs">
                                <li v-for="p in report.affiliates.pages" :key="p.label + p.tool" class="flex justify-between gap-3">
                                    <a :href="p.label" target="_blank" rel="noopener" class="truncate text-gray-600 dark:text-gray-400 hover:text-brand-600" :title="p.label">{{ p.label }}</a>
                                    <span class="tabular-nums text-gray-900 dark:text-white">{{ n(p.clicks) }}</span>
                                </li>
                            </ul>
                        </template>
                    </section>

                    <!-- Campañas -->
                    <section v-if="report.campaigns.length" class="rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Campañas (utm_source)</h2>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li v-for="c in report.campaigns" :key="c.label" class="flex justify-between">
                                <span class="text-gray-700 dark:text-gray-300">{{ c.label }}</span>
                                <span class="tabular-nums text-gray-900 dark:text-white">{{ n(c.visitors) }}</span>
                            </li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
