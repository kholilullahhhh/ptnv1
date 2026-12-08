<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan token JWT dibuat untuk klien yang sesuai.
 * Pemakaian: ->middleware('client:web') atau ->middleware('client:mobile')
 */
class EnsureClientType
{
    public function handle(Request $request, Closure $next, string $client): Response
    {
        $tokenClient = auth('api')->payload()->get('client');

        if ($tokenClient !== $client) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid untuk endpoint ini.',
            ], 403);
        }

        return $next($request);
    }
}
