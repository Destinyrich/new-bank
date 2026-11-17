@extends('layouts.user', ['title' => __('Deposit')])
@section('content')
@php
$methodsJs = $methods->map(fn ($m) => $m->only(['id', 'name', 'min_amount', 'max_amount', 'fixed_charge', 'percent_charge']))->values();
@endphp
<div class="page-h"><div><h1>{{ __('Deposit money') }}</h1><p>{{ __('Pay in using one of our methods, then upload your receipt on the next step.') }}</p></div>
    <a class="btn btn-ghost" href="{{ route('user.deposit.history') }}"><i class="bi bi-clock-history"></i>{{ __('Deposit history') }}</a></div>
@if ($methods->isEmpty())
    <div class="card"><x-empty icon="bi-bank" text="Deposits are not available right now." /></div>
@else
<form class="card" style="max-width:640px" method="POST" action="{{ route('user.deposit.insert') }}"
      x-data='{ methods: @json($methodsJs), id: @json(old("method_id")), amount: @json(old("amount")), sym: @json(cur_sym()) }'
      x-init="id = id || (methods[0] && methods[0].id)">
    @csrf
    <div class="card-b">
        <div class="field"><span class="label">{{ __('Payment method') }}</span>
            <div class="seg"><template x-for="m in methods" :key="m.id"><label><input type="radio" name="method_id" :value="m.id" x-model.number="id"><span x-text="m.name"></span></label></template></div>
            @error('method_id')<div class="err">{{ $message }}</div>@enderror</div>
        <x-field name="amount" type="number" step="0.01" min="0" label="Amount" :prefix="cur_sym()" x-model.number="amount" required />
        <template x-if="methods.find(m => m.id === id)">
            <div class="callout" x-data="{ get m() { return methods.find(x => x.id === id) }, get charge() { return +(this.m.fixed_charge + (amount || 0) * this.m.percent_charge / 100).toFixed(2) } }">
                <div class="flex between"><span>{{ __('Limit') }}</span><b x-text="sym + (+m.min_amount).toFixed(2) + ' – ' + sym + (+m.max_amount).toFixed(2)"></b></div>
                <div class="flex between"><span>{{ __('Charge') }}</span><b x-text="sym + charge.toFixed(2)"></b></div>
                <div class="flex between"><span>{{ __('You will pay') }}</span><b x-text="sym + ((amount || 0) + charge).toFixed(2)"></b></div>
            </div>
        </template>
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ __('Continue') }}</button></div>
</form>
@endif
@endsection
