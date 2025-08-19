<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MustAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // dd(Auth::user()); => // cara mengetahui user yang login

        // Halaman /admins => Dapat melewati middleware apabila role adalah admin
        if (Auth::user()->role_id != 1) {
            abort(404);
        }

        return $next($request);
    }
}
