@extends('layouts.user', ['title' => __('Statement')])
@section('content')
@php $u = auth()->user(); @endphp
<div class="page-h no-print"><div><h1>{{ __('Account statement') }}</h1><p>{{ __('Filter the ledger, then print it or download it.') }}</p></div>
    <div class="flex gap-1">
        <button class="btn btn-ghost" type="button" onclick="window.print()"><i class="bi bi-printer"></i>{{ __('Print') }}</button>
        <form method="POST" action="{{ route('user.statement.download') }}">@csrf
            @foreach (request()->query() as $k => $v)@if (is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
            <button class="btn" type="submit"><i class="bi bi-download"></i>{{ __('Download CSV') }}@if ($fee > 0) <span class="small">({{ __('fee') }} {{ money($fee) }})</span>@endif</button></form>
    </div>
</div>
<div class="card">
    <form class="filters no-print" method="GET">@include('user._trx_filters')
        <x-field name="min" type="number" step="0.01" label="Min amount" :value="request('min')" /><x-field name="max" type="number" step="0.01" label="Max amount" :value="request('max')" />
        <button class="btn" type="submit"><i class="bi bi-search"></i>{{ __('Filter') }}</button></form>
    <div class="card-b flex between wrap gap-2">
        <div><b>{{ $u->name }}</b><div class="small muted">{{ $u->account_number }}</div></div>
        <div class="flex gap-2"><div>{{ __('Money in') }}<div class="amount credit" style="font-size:1.25rem">{{ money($totalIn) }}</div></div><div>{{ __('Money out') }}<div class="amount debit" style="font-size:1.25rem">{{ money($totalOut) }}</div></div></div>
    </div>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Details') }}</th><th>{{ __('Transaction') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Balance') }}</th></tr></thead>
        <tbody>
        @forelse ($transactions as $t)
            <tr><td class="nowrap">{{ fmt_dt($t->created_at) }}</td><td>{{ $t->details }}</td><td class="small">{{ $t->trx }}</td>
                <td class="num amount {{ $t->trx_type === '+' ? 'ledger-in' : 'ledger-out' }}">{{ $t->trx_type }}{{ money($t->amount) }}</td><td class="num amount">{{ money($t->post_balance) }}</td></tr>
        @empty<tr><td colspan="5"><x-empty icon="bi-receipt" text="No transactions found" /></td></tr>@endforelse
        </tbody></table></div>
    <div class="no-print">{{ $transactions->links() }}</div>
</div>
@endsection
