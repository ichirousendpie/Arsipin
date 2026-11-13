<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSupabaseLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('is_logged_in') !== true) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu!');
        }

        return $next($request);
    }
}