@extends('layouts.user', ['title' => $fdr->fdr_number])
@section('content')
<div class="page-h"><div><h1>{{ $fdr->fdr_number }}</h1><p>{{ $fdr->plan->name }} {!! badge('fdr', $fdr->status) !!}</p></div><a class="btn btn-ghost" href="{{ route('user.fdr.index') }}"><i class="bi bi-arrow-left"></i>{{ __('Back') }}</a></div>
<div class="split">
    <div class="card"><div class="card-h"><h3>{{ __('Profit payments') }}</h3></div>
        <div class="table-wrap"><table class="table"><thead><tr><th>#</th><th>{{ __('Due') }}</th><th>{{ __('Paid on') }}</th><th class="num">{{ __('Profit') }}</th></tr></thead><tbody>
        @forelse ($installments as $i)<tr><td>{{ $i->number }}</td><td>{{ fmt_date($i->due_date) }}</td><td>{{ fmt_dt($i->given_at) }}</td><td class="num amount credit">+{{ money($i->amount) }}</td></tr>
        @empty<tr><td colspan="4"><x-empty icon="bi-hourglass-split" text="No profit has been paid yet" /></td></tr>@endforelse</tbody></table></div>{{ $installments->links() }}</div>
    <div class="card"><div class="card-h"><h3>{{ __('Summary') }}</h3></div><dl class="kv card-b">
        <dt>{{ __('Principal') }}</dt><dd class="amount">{{ money($fdr->amount) }}</dd>
        <dt>{{ __('Profit rate') }}</dt><dd>{{ $fdr->interest_rate + 0 }}% {{ __('every') }} {{ $fdr->interval_days }} {{ __('days') }}</dd>
        <dt>{{ __('Profit per payment') }}</dt><dd class="amount">{{ money($fdr->profit_per_interval) }}</dd>
        <dt>{{ __('Profit received') }}</dt><dd class="amount credit">{{ money($fdr->profit_paid) }}</dd>
        <dt>{{ __('Opened') }}</dt><dd>{{ fmt_dt($fdr->created_at) }}</dd><dt>{{ __('Locked until') }}</dt><dd>{{ fmt_date($fdr->locked_until) }}</dd>
        <dt>{{ __('Next profit') }}</dt><dd>{{ $fdr->next_installment_date ? fmt_date($fdr->next_installment_date) : '—' }}</dd>
        @if ($fdr->closed_at)<dt>{{ __('Closed') }}</dt><dd>{{ fmt_dt($fdr->closed_at) }}</dd>@endif</dl>
        @if ($fdr->status == 1)<div class="card-f"><form method="POST" action="{{ route('user.fdr.close', $fdr) }}" onsubmit="return confirm(@js(__('Close this FDR and return the principal to your balance?')))">@csrf<button class="btn" type="submit" @disabled($fdr->is_locked)>{{ $fdr->is_locked ? __('Locked until :d', ['d' => fmt_date($fdr->locked_until)]) : __('Close and return principal') }}</button></form></div>@endif</div>
</div>
@endsection
