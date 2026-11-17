@extends('layouts.user', ['title' => $dps->dps_number])
@section('content')
<div class="page-h"><div><h1>{{ $dps->dps_number }}</h1><p>{{ $dps->plan->name }} {!! badge('dps', $dps->status) !!}</p></div><a class="btn btn-ghost" href="{{ route('user.dps.index') }}"><i class="bi bi-arrow-left"></i>{{ __('Back') }}</a></div>
<div class="split">
    <div class="card"><div class="card-h"><h3>{{ __('Installments') }}</h3></div>
        <div class="table-wrap"><table class="table"><thead><tr><th>#</th><th>{{ __('Due') }}</th><th>{{ __('Paid on') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Late fee') }}</th></tr></thead><tbody>
        @forelse ($installments as $i)<tr><td>{{ $i->number }}</td><td>{{ fmt_date($i->due_date) }}</td><td>{{ fmt_dt($i->given_at) }}</td><td class="num amount">{{ money($i->amount) }}</td><td class="num amount">{{ $i->delay_charge > 0 ? money($i->delay_charge) : '—' }}</td></tr>
        @empty<tr><td colspan="5"><x-empty icon="bi-hourglass-split" text="No installments paid yet" /></td></tr>@endforelse</tbody></table></div>{{ $installments->links() }}</div>
    <div class="grid">
    <div class="card"><div class="card-h"><h3>{{ __('Summary') }}</h3></div><dl class="kv card-b">
        <dt>{{ __('Per installment') }}</dt><dd class="amount">{{ money($dps->per_installment) }}</dd>
        <dt>{{ __('Every') }}</dt><dd>{{ $dps->interval_days }} {{ __('days') }}</dd>
        <dt>{{ __('Progress') }}</dt><dd>{{ $dps->given_installment }} / {{ $dps->total_installment }}</dd>
        <dt>{{ __('Deposited so far') }}</dt><dd class="amount">{{ money($dps->given_amount) }}</dd>
        <dt>{{ __('Interest rate') }}</dt><dd>{{ $dps->interest_rate + 0 }}%</dd>
        <dt>{{ __('Maturity amount') }}</dt><dd class="amount" style="color:var(--brass)">{{ money($dps->maturity_amount) }}</dd>
        <dt>{{ __('Next due') }}</dt><dd>{{ $dps->next_installment_date ? fmt_date($dps->next_installment_date) : '—' }}</dd></dl>
        <div class="card-f" style="display:grid;gap:.5rem">
            @if ($dps->status == 1)<form method="POST" action="{{ route('user.dps.pay', $dps) }}">@csrf<button class="btn btn-ghost btn-block" type="submit">{{ __('Pay next installment now') }}</button></form>@endif
            @if ($dps->status != 3)<button class="btn btn-block" type="button" onclick="document.getElementById('dps-w').showModal()">{{ __('Withdraw') }}</button>@endif
        </div></div>
    </div>
</div>
@if ($dps->status != 3)
<dialog class="modal" id="dps-w"><form method="POST" action="{{ route('user.dps.withdraw', $dps) }}">@csrf
    <div class="m-h"><h3>{{ __('Withdrawal preview') }}</h3><button class="x" type="button" onclick="this.closest('dialog').close()" aria-label="Close">×</button></div>
    <div class="m-b"><dl class="kv"><dt>{{ __('Deposited so far') }}</dt><dd class="amount">{{ money($dps->given_amount) }}</dd>
        <dt>{{ __('Interest') }}</dt><dd class="amount">{{ money($dps->is_matured ? $dps->maturity_amount - $dps->given_amount : 0) }}</dd>
        <dt>{{ __('You will receive') }}</dt><dd class="amount" style="font-size:1.3rem;color:var(--brass)">{{ money(\App\Services\SchemeService::dpsWithdrawAmount($dps)) }}</dd></dl>
        @unless ($dps->is_matured)<div class="callout mt-2">{{ __('This DPS has not matured. Withdrawing now returns what you have deposited, without interest, and closes the plan.') }}</div>@endunless</div>
    <div class="m-f"><button class="btn btn-ghost" type="button" onclick="this.closest('dialog').close()">{{ __('Cancel') }}</button><button class="btn btn-danger" type="submit">{{ __('Withdraw and close') }}</button></div></form></dialog>
@endif
@endsection
