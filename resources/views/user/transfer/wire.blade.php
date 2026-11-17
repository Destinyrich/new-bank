@extends('layouts.user', ['title' => __('Wire transfer')])
@section('content')
<div class="page-h"><div><h1>{{ __('Wire transfer') }}</h1><p>{{ __('Available balance') }}: <b class="amount">{{ money(auth()->user()->balance) }}</b></p></div></div>
@include('user.transfer._tabs')
<div class="split" style="grid-template-columns:minmax(0,1.3fr) minmax(0,1fr)">
<form class="card" method="POST" action="{{ route('user.transfer.wire.store') }}" x-data='{ amount: @json(old("amount")), sym: @json(cur_sym()), fixed: {{ $lim["fixed"] }}, pct: {{ $lim["percent"] }}, get charge() { return +(this.fixed + (this.amount || 0) * this.pct / 100).toFixed(2) } }'>@csrf
    <div class="card-b">
        @if (setting('wire_instruction'))<div class="callout mb-2" style="white-space:pre-line">{{ setting('wire_instruction') }}</div>@endif
        <div class="form-grid">
            <x-field name="amount" type="number" step="0.01" min="0" label="Amount" :prefix="cur_sym()" x-model.number="amount" class="full" required />
            <x-field name="account_name" label="Beneficiary account name" required />
            <x-field name="account_number" label="Beneficiary account number" required />
            <x-field name="full_name" label="Beneficiary full name" required />
            <x-field name="phone_number" label="Beneficiary phone number" required />
            <x-field name="swift_code_or_iban_number" label="SWIFT code or IBAN" class="full" required />
        </div>
        <div class="callout mb-2"><div class="flex between"><span>{{ __('Charge') }}</span><b x-text="sym + charge.toFixed(2)"></b></div><div class="flex between"><span>{{ __('Total debited') }}</span><b x-text="sym + ((amount || 0) + charge).toFixed(2)"></b></div></div>
        <x-auth-mode />
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ __('Continue') }}</button></div>
</form>
<div class="card"><div class="card-h"><h3>{{ __('Limits and charges') }}</h3></div><dl class="kv card-b">
    <dt>{{ __('Per transfer') }}</dt><dd class="amount">{{ money($lim['min']) }} – {{ money($lim['max']) }}</dd>
    <dt>{{ __('Daily') }}</dt><dd class="amount">{{ money($lim['daily']) }} <span class="small muted">({{ $lim['dcount'] }} {{ __('transfers') }})</span></dd>
    <dt>{{ __('Monthly') }}</dt><dd class="amount">{{ money($lim['monthly']) }} <span class="small muted">({{ $lim['mcount'] }} {{ __('transfers') }})</span></dd>
    <dt>{{ __('Charge') }}</dt><dd>{{ money($lim['fixed']) }} + {{ $lim['percent'] + 0 }}%</dd></dl>
    <div class="card-f small muted">{{ __('Wire transfers are reviewed by our team and usually complete within 1–3 business days.') }}</div></div>
</div>
@endsection
