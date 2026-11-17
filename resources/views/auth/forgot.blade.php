@extends('layouts.auth', ['title' => __('Forgot password')])
@section('content')
<h1>{{ __('Reset your password') }}</h1>
<p class="muted">{{ __('Enter your account email and we will send a reset link.') }}</p>
<form method="POST" action="{{ route('password.email') }}" class="mt-2">@csrf
    <x-field name="email" type="email" label="Email" autofocus required />
    <button class="btn btn-block" type="submit">{{ __('Send reset link') }}</button>
</form>
<p class="center mt-3"><a href="{{ route('login') }}">{{ __('Back to sign in') }}</a></p>
@endsection
