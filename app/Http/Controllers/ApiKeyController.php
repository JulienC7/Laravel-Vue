<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiKeyRequest;
use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys()->latest()->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(ApiKeyRequest $request): RedirectResponse
    {
        $request->user()->apiKeys()->create($request->validated());

        return redirect()->route('api-keys.index');
    }

    public function edit(ApiKey $apiKey): Response
    {
        Gate::authorize('update', $apiKey);

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey->only(['uuid', 'name']),
        ]);
    }

    public function update(ApiKeyRequest $request, ApiKey $apiKey): RedirectResponse
    {
        Gate::authorize('update', $apiKey);

        $apiKey->update($request->validated());

        return redirect()->route('api-keys.index');
    }

    public function destroy(ApiKey $apiKey): RedirectResponse
    {
        Gate::authorize('delete', $apiKey);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }
}
