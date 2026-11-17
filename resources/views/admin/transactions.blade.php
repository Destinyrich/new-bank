@extends('layouts.admin', ['title' => 'Transactions'])
@section('content')
<div class="page-h"><h1>Transactions</h1></div>
<div class="card">
    <form class="filters" method="GET">
        <x-field name="search" label="Search" :value="request('search')" placeholder="TRX, details, customer…" />
        <x-select name="trx_type" label="Type"><option value="">All</option><option value="+" @selected(request('trx_type') === '+')>Money in</option><option value="-" @selected(request('trx_type') === '-')>Money out</option></x-select>
        <x-select name="remark" label="Category"><option value="">All</option>@foreach (remarks() as $k => $v)<option value="{{ $k }}" @selected(request('remark') === $k)>{{ $v }}</option>@endforeach</x-select>
        <x-field name="date_from" type="date" label="From" :value="request('date_from')" /><x-field name="date_to" type="date" label="To" :value="request('date_to')" />
        <button class="btn" type="submit"><i class="bi bi-search"></i>Filter</button>@if (request()->query())<a class="btn btn-ghost" href="{{ route('admin.transactions') }}">Clear</a>@endif
    </form>
    <div class="table-wrap"><table class="table"><thead><tr><th>Transaction</th><th>Customer</th><th>Date</th><th class="num">Amount</th><th class="num">Balance after</th><th>Details</th></tr></thead><tbody>
    @forelse ($rows as $t)<tr><td><b>{{ $t->trx }}</b></td><td><a href="{{ route('admin.users.show', $t->user_id) }}">{{ $t->user->username }}</a></td><td class="nowrap">{{ fmt_dt($t->created_at) }}</td>
        <td class="num amount {{ $t->trx_type === '+' ? 'ledger-in' : 'ledger-out' }}">{{ $t->trx_type }}{{ money($t->amount) }}</td><td class="num amount">{{ money($t->post_balance) }}</td><td>{{ $t->details }}</td></tr>
    @empty<tr><td colspan="6"><x-empty icon="bi-receipt" text="No transactions found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
</div>
@endsection
