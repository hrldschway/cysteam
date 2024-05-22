<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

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
        if (env('RESTRICTED', false)) {
            return redirect()->route('restricted');
        }

        return $next($request);
        
    }
}