@extends('layouts.auth', ['title' => __('Two-factor authentication')])
@section('content')
<h1>{{ __('Two-factor authentication') }}</h1>
<p class="muted">{{ __('Open your authenticator app and enter the 6-digit code for this account.') }}</p>
<form method="POST" action="{{ route('login.2fa.post') }}" class="mt-2">@csrf
    <div class="field"><label for="f-code" class="sr">{{ __('Code') }}</label><input id="f-code" class="input otp" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus required>@error('code')<div class="err">{{ $message }}</div>@enderror</div>
    <button class="btn btn-block" type="submit">{{ __('Verify and sign in') }}</button>
</form>
<p class="center mt-3"><a href="{{ route('login') }}">{{ __('Start over') }}</a></p>
@endsection
