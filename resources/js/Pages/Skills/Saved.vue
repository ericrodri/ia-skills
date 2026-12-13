<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import axios from 'axios'
import AppLayout from '@/Layouts/AppLayout.vue'
import SkillCard from '@/Components/SkillCard.vue'
import RecentPrompts from '@/Components/RecentPrompts.vue'
import { fillPrompt, promptFields } from '@/utils/promptFields'
import { promptParts } from '@/utils/promptParts'
import { loadLocal, clearLocal } from '@/utils/myData'

const props = defineProps({
    skills: { type: Object, default: null },
    hasApiToken: Boolean,
    // Pack de regalo de la cuenta nueva (App\Support\WelcomePack): { pack, choices } o null.
    welcome: { type: Object, default: null },
    // Últimos prompts usados con su cuenta y cuántos datos tiene guardados
    // (App\Support\MyPromptData).
    recent: { type: Array, default: () => [] },
    myDataCount: { type: Number, default: 0 },
})

const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1)

// Copiar otra vez un prompt usado, ya rellenado con sus datos.
const copiedSlug = ref('')
function filledCount(item) {
    return promptFields(item.prompt_content).filter(f => item.values?.[f.key]?.trim()).length
}
function copyRecent(item) {
    navigator.clipboard.writeText(promptParts(fillPrompt(item.prompt_content, item.values ?? {})).main)
    copiedSlug.value = item.slug
    setTimeout(() => { if (copiedSlug.value === item.slug) copiedSlug.value = '' }, 2000)
    if (navigator.sendBeacon && !navigator.webdriver) {
        navigator.sendBeacon('/hola/accion', new URLSearchParams({ s: item.slug, a: 'copiar' }))
    }
}

function forgetData() {
    if (!confirm('¿Borrar tus datos guardados? Los prompts dejarán de rellenarse solos. Tu historial y tus guardadas se quedan.')) return
    clearLocal()
    router.delete(route('my-data.destroy'), { preserveScroll: true })
}

// Sin cuenta: lo que recuerda este navegador.
const hasLocal = ref(false)
onMounted(() => {
    const local = loadLocal()
    hasLocal.value = local.recent.length > 0 || Object.keys(local.fields).length > 0 || Object.keys(local.skills).length > 0
    // Cuenta nueva (o recién entrada): sus datos de este navegador pasan a la cuenta.
    if (props.skills !== null && Object.keys(local.fields).length && !localStorage.getItem('misDatosSubidos')) {
        axios.put(route('my-data.update'), { skill: null, fields: local.fields, values: {} })
            .then(() => localStorage.setItem('misDatosSubidos', '1'))
            .catch(() => {})
    }
})
function forgetLocal() {
    if (!confirm('¿Olvidar tus últimos prompts y tus datos en este navegador?')) return
    clearLocal()
    hasLocal.value = false
    router.reload()
}
</script>

<template>
    <Head><title>Skills guardadas — ia-skills</title></Head>
    <AppLayout>
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">

            <!-- Estado guest -->
            <div v-if="skills === null" class="py-4">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">Skills guardadas</h1>
                <p class="text-gray-500 dark:text-gray-400 mb-10">Tu biblioteca personal de skills de IA, siempre a mano.</p>

                <div v-if="hasLocal" class="mb-10">
                    <RecentPrompts :nudge="false" />
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Este navegador recuerda tus últimos prompts y los datos que escribiste en ellos. Con una cuenta los tienes en cualquier dispositivo.
                        <button type="button" @click="forgetLocal" class="underline hover:no-underline">Olvidarlos en este navegador</button>
                    </p>
                </div>

                <div class="grid sm:grid-cols-3 gap-4 mb-10">
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 p-5">
                        <div class="text-2xl mb-3">🔖</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-1">Guarda las que más usas</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Marca cualquier skill con el botón guardar y tenlas siempre localizadas.</p>
                    </div>
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 p-5">
                        <div class="text-2xl mb-3">⚡</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-1">Tus prompts, ya rellenados</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Tu historial de prompts usados y tus datos (tipo de empresa, sector…) se rellenan solos, en el móvil y en el ordenador.</p>
                    </div>
                    <div class="rounded-xl border border-brand-100 dark:border-brand-800 bg-brand-50 dark:bg-brand-900/20 p-5">
                        <div class="text-2xl mb-3">🔌</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-1">Tenlas dentro de Claude</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Con el conector MCP de ia-skills, Claude te trae tus guardadas con el prompt completo cuando se las pidas.</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <Link :href="route('register')" class="btn-primary px-6 py-2.5">
                        Crear cuenta gratis
                    </Link>
                    <Link :href="route('login')" class="btn-secondary px-6 py-2.5">
                        Ya tengo cuenta
                    </Link>
                </div>
            </div>

            <!-- Estado autenticado -->
            <template v-else>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Skills guardadas</h1>

                <!-- Regalo de bienvenida: el pack de lo que miraba al registrarse.
                     Los packs son Blade con enlace firmado: <a>, no <Link>. -->
                <div v-if="welcome" class="mb-6 rounded-xl border border-amber-200 dark:border-amber-800/60 bg-amber-50 dark:bg-amber-900/20 px-4 py-4">
                    <div class="flex items-start gap-3">
                        <span class="text-lg shrink-0 mt-0.5" aria-hidden="true">🎁</span>
                        <div class="flex-1 min-w-0">
                            <template v-if="welcome.pack">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">Tu regalo de bienvenida</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-0.5">{{ capitalize(welcome.pack.title) }}, con el prompt completo de cada una. Puedes guardarlo como PDF.</p>
                                <a :href="welcome.pack.url" target="_blank" rel="noopener" class="btn-primary mt-3 px-4 py-2 text-sm">Abrir el pack</a>
                                <details v-if="welcome.choices.length" class="mt-3 text-xs text-gray-600 dark:text-gray-400">
                                    <summary class="cursor-pointer hover:text-gray-900 dark:hover:text-white">¿Prefieres el de otra profesión?</summary>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <a v-for="c in welcome.choices" :key="c.name" :href="c.url" target="_blank" rel="noopener" class="rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-1 hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300">{{ c.name }}</a>
                                    </div>
                                </details>
                            </template>
                            <template v-else>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">Tu regalo: las 20 mejores skills de tu profesión</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-0.5">Con el prompt completo de cada una. Elige la tuya:</p>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                    <a v-for="c in welcome.choices" :key="c.name" :href="c.url" target="_blank" rel="noopener" class="rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-1 text-gray-700 dark:text-gray-300 hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300">{{ c.name }}</a>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Historial: los prompts que ha copiado o abierto con su cuenta,
                     listos para copiarlos otra vez con sus datos (MyPromptData). -->
                <section v-if="recent.length" class="mb-6 rounded-xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 p-4">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Usados hace poco</h2>
                    <ul class="mt-3 divide-y divide-gray-100 dark:divide-gray-800">
                        <li v-for="item in recent" :key="item.slug" class="flex items-center gap-3 py-2">
                            <div class="flex-1 min-w-0">
                                <Link :href="route('skills.show', item.slug)" class="block truncate text-sm text-gray-800 dark:text-gray-200 hover:text-brand-700 dark:hover:text-brand-300">{{ item.title }}</Link>
                                <p v-if="filledCount(item)" class="text-xs text-gray-500 dark:text-gray-400">Con {{ filledCount(item) === 1 ? '1 dato tuyo' : `${filledCount(item)} datos tuyos` }}</p>
                            </div>
                            <button type="button" @click="copyRecent(item)" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300">
                                {{ copiedSlug === item.slug ? '¡Copiado!' : 'Copiar' }}
                            </button>
                        </li>
                    </ul>
                    <p v-if="myDataCount" class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                        Tus datos rellenan solos los huecos de los prompts, también en otros dispositivos.
                        <button type="button" @click="forgetData" class="underline hover:no-underline">Borrar mis datos</button>
                    </p>
                </section>
                <div v-else class="mb-6 rounded-xl border border-dashed border-gray-200 dark:border-gray-700 px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                    Cuando copies un prompt o lo abras en una IA, aparecerá aquí para tenerlo a mano, con los datos que hayas rellenado.
                    <button v-if="myDataCount" type="button" @click="forgetData" class="block mt-1 text-xs underline hover:no-underline">Borrar mis datos guardados</button>
                </div>

                <!--
                    El conector MCP es la vía principal: con la sesión iniciada en
                    Claude, saved_skills (App\Support\McpConnector) devuelve estas
                    fichas sin copiar ninguna clave. La API key queda para las
                    herramientas que no permiten iniciar sesión.
                    /mcp y la guía son Blade, no Inertia: <a>, no <Link>.
                -->
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-brand-100 dark:border-brand-800 bg-brand-50 dark:bg-brand-900/20 px-4 py-3">
                    <span class="text-lg shrink-0 mt-0.5">🔌</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-brand-800 dark:text-brand-300">Pídeselas a Claude sin salir de la conversación</p>
                        <p class="text-xs text-brand-600 dark:text-brand-400 mt-0.5">
                            Añade el conector MCP de ia-skills en Claude (web, escritorio, móvil o Claude Code) e inicia sesión. Después basta con decirle «usa mis guardadas de ia-skills» y te trae el prompt completo, sin copiar ni pegar.
                        </p>
                        <p class="text-xs text-brand-600 dark:text-brand-400 mt-2 flex flex-wrap gap-x-4 gap-y-1">
                            <a :href="$page.props.nav?.mcp ?? '/guias/conectar-ia-skills-a-claude'" class="font-medium hover:underline">Cómo conectarlo (2 minutos) →</a>
                            <Link :href="route('profile.edit') + '#api'" class="hover:underline">
                                {{ hasApiToken ? 'Ver tu API key' : 'API key' }} para otras herramientas
                            </Link>
                        </p>
                    </div>
                </div>

                <div v-if="skills.data.length" class="flex flex-col gap-3">
                    <SkillCard v-for="skill in skills.data" :key="skill.id" :skill="skill" />
                </div>
                <div v-else class="text-center py-20 text-gray-400 dark:text-gray-500">
                    <p class="text-lg">Aún no has guardado ninguna skill.</p>
                    <Link :href="route('skills.index')" class="btn-primary mt-4">Explorar skills</Link>
                </div>
            </template>

        </div>
    </AppLayout>
</template>
