/**
 * Botón «Copiar» de los prompts de las guías (App\Support\GuideCopies).
 * Solo se cuenta la guía, no qué prompt se copia.
 */
const status = document.getElementById('guide-copy-status')

document.querySelectorAll('[data-copy]').forEach((button) => {
    const block = button.previousElementSibling
    let timer

    button.addEventListener('click', async () => {
        if (navigator.sendBeacon && !navigator.webdriver) {
            navigator.sendBeacon('/hola/accion', new URLSearchParams({ u: location.pathname.split('/').pop() }))
        }

        let label = 'Copiado'
        try {
            await navigator.clipboard.writeText(block.textContent.trim())
        } catch {
            getSelection().selectAllChildren(block)
            label = 'Seleccionado: cópialo a mano'
        }

        button.textContent = label
        status.textContent = label
        clearTimeout(timer)
        timer = setTimeout(() => {
            button.textContent = 'Copiar'
            status.textContent = ''
        }, 4000)
    })
})
