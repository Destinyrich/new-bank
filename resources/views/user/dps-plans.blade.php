@extends('layouts.user', ['title' => __('DPS plans')])
@section('content')
<div class="page-h"><div><h1>{{ __('Pension savings plans') }}</h1><p>{{ __('Pay a fixed amount every interval. When every installment is paid you receive the total with interest.') }}</p></div><a class="btn btn-ghost" href="{{ route('user.dps.index') }}">{{ __('My DPS') }}</a></div>
<div x-data="{ plan: null, sym: @js(cur_sym()) }">
@if ($plans->isEmpty())<div class="card"><x-empty icon="bi-piggy-bank" text="No plans are open right now." /></div>@endif
<div class="plans">
@foreach ($plans as $p)
    <div class="plan"><h3>{{ $p->name }}</h3><div class="big">{{ money($p->per_installment) }} <small>/ {{ $p->interval_days }} {{ __('days') }}</small></div>
        <ul><li><span>{{ __('Installments') }}</span><b>{{ $p->total_installment }}</b></li><li><span>{{ __('Total deposit') }}</span><b class="amount">{{ money($p->per_installment * $p->total_installment) }}</b></li><li><span>{{ __('Interest at maturity') }}</span><b>{{ $p->interest_rate + 0 }}%</b></li><li><span>{{ __('You get') }}</span><b class="amount" style="color:var(--brass)">{{ money($p->per_installment * $p->total_installment * (1 + $p->interest_rate / 100)) }}</b></li></ul>
        <button class="btn" type="button" @click="plan = @js(['id' => $p->id, 'name' => $p->name, 'per' => $p->per_installment]); $refs.dlg.showModal()">{{ __('Start this plan') }}</button></div>
@endforeach
</div>
<dialog class="modal" x-ref="dlg"><form method="POST" action="{{ route('user.dps.apply') }}">@csrf
    <div class="m-h"><h3 x-text="plan ? plan.name : ''"></h3><button class="x" type="button" @click="$refs.dlg.close()" aria-label="Close">×</button></div>
    <div class="m-b"><input type="hidden" name="plan_id" :value="plan && plan.id">
        <p>{{ __('The first installment of') }} <b x-text="plan && sym + (+plan.per).toFixed(2)"></b> {{ __('is charged now. Later installments are taken automatically on their due dates.') }}</p>
        <x-auth-mode /></div>
    <div class="m-f"><button class="btn btn-ghost" type="button" @click="$refs.dlg.close()">{{ __('Cancel') }}</button><button class="btn" type="submit">{{ __('Continue') }}</button></div></form></dialog>
</div>
@endsection
