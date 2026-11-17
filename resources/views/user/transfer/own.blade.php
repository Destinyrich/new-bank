@extends('layouts.user', ['title' => __('Transfer')])
@section('content')
<div class="page-h"><div><h1>{{ __('Send money') }}</h1><p>{{ __('Available balance') }}: <b class="amount">{{ money(auth()->user()->balance) }}</b></p></div></div>
@include('user.transfer._tabs')
<div class="split" style="grid-template-columns:minmax(0,1.2fr) minmax(0,1fr)">
@if ($beneficiaries->isEmpty())
    <div class="card"><x-empty icon="bi-person-plus" text="Save a beneficiary first, then you can send money to them."><a class="btn mt-2" href="{{ route('user.beneficiaries', 'own') }}">{{ __('Add a beneficiary') }}</a></x-empty></div>
@else
<form class="card" method="POST" action="{{ route('user.transfer.own.store') }}" x-data='{ amount: @json(old("amount")), sym: @json(cur_sym()), fixed: {{ $lim["fixed"] }}, pct: {{ $lim["percent"] }}, get charge() { return +(this.fixed + (this.amount || 0) * this.pct / 100).toFixed(2) } }'>@csrf
    <div class="card-b">
        <x-select name="beneficiary_id" label="Send to" required><option value="">{{ __('Choose…') }}</option>@foreach ($beneficiaries as $b)<option value="{{ $b->id }}" @selected(old('beneficiary_id') == $b->id)>{{ $b->short_name }} — {{ $b->account_name }} ({{ $b->account_number }})</option>@endforeach</x-select>
        <p class="small mt-0"><a href="{{ route('user.beneficiaries', 'own') }}">{{ __('Manage beneficiaries') }}</a></p>
        <x-field name="amount" type="number" step="0.01" min="0" label="Amount" :prefix="cur_sym()" x-model.number="amount" required />
        <div class="callout mb-2"><div class="flex between"><span>{{ __('Charge') }}</span><b x-text="sym + charge.toFixed(2)"></b></div><div class="flex between"><span>{{ __('Total debited') }}</span><b x-text="sym + ((amount || 0) + charge).toFixed(2)"></b></div></div>
        <x-auth-mode />
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ __('Continue') }}</button></div>
</form>
@endif
<div class="card"><div class="card-h"><h3>{{ __('Limits and charges') }}</h3></div><dl class="kv card-b">
    <dt>{{ __('Per transfer') }}</dt><dd class="amount">{{ money($lim['min']) }} – {{ money($lim['max']) }}</dd>
    <dt>{{ __('Daily') }}</dt><dd class="amount">{{ money($lim['daily']) }} <span class="small muted">({{ $lim['dcount'] }} {{ __('transfers') }})</span></dd>
    <dt>{{ __('Monthly') }}</dt><dd class="amount">{{ money($lim['monthly']) }} <span class="small muted">({{ $lim['mcount'] }} {{ __('transfers') }})</span></dd>
    <dt>{{ __('Charge') }}</dt><dd>{{ money($lim['fixed']) }} + {{ $lim['percent'] + 0 }}%</dd></dl></div>
</div>
@endsection
