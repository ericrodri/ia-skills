<?php

namespace App\Support;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Fase 2 de las cuentas (13-12-2026). La gente entra, copia un prompt y se va:
 * la cuenta tiene que servir para eso. Con sesión iniciada:
 *
 * - Historial: cada prompt copiado o abierto en una IA queda en `skill_uses`
 *   y sale en /guardadas («Usados hace poco»), con un botón para copiarlo otra
 *   vez con sus datos.
 * - Mis datos: lo que escribe en los huecos ([tipo de empresa], [sector]…) se
 *   guarda por ficha (`skill_uses.values`) y por etiqueta (`users.prompt_data`)
 *   para rellenar solo los huecos iguales de otras fichas, en cualquier
 *   dispositivo.
 *
 * Sin cuenta lo mismo vive en el navegador (resources/js/utils/myData.js).
 * Solo se guarda lo que la persona escribe; se borra desde /guardadas.
 */
class MyPromptData
{
    /** Acciones de la ficha que cuentan como «usar el prompt». */
    public const USE_ACTIONS = [
        'copiar', 'copiar_mano', 'copiar_en', 'copiar_todo',
        'abrir_claude', 'abrir_chatgpt', 'abrir_gemini', 'abrir_copilot', 'abrir_perplexity', 'abrir_opencode',
        'claude_code',
    ];

    /** Límites para que nadie convierta su cuenta en un almacén. */
    public const MAX_FIELDS = 80;

    public const MAX_VALUES = 40;

    public const MAX_KEY = 160;

    public const MAX_VALUE = 2000;

    /** Suma un uso al historial de la cuenta. */
    public static function recordUse(User $user, int $skillId): void
    {
        $now = now();

        DB::table('skill_uses')->upsert(
            [['user_id' => $user->id, 'skill_id' => $skillId, 'uses' => 1, 'last_used_at' => $now, 'created_at' => $now, 'updated_at' => $now]],
            ['user_id', 'skill_id'],
            ['uses' => DB::raw('skill_uses.uses + 1'), 'last_used_at' => $now, 'updated_at' => $now],
        );
    }

    /**
     * Guarda los datos: `fields` (etiqueta normalizada => valor) se mezclan con
     * los que ya tenía; `values` (hueco => valor) sustituyen a los de la ficha.
     * Un valor vacío borra esa entrada.
     */
    public static function save(User $user, ?Skill $skill, array $fields, array $values): void
    {
        $data = array_merge($user->prompt_data ?? [], self::clean($fields, self::MAX_FIELDS * 2));
        $data = array_filter($data, fn ($v) => $v !== '');
        // Si se pasa del límite, se quedan los últimos que escribió.
        $user->forceFill(['prompt_data' => array_slice($data, -self::MAX_FIELDS, null, true) ?: null])->save();

        if ($skill === null) {
            return;
        }

        $clean = array_filter(self::clean($values, self::MAX_VALUES), fn ($v) => $v !== '');
        $now = now();

        DB::table('skill_uses')->upsert(
            [['user_id' => $user->id, 'skill_id' => $skill->id, 'uses' => 0, 'values' => $clean ? json_encode($clean, JSON_UNESCAPED_UNICODE) : null, 'created_at' => $now, 'updated_at' => $now]],
            ['user_id', 'skill_id'],
            ['values', 'updated_at'],
        );
    }

    /** Lo que necesita la ficha para rellenarse sola: { fields, values }. */
    public static function forSkill(User $user, Skill $skill): array
    {
        $values = DB::table('skill_uses')->where('user_id', $user->id)->where('skill_id', $skill->id)->value('values');

        return [
            'fields' => (object) ($user->prompt_data ?? []),
            'values' => (object) ($values ? json_decode($values, true) : []),
        ];
    }

    /** Últimos prompts usados, para /guardadas. Solo escalares (nunca modelos). */
    public static function recent(User $user, int $limit = 8): array
    {
        return DB::table('skill_uses')
            ->join('skills', 'skills.id', '=', 'skill_uses.skill_id')
            ->where('skill_uses.user_id', $user->id)
            ->whereNotNull('skill_uses.last_used_at')
            ->where('skills.status', 'published')
            ->orderByDesc('skill_uses.last_used_at')
            ->limit($limit)
            ->get(['skills.slug', 'skills.title', 'skills.tool_name', 'skills.prompt_content', 'skill_uses.values', 'skill_uses.uses', 'skill_uses.last_used_at'])
            ->map(fn ($row) => [
                'slug' => $row->slug,
                'title' => $row->title,
                'tool_name' => $row->tool_name,
                'prompt_content' => $row->prompt_content,
                'values' => (object) ($row->values ? json_decode($row->values, true) : []),
                'uses' => (int) $row->uses,
                'last_used_at' => $row->last_used_at,
            ])
            ->all();
    }

    /** Cuántos datos tiene guardados (para /guardadas). */
    public static function count(User $user): int
    {
        return count($user->prompt_data ?? [])
            + DB::table('skill_uses')->where('user_id', $user->id)->whereNotNull('values')->count();
    }

    /** Borra todos sus datos; el historial de usos se queda. */
    public static function clear(User $user): void
    {
        $user->forceFill(['prompt_data' => null])->save();
        DB::table('skill_uses')->where('user_id', $user->id)->update(['values' => null]);
    }

    /** Claves y valores de texto, recortados; lo demás se descarta. */
    private static function clean(array $input, int $max): array
    {
        $out = [];
        foreach (array_slice($input, 0, $max, true) as $key => $value) {
            // Laravel convierte '' en null (ConvertEmptyStringsToNull): es un borrado.
            $value ??= '';
            if (! is_string($key) || ! is_string($value)) {
                continue;
            }
            $key = trim(mb_substr($key, 0, self::MAX_KEY));
            if ($key === '') {
                continue;
            }
            $out[$key] = trim(mb_substr($value, 0, self::MAX_VALUE));
        }

        return $out;
    }
}
