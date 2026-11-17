@extends('layouts.admin', ['title' => 'Loans'])
@section('content')
<div class="page-h"><h1>Loans</h1></div>
<div class="pills">@foreach (['all' => 'All', 'pending' => 'Pending', 'running' => 'Running', 'paid' => 'Paid', 'rejected' => 'Rejected'] as $k => $v)<a href="{{ route('admin.loans', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card" x-data="{ rej: '' }">
    @include('admin._filters')
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Loan</th><th>Customer</th><th>Plan</th><th class="num">Amount</th><th class="num">Installment</th><th>Progress</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($rows as $l)
        <tr><td><a href="{{ route('admin.loan.show', $l) }}"><b>{{ $l->loan_number }}</b></a><div class="small muted">{{ fmt_dt($l->created_at) }}</div></td><td><a href="{{ route('admin.users.show', $l->user_id) }}">{{ $l->user->username }}</a></td><td>{{ $l->plan->name }}</td>
            <td class="num amount">{{ money($l->amount) }}</td><td class="num amount">{{ money($l->per_installment) }}</td><td>{{ $l->given_installment }} / {{ $l->total_installment }}</td>
            <td>{{ badge('loan', $l->status) }}</td>
            <td class="right nowrap"><a class="btn btn-ghost btn-sm" href="{{ route('admin.loan.show', $l) }}">View</a>
                @if ($l->status == 0)<form method="POST" action="{{ route('admin.loan.approve', $l) }}" style="display:inline" onsubmit="return confirm('Approve and credit {{ money($l->amount) }}?')">@csrf<button class="btn btn-ok btn-sm" type="submit">Approve</button></form>
                <button class="btn btn-danger btn-sm" type="button" @click="rej = '{{ route('admin.loan.reject', $l) }}'; $refs.dlg.showModal()">Reject</button>@endif</td></tr>
        @empty<tr><td colspan="8"><x-empty icon="bi-cash-coin" text="No loans found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
    @include('admin._reject', ['title' => 'Reject loan application'])
</div>
@endsection
