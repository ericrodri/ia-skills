/**
 * /guias (resources/views/guides/index.blade.php): buscar y filtrar entre todas
 * las guías. Están todas en el HTML; aquí solo se ocultan las que no tocan.
 * Lo que se escribe no sale del navegador.
 */
const FIRST = 24

const $ = (id) => document.getElementById(id)
const input = $('guide-search')
const more = $('guide-more')
const chips = [...document.querySelectorAll('[data-guide-category]')]

const plain = (text) => text.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase()
const guides = [...document.querySelectorAll('[data-guide]')].map((el) => ({ el, text: plain(el.textContent) }))

let category = ''
let all = false

function render() {
    const words = plain(input.value).split(/\s+/).filter(Boolean)
    const filtering = words.length > 0 || category !== ''
    let found = 0

    for (const { el, text } of guides) {
        const match = (!category || el.dataset.category === category) && words.every((w) => text.includes(w))
        if (match) found++
        el.hidden = !match || (!filtering && !all && found > FIRST)
    }

    more.hidden = filtering || all || guides.length <= FIRST
    $('guide-empty').hidden = found > 0
    chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.guideCategory === category)))
}

input.addEventListener('input', render)
chips.forEach((c) => c.addEventListener('click', () => { category = c.dataset.guideCategory; render() }))
more.addEventListener('click', () => {
    all = true
    render()
    guides[FIRST].el.querySelector('a').focus()
})

$('guide-filters').hidden = false
render()
// Al volver atrás, el navegador puede devolver lo que había escrito.
window.addEventListener('pageshow', render)
