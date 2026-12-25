/**
 * Montaje del prompt del generador (/generador-de-prompts) en el navegador.
 * Es la misma lógica que App\Support\PromptGenerator::build, donde está
 * explicada la sintaxis de las plantillas: si cambia una, cambia la otra.
 */

/** Pasa lo que hay en el formulario a { texto, líneas } por cada campo. */
export function resolve(fields, values) {
    const data = {}
    for (const field of fields) {
        const value = values[field.key]
        if (field.type === 'choice') {
            const option = field.options[value ?? field.default] ?? field.options[field.default]
            data[field.key] = { text: option.value, bullets: option.rules ?? [] }
        } else if (field.type === 'checks') {
            const on = (o, i) => (Array.isArray(value) ? value.includes(i) : o.on)
            data[field.key] = { text: '', bullets: field.options.filter(on).map((o) => o.value) }
        } else {
            const text = String(value ?? '').trim()
            data[field.key] = { text: text || (field.hole ? `[${field.hole}]` : ''), bullets: [] }
        }
    }
    return data
}

function renderLine(line, data) {
    const list = line.match(/^\{\*(\w+)\}$/)
    if (list) return data[list[1]].bullets.map((b) => `- ${b}`)

    let drop = false
    const text = line.replace(/\{(!?)(\w+)(?::([^}]*))?\}/g, (_, not, key, format) => {
        const value = data[key].text
        if (not) {
            if (value) drop = true
            return ''
        }
        if (format !== undefined) return value ? format.split('%').join(value) : ''
        if (!value) drop = true
        return value
    })
    return drop ? [] : [text.trim()]
}

export function build(task, values = {}) {
    const data = resolve(task.fields, values)
    const blocks = []
    for (const block of task.template) {
        const lines = [].concat(block).flatMap((line) => renderLine(line, data))
        if (Array.isArray(block) && lines.length === 1 && lines[0].endsWith(':')) continue
        if (lines.length) blocks.push(lines.join('\n'))
    }
    return blocks.join('\n\n')
}

/** Qué partes lleva ya un prompt pegado («Mejorar un prompt que ya tienes»). */
export function audit(parts, text) {
    return parts.map((part) => ({ ...part, ok: new RegExp(part.pattern, 'i').test(text) }))
}
