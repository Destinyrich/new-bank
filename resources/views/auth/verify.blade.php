@extends('layouts.auth', ['title' => __('Verify')])
@section('content')
<h1>{{ $type === 'email' ? __('Verify your email') : __('Verify your mobile number') }}</h1>
<p class="muted">{{ $type === 'email' ? __('We sent a 6-digit code to :to.', ['to' => auth()->user()->email]) : __('We sent a 6-digit code by SMS to :to.', ['to' => auth()->user()->mobile ?: '—']) }}</p>
<form method="POST" action="{{ route('user.verify.post', $type) }}" class="mt-2">@csrf
    <div class="field"><label for="f-code" class="sr">{{ __('Code') }}</label><input id="f-code" class="input otp" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus required>@error('code')<div class="err">{{ $message }}</div>@enderror</div>
    <button class="btn btn-block" type="submit">{{ __('Verify') }}</button>
</form>
<div class="flex between mt-3 small">
    <form method="POST" action="{{ route('user.verify.resend', $type) }}">@csrf<button class="link-btn" type="submit">{{ __('Send a new code') }}</button></form>
    <x-logout>{{ __('Sign out') }}</x-logout>
</div>
@endsection
