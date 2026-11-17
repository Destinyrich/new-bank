@extends('layouts.admin', ['title' => 'Transfers'])
@section('content')
<div class="page-h"><h1>Transfers</h1></div>
<div class="pills">@foreach ([null => 'All', 'pending' => 'Pending', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $k => $v)<a href="{{ route('admin.transfers', array_filter(['status' => $k, 'type' => request('type')])) }}" @class(['on' => request('status') == $k])>{{ $v }}</a>@endforeach</div>
<div class="card" x-data="{ rej: '' }">
    @include('admin._filters')
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Transaction</th><th>Customer</th><th>Type</th><th>Recipient</th><th class="num">Amount</th><th class="num">Charge</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($rows as $t)
        <tr><td><b>{{ $t->trx }}</b><div class="small muted">{{ fmt_dt($t->created_at) }}</div></td><td><a href="{{ route('admin.users.show', $t->user_id) }}">{{ $t->user->username }}</a></td>
            <td><span class="badge badge-muted">{{ ['own' => 'Within bank', 'other' => 'Other bank', 'wire' => 'Wire'][$t->type] }}</span></td>
            <td>{{ $t->recipient_name }}<div class="small muted">{{ $t->account_number }} · {{ $t->bank_name }}</div>
                @if ($t->type === 'wire' && $t->details)<div class="small muted">{{ $t->details['account_name'] ?? '' }} · {{ $t->details['phone_number'] ?? '' }}</div>@endif</td>
            <td class="num amount">{{ money($t->amount) }}</td><td class="num amount">{{ money($t->charge) }}</td>
            <td>{{ badge('transfer', $t->status) }}@if ($t->admin_feedback)<div class="small muted">{{ $t->admin_feedback }}</div>@endif</td>
            <td class="right nowrap">@if ($t->status == 0)
                <form method="POST" action="{{ route('admin.transfer.approve', $t) }}" style="display:inline" onsubmit="return confirm('Mark as completed?')">@csrf<button class="btn btn-ok btn-sm" type="submit">Complete</button></form>
                <button class="btn btn-danger btn-sm" type="button" @click="rej = '{{ route('admin.transfer.reject', $t) }}'; $refs.dlg.showModal()">Reject</button>@endif</td></tr>
        @empty<tr><td colspan="8"><x-empty icon="bi-arrow-left-right" text="No transfers found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
    @include('admin._reject', ['title' => 'Reject transfer', 'hint' => 'Amount and charge are refunded to the customer.'])
</div>
@endsection
