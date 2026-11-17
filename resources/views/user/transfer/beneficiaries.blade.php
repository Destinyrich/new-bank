@extends('layouts.user', ['title' => __('Beneficiaries')])
@section('content')
<div class="page-h"><div><h1>{{ __('Beneficiaries') }}</h1><p>{{ __('People and accounts you send money to.') }}</p></div></div>
<div class="pills"><a href="{{ route('user.beneficiaries', 'own') }}" @class(['on' => $type === 'own'])>{{ __('Within :b', ['b' => setting('site_name', 'Online Bank')]) }}</a><a href="{{ route('user.beneficiaries', 'other') }}" @class(['on' => $type === 'other'])>{{ __('Other banks') }}</a></div>
<div class="split" style="grid-template-columns:minmax(0,1.3fr) minmax(0,1fr)">
    <div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>{{ __('Short name') }}</th><th>{{ __('Account') }}</th>@if ($type === 'other')<th>{{ __('Bank') }}</th>@endif<th></th></tr></thead><tbody>
    @forelse ($list as $b)
        <tr><td><b>{{ $b->short_name }}</b></td><td>{{ $b->account_name }}<div class="small muted">{{ $b->account_number }}</div></td>@if ($type === 'other')<td>{{ $b->bank?->name ?? '—' }}</td>@endif
            <td class="right"><form method="POST" action="{{ route('user.beneficiaries.destroy', $b) }}" onsubmit="return confirm(@js(__('Remove this beneficiary?')))">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" type="submit" aria-label="{{ __('Remove') }}"><i class="bi bi-trash"></i></button></form></td></tr>
    @empty<tr><td colspan="4"><x-empty icon="bi-person-plus" text="No beneficiaries saved yet" /></td></tr>@endforelse</tbody></table></div></div>
    <form class="card" method="POST" action="{{ route('user.beneficiaries.store', $type) }}" x-data="{ acc: @js(old('account_number', '')), name: null, async look() { if (this.acc.length < 6) { this.name = null; return } const r = await fetch(@js(route('user.beneficiaries.lookup')) + '?account=' + encodeURIComponent(this.acc), { headers: { Accept: 'application/json' } }); this.name = (await r.json()).name } }">@csrf
        <div class="card-h"><h3>{{ __('Add a beneficiary') }}</h3></div>
        <div class="card-b">
            @if ($type === 'other')<x-select name="bank_id" label="Bank" required><option value="">{{ __('Choose…') }}</option>@foreach ($banks as $b)<option value="{{ $b->id }}" @selected(old('bank_id') == $b->id)>{{ $b->name }}</option>@endforeach</x-select>@endif
            <x-field name="short_name" label="Short name" help="A label only you see, e.g. “Landlord”." required />
            @if ($type === 'own')
                <x-field name="account_number" label="Account number" x-model="acc" @input.debounce.400ms="look()" required />
                <p class="small mt-0" x-show="name" x-cloak><i class="bi bi-check-circle credit"></i> <b x-text="name"></b></p>
            @else
                <x-field name="account_number" label="Account number" required />
                <x-field name="account_name" label="Account holder name" required />
            @endif
            <button class="btn" type="submit">{{ __('Save beneficiary') }}</button>
        </div>
    </form>
</div>
@endsection
