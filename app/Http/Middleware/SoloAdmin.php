<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->rol !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para esta acción',
                'data'    => null,
            ], 403);
        }

        return $next($request);
    }
}