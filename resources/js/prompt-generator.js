/**
 * /generador-de-prompts y sus páginas por tema
 * (resources/views/prompt-generator.blade.php). Los
 * formularios vienen en el HTML: aquí solo se cambia de caso, se monta el
 * texto y se copia. Nada de lo escrito se envía a ia-skills.
 */
import { audit, build } from './utils/promptGenerator.js'

const cases = Object.fromEntries(JSON.parse(document.getElementById('gen-data').textContent).map((c) => [c.slug, c]))
const $ = (selector) => document.querySelector(selector)
const all = (selector) => [...document.querySelectorAll(selector)]
const output = $('#gen-output')
const status = $('#gen-status')
const picker = $('#gen-select') // solo en la página general, en el móvil

let current = Object.keys(cases)[0]
let prompt = ''
let statusTimer

const form = () => $(`[data-form="${current}"]`)

function values() {
    const data = new FormData(form())
    return Object.fromEntries(cases[current].fields.map((f) => {
        if (f.type === 'checks') return [f.key, data.getAll(f.key).map(Number)]
        if (f.type === 'choice') return [f.key, Number(data.get(f.key) ?? f.default)]
        return [f.key, data.get(f.key) ?? '']
    }))
}

function render() {
    const task = cases[current]
    const filled = values()
    prompt = build(task, filled)

    // Los datos que faltan se marcan en el texto y se pueden pulsar.
    const holes = task.fields.filter((f) => f.hole && !filled[f.key].trim() && prompt.includes(`[${f.hole}]`))
    output.replaceChildren()
    let rest = prompt
    for (const field of holes.sort((a, b) => prompt.indexOf(`[${a.hole}]`) - prompt.indexOf(`[${b.hole}]`))) {
        const token = `[${field.hole}]`
        const at = rest.indexOf(token)
        if (at < 0) continue
        const mark = document.createElement('button')
        mark.type = 'button'
        mark.className = 'gen-hole'
        mark.textContent = token
        mark.addEventListener('click', () => form().elements[field.key].focus())
        output.append(rest.slice(0, at), mark)
        rest = rest.slice(at + token.length)
    }
    output.append(rest)
    $('#gen-missing').textContent = holes.length === 0 ? '' : holes.length === 1 ? 'Falta 1 dato' : `Faltan ${holes.length} datos`

    if (task.audit) renderAudit(task.audit, filled)
}

function renderAudit({ field, parts }, filled) {
    const box = form().querySelector('[data-audit]')
    const text = filled[field].trim()
    box.hidden = text === ''
    if (box.hidden) return

    const result = audit(parts, text)
    const missing = result.filter((p) => !p.ok).length
    box.querySelector('[data-audit-summary]').textContent = missing === 0
        ? 'Lleva todo lo importante. Abajo puedes afinarlo.'
        : `Le ${missing === 1 ? 'falta 1 cosa' : `faltan ${missing} cosas`}. Complétalo con los campos de abajo.`
    box.querySelector('[data-audit-list]').replaceChildren(...result.map((p) => {
        const item = document.createElement('li')
        item.className = p.ok ? 'text-gray-500 dark:text-gray-400' : 'font-medium text-amber-700 dark:text-amber-300'
        item.textContent = p.ok ? `✓ ${p.label}` : `Falta: ${p.label.toLowerCase()} (${p.hint})`
        return item
    }))
}

function select(slug, { scroll = false } = {}) {
    if (!cases[slug]) return false
    current = slug
    all('[data-form]').forEach((el) => { el.hidden = el.dataset.form !== slug })
    all('[data-notes]').forEach((el) => { el.hidden = el.dataset.notes !== slug })
    all('nav [data-case]').forEach((el) => {
        if (el.dataset.case === slug) el.setAttribute('aria-current', 'true')
        else el.removeAttribute('aria-current')
    })
    if (picker) picker.value = slug
    // Solo las IA que sirven para este caso (`tools`); sin lista, todas.
    all('[data-open]').forEach((el) => { el.hidden = Boolean(cases[slug].tools) && !cases[slug].tools.includes(el.dataset.open) })
    say('')
    render()
    if (scroll) $('#generador').scrollIntoView({ block: 'start' })
    return true
}

function say(message) {
    clearTimeout(statusTimer)
    status.textContent = message
    if (message) statusTimer = setTimeout(() => { status.textContent = '' }, 6000)
}

// Solo el caso y el botón (App\Support\PromptGenerator::record).
function track(action) {
    if (!navigator.sendBeacon || navigator.webdriver) return
    navigator.sendBeacon('/hola/accion', new URLSearchParams({ g: current, a: action }))
}

async function copy() {
    try {
        await navigator.clipboard.writeText(prompt)
        return true
    } catch {
        getSelection().selectAllChildren(output)
        return false
    }
}

$('#gen-copy').addEventListener('click', async () => {
    track('copiar')
    const photo = cases[current].image
    say(await copy()
        ? (photo ? 'Copiado. Sube tu foto al chat y pégalo.' : 'Copiado. Ya puedes pegarlo.')
        : 'El navegador no deja copiar solo. Está seleccionado: cópialo con Ctrl+C.')
})

output.addEventListener('copy', () => track('copiar_mano'))

const TOOLS = {
    chatgpt: ['ChatGPT', 'https://chatgpt.com/'],
    gemini: ['Gemini', 'https://gemini.google.com/app'],
    claude: ['Claude', 'https://claude.ai/new'],
    copilot: ['Copilot', 'https://copilot.microsoft.com/'],
}

all('[data-open]').forEach((button) => button.addEventListener('click', () => {
    const tool = button.dataset.open
    const [name, url] = TOOLS[tool]
    track(`abrir_${tool}`)
    const loaded = `${url}?q=${encodeURIComponent(prompt)}`
    // Con foto no se manda escrito: el chat podría contestar antes de subirla.
    // Gemini no admite el texto en la dirección, y las muy largas fallan.
    if (!cases[current].image && tool !== 'gemini' && loaded.length <= 4000) {
        window.open(loaded, '_blank', 'noopener')
        say(`Abriendo ${name} con el prompt escrito.`)
        return
    }
    copy()
    window.open(url, '_blank', 'noopener')
    say(cases[current].image ? `Copiado. Sube tu foto en ${name} y pégalo.` : `Copiado. Pégalo en ${name}.`)
}))

all('[data-form]').forEach((el) => {
    el.addEventListener('input', render)
    el.addEventListener('change', render)
})
all('[data-case]').forEach((el) => el.addEventListener('click', (event) => {
    event.preventDefault()
    history.replaceState(null, '', `#${el.dataset.case}`)
    select(el.dataset.case, { scroll: !el.closest('nav') })
}))
picker?.addEventListener('change', (event) => {
    history.replaceState(null, '', `#${event.target.value}`)
    select(event.target.value)
})
addEventListener('hashchange', () => select(location.hash.slice(1), { scroll: true }))

// Las fichas enlazan a su caso: /generador-de-prompts#restaurar-foto-antigua.
if (!select(location.hash.slice(1), { scroll: location.hash !== '' })) render()
