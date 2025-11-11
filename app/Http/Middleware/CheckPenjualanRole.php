<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPenjualanRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
{
    if (auth()->user()->role != 'penjualan') {
        abort(403, 'Unauthorized action.');
    }

    return $next($request);
}

public function __construct()
    {
        $this->middleware(['auth', 'check.role:penjualan']);
    }
}
