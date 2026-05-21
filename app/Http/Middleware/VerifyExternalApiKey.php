<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyExternalApiKey
{
    public function handle(Request $request, Closure $next)
    {
        $key = config('services.external_api.key');

        if (empty($key)) {
            return response()->json([
                'success' => false,
                'message' => 'External API is not configured.',
            ], 503);
        }

        $provided = $request->header('X-Api-Key') ?? $request->bearerToken();

        if (!$provided || !hash_equals($key, (string) $provided)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or missing API key.',
            ], 401);
        }

        return $next($request);
    }
}
