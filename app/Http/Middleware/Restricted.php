<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Restricted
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
        if (companyDetails('subscription') == 'Deactivated' && !Auth::user()->hasAnyRole(['Super Admin'])) {
            return redirect()->route('restricted');
        }

        return $next($request);
        
    }
}