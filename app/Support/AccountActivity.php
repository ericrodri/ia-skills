<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Si las cuentas se usan después de crearlas. Hasta el 30-11-2026 solo se
 * sabía cuántas se creaban: las sesiones no se guardan en la base de datos.
 *
 * Se apunta el último día con actividad y cuántos días distintos ha habido
 * (en la web con la sesión iniciada o desde el conector con su cuenta). Una
 * escritura al día por cuenta como mucho.
 */
class AccountActivity
{
    public static function touch(User $user): void
    {
        if ($user->last_seen_at?->isToday()) {
            return;
        }

        $now = now();

        DB::table('users')->where('id', $user->id)->update([
            'last_seen_at' => $now,
            'seen_days' => DB::raw('seen_days + 1'),
        ]);

        $user->forceFill(['last_seen_at' => $now, 'seen_days' => $user->seen_days + 1])->syncOriginal();
    }

    /**
     * Para el panel: cuentas creadas en el periodo, cuántas han vuelto otro
     * día y a cuántas se les mandó el pack de bienvenida; y cuántas cuentas
     * (de cualquier fecha) han tenido actividad. Sin admins. Solo escalares.
     *
     * @return array{new: int, returned: int, welcomed: int, active: int}
     */
    public static function report(string $from, string $to): array
    {
        $accounts = fn () => DB::table('users')->where('is_admin', false);
        $new = fn () => $accounts()->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59']);

        return [
            'new' => $new()->count(),
            'returned' => $new()->where('seen_days', '>=', 2)->count(),
            'welcomed' => $new()->whereNotNull('welcome_sent_at')->count(),
            'active' => $accounts()->whereBetween('last_seen_at', [$from.' 00:00:00', $to.' 23:59:59'])->count(),
            // Fase 2 (13-12-2026, MyPromptData): cuentas que usan prompts con la
            // sesión iniciada y cuentas con datos guardados para rellenarlos.
            'using' => DB::table('skill_uses')
                ->join('users', 'users.id', '=', 'skill_uses.user_id')
                ->where('users.is_admin', false)
                ->whereBetween('skill_uses.last_used_at', [$from.' 00:00:00', $to.' 23:59:59'])
                ->distinct()->count('skill_uses.user_id'),
            'withData' => $accounts()->whereNotNull('prompt_data')->count(),
        ];
    }
}
