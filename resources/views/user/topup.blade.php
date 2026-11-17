@extends('layouts.user', ['title' => __('Mobile top up')])
@section('content')
@php
$countriesJs = $countries->map(fn ($c) => [
    'id' => $c->id, 'name' => $c->name, 'code' => $c->calling_code,
    'operators' => $c->operators->map(fn ($o) => $o->only(['id', 'name', 'type', 'min_amount', 'max_amount', 'suggested_amounts']))->values(),
])->values();
@endphp
<div class="page-h"><div><h1>{{ __('Mobile top up') }}</h1><p>{{ __('Available balance') }}: <b class="amount">{{ money(auth()->user()->balance) }}</b></p></div></div>
@if ($countries->isEmpty())
    <div class="card"><x-empty icon="bi-phone" text="Top up is not available right now." /></div>
@else
<div class="split" style="grid-template-columns:minmax(0,1fr) minmax(0,1fr)">
<form class="card" method="POST" action="{{ route('user.topup.store') }}"
      x-data='{ countries: @json($countriesJs), cid: @json((int) old("country_id")), oid: @json((int) old("operator_id")), amount: @json(old("amount")), sym: @json(cur_sym()),
        get country() { return this.countries.find(c => c.id === this.cid) }, get op() { return this.country?.operators.find(o => o.id === this.oid) },
        get chips() { return this.op && this.op.suggested_amounts ? this.op.suggested_amounts.split(",").filter(Boolean) : [] } }'
      x-init="cid = cid || countries[0].id; $watch('cid', () => oid = country.operators[0]?.id); oid = oid || country.operators[0]?.id">
    @csrf
    <div class="card-b">
        <div class="field"><label for="f-country">{{ __('Country') }}</label><select class="select" id="f-country" name="country_id" x-model.number="cid"><template x-for="c in countries" :key="c.id"><option :value="c.id" x-text="c.name"></option></template></select></div>
        <div class="field"><label for="f-operator_id">{{ __('Operator') }}</label><select class="select" id="f-operator_id" name="operator_id" x-model.number="oid" required><template x-for="o in (country?.operators || [])" :key="o.id"><option :value="o.id" x-text="o.name + ' (' + o.type + ')'"></option></template></select>@error('operator_id')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="f-mobile_number">{{ __('Mobile number') }}</label><div class="input-group"><span class="addon" x-text="'+' + (country?.code || '')"></span><input class="input" id="f-mobile_number" name="mobile_number" inputmode="numeric" value="{{ old('mobile_number') }}" required></div>@error('mobile_number')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="f-amount">{{ __('Amount') }}</label><div class="input-group"><span class="addon">{{ cur_sym() }}</span><input class="input" id="f-amount" name="amount" type="number" step="0.01" x-model.number="amount" required></div>
            <div class="help" x-show="op">{{ __('Between') }} <span x-text="op && sym + (+op.min_amount).toFixed(2)"></span> {{ __('and') }} <span x-text="op && sym + (+op.max_amount).toFixed(2)"></span></div>
            <div class="seg mt-1" x-show="chips.length"><template x-for="c in chips" :key="c"><label><span @click="amount = +c" style="cursor:pointer" x-text="sym + c"></span></label></template></div>
            @error('amount')<div class="err">{{ $message }}</div>@enderror</div>
        <x-auth-mode />
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ __('Continue') }}</button></div>
</form>
<div class="card"><div class="card-h"><h3>{{ __('Recent top ups') }}</h3></div>
    <div class="table-wrap"><table class="table"><tbody>
    @forelse ($history as $t)<tr><td><b>{{ $t->mobile }}</b><div class="small muted">{{ $t->operator->name }} · {{ fmt_dt($t->created_at) }}</div>@if ($t->status == 3 && $t->admin_feedback)<div class="small muted">{{ $t->admin_feedback }}</div>@endif</td><td class="num amount">{{ money($t->amount) }}</td><td>{{ badge('topup', $t->status) }}</td></tr>
    @empty<tr><td><x-empty icon="bi-phone" text="No top ups yet" /></td></tr>@endforelse</tbody></table></div></div>
</div>
@endif
@endsection
