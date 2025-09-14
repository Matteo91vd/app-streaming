<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Admin;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->user();

        // verifica se lo user è un admin
        if (!$admin instanceof Admin) {
            return response()->json([
                'succes' => false,
                'message' => 'Devi essere un admin per visitare questa sezione',
                'error_code' => 'ACCESS_DENIED'
            ], 403);
        }

        return $next($request);
    }
}
