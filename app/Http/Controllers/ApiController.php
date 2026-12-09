<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function savedSkills(Request $request): JsonResponse
    {
        $token = $request->query('api_key') ?? $request->bearerToken();

        // ?api_key[]=x llega como lista: sin esto, findByApiToken(string) daba un 500.
        if (! is_string($token) || $token === '') {
            return response()->json(['error' => 'API key requerida. Añade ?api_key=TU_CLAVE a la URL.'], 401);
        }

        $user = User::findByApiToken($token);

        if (! $user) {
            return response()->json(['error' => 'API key inválida.'], 401);
        }

        $user->forceFill(['api_token_last_used_at' => now()])->save();

        $skills = $user->savedSkills()
            ->published()
            ->with('profession:id,name,slug')
            ->orderByDesc('vote_score')
            ->get();

        return response()->json([
            'user' => $user->name,
            'total' => $skills->count(),
            'skills' => $skills->map(fn ($skill) => [
                'title' => $skill->title,
                'description' => $skill->description,
                'profession' => $skill->profession?->name,
                'tool' => $skill->tool_name,
                'difficulty' => $skill->difficulty,
                'prompt' => $skill->prompt_content,
                'url' => url("/skills/{$skill->slug}"),
            ]),
        ]);
    }
}
