@extends('layouts.user', ['title' => __('Deposit history')])
@section('content')
<div class="page-h"><h1>{{ __('Deposit history') }}</h1><a class="btn" href="{{ route('user.deposit') }}"><i class="bi bi-plus-lg"></i>{{ __('New deposit') }}</a></div>
<div class="card">
    <form class="filters" method="GET">
        <x-field name="search" label="Transaction ID" :value="request('search')" />
        <x-select name="status" label="Status"><option value="">{{ __('All') }}</option>@foreach ([2 => 'Pending', 1 => 'Approved', 3 => 'Rejected'] as $k => $v)<option value="{{ $k }}" @selected(request('status') == $k)>{{ __($v) }}</option>@endforeach</x-select>
        <button class="btn" type="submit"><i class="bi bi-search"></i>{{ __('Filter') }}</button>
    </form>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('Transaction') }}</th><th>{{ __('Method') }}</th><th>{{ __('Date') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Charge') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($deposits as $d)
            <tr><td><b>{{ $d->trx }}</b></td><td>{{ $d->method->name }}</td><td>{{ fmt_dt($d->created_at) }}</td>
                <td class="num amount">{{ money($d->amount) }}</td><td class="num amount">{{ money($d->charge) }}</td>
                <td>{{ badge('deposit', $d->status) }}@if ($d->status == 3 && $d->admin_feedback)<div class="small muted" style="max-width:260px">{{ $d->admin_feedback }}</div>@endif</td>
                <td class="right">@if ($d->status == 3)<a class="btn btn-ghost btn-sm" href="{{ route('user.deposit.manual', $d->trx) }}">{{ __('Resubmit') }}</a>@endif</td></tr>
        @empty<tr><td colspan="7"><x-empty icon="bi-box-arrow-in-down" text="No deposits yet" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $deposits->links() }}
</div>
@endsection
