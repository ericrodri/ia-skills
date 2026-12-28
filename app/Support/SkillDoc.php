<?php

namespace App\Support;

use App\Models\Skill;
use Illuminate\Support\Str;

/**
 * El texto de las fichas que no son un prompt (skills, plugins y servidores
 * MCP), con su Markdown pasado a HTML. Son instrucciones para leer, no un texto
 * para pegar en la IA: hasta el 28-12-2026 salían en una caja de código, con
 * las almohadillas y los asteriscos a la vista.
 */
class SkillDoc
{
    public static function html(Skill $skill): ?string
    {
        if (($skill->resource_type ?? 'prompt') === 'prompt') {
            return null;
        }

        // Cualquiera puede publicar una ficha: el HTML sale escrito, no se ejecuta
        // (con `strip` se perdería el <nombre> de un comando), y nada de javascript:.
        $html = Str::markdown($skill->prompt_content, ['html_input' => 'escape', 'allow_unsafe_links' => false]);

        // Los enlaces de fuera, en otra pestaña y sin pasarles posicionamiento.
        $html = preg_replace('/<a href="(?=https?:)(?!https:\/\/ia-skills\.com)/', '<a target="_blank" rel="noopener nofollow" href="', $html);

        // Cada comando, con su botón «Copiar» (lo atiende Skills/Show.vue).
        return str_replace(
            ['<pre>', '</pre>'],
            ['<div class="doc-code"><button type="button" class="doc-copy" data-copy>Copiar</button><pre>', '</pre></div>'],
            $html,
        );
    }
}
