@extends('layouts.admin', ['title' => 'Top ups'])
@section('content')
<div class="page-h"><h1>Mobile top ups</h1></div>
<div class="pills">@foreach (['all' => 'All', 'pending' => 'Pending', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $k => $v)<a href="{{ route('admin.topups', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card" x-data="{ rej: '' }">
    @include('admin._filters')
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Transaction</th><th>Customer</th><th>Mobile</th><th>Operator</th><th class="num">Amount</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($rows as $t)
        <tr><td><b>{{ $t->trx }}</b><div class="small muted">{{ fmt_dt($t->created_at) }}</div></td><td><a href="{{ route('admin.users.show', $t->user_id) }}">{{ $t->user->username }}</a></td><td><b>{{ $t->mobile }}</b></td>
            <td>{{ $t->operator->name }}<div class="small muted">{{ $t->operator->country->name }} · {{ $t->operator->type }}</div></td><td class="num amount">{{ money($t->amount) }}</td>
            <td>{{ badge('topup', $t->status) }}@if ($t->admin_feedback)<div class="small muted">{{ $t->admin_feedback }}</div>@endif</td>
            <td class="right nowrap">@if ($t->status == 2)
                <form method="POST" action="{{ route('admin.topup.approve', $t) }}" style="display:inline" onsubmit="return confirm('Mark this top up as delivered?')">@csrf<button class="btn btn-ok btn-sm" type="submit">Complete</button></form>
                <button class="btn btn-danger btn-sm" type="button" @click="rej = '{{ route('admin.topup.reject', $t) }}'; $refs.dlg.showModal()">Reject</button>@endif</td></tr>
        @empty<tr><td colspan="7"><x-empty icon="bi-phone" text="No top ups found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
    @include('admin._reject', ['title' => 'Reject top up', 'hint' => 'The amount is refunded to the customer.'])
</div>
@endsection
