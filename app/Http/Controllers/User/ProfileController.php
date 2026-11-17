<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('user.profile');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required|string|max:60', 'lastname' => 'required|string|max:60',
            'state' => 'nullable|string|max:80', 'city' => 'required|string|max:80', 'zip' => 'required|string|max:20',
            'address' => 'required|string|max:300', 'image' => 'nullable|image|max:2048',
        ]);
        $user = $request->user();
        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            $data['image'] = $request->file('image')->store('avatars', 'public');
        } else {
            unset($data['image']);
        }
        $user->forceFill($data)->save();

        return back()->with('success', __('Profile updated.'));
    }

    public function security()
    {
        return view('user.password');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password:web',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);
        $request->user()->forceFill(['password' => $request->password])->save();

        return back()->with('success', __('Password changed.'));
    }

    public function pin(Request $request)
    {
        $request->validate(['current_pin' => 'required|digits:6', 'pin' => 'required|digits:6|confirmed']);
        if (! Hash::check($request->current_pin, $request->user()->pin)) {
            return back()->withErrors(['current_pin' => __('Your current PIN is not correct.')]);
        }
        $request->user()->forceFill(['pin' => $request->pin])->save();

        return back()->with('success', __('Transaction PIN changed.'));
    }

    /* ----- two-factor (Google Authenticator) ----- */

    public function twoFactor(Request $request)
    {
        $user = $request->user();
        $secret = null;
        $uri = null;
        if (! $user->two_fa_enabled) {
            $secret = $request->session()->get('2fa_setup') ?: tap(Totp::secret(), fn ($s) => $request->session()->put('2fa_setup', $s));
            $uri = Totp::uri($secret, $user->email, setting('site_name', 'Online Bank'));
        }

        return view('user.two-factor', compact('secret', 'uri'));
    }

    public function enableTwoFactor(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $secret = $request->session()->get('2fa_setup');
        if (! $secret || ! Totp::verify($secret, $request->code)) {
            return back()->withErrors(['code' => __('That code is not valid.')]);
        }
        $request->user()->forceFill(['two_fa_secret' => $secret, 'two_fa_enabled' => true])->save();
        $request->session()->forget('2fa_setup');

        return back()->with('success', __('Two-factor authentication is on.'));
    }

    public function disableTwoFactor(Request $request)
    {
        $request->validate(['code' => 'required|string', 'password' => 'required|current_password:web']);
        $user = $request->user();
        if (! Totp::verify($user->two_fa_secret, $request->code)) {
            return back()->withErrors(['code' => __('That code is not valid.')]);
        }
        $user->forceFill(['two_fa_secret' => null, 'two_fa_enabled' => false])->save();

        return back()->with('success', __('Two-factor authentication is off.'));
    }
}
