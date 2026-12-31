<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\AssistantInstructionsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AssistantInstructionsController extends Controller
{
    public function edit(Request $request): Response
    {
        Gate::authorize('update', $request->user());

        return Inertia::render('settings/AssistantInstructions', [
            'instructions' => $request->user()->assistant_instructions ?? '',
        ]);
    }

    public function update(AssistantInstructionsRequest $request): RedirectResponse
    {
        Gate::authorize('update', $request->user());
        $request->user()->update($request->validated());

        return to_route('assistant-instructions.edit')->with('status', 'Instructions enregistrées.');
    }
}
