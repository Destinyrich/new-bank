<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Gatekeeper for the customer area: banned, unverified or incomplete accounts are sent to the right step. */
class UserReady
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user->status) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['identifier' => __('Your account has been banned. Please contact support.')]);
        }
        if (setting('email_verification') && ! $user->ev) {
            return redirect()->route('user.verify', 'email');
        }
        if (setting('sms_verification') && ! $user->sv) {
            return redirect()->route('user.verify', 'mobile');
        }
        if (! $user->profile_complete) {
            return redirect()->route('user.profile.complete');
        }

        return $next($request);
    }
}
