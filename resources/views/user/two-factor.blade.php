@extends('layouts.user', ['title' => __('Two-factor authentication')])
@section('content')
<div class="page-h"><div><h1>{{ __('Two-factor authentication') }}</h1><p>{{ __('Works with Google Authenticator, Authy, 1Password and any TOTP app.') }}</p></div></div>
<div style="max-width:620px">
@if (auth()->user()->two_fa_enabled)
    <form class="card" method="POST" action="{{ route('user.2fa.disable') }}">@csrf
        <div class="card-h"><h3>{{ __('Turn off two-factor authentication') }}</h3></div>
        <div class="card-b">
            <p class="muted">{{ __('Enter a current code and your password to turn it off.') }}</p>
            <x-field name="code" label="Authenticator code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required />
            <x-field name="password" type="password" label="Password" autocomplete="current-password" required />
            <button class="btn btn-danger" type="submit">{{ __('Turn off') }}</button>
        </div>
    </form>
@else
    <form class="card" method="POST" action="{{ route('user.2fa.enable') }}" x-data="{ s: @js($secret), uri: @js($uri) }" x-init="new QRCode($refs.qr, { text: uri, width: 176, height: 176 })">@csrf
        <div class="card-h"><h3>{{ __('Set up') }}</h3></div>
        <div class="card-b">
            <ol class="small" style="padding-left:1.1rem;margin-top:0">
                <li>{{ __('Scan this QR code with your authenticator app, or enter the key by hand.') }}</li>
                <li>{{ __('Type the 6-digit code the app shows to confirm.') }}</li>
            </ol>
            <div class="flex gap-2 wrap items-center mb-2">
                <div x-ref="qr" style="background:#fff;padding:8px;border-radius:8px;width:192px;height:192px"></div>
                <div class="grow"><div class="label">{{ __('Setup key') }}</div>
                    <div class="copy"><input class="input" readonly :value="s" x-ref="k"><button class="btn btn-ghost" type="button" @click="navigator.clipboard.writeText(s)" aria-label="{{ __('Copy') }}"><i class="bi bi-clipboard"></i></button></div></div>
            </div>
            <x-field name="code" label="Code from the app" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required />
            <button class="btn" type="submit">{{ __('Turn on') }}</button>
        </div>
    </form>
@endif
</div>
@endsection
@push('scripts')@unless (auth()->user()->two_fa_enabled)<script src="{{ asset('assets/js/qrcode.min.js') }}"></script>@endunless@endpush
