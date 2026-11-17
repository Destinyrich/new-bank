@extends('layouts.user', ['title' => __('My loans')])
@section('content')
<div class="page-h"><h1>{{ __('My loans') }}</h1><a class="btn" href="{{ route('user.loan.plans') }}"><i class="bi bi-plus-lg"></i>{{ __('Apply for a loan') }}</a></div>
<div class="card">
    @include('user._list_filters', ['label' => 'Loan number', 'statuses' => [0 => 'Pending', 1 => 'Running', 2 => 'Paid', 3 => 'Rejected']])
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('Loan') }}</th><th>{{ __('Plan') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Installment') }}</th><th>{{ __('Paid') }}</th><th>{{ __('Next due') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($loans as $l)
            <tr><td><b>{{ $l->loan_number }}</b><div class="small muted">{{ fmt_date($l->created_at) }}</div></td><td>{{ $l->plan->name }}</td><td class="num amount">{{ money($l->amount) }}</td><td class="num amount">{{ money($l->per_installment) }}</td>
                <td>{{ $l->given_installment }} / {{ $l->total_installment }}</td><td>{{ $l->next_installment_date ? fmt_date($l->next_installment_date) : '—' }}</td>
                <td>{{ badge('loan', $l->status) }}@if ($l->status == 3 && $l->admin_feedback)<div class="small muted" style="max-width:240px">{{ $l->admin_feedback }}</div>@endif</td>
                <td class="right"><a class="btn btn-ghost btn-sm" href="{{ route('user.loans.show', $l) }}">{{ __('Details') }}</a></td></tr>
        @empty<tr><td colspan="8"><x-empty icon="bi-cash-coin" text="No loans yet" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $loans->links() }}
</div>
@endsection
