<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MustFinderOrOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Halaman /housing-data => Dapat melewati middleware apabila role adalah admin dan owner
        if (Auth::user()->role_id != 2 && Auth::user()->role_id != 3) {
            abort(404);
        }
        return $next($request);
    }
}
