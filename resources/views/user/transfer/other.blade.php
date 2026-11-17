@extends('layouts.user', ['title' => __('Transfer')])
@section('content')
@php
$listJs = $beneficiaries->map(fn ($b) => ['id' => $b->id, 'bank' => $b->bank?->only(['name', 'min_limit', 'max_limit', 'daily_limit', 'monthly_limit', 'fixed_charge', 'percent_charge', 'processing_time'])])->values();
@endphp
<div class="page-h"><div><h1>{{ __('Send to another bank') }}</h1><p>{{ __('Available balance') }}: <b class="amount">{{ money(auth()->user()->balance) }}</b></p></div></div>
@include('user.transfer._tabs')
@if ($beneficiaries->isEmpty())
    <div class="card"><x-empty icon="bi-bank" text="Save a beneficiary first, then you can send money to them."><a class="btn mt-2" href="{{ route('user.beneficiaries', 'other') }}">{{ __('Add a beneficiary') }}</a></x-empty></div>
@else
<form class="card" style="max-width:680px" method="POST" action="{{ route('user.transfer.other.store') }}"
  x-data='{ list: @json($listJs), bid: @json((int) old("beneficiary_id")), amount: @json(old("amount")), sym: @json(cur_sym()),
    get bank() { return this.list.find(b => b.id === this.bid)?.bank }, get charge() { return this.bank ? +(+this.bank.fixed_charge + (this.amount || 0) * this.bank.percent_charge / 100).toFixed(2) : 0 } }'>@csrf
    <div class="card-b">
        <div class="field"><label for="f-beneficiary_id">{{ __('Send to') }}</label><select class="select" id="f-beneficiary_id" name="beneficiary_id" x-model.number="bid" required><option value="">{{ __('Choose…') }}</option>@foreach ($beneficiaries as $b)<option value="{{ $b->id }}">{{ $b->short_name }} — {{ $b->account_name }} ({{ $b->bank?->name }})</option>@endforeach</select>@error('beneficiary_id')<div class="err">{{ $message }}</div>@enderror</div>
        <p class="small mt-0"><a href="{{ route('user.beneficiaries', 'other') }}">{{ __('Manage beneficiaries') }}</a></p>
        <x-field name="amount" type="number" step="0.01" min="0" label="Amount" :prefix="cur_sym()" x-model.number="amount" required />
        <div class="callout mb-2" x-show="bank" x-cloak>
            <div class="flex between"><span>{{ __('Per transfer') }}</span><b x-text="bank && sym + (+bank.min_limit).toFixed(2) + ' – ' + sym + (+bank.max_limit).toFixed(2)"></b></div>
            <div class="flex between"><span>{{ __('Processing time') }}</span><b x-text="bank && bank.processing_time"></b></div>
            <div class="flex between"><span>{{ __('Charge') }}</span><b x-text="sym + charge.toFixed(2)"></b></div>
            <div class="flex between"><span>{{ __('Total debited') }}</span><b x-text="sym + ((amount || 0) + charge).toFixed(2)"></b></div>
        </div>
        <x-auth-mode />
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ __('Continue') }}</button></div>
</form>
@endif
@endsection
