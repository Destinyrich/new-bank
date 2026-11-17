<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin || ! $admin->status) {
            Auth::guard('admin')->logout();

            return redirect()->route('admin.login');
        }
        if ($role === 'super' && ! $admin->is_super) {
            abort(403, 'Only a super administrator can do this.');
        }

        return $next($request);
    }
}
