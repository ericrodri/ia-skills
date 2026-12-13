<script setup>
// «Tus últimos prompts»: los que esta persona copió o abrió en una IA desde
// este navegador (utils/myData). Solo existe en el navegador y tras cargar
// JavaScript: no cambia el HTML que ven los buscadores.
import { Link, usePage } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import { recentList } from '@/utils/myData'

defineProps({
    // Texto bajo la lista invitando a crear cuenta (solo sin sesión).
    nudge: { type: Boolean, default: true },
})

const page = usePage()
const items = ref([])

onMounted(() => { items.value = recentList() })

function track(slug) {
    if (!navigator.sendBeacon || navigator.webdriver) return
    navigator.sendBeacon('/hola/accion', new URLSearchParams({ s: slug, a: 'reciente' }))
}
</script>

<template>
    <section v-if="items.length" class="rounded-xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 px-4 py-3">
        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Tus últimos prompts</h2>
        <ul class="mt-2 flex flex-wrap gap-2">
            <li v-for="item in items" :key="item.slug">
                <Link
                    :href="route('skills.show', item.slug)"
                    @click="track(item.slug)"
                    class="inline-block max-w-[18rem] truncate rounded-full border border-gray-200 dark:border-gray-700 px-3 py-1 text-xs text-gray-700 dark:text-gray-300 hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300"
                    :title="item.title"
                >{{ item.title }}</Link>
            </li>
        </ul>
        <p v-if="nudge && !page.props.auth?.user" class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            Se recuerdan en este navegador, con los datos que escribiste.
            <Link :href="route('register')" class="font-medium text-brand-600 dark:text-brand-400 hover:underline">Crea una cuenta gratis</Link>
            y los tendrás también en el móvil o en otro ordenador.
        </p>
    </section>
</template>
