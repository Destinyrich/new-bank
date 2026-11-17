@extends('layouts.user', ['title' => __('My DPS')])
@section('content')
<div class="page-h"><h1>{{ __('My pension savings') }}</h1><a class="btn" href="{{ route('user.dps.plans') }}"><i class="bi bi-plus-lg"></i>{{ __('Start a plan') }}</a></div>
<div class="card">
    @include('user._list_filters', ['label' => 'DPS number', 'statuses' => [1 => 'Running', 2 => 'Matured', 3 => 'Closed']])
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('DPS') }}</th><th>{{ __('Plan') }}</th><th class="num">{{ __('Per installment') }}</th><th>{{ __('Paid') }}</th><th>{{ __('Next due') }}</th><th class="num">{{ __('At maturity') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($list as $d)
            <tr><td><b>{{ $d->dps_number }}</b><div class="small muted">{{ fmt_date($d->created_at) }}</div></td><td>{{ $d->plan->name }}</td><td class="num amount">{{ money($d->per_installment) }}</td>
                <td>{{ $d->given_installment }} / {{ $d->total_installment }}</td><td>{{ $d->next_installment_date ? fmt_date($d->next_installment_date) : '—' }}</td>
                <td class="num amount">{{ money($d->maturity_amount) }}</td><td>{{ badge('dps', $d->status) }}</td>
                <td class="right nowrap"><a class="btn btn-ghost btn-sm" href="{{ route('user.dps.show', $d) }}">{{ __('Details') }}</a></td></tr>
        @empty<tr><td colspan="8"><x-empty icon="bi-piggy-bank" text="No pension savings yet" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $list->links() }}
</div>
@endsection
