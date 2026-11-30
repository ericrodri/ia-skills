<?php

namespace App\Support;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Pack de regalo al crear la cuenta. Hasta el 30-11-2026 quien se registraba
 * recibía una cuenta vacía y no volvía, mientras que el boletín sí captaba
 * gente ofreciendo un pack concreto.
 *
 * El pack es el de lo último que miraba antes de registrarse (la ficha o la
 * profesión, ver remember()). Se manda por email en cuanto el email está
 * verificado (al momento con Google, al confirmar el email si no) y se
 * ofrece también en «Guardadas», donde aterriza la cuenta nueva.
 */
class WelcomePack
{
    private const SESSION_KEY = 'welcome_pack';

    /** Días desde el alta en los que «Guardadas» sigue ofreciendo el pack. */
    public const OFFER_DAYS = 14;

    /**
     * Apunta en la sesión el pack que encaja con lo que mira un visitante sin
     * cuenta. Recibe el `source` de un pack ("pack:{slug}[:origen]" o "tema:…").
     */
    public static function remember(Request $request, ?string $source): void
    {
        if ($request->user() || ! $request->hasSession()) {
            return;
        }

        $source = self::base($source);

        if ($source !== null) {
            $request->session()->put(self::SESSION_KEY, $source);
        }
    }

    /**
     * Al crear la cuenta: le asigna el pack de su sesión y, si el email ya
     * está verificado (Google), le manda la bienvenida.
     */
    public static function assign(Request $request, User $user): void
    {
        $source = $request->hasSession() ? $request->session()->pull(self::SESSION_KEY) : null;

        if (is_string($source) && Packs::fromSource($source) !== null) {
            $user->forceFill(['signup_pack' => $source])->save();
        }

        if ($user->hasVerifiedEmail()) {
            self::send($user);
        }
    }

    /** Email de bienvenida con el pack. Una sola vez por cuenta. */
    public static function send(User $user): void
    {
        if ($user->welcome_sent_at !== null || $user->is_admin) {
            return;
        }

        // Primero se marca: si el envío falla no se reintenta en bucle.
        $user->forceFill(['welcome_sent_at' => now()])->save();

        try {
            Mail::to($user->email)->send(new WelcomeMail(self::pack($user)));
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * El pack de la cuenta, con un enlace firmado recién hecho.
     *
     * @return array{name: string, title: string, url: string}|null
     */
    public static function pack(User $user): ?array
    {
        return Packs::fromSource($user->signup_pack);
    }

    /**
     * Lo que se ofrece en «Guardadas»: su pack y el de cada profesión, para
     * quien quiera otro. Null si la cuenta ya no es nueva y tiene guardadas.
     *
     * @return array{pack: array{name: string, title: string, url: string}|null, choices: list<array{name: string, url: string}>}|null
     */
    public static function offer(User $user, bool $hasSaved): ?array
    {
        if ($hasSaved && $user->created_at?->lt(now()->subDays(self::OFFER_DAYS))) {
            return null;
        }

        $pack = self::pack($user);

        $choices = collect(SiteData::professions())
            ->map(fn (array $p) => Packs::fromSource(ProfessionPack::SOURCE_PREFIX.$p['slug']))
            ->filter()
            ->reject(fn (array $p) => $p['name'] === ($pack['name'] ?? null))
            ->map(fn (array $p) => ['name' => $p['name'], 'url' => $p['url']])
            ->values()
            ->all();

        return ['pack' => $pack, 'choices' => $choices];
    }

    /** "pack:diseno:ficha" → "pack:diseno"; null si no es un pack que exista. */
    private static function base(?string $source): ?string
    {
        if ($theme = ThemePack::fromSource($source)) {
            return ThemePack::source($theme['key']);
        }

        if ($profession = ProfessionPack::professionFromSource($source)) {
            return ProfessionPack::source($profession);
        }

        return null;
    }
}
