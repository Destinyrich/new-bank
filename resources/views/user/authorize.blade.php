@extends('layouts.user', ['title' => __('Confirm')])
@section('content')
<div style="max-width:520px;margin:1rem auto">
<form class="card" method="POST" action="{{ route('user.authorize.confirm') }}">@csrf
    <div class="card-h"><h3><i class="bi bi-shield-check"></i> {{ __('Confirm this request') }}</h3></div>
    <div class="card-b">
        <dl class="kv mb-2">
            <dt>{{ __('Action') }}</dt><dd>{{ $p['label'] }}</dd>
            <dt>{{ __('Total to be debited') }}</dt><dd class="amount" style="font-size:1.3rem">{{ money($p['amount']) }}</dd>
        </dl>
        @if ($p['mode'] === 'pin')
            <p class="muted">{{ __('Enter your 6-digit transaction PIN.') }}</p>
        @else
            <p class="muted">{{ $p['mode'] === 'sms' ? __('We sent a code by SMS to :to.', ['to' => auth()->user()->mobile]) : __('We sent a code to :to.', ['to' => auth()->user()->email]) }}</p>
        @endif
        <div class="field"><label for="f-code" class="sr">{{ __('Code') }}</label><input id="f-code" class="input otp" name="code" type="{{ $p['mode'] === 'pin' ? 'password' : 'text' }}" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus required>@error('code')<div class="err">{{ $message }}</div>@enderror</div>
        <button class="btn btn-block" type="submit">{{ __('Confirm') }}</button>
    </div>
    <div class="card-f flex between small">
        @if ($p['mode'] !== 'pin')<button class="link-btn" type="submit" formaction="{{ route('user.authorize.resend') }}" formnovalidate>{{ __('Send a new code') }}</button>@else<span></span>@endif
        <button class="link-btn" type="submit" formaction="{{ route('user.authorize.cancel') }}" formnovalidate style="color:var(--bad)">{{ __('Cancel') }}</button>
    </div>
</form>
</div>
@endsection
