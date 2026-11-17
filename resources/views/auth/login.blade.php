@extends('layouts.auth', ['title' => __('Sign in')])
@section('content')
<h1>{{ __('Welcome back') }}</h1>
<p class="muted">{{ __('Sign in with your email, username or account number.') }}</p>
<form method="POST" action="{{ route('login.post') }}" class="mt-2">
    @csrf
    <x-field name="identifier" label="Email, username or account number" autocomplete="username" autofocus required />
    <x-field name="password" type="password" label="Password" autocomplete="current-password" required />
    <div class="flex between items-center mb-2">
        <label class="check"><input type="checkbox" name="remember" value="1"> {{ __('Keep me signed in') }}</label>
        <a class="small" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
    </div>
    <button class="btn btn-block" type="submit">{{ __('Sign in') }}</button>
</form>
@include('auth.social')
@if (setting('registration_enabled', 1))<p class="center muted mt-3">{{ __('New here?') }} <a href="{{ route('register') }}">{{ __('Open an account') }}</a></p>@endif
@endsection
