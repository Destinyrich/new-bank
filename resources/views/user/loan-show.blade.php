@extends('layouts.user', ['title' => $loan->loan_number])
@section('content')
<div class="page-h"><div><h1>{{ $loan->loan_number }}</h1><p>{{ $loan->plan->name }} {!! badge('loan', $loan->status) !!}</p></div><a class="btn btn-ghost" href="{{ route('user.loans.index') }}"><i class="bi bi-arrow-left"></i>{{ __('Back') }}</a></div>
@if ($loan->status == 3)<div class="alert alert-error"><i class="bi bi-x-octagon"></i><div><b>{{ __('Application rejected.') }}</b> {{ $loan->admin_feedback }}</div></div>@endif
<div class="split">
    <div class="card"><div class="card-h"><h3>{{ __('Repayments') }}</h3></div>
        <div class="table-wrap"><table class="table"><thead><tr><th>#</th><th>{{ __('Due') }}</th><th>{{ __('Paid on') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Late fee') }}</th></tr></thead><tbody>
        @forelse ($installments as $i)<tr><td>{{ $i->number }}</td><td>{{ fmt_date($i->due_date) }}</td><td>{{ fmt_dt($i->given_at) }}</td><td class="num amount">{{ money($i->amount) }}</td><td class="num amount">{{ $i->delay_charge > 0 ? money($i->delay_charge) : '—' }}</td></tr>
        @empty<tr><td colspan="5"><x-empty icon="bi-hourglass-split" text="No repayments yet" /></td></tr>@endforelse</tbody></table></div>{{ $installments->links() }}</div>
    <div class="card"><div class="card-h"><h3>{{ __('Summary') }}</h3></div><dl class="kv card-b">
        <dt>{{ __('Loan amount') }}</dt><dd class="amount">{{ money($loan->amount) }}</dd>
        <dt>{{ __('Each installment') }}</dt><dd class="amount">{{ money($loan->per_installment) }}</dd>
        <dt>{{ __('Every') }}</dt><dd>{{ $loan->interval_days }} {{ __('days') }}</dd>
        <dt>{{ __('Progress') }}</dt><dd>{{ $loan->given_installment }} / {{ $loan->total_installment }}</dd>
        <dt>{{ __('Total repayable') }}</dt><dd class="amount">{{ money($loan->total_payable) }}</dd>
        <dt>{{ __('Repaid so far') }}</dt><dd class="amount">{{ money($loan->given_amount) }}</dd>
        <dt>{{ __('Next due') }}</dt><dd>{{ $loan->next_installment_date ? fmt_date($loan->next_installment_date) : '—' }}</dd></dl>
        @if ($loan->status == 1)<div class="card-f"><form method="POST" action="{{ route('user.loans.pay', $loan) }}">@csrf<button class="btn btn-block" type="submit">{{ __('Pay next installment now') }}</button></form></div>@endif</div>
</div>
@endsection
