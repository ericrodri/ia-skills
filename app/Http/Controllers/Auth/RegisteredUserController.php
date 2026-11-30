<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\BotGuard;
use App\Support\PendingSave;
use App\Support\WelcomePack;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('Auth/Register', [
            // ?guardar={slug}: viene de pulsar «Guardar» en una ficha sin cuenta.
            'pendingSave' => PendingSave::remember($request, $request->query('guardar')),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse|SymfonyResponse
    {
        // Mismo filtro que la newsletter (App\Support\BotGuard): la mayoría de
        // los registros de noviembre de 2026 eran bots que mandaban el email
        // de verificación a direcciones ajenas.
        if (BotGuard::check($request) !== null) {
            throw ValidationException::withMessages([
                'email' => 'No hemos podido completar el registro. Recarga la página e inténtalo de nuevo.',
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'newsletter_opt_in' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // Opt-in explícito: la casilla del formulario sale desmarcada.
            'newsletter_opt_in' => $request->boolean('newsletter_opt_in'),
        ]);

        event(new Registered($user));

        Auth::login($user);

        PendingSave::apply($request, $user, 'registro_guardar');
        // El pack de regalo se le manda al confirmar el email (VerifyEmailController).
        WelcomePack::assign($request, $user);

        // Si se registró a mitad de conectar Claude, vuelve a la pantalla de permiso.
        return AuthenticatedSessionController::toIntended(route('skills.saved', absolute: false));
    }
}
