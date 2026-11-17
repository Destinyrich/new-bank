@extends('layouts.admin', ['title' => 'DPS accounts'])
@section('content')
<div class="page-h"><h1>DPS accounts</h1></div>
<div class="pills">@foreach (['all' => 'All', 'running' => 'Running', 'matured' => 'Matured', 'closed' => 'Closed'] as $k => $v)<a href="{{ route('admin.dps', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card">
    @include('admin._filters')
    <div class="table-wrap"><table class="table"><thead><tr><th>DPS</th><th>Customer</th><th>Plan</th><th class="num">Per installment</th><th>Paid</th><th class="num">Deposited</th><th class="num">At maturity</th><th>Next due</th><th>Status</th></tr></thead><tbody>
    @forelse ($rows as $f)<tr><td><b>{{ $f->dps_number }}</b><div class="small muted">{{ fmt_date($f->created_at) }}</div></td><td><a href="{{ route('admin.users.show', $f->user_id) }}">{{ $f->user->username }}</a></td><td>{{ $f->plan->name }}</td><td class="num amount">{{ money($f->per_installment) }}</td><td>{{ $f->given_installment }} / {{ $f->total_installment }}</td><td class="num amount">{{ money($f->given_amount) }}</td><td class="num amount">{{ money($f->maturity_amount) }}</td><td>{{ $f->next_installment_date ? fmt_date($f->next_installment_date) : "—" }}</td><td>{{ badge("dps", $f->status) }}</td></tr>
    @empty<tr><td colspan="9"><x-empty icon="bi-inbox" text="Nothing found" /></td></tr>@endforelse</tbody></table></div>
    {{ $rows->links() }}
</div>
@endsection
