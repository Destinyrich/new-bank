@extends('layouts.user', ['title' => __('Security')])
@section('content')
<div class="page-h"><div><h1>{{ __('Security') }}</h1><p>{{ __('Your password, transaction PIN and sign-in protection.') }}</p></div></div>
<div class="grid g2" style="align-items:start">
    <form class="card" method="POST" action="{{ route('user.password.update') }}">@csrf
        <div class="card-h"><h3><i class="bi bi-key"></i> {{ __('Change password') }}</h3></div>
        <div class="card-b">
            <x-field name="current_password" type="password" label="Current password" autocomplete="current-password" required />
            <x-field name="password" type="password" label="New password" help="At least 8 characters, with letters and numbers." autocomplete="new-password" required />
            <x-field name="password_confirmation" type="password" label="Confirm new password" autocomplete="new-password" required />
            <button class="btn" type="submit">{{ __('Change password') }}</button>
        </div>
    </form>
    <form class="card" method="POST" action="{{ route('user.pin.update') }}">@csrf
        <div class="card-h"><h3><i class="bi bi-shield-lock"></i> {{ __('Change transaction PIN') }}</h3></div>
        <div class="card-b">
            <x-field name="current_pin" type="password" inputmode="numeric" maxlength="6" label="Current PIN" autocomplete="off" required />
            <x-field name="pin" type="password" inputmode="numeric" maxlength="6" label="New PIN" help="6 digits" autocomplete="off" required />
            <x-field name="pin_confirmation" type="password" inputmode="numeric" maxlength="6" label="Confirm new PIN" autocomplete="off" required />
            <button class="btn" type="submit">{{ __('Change PIN') }}</button>
        </div>
    </form>
</div>
<div class="card mt-2"><div class="card-b flex between items-center wrap gap-2">
    <div><h3 class="mb-0"><i class="bi bi-phone-vibrate"></i> {{ __('Two-factor authentication') }} {!! badge('active', auth()->user()->two_fa_enabled) !!}</h3>
    <p class="muted mb-0 small">{{ __('Ask for a code from an authenticator app every time you sign in.') }}</p></div>
    <a class="btn btn-ghost" href="{{ route('user.2fa') }}">{{ auth()->user()->two_fa_enabled ? __('Manage') : __('Set up') }}</a>
</div></div>
@endsection
