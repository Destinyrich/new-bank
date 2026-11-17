@extends('layouts.auth', ['title' => __('Choose a new password')])
@section('content')
<h1>{{ __('Choose a new password') }}</h1>
<form method="POST" action="{{ route('password.update') }}" class="mt-2">@csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <x-field name="email" type="email" label="Email" :value="$email" required />
    <x-field name="password" type="password" label="New password" help="At least 8 characters." autocomplete="new-password" required />
    <x-field name="password_confirmation" type="password" label="Confirm new password" autocomplete="new-password" required />
    <button class="btn btn-block" type="submit">{{ __('Reset password') }}</button>
</form>
@endsection
