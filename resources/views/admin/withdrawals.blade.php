@extends('layouts.admin', ['title' => 'Withdrawals'])
@section('content')
<div class="page-h"><h1>Withdrawals</h1></div>
<div class="pills">@foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $k => $v)<a href="{{ route('admin.withdrawals', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card" x-data="{ rej: '' }">
    @include('admin._filters')
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Transaction</th><th>Customer</th><th>Method</th><th class="num">Amount</th><th class="num">Charge</th><th class="num">Pay out</th><th>Account details</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($rows as $w)
        <tr><td><b>{{ $w->trx }}</b><div class="small muted">{{ fmt_dt($w->created_at) }}</div></td><td><a href="{{ route('admin.users.show', $w->user_id) }}">{{ $w->user->username }}</a></td><td>{{ $w->method->name }}</td>
            <td class="num amount">{{ money($w->amount) }}</td><td class="num amount">{{ money($w->charge) }}</td><td class="num amount" style="color:var(--brass)">{{ money($w->amount - $w->charge) }}</td>
            <td class="small" style="max-width:260px;white-space:pre-line">{{ $w->account_details }}</td>
            <td>{{ badge('withdraw', $w->status) }}@if ($w->admin_feedback)<div class="small muted">{{ $w->admin_feedback }}</div>@endif</td>
            <td class="right nowrap">@if ($w->status == 2)
                <form method="POST" action="{{ route('admin.withdrawal.approve', $w) }}" style="display:inline" onsubmit="return confirm('Mark as paid out?')">@csrf<button class="btn btn-ok btn-sm" type="submit">Approve</button></form>
                <button class="btn btn-danger btn-sm" type="button" @click="rej = '{{ route('admin.withdrawal.reject', $w) }}'; $refs.dlg.showModal()">Reject</button>@endif</td></tr>
        @empty<tr><td colspan="9"><x-empty icon="bi-box-arrow-up" text="No withdrawals found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
    @include('admin._reject', ['title' => 'Reject withdrawal', 'hint' => 'The amount is refunded to the customer. They will see this reason.'])
</div>
@endsection
