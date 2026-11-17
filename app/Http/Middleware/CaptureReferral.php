<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CaptureReferral
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('get') && is_string($ref = $request->query('reference')) && preg_match('/^[A-Za-z0-9_.-]{1,60}$/', $ref)) {
            $request->session()->put('reference', $ref);
        }

        return $next($request);
    }
}
