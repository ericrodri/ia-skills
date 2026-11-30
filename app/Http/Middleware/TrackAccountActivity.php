<?php

namespace App\Http\Middleware;

use App\Support\AccountActivity;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Apunta el día de actividad de la cuenta con la sesión iniciada
 * (App\Support\AccountActivity). Una escritura al día por cuenta como mucho.
 */
class TrackAccountActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            AccountActivity::touch($user);
        }

        return $next($request);
    }
}
