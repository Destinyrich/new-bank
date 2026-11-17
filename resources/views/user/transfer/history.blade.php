@extends('layouts.user', ['title' => __('Transfers')])
@section('content')
<div class="page-h"><h1>{{ __('Transfers') }}</h1></div>
@include('user.transfer._tabs')
<div class="card">
    <form class="filters" method="GET">
        <x-field name="search" label="Transaction ID" :value="request('search')" />
        <x-select name="type" label="Type"><option value="">{{ __('All') }}</option>@foreach (['own' => 'Within bank', 'other' => 'Other bank', 'wire' => 'Wire'] as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ __($v) }}</option>@endforeach</x-select>
        <x-field name="date_from" type="date" label="From" :value="request('date_from')" /><x-field name="date_to" type="date" label="To" :value="request('date_to')" />
        <button class="btn" type="submit"><i class="bi bi-search"></i>{{ __('Filter') }}</button>
    </form>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('Transaction') }}</th><th>{{ __('Recipient') }}</th><th>{{ __('Type') }}</th><th>{{ __('Date') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Charge') }}</th><th>{{ __('Status') }}</th></tr></thead>
        <tbody>
        @forelse ($transfers as $t)
            <tr><td><b>{{ $t->trx }}</b></td><td>{{ $t->recipient_name }}<div class="small muted">{{ $t->account_number }} · {{ $t->bank_name }}</div></td>
                <td>{{ ['own' => __('Within bank'), 'other' => __('Other bank'), 'wire' => __('Wire')][$t->type] }}</td><td class="nowrap">{{ fmt_dt($t->created_at) }}</td>
                <td class="num amount">{{ money($t->amount) }}</td><td class="num amount">{{ money($t->charge) }}</td>
                <td>{{ badge('transfer', $t->status) }}@if ($t->status == 2 && $t->admin_feedback)<div class="small muted" style="max-width:240px">{{ $t->admin_feedback }}</div>@endif</td></tr>
        @empty<tr><td colspan="7"><x-empty icon="bi-arrow-left-right" text="No transfers yet" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $transfers->links() }}
</div>
@endsection
