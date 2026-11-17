@extends('layouts.user', ['title' => __('My FDRs')])
@section('content')
<div class="page-h"><h1>{{ __('My fixed deposits') }}</h1><a class="btn" href="{{ route('user.fdr.plans') }}"><i class="bi bi-plus-lg"></i>{{ __('Open FDR') }}</a></div>
<div class="card">
    @include('user._list_filters', ['label' => 'FDR number', 'statuses' => [1 => 'Running', 2 => 'Closed']])
    <div class="table-wrap"><table class="table">
        <thead><tr><th>{{ __('FDR') }}</th><th>{{ __('Plan') }}</th><th class="num">{{ __('Amount') }}</th><th>{{ __('Profit') }}</th><th>{{ __('Next profit') }}</th><th>{{ __('Locked until') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($fdrs as $f)
            <tr><td><b>{{ $f->fdr_number }}</b><div class="small muted">{{ fmt_date($f->created_at) }}</div></td><td>{{ $f->plan->name }}</td><td class="num amount">{{ money($f->amount) }}</td>
                <td>{{ money($f->profit_per_interval) }} <span class="small muted">/ {{ $f->interval_days }}d</span></td><td>{{ $f->next_installment_date ? fmt_date($f->next_installment_date) : '—' }}</td>
                <td>{{ fmt_date($f->locked_until) }}</td><td>{{ badge('fdr', $f->status) }}</td>
                <td class="right nowrap"><a class="btn btn-ghost btn-sm" href="{{ route('user.fdr.show', $f) }}">{{ __('Details') }}</a>
                    @if ($f->status == 1)<form method="POST" action="{{ route('user.fdr.close', $f) }}" style="display:inline" onsubmit="return confirm(@js(__('Close this FDR and return the principal to your balance?')))">@csrf<button class="btn btn-sm" type="submit" @disabled($f->is_locked) title="{{ $f->is_locked ? __('Locked until :d', ['d' => fmt_date($f->locked_until)]) : '' }}">{{ __('Close') }}</button></form>@endif</td></tr>
        @empty<tr><td colspan="8"><x-empty icon="bi-safe" text="No fixed deposits yet" /></td></tr>@endforelse
        </tbody></table></div>
    {{ $fdrs->links() }}
</div>
@endsection
