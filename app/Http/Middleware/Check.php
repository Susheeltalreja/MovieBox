<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Check
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('Register')) {
            return $next($request);
        }
        if (!session()->has('user_role') || !in_array(session('user_role'), ['admin', 'user'])) {
            return redirect('/Register');
        } else {
            return $next($request);
        }
    }
}
