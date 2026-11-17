@extends('layouts.auth', ['title' => __('Open an account')])
@section('content')
<h1>{{ __('Open an account') }}</h1>
<p class="muted">{{ __('It takes about two minutes. You will add your address and ID on the next step.') }}</p>
@if (session('reference'))<div class="callout mb-2"><i class="bi bi-gift"></i> {{ __('You were invited by :u.', ['u' => session('reference')]) }}</div>@endif
<form method="POST" action="{{ route('register.post') }}" class="mt-2">
    @csrf
    <div class="form-grid">
        <x-field name="firstname" label="First name" autocomplete="given-name" required />
        <x-field name="lastname" label="Last name" autocomplete="family-name" required />
        <x-field name="username" label="Username" class="full" autocomplete="username" required />
        <x-field name="email" type="email" label="Email" class="full" autocomplete="email" required />
        <x-field name="password" type="password" label="Password" help="At least 8 characters." autocomplete="new-password" required />
        <x-field name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />
        <x-field name="pin" type="password" inputmode="numeric" maxlength="6" label="Transaction PIN" help="6 digits. You enter it to approve payments." autocomplete="off" required />
        <x-field name="pin_confirmation" type="password" inputmode="numeric" maxlength="6" label="Confirm PIN" autocomplete="off" required />
    </div>
    <div class="field">
        <label class="check"><input type="checkbox" name="agree" value="1" @checked(old('agree')) required>
            <span>{{ __('I agree to the') }} <a href="{{ route('page', 'terms-of-service') }}" target="_blank">{{ __('Terms of service') }}</a>, <a href="{{ route('page', 'privacy-policy') }}" target="_blank">{{ __('Privacy policy') }}</a> {{ __('and') }} <a href="{{ route('page', 'company-policy') }}" target="_blank">{{ __('Company policy') }}</a>.</span></label>
        @error('agree')<div class="err">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-block" type="submit">{{ __('Create account') }}</button>
</form>
@include('auth.social')
<p class="center muted mt-3">{{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
@endsection
