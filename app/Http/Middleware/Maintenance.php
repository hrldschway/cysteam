<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Maintenance
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (companyDetails('maintenance') == 'On' && !Auth::user()->hasAnyRole(['Super Admin'])) {
            return redirect()->route('maintenance');
        }

        return $next($request);
        
    }
}