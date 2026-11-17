<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserLogin;
use App\Services\OtpService;
use App\Services\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /* ---------------- login ---------------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['identifier' => 'required|string', 'password' => 'required|string']);
        $key = 'login:' . Str::lower($data['identifier']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $s = RateLimiter::availableIn($key);

            return back()->withInput($request->only('identifier'))->withErrors(['identifier' => __('Too many attempts. Try again in :s seconds.', ['s' => $s])]);
        }

        $id = $data['identifier'];
        $user = User::where('email', $id)->orWhere('username', $id)->orWhere('account_number', $id)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);

            return back()->withInput($request->only('identifier'))->withErrors(['identifier' => __('These credentials do not match our records.')]);
        }
        if (! $user->status) {
            return back()->withInput($request->only('identifier'))->withErrors(['identifier' => __('Your account has been banned. Please contact support.')]);
        }
        RateLimiter::clear($key);

        if ($user->two_fa_enabled) {
            $request->session()->put('2fa', ['id' => $user->id, 'remember' => $request->boolean('remember'), 'at' => time()]);

            return redirect()->route('login.2fa');
        }

        return $this->finish($request, $user, $request->boolean('remember'));
    }

    public function showTwoFactor(Request $request)
    {
        abort_unless($request->session()->has('2fa'), 404);

        return view('auth.two-factor');
    }

    public function twoFactor(Request $request)
    {
        $pending = $request->session()->get('2fa');
        if (! $pending || time() - $pending['at'] > 600) {
            return redirect()->route('login');
        }
        $request->validate(['code' => 'required|string']);
        $user = User::findOrFail($pending['id']);

        if (! Totp::verify($user->two_fa_secret, $request->code)) {
            return back()->withErrors(['code' => __('That code is not valid.')]);
        }
        $request->session()->forget('2fa');

        return $this->finish($request, $user, $pending['remember']);
    }

    private function finish(Request $request, User $user, bool $remember)
    {
        Auth::login($user, $remember);
        $request->session()->regenerate();

        $ua = (string) $request->userAgent();
        UserLogin::create([
            'user_id' => $user->id, 'ip' => $request->ip(),
            'browser' => preg_match('/(Edg|Chrome|Firefox|Safari|OPR)/', $ua, $m) ? $m[1] : 'Unknown',
            'os' => preg_match('/(Windows|Mac OS|Android|iPhone|Linux)/', $ua, $m) ? $m[1] : 'Unknown',
        ]);

        return redirect()->intended(route('user.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /* ---------------- register ---------------- */

    public function showRegister()
    {
        abort_unless(setting('registration_enabled', 1), 403, __('Registration is currently closed.'));

        return view('auth.register');
    }

    public function register(Request $request)
    {
        abort_unless(setting('registration_enabled', 1), 403, __('Registration is currently closed.'));

        $data = $request->validate([
            'firstname' => 'required|string|max:60',
            'lastname' => 'required|string|max:60',
            'username' => ['required', 'string', 'min:4', 'max:30', 'regex:/^[A-Za-z0-9_.-]+$/', 'unique:users,username'],
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'pin' => ['required', 'digits:6', 'confirmed'],
            'agree' => 'accepted',
        ], [
            'username.regex' => __('Username may only contain letters, numbers, dots, dashes and underscores.'),
            'agree.accepted' => __('You must accept the policies to continue.'),
        ]);

        $ref = null;
        if ($code = $request->session()->get('reference')) {
            $ref = User::where('username', $code)->value('id');
        }

        $user = User::register([
            'firstname' => $data['firstname'], 'lastname' => $data['lastname'],
            'username' => $data['username'], 'email' => strtolower($data['email']),
            'password' => $data['password'], 'pin' => $data['pin'],
            'ref_by' => $ref,
            'ev' => ! setting('email_verification'), 'sv' => ! setting('sms_verification'),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    /* ---------------- password reset ---------------- */

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));

        // Same answer whether or not the address exists, so accounts cannot be enumerated.
        return back()->with('success', __('If that email is registered, a reset link is on its way.'));
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed']);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        return $status === Password::PasswordReset
            ? redirect()->route('login')->with('success', __('Your password has been reset. You can sign in now.'))
            : back()->withErrors(['email' => __('This reset link is invalid or has expired.')]);
    }

    /* ---------------- email / mobile verification ---------------- */

    public function showVerify(Request $request, string $type)
    {
        abort_unless(in_array($type, ['email', 'mobile']), 404);
        $user = $request->user();
        if (! $request->session()->has("verify_sent_$type")) {
            $demo = OtpService::send($user, "verify_$type", $type === 'mobile' ? 'sms' : 'email');
            $request->session()->put("verify_sent_$type", true);
            if ($demo) {
                session()->flash('demo_code', $demo);
            }
        }

        return view('auth.verify', ['type' => $type]);
    }

    public function verify(Request $request, string $type)
    {
        abort_unless(in_array($type, ['email', 'mobile']), 404);
        $request->validate(['code' => 'required|digits:6']);
        $user = $request->user();

        if (! OtpService::verify($user, "verify_$type", $request->code)) {
            return back()->withErrors(['code' => __('That code is not valid or has expired.')]);
        }
        $user->forceFill([$type === 'email' ? 'ev' : 'sv' => true])->save();
        $request->session()->forget("verify_sent_$type");

        return redirect()->route('user.dashboard')->with('success', __('Verified. Thank you!'));
    }

    public function resendVerify(Request $request, string $type)
    {
        abort_unless(in_array($type, ['email', 'mobile']), 404);
        $demo = OtpService::send($request->user(), "verify_$type", $type === 'mobile' ? 'sms' : 'email');

        return back()->with('success', __('A new code has been sent.'))->with('demo_code', $demo);
    }

    /* ---------------- complete profile ---------------- */

    public function showProfileComplete(Request $request)
    {
        if ($request->user()->profile_complete) {
            return redirect()->route('user.dashboard');
        }

        return view('auth.complete-profile');
    }

    public function profileComplete(Request $request)
    {
        $data = $request->validate([
            'country' => ['required', Rule::in(countries())],
            'mobile' => ['required', 'regex:/^\+?[0-9]{6,15}$/'],
            'dob' => 'required|date|before:-18 years',
            'national_id' => 'required|string|max:50',
            'address' => 'required|string|max:300',
            'city' => 'required|string|max:80',
            'state' => 'nullable|string|max:80',
            'zip' => 'required|string|max:20',
            'image' => 'nullable|image|max:2048',
        ], ['dob.before' => __('You must be at least 18 years old.'), 'mobile.regex' => __('Enter digits only, with an optional leading +.')]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('avatars', 'public');
        }
        $request->user()->forceFill($data + ['profile_complete' => true])->save();

        return redirect()->route('user.dashboard')->with('success', __('Your profile is complete. Welcome aboard!'));
    }

    /* ---------------- social login (optional, needs laravel/socialite + credentials) ---------------- */

    private function socialProviders(): array
    {
        return ['google' => 'google', 'facebook' => 'facebook', 'linkedin' => 'linkedin-openid'];
    }

    public function socialRedirect(string $provider)
    {
        $driver = $this->socialProviders()[$provider] ?? null;
        abort_unless($driver && class_exists(\Laravel\Socialite\Facades\Socialite::class) && config("services.$driver.client_id"), 404);

        return \Laravel\Socialite\Facades\Socialite::driver($driver)->redirect();
    }

    public function socialCallback(Request $request, string $provider)
    {
        $driver = $this->socialProviders()[$provider] ?? null;
        abort_unless($driver && class_exists(\Laravel\Socialite\Facades\Socialite::class) && config("services.$driver.client_id"), 404);
        $social = \Laravel\Socialite\Facades\Socialite::driver($driver)->user();

        $user = User::where('provider', $driver)->where('provider_id', $social->getId())->first()
            ?? User::where('email', $social->getEmail())->first();

        if (! $user) {
            abort_unless(setting('registration_enabled', 1), 403);
            $parts = explode(' ', trim((string) $social->getName()), 2);
            $base = Str::slug(Str::before((string) $social->getEmail(), '@'), '') ?: 'user';
            $username = $base;
            while (User::where('username', $username)->exists()) {
                $username = $base . random_int(100, 9999);
            }
            $user = User::register([
                'firstname' => $parts[0] ?: 'User', 'lastname' => $parts[1] ?? '-', 'username' => $username,
                'email' => strtolower($social->getEmail()), 'password' => Str::random(32), 'pin' => (string) random_int(100000, 999999),
                'ev' => true, 'sv' => ! setting('sms_verification'), 'provider' => $driver, 'provider_id' => $social->getId(),
            ]);
        }
        if (! $user->status) {
            return redirect()->route('login')->withErrors(['identifier' => __('Your account has been banned. Please contact support.')]);
        }

        return $this->finish($request, $user, true);
    }
}
