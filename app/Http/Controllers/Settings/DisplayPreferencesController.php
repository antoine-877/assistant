<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\DisplayPreferencesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DisplayPreferencesController extends Controller
{
    public function edit(Request $request): Response
    {
        Gate::authorize('update', $request->user());

        return Inertia::render('settings/Theme', [
            'nickname' => $request->user()->nickname ?? '',
            'messageColor' => $request->user()->message_color ?? 'violet',
        ]);
    }

    public function update(DisplayPreferencesRequest $request): RedirectResponse
    {
        Gate::authorize('update', $request->user());
        $request->user()->update($request->validated());

        return to_route('appearance.edit');
    }
}
