<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidApiKey
{
    /**
     * Check the "x-api-key" header and log in the user who owns the key.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('x-api-key');

        if (! is_string($key) || $key === '') {
            return response()->json(['message' => 'Clé API manquante : ajoutez le header x-api-key.'], 401);
        }

        $apiKey = ApiKey::with('user')->firstWhere('key', $key);

        if ($apiKey === null) {
            return response()->json(['message' => 'Clé API invalide.'], 401);
        }

        Auth::setUser($apiKey->user);

        return $next($request);
    }
}
