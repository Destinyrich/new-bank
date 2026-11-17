@extends('layouts.user', ['title' => __('Withdraw')])
@section('content')
@php
$methodsJs = $methods->map(fn ($m) => $m->only(['id', 'name', 'min_amount', 'max_amount', 'fixed_charge', 'percent_charge', 'account_label', 'instruction']))->values();
@endphp
<div class="page-h"><div><h1>{{ __('Withdraw money') }}</h1><p>{{ __('Available balance') }}: <b class="amount">{{ money(auth()->user()->balance) }}</b></p></div>
    <a class="btn btn-ghost" href="{{ route('user.withdraw.history') }}"><i class="bi bi-clock-history"></i>{{ __('Withdraw history') }}</a></div>
@if ($methods->isEmpty())
    <div class="card"><x-empty icon="bi-bank" text="Withdrawals are not available right now." /></div>
@else
<form class="card" style="max-width:640px" method="POST" action="{{ route('user.withdraw.submit') }}"
      x-data='{ methods: @json($methodsJs), id: @json((int) old("method_id")), amount: @json(old("amount")), sym: @json(cur_sym()) }'
      x-init="id = id || (methods[0] && methods[0].id)">
    @csrf
    <div class="card-b">
        <div class="field"><span class="label">{{ __('Withdraw to') }}</span>
            <div class="seg"><template x-for="m in methods" :key="m.id"><label><input type="radio" name="method_id" :value="m.id" x-model.number="id"><span x-text="m.name"></span></label></template></div>
            @error('method_id')<div class="err">{{ $message }}</div>@enderror</div>
        <x-field name="amount" type="number" step="0.01" min="0" label="Amount to withdraw" :prefix="cur_sym()" x-model.number="amount" required />
        <template x-if="methods.find(m => m.id === id)">
            <div x-data="{ get m() { return methods.find(x => x.id === id) }, get charge() { return +(this.m.fixed_charge + (amount || 0) * this.m.percent_charge / 100).toFixed(2) } }">
                <div class="callout mb-2">
                    <div class="flex between"><span>{{ __('Limit') }}</span><b x-text="sym + (+m.min_amount).toFixed(2) + ' – ' + sym + (+m.max_amount).toFixed(2)"></b></div>
                    <div class="flex between"><span>{{ __('Charge') }}</span><b x-text="sym + charge.toFixed(2)"></b></div>
                    <div class="flex between"><span>{{ __('You will receive') }}</span><b x-text="sym + Math.max(0, (amount || 0) - charge).toFixed(2)"></b></div>
                </div>
                <p class="small muted" x-show="m.instruction" x-text="m.instruction" style="white-space:pre-line"></p>
                <div class="field"><label for="f-account_details" x-text="m.account_label"></label><textarea class="textarea" id="f-account_details" name="account_details" required>{{ old('account_details') }}</textarea>@error('account_details')<div class="err">{{ $message }}</div>@enderror</div>
            </div>
        </template>
        <x-field name="pin" type="password" inputmode="numeric" maxlength="6" label="Transaction PIN" autocomplete="off" required />
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ __('Request withdrawal') }}</button></div>
</form>
@endif
@endsection
