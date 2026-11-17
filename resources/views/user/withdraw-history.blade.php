@extends('layouts.user', ['title' => __('Withdraw history')])
@section('content')
<div class="page-h"><h1>{{ __('Withdraw history') }}</h1><a class="btn" href="{{ route('user.withdraw') }}"><i class="bi bi-plus-lg"></i>{{ __('New withdrawal') }}</a></div>
<div class="card">
    <form class="filters" method="GET">
        <x-field name="search" label="Transaction ID" :value="request('search')" />
        <x-select name="status" label="Status"><option value="">{{ __('All') }}</option>@foreach ([2 => 'Pending', 1 => 'Approved', 3 => 'Rejected'] as $k => $v)<option value="{{ $k }}" @selected(request('status') == $k)>{{ __($v) }}</option>@endforeach</x-select>
        <button class="btn" type="submit"><i class="bi bi-search"></i>{{ __('Filter') }}</button>
    </form>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('Transaction') }}</th><th>{{ __('Method') }}</th><th>{{ __('Date') }}</th><th class="num">{{ __('Amount') }}</th><th class="num">{{ __('Charge') }}</th><th class="num">{{ __('You receive') }}</th><th>{{ __('Status') }}</th></tr></thead>
        <tbody>
        @forelse ($withdrawals as $w)
            <tr><td><b>{{ $w->trx }}</b></td><td>{{ $w->method->name }}</td><td>{{ fmt_dt($w->created_at) }}</td>
                <td class="num amount">{{ money($w->amount) }}</td><td class="num amount">{{ money($w->charge) }}</td><td class="num amount">{{ money($w->amount - $w->charge) }}</td>
                <td>{{ badge('withdraw', $w->status) }}@if ($w->status == 3 && $w->admin_feedback)<div class="small muted" style="max-width:260px">{{ $w->admin_feedback }}</div>@endif</td></tr>
        @empty<tr><td colspan="7"><x-empty icon="bi-box-arrow-up" text="No withdrawals yet" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $withdrawals->links() }}
</div>
@endsection
