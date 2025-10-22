<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\JsonResponse)  $next
     * @param  string  ...$roles  // 🔹 Bisa terima lebih dari 1 role
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // ✅ Pastikan user sudah login
        if (!$request->user()) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized, please login first'
            ], 401);
        }

        // ✅ Cek apakah role user ada di daftar roles
        if (!in_array($request->user()->role, $roles)) {
            return response()->json([
                'status'  => false,
                'message' => 'Forbidden, only [' . implode(', ', $roles) . '] can access this route'
            ], 403);
        }

        return $next($request);
    }
}
