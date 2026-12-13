// «Mis datos» y «Tus últimos prompts» (fase 2 de las cuentas, 13-12-2026).
//
// La mayoría entra, copia un prompt y se va. Para que volver merezca la pena:
// - lo que escribe en los huecos de una ficha se recuerda al volver a ella;
// - los datos «de perfil» (tipo de empresa, sector, público objetivo…)
//   rellenan solos los huecos iguales de otras fichas;
// - los últimos prompts usados quedan a mano en /skills y en la portada.
//
// Sin cuenta todo vive en este navegador (localStorage). Con cuenta, la ficha
// además lo guarda en el servidor (App\Support\MyPromptData), para tenerlo en
// cualquier dispositivo.

const KEY = 'misDatos'
const MAX_SKILLS = 30
const MAX_RECENT = 8

// Solo se comparten entre fichas las etiquetas que describen a la persona o
// su negocio. «Objetivo», «Estado actual» o «Formato» cambian con cada tarea:
// rellenarlas con lo de otra ficha confundiría más que ayudar.
// Etiqueta normalizada => clave común.
const SHARED = {
    'tipo de empresa': 'tipo de empresa',
    'tipo de negocio': 'tipo de empresa',
    'tipo de organizacion': 'tipo de empresa',
    'empresa': 'empresa',
    'nombre de la empresa': 'empresa',
    'nombre de tu empresa': 'empresa',
    'nombre del negocio': 'empresa',
    'tu empresa': 'empresa',
    'sector': 'sector',
    'tu sector': 'sector',
    'industria': 'sector',
    'tamano de la empresa': 'tamaño de la empresa',
    'tamano del equipo': 'tamaño del equipo',
    'producto': 'producto o servicio',
    'producto/servicio': 'producto o servicio',
    'producto o servicio': 'producto o servicio',
    'tu producto': 'producto o servicio',
    'tipo de producto o servicio': 'producto o servicio',
    'tipo de producto': 'tipo de producto',
    'publico objetivo': 'público objetivo',
    'audiencia objetivo': 'público objetivo',
    'audiencia': 'público objetivo',
    'cliente ideal': 'público objetivo',
    'mercado objetivo': 'mercado objetivo',
    'modelo de negocio': 'modelo de negocio',
    'ticket medio': 'ticket medio',
    'especialidad': 'especialidad',
    'profesion': 'profesión',
    'tu profesion': 'profesión',
    'cargo': 'cargo',
    'puesto': 'cargo',
    'tu rol': 'cargo',
    'stack tecnologico': 'stack tecnológico',
    'stack': 'stack tecnológico',
    'herramientas actuales': 'herramientas actuales',
    'pais': 'país',
    'ciudad': 'ciudad',
    'idioma': 'idioma',
    'tu nombre': 'nombre',
    'nombre': 'nombre',
    'web': 'web',
    'sitio web': 'web',
}

function plain(text) {
    return String(text ?? '')
        .replace(/\([^)]*\)/g, ' ')
        .normalize('NFD').replace(/[̀-ͯ]/g, '')
        .toLowerCase().replace(/\s+/g, ' ').trim()
}

/** Clave común de una etiqueta de hueco, o null si no se comparte. */
export function sharedKey(label) {
    return SHARED[plain(label)] ?? null
}

function empty() {
    return { fields: {}, skills: {}, recent: [] }
}

export function loadLocal() {
    try {
        const data = JSON.parse(localStorage.getItem(KEY) || 'null')
        return data && typeof data === 'object' ? { ...empty(), ...data } : empty()
    } catch {
        return empty()
    }
}

function saveLocal(data) {
    try {
        localStorage.setItem(KEY, JSON.stringify(data))
    } catch {
        // Modo privado o sin espacio: se pierde el recuerdo, nada más.
    }
}

/**
 * Valores para los huecos de una ficha al abrirla: primero los que escribió
 * en esta misma ficha y después, en los que siguen vacíos, sus datos
 * compartidos. `server` es { fields, values } con cuenta (MyPromptData).
 * Devuelve { values, count }.
 */
export function prefill(fields, slug, server = null) {
    const local = loadLocal()
    const own = { ...(local.skills[slug]?.values ?? {}), ...(server?.values ?? {}) }
    const shared = { ...local.fields, ...(server?.fields ?? {}) }
    const values = {}
    let count = 0
    for (const field of fields) {
        const fromOwn = own[field.key]
        const key = sharedKey(field.label)
        const value = (typeof fromOwn === 'string' && fromOwn.trim()) ? fromOwn : (key ? shared[key] : '')
        if (typeof value === 'string' && value.trim()) {
            values[field.key] = value
            count++
        }
    }
    return { values, count }
}

/**
 * Guarda lo escrito en una ficha. Devuelve los datos compartidos que han
 * cambiado ({ clave común: valor }), para mandarlos al servidor.
 */
export function rememberValues(slug, fields, values) {
    const data = loadLocal()
    const own = {}
    const shared = {}
    for (const field of fields) {
        const value = (values[field.key] ?? '').trim()
        if (value) own[field.key] = value
        // Vaciar un hueco aquí («Quitar», «Borrar») no borra el dato de las
        // demás fichas: eso se hace desde /guardadas.
        const key = sharedKey(field.label)
        if (key && value) {
            shared[key] = value
            data.fields[key] = value
        }
    }
    if (Object.keys(own).length) data.skills[slug] = { values: own, at: Date.now() }
    else delete data.skills[slug]
    // Solo las últimas fichas: es un recuerdo, no un archivo.
    const slugs = Object.keys(data.skills).sort((a, b) => data.skills[b].at - data.skills[a].at)
    for (const old of slugs.slice(MAX_SKILLS)) delete data.skills[old]
    saveLocal(data)
    return { own, shared }
}

/** Apunta un prompt usado (copiado o abierto en una IA). */
export function pushRecent(slug, title) {
    const data = loadLocal()
    data.recent = [{ slug, title, at: Date.now() }, ...data.recent.filter(r => r.slug !== slug)].slice(0, MAX_RECENT)
    saveLocal(data)
}

export function recentList() {
    return loadLocal().recent.filter(r => r && r.slug && r.title)
}

/** Olvida todo lo guardado en este navegador. */
export function clearLocal() {
    try {
        localStorage.removeItem(KEY)
    } catch {
        // nada
    }
}
