<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Jika user tidak terautentikasi, balas JSON, bukan redirect ke login.
     */
    protected function redirectTo($request): ?string
    {
        if (! $request->expectsJson()) {
            return null; // ✅ stop redirect ke route('login')
        }

        return null;
    }
}
