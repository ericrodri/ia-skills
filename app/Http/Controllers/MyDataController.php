<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Support\MyPromptData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * «Mis datos»: lo que la cuenta escribe en los huecos de los prompts
 * (App\Support\MyPromptData). La ficha lo manda solo, al rellenar.
 */
class MyDataController extends Controller
{
    public function update(Request $request): Response
    {
        $data = $request->validate([
            'skill' => ['nullable', 'string', 'max:255'],
            'fields' => ['present', 'array', 'max:'.(MyPromptData::MAX_FIELDS * 2)],
            'values' => ['present', 'array', 'max:'.MyPromptData::MAX_VALUES],
        ]);

        // Solo fichas que la persona puede ver: publicadas o suyas.
        $skill = null;
        if (! empty($data['skill'])) {
            $skill = Skill::where('slug', $data['skill'])
                ->where(fn ($q) => $q->where('status', 'published')->orWhere('user_id', $request->user()->id))
                ->first();
        }

        MyPromptData::save($request->user(), $skill, $data['fields'], $data['values']);

        return response()->noContent();
    }

    public function destroy(Request $request): RedirectResponse
    {
        MyPromptData::clear($request->user());

        return back()->with('success', 'Hemos borrado tus datos guardados.');
    }
}
