@extends('layouts.user', ['title' => __('FDR plans')])
@section('content')
<div class="page-h"><div><h1>{{ __('Fixed deposit plans') }}</h1><p>{{ __('Lock a sum for a set period and receive profit on a regular schedule. Your principal is returned when you close the FDR after the lock-in.') }}</p></div>
    <a class="btn btn-ghost" href="{{ route('user.fdr.index') }}">{{ __('My FDRs') }}</a></div>
<div x-data='{ plan: null, amount: @json(old("amount")), sym: @json(cur_sym()) }'>
@if ($plans->isEmpty())<div class="card"><x-empty icon="bi-safe" text="No plans are open right now." /></div>@endif
<div class="plans">
    @foreach ($plans as $p)
    <div class="plan"><h3>{{ $p->name }}</h3><div class="big">{{ $p->interest_rate + 0 }}% <small>{{ __('every') }} {{ $p->interval_days }} {{ __('days') }}</small></div>
        <ul><li><span>{{ __('Lock-in period') }}</span><b>{{ $p->locked_days }} {{ __('days') }}</b></li><li><span>{{ __('Minimum') }}</span><b class="amount">{{ money($p->min_amount) }}</b></li><li><span>{{ __('Maximum') }}</span><b class="amount">{{ money($p->max_amount) }}</b></li></ul>
        <button class="btn" type="button" @click="plan = @js($p->only(['id', 'name', 'interest_rate', 'interval_days', 'locked_days', 'min_amount', 'max_amount'])); amount = ''; $refs.dlg.showModal()">{{ __('Open FDR') }}</button></div>
    @endforeach
</div>
<dialog class="modal" x-ref="dlg"><form method="POST" action="{{ route('user.fdr.apply') }}">@csrf
    <div class="m-h"><h3 x-text="plan ? plan.name : ''"></h3><button class="x" type="button" @click="$refs.dlg.close()" aria-label="Close">×</button></div>
    <div class="m-b"><input type="hidden" name="plan_id" :value="plan && plan.id">
        <div class="field"><label for="fdr-amount">{{ __('Amount') }}</label><div class="input-group"><span class="addon">{{ cur_sym() }}</span><input class="input" id="fdr-amount" name="amount" type="number" step="0.01" x-model.number="amount" required></div>
            <div class="help" x-show="plan">{{ __('Between') }} <span x-text="plan && sym + (+plan.min_amount).toFixed(2)"></span> {{ __('and') }} <span x-text="plan && sym + (+plan.max_amount).toFixed(2)"></span></div></div>
        <div class="callout mb-2" x-show="plan && amount > 0">{{ __('You will receive') }} <b x-text="plan && sym + (amount * plan.interest_rate / 100).toFixed(2)"></b> {{ __('every') }} <span x-text="plan && plan.interval_days"></span> {{ __('days') }}.</div>
        <x-auth-mode /></div>
    <div class="m-f"><button class="btn btn-ghost" type="button" @click="$refs.dlg.close()">{{ __('Cancel') }}</button><button class="btn" type="submit">{{ __('Continue') }}</button></div></form></dialog>
</div>
@endsection
