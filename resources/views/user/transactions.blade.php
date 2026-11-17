@extends('layouts.user', ['title' => __('Transactions')])
@section('content')
<div class="page-h"><div><h1>{{ __('Transactions') }}</h1><p>{{ __('Every movement on your account.') }}</p></div><a class="btn btn-ghost" href="{{ route('user.statement') }}"><i class="bi bi-file-earmark-text"></i>{{ __('Statement') }}</a></div>
<div class="card">
    <form class="filters" method="GET">@include('user._trx_filters')<button class="btn" type="submit"><i class="bi bi-search"></i>{{ __('Filter') }}</button></form>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('Transaction') }}</th><th>{{ __('Date') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Balance after') }}</th><th>{{ __('Details') }}</th></tr></thead>
        <tbody>
        @forelse ($transactions as $t)
            <tr><td><b>{{ $t->trx }}</b></td><td class="nowrap">{{ fmt_dt($t->created_at) }}</td>
                <td class="num amount {{ $t->trx_type === '+' ? 'ledger-in' : 'ledger-out' }}">{{ $t->trx_type }}{{ money($t->amount) }}</td>
                <td class="num amount">{{ money($t->post_balance) }}</td><td>{{ $t->details }}@if ($t->charge > 0)<div class="small muted">{{ __('includes charge') }} {{ money($t->charge) }}</div>@endif</td></tr>
        @empty<tr><td colspan="5"><x-empty icon="bi-receipt" text="No transactions found" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $transactions->links() }}
</div>
@endsection
