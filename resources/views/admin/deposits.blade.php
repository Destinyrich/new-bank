@extends('layouts.admin', ['title' => 'Deposits'])
@section('content')
<div class="page-h"><h1>Deposits</h1></div>
<div class="pills">@foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'initiated' => 'Abandoned'] as $k => $v)<a href="{{ route('admin.deposits', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card" x-data="{ rej: '' }">
    @include('admin._filters')
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Transaction</th><th>Customer</th><th>Method</th><th class="num">Amount</th><th class="num">Charge</th><th>Payment proof</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($rows as $d)
        <tr><td><b>{{ $d->trx }}</b><div class="small muted">{{ fmt_dt($d->created_at) }}</div></td>
            <td><a href="{{ route('admin.users.show', $d->user_id) }}">{{ $d->user->username }}</a></td><td>{{ $d->method->name }}</td>
            <td class="num amount">{{ money($d->amount) }}</td><td class="num amount">{{ money($d->charge) }}</td>
            <td class="small" style="max-width:240px">@if ($d->reference)<div><b>Ref:</b> {{ $d->reference }}</div>@endif @if ($d->note)<div class="muted">{{ $d->note }}</div>@endif @if ($d->proof)<a href="{{ asset_storage($d->proof) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip"></i>Receipt</a>@endif</td>
            <td>{{ badge('deposit', $d->status) }}@if ($d->admin_feedback)<div class="small muted">{{ $d->admin_feedback }}</div>@endif</td>
            <td class="right nowrap">@if ($d->status == 2)
                <form method="POST" action="{{ route('admin.deposit.approve', $d) }}" style="display:inline" onsubmit="return confirm('Credit {{ money($d->amount) }} to {{ $d->user->username }}?')">@csrf<button class="btn btn-ok btn-sm" type="submit">Approve</button></form>
                <button class="btn btn-danger btn-sm" type="button" @click="rej = '{{ route('admin.deposit.reject', $d) }}'; $refs.dlg.showModal()">Reject</button>@endif</td></tr>
        @empty<tr><td colspan="8"><x-empty icon="bi-box-arrow-in-down" text="No deposits found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
    @include('admin._reject', ['title' => 'Reject deposit'])
</div>
@endsection
