@extends('layouts.user', ['title' => __('Loan plans')])
@section('content')
<div class="page-h"><div><h1>{{ __('Loan plans') }}</h1><p>{{ __('Apply online. Once approved, the amount is credited to your balance and installments are collected automatically.') }}</p></div><a class="btn btn-ghost" href="{{ route('user.loans.index') }}">{{ __('My loans') }}</a></div>
<div x-data='{ plan: null, amount: @json(old("amount")), sym: @json(cur_sym()) }'>
@if ($plans->isEmpty())<div class="card"><x-empty icon="bi-cash-coin" text="No loan plans are open right now." /></div>@endif
<div class="plans">
@foreach ($plans as $p)
    <div class="plan"><h3>{{ $p->name }}</h3><div class="big">{{ $p->per_installment_percent + 0 }}% <small>{{ __('per installment') }}</small></div>
        <ul><li><span>{{ __('Loan amount') }}</span><b class="amount">{{ money($p->min_amount) }} – {{ money($p->max_amount) }}</b></li><li><span>{{ __('Installments') }}</span><b>{{ $p->total_installment }} × {{ __('every') }} {{ $p->interval_days }} {{ __('days') }}</b></li><li><span>{{ __('Total repayable') }}</span><b>{{ $p->per_installment_percent * $p->total_installment + 0 }}% {{ __('of the loan') }}</b></li></ul>
        <button class="btn" type="button" @click="plan = @js($p->only(['id', 'name', 'min_amount', 'max_amount', 'per_installment_percent', 'total_installment', 'interval_days'])); amount = ''; $refs.dlg.showModal()">{{ __('Apply now') }}</button></div>
@endforeach
</div>
<dialog class="modal" x-ref="dlg"><form method="POST" action="{{ route('user.loan.apply') }}">@csrf
    <div class="m-h"><h3 x-text="plan ? plan.name : ''"></h3><button class="x" type="button" @click="$refs.dlg.close()" aria-label="Close">×</button></div>
    <div class="m-b"><input type="hidden" name="plan_id" :value="plan && plan.id">
        <div class="field"><label for="loan-amount">{{ __('Loan amount') }}</label><div class="input-group"><span class="addon">{{ cur_sym() }}</span><input class="input" id="loan-amount" name="amount" type="number" step="0.01" x-model.number="amount" required></div>
            <div class="help" x-show="plan">{{ __('Between') }} <span x-text="plan && sym + (+plan.min_amount).toFixed(2)"></span> {{ __('and') }} <span x-text="plan && sym + (+plan.max_amount).toFixed(2)"></span></div></div>
        <div class="callout" x-show="plan && amount > 0"><div class="flex between"><span>{{ __('Each installment') }}</span><b x-text="plan && sym + (amount * plan.per_installment_percent / 100).toFixed(2)"></b></div>
            <div class="flex between"><span>{{ __('Number of installments') }}</span><b x-text="plan && plan.total_installment"></b></div>
            <div class="flex between"><span>{{ __('Total repayable') }}</span><b x-text="plan && sym + (amount * plan.per_installment_percent / 100 * plan.total_installment).toFixed(2)"></b></div></div></div>
    <div class="m-f"><button class="btn btn-ghost" type="button" @click="$refs.dlg.close()">{{ __('Cancel') }}</button><button class="btn" type="submit">{{ __('Submit application') }}</button></div></form></dialog>
</div>
@endsection
