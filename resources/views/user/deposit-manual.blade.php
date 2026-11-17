@extends('layouts.user', ['title' => __('Complete deposit')])
@section('content')
<div class="page-h"><div><h1>{{ __('Complete your deposit') }}</h1><p>{{ __('Reference') }} {{ $deposit->trx }}</p></div></div>
@if ($deposit->status == 3)<div class="alert alert-error"><i class="bi bi-x-octagon"></i><div><b>{{ __('This deposit was rejected.') }}</b> {{ $deposit->admin_feedback }}<br>{{ __('You can correct the details and submit it again.') }}</div></div>@endif
<div class="split">
    <form class="card" method="POST" action="{{ route('user.deposit.manual.submit', $deposit->trx) }}" enctype="multipart/form-data">@csrf
        <div class="card-h"><h3>{{ __('1. Pay using :m', ['m' => $deposit->method->name]) }}</h3></div>
        <div class="card-b">
            <div class="callout mb-2" style="white-space:pre-line">{{ $deposit->method->instruction ?: __('Follow the payment instructions from our support team.') }}</div>
            <h3 style="margin-top:1.4rem">{{ __('2. Tell us what you paid') }}</h3>
            <x-field name="reference" label="Payment reference or transaction ID" :value="$deposit->reference" required />
            <x-field name="proof" type="file" label="Receipt (JPG, PNG or PDF, up to 4 MB)" accept=".jpg,.jpeg,.png,.pdf" />
            <x-textarea name="note" label="Note (optional)" :value="$deposit->note" />
            <button class="btn" type="submit">{{ __('Submit deposit') }}</button>
        </div>
    </form>
    <div class="card"><div class="card-h"><h3>{{ __('Summary') }}</h3></div>
        <dl class="kv card-b">
            <dt>{{ __('Amount credited') }}</dt><dd class="amount">{{ money($deposit->amount) }}</dd>
            <dt>{{ __('Charge') }}</dt><dd class="amount">{{ money($deposit->charge) }}</dd>
            <dt>{{ __('You pay') }}</dt><dd class="amount" style="color:var(--brass)">{{ money($deposit->amount + $deposit->charge) }}</dd>
        </dl></div>
</div>
@endsection
