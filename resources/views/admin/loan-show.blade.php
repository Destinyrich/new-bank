@extends('layouts.admin', ['title' => $loan->loan_number])
@section('content')
<div class="page-h"><div><h1>{{ $loan->loan_number }}</h1><p>{{ $loan->plan->name }} {!! badge('loan', $loan->status) !!}</p></div><a class="btn btn-ghost" href="{{ route('admin.loans') }}"><i class="bi bi-arrow-left"></i>All loans</a></div>
<div class="split" x-data="{ rej: '' }">
    <div class="card"><div class="card-h"><h3>Repayments</h3></div>
        <div class="table-wrap"><table class="table"><thead><tr><th>#</th><th>Due</th><th>Paid on</th><th class="num">Amount</th><th class="num">Late fee</th></tr></thead><tbody>
        @forelse ($installments as $i)<tr><td>{{ $i->number }}</td><td>{{ fmt_date($i->due_date) }}</td><td>{{ fmt_dt($i->given_at) }}</td><td class="num amount">{{ money($i->amount) }}</td><td class="num amount">{{ $i->delay_charge > 0 ? money($i->delay_charge) : '—' }}</td></tr>
        @empty<tr><td colspan="5"><x-empty icon="bi-hourglass-split" text="No repayments yet" /></td></tr>@endforelse</tbody></table></div></div>
    <div class="grid">
        <div class="card"><div class="card-h"><h3>Application</h3></div><dl class="kv card-b">
            <dt>Customer</dt><dd><a href="{{ route('admin.users.show', $loan->user_id) }}">{{ $loan->user->name }}</a> <span class="muted">({{ $loan->user->username }})</span></dd>
            <dt>Balance</dt><dd class="amount">{{ money($loan->user->balance) }}</dd><dt>Amount</dt><dd class="amount">{{ money($loan->amount) }}</dd>
            <dt>Installment</dt><dd class="amount">{{ money($loan->per_installment) }} × {{ $loan->total_installment }}</dd><dt>Total repayable</dt><dd class="amount">{{ money($loan->total_payable) }}</dd>
            <dt>Every</dt><dd>{{ $loan->interval_days }} days</dd><dt>Applied</dt><dd>{{ fmt_dt($loan->created_at) }}</dd>
            <dt>Profile</dt><dd>{{ $loan->user->profile_complete ? 'Complete' : 'Incomplete' }} · ID check: {{ $loan->user->kyc_verified ? 'verified' : 'not verified' }}</dd>
            @if ($loan->admin_feedback)<dt>Feedback</dt><dd>{{ $loan->admin_feedback }}</dd>@endif
            @if ($loan->plan->instruction)<dt>Plan notes</dt><dd>{{ $loan->plan->instruction }}</dd>@endif</dl>
            @if ($loan->status == 0)<div class="card-f flex gap-1"><form method="POST" action="{{ route('admin.loan.approve', $loan) }}">@csrf<button class="btn btn-ok" type="submit">Approve & disburse</button></form><button class="btn btn-danger" type="button" @click="rej = '{{ route('admin.loan.reject', $loan) }}'; $refs.dlg.showModal()">Reject</button></div>@endif</div>
    </div>
    @include('admin._reject', ['title' => 'Reject loan application'])
</div>
@endsection
