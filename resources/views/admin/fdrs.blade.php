@extends('layouts.admin', ['title' => 'FDR accounts'])
@section('content')
<div class="page-h"><h1>FDR accounts</h1></div>
<div class="pills">@foreach (['all' => 'All', 'running' => 'Running', 'closed' => 'Closed'] as $k => $v)<a href="{{ route('admin.fdrs', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card">
    @include('admin._filters')
    <div class="table-wrap"><table class="table"><thead><tr><th>FDR</th><th>Customer</th><th>Plan</th><th class="num">Principal</th><th>Profit</th><th class="num">Profit paid</th><th>Next profit</th><th>Locked until</th><th>Status</th></tr></thead><tbody>
    @forelse ($rows as $f)<tr><td><b>{{ $f->fdr_number }}</b><div class="small muted">{{ fmt_date($f->created_at) }}</div></td><td><a href="{{ route('admin.users.show', $f->user_id) }}">{{ $f->user->username }}</a></td><td>{{ $f->plan->name }}</td><td class="num amount">{{ money($f->amount) }}</td><td>{{ $f->interest_rate + 0 }}% / {{ $f->interval_days }}d</td><td class="num amount">{{ money($f->profit_paid) }}</td><td>{{ $f->next_installment_date ? fmt_date($f->next_installment_date) : "—" }}</td><td>{{ fmt_date($f->locked_until) }}</td><td>{{ badge("fdr", $f->status) }}</td></tr>
    @empty<tr><td colspan="9"><x-empty icon="bi-inbox" text="Nothing found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
</div>
@endsection
