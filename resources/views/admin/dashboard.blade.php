@extends('layouts.admin', ['title' => 'Dashboard'])
@section('content')
<div class="page-h"><div><h1>Dashboard</h1><p>Where things stand today.</p></div></div>
@if ($cronStale)
<div class="alert alert-warn"><i class="bi bi-clock-history"></i><div class="grow"><b>The scheduler has not run{{ $lastCron ? ' since ' . fmt_dt($lastCron) : ' yet' }}.</b> FDR profits and DPS/loan installments are only processed when it runs. Add the cron entry shown in the README, or run it once now.</div>
    @if (auth('admin')->user()->is_super)<form method="POST" action="{{ route('admin.cron.run') }}">@csrf<button class="btn btn-sm" type="submit">Run now</button></form>@endif</div>
@endif

<div class="kpi-row">
    <div class="card stat"><div class="k"><i class="bi bi-people"></i>Customers</div><div class="v">{{ number_format($stats['users']) }}</div><div class="s">{{ $stats['active'] }} active · {{ $stats['banned'] }} banned · {{ $stats['unverified'] }} unverified</div></div>
    <div class="card stat"><div class="k"><i class="bi bi-wallet2"></i>Customer balances</div><div class="v">{{ money($stats['balance']) }}</div><div class="s">Total held across all accounts</div></div>
    <div class="card stat"><div class="k"><i class="bi bi-box-arrow-in-down"></i>Deposited</div><div class="v">{{ money($stats['deposited']) }}</div><div class="s">Approved deposits, all time</div></div>
    <div class="card stat"><div class="k"><i class="bi bi-box-arrow-up"></i>Withdrawn</div><div class="v">{{ money($stats['withdrawn']) }}</div><div class="s">Approved withdrawals, all time</div></div>
    <div class="card stat"><div class="k"><i class="bi bi-cash-coin"></i>Loans outstanding</div><div class="v">{{ money($stats['loans_out']) }}</div><div class="s">Principal of running loans</div></div>
</div>

<div class="card mb-2"><div class="card-h"><h3>Needs your attention</h3></div>
    <div class="card-b"><div class="tiles">
    @foreach ($queues as [$label, $n, $url, $icon])
        <a class="tile" href="{{ $url }}"><i class="bi {{ $icon }}"></i><b class="amount" style="font-size:1.6rem">{{ $n }}</b><span>{{ $label }}</span></a>
    @endforeach
    </div></div></div>

<div class="split">
    <div class="card"><div class="card-h"><h3>Deposits and withdrawals, last 12 months</h3></div><div class="card-b"><div class="chart-box"><canvas id="c1" role="img" aria-label="Deposits and withdrawals per month"></canvas></div></div></div>
    <div class="card"><div class="card-h"><h3>New customers per month</h3></div><div class="card-b"><div class="chart-box"><canvas id="c2" role="img" aria-label="Sign-ups per month"></canvas></div></div></div>
</div>

<div class="split mt-2" style="grid-template-columns:minmax(0,1.5fr) minmax(0,1fr)">
    <div class="card"><div class="card-h"><h3>Latest transactions</h3><a class="small" href="{{ route('admin.transactions') }}">All</a></div>
        <div class="table-wrap"><table class="table"><tbody>
        @forelse ($latestTx as $t)<tr><td><a href="{{ route('admin.users.show', $t->user_id) }}"><b>{{ $t->user->username }}</b></a><div class="small muted">{{ $t->details }}</div></td><td class="nowrap small">{{ fmt_dt($t->created_at) }}</td><td class="num amount {{ $t->trx_type === '+' ? 'ledger-in' : 'ledger-out' }}">{{ $t->trx_type }}{{ money($t->amount) }}</td></tr>
        @empty<tr><td><x-empty icon="bi-receipt" text="No transactions yet" /></td></tr>@endforelse</tbody></table></div></div>
    <div class="card"><div class="card-h"><h3>Newest customers</h3><a class="small" href="{{ route('admin.users') }}">All</a></div>
        <div class="table-wrap"><table class="table"><tbody>
        @forelse ($latestUsers as $u)<tr><td><div class="flex items-center gap-1"><span class="avatar">{{ $u->initials }}</span><div><a href="{{ route('admin.users.show', $u) }}"><b>{{ $u->name }}</b></a><div class="small muted">{{ $u->email }}</div></div></div></td><td class="small muted nowrap">{{ fmt_date($u->created_at) }}</td></tr>
        @empty<tr><td><x-empty icon="bi-people" text="No customers yet" /></td></tr>@endforelse</tbody></table></div></div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/chart.min.js') }}"></script>
<script>
(() => {
  const d = @json($chart), css = getComputedStyle(document.documentElement), c = n => css.getPropertyValue(n).trim();
  const scales = { x: { ticks: { color: c('--muted') }, grid: { display: false } }, y: { beginAtZero: true, ticks: { color: c('--muted'), precision: 0 }, grid: { color: c('--line-2') } } };
  new Chart(document.getElementById('c1'), { type: 'bar', data: { labels: d.labels, datasets: [
    { label: 'Deposits', data: d.deposits, backgroundColor: c('--brand-2'), borderRadius: 4 },
    { label: 'Withdrawals', data: d.withdrawals, backgroundColor: c('--brass'), borderRadius: 4 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { color: c('--ink-2') } } }, scales } });
  new Chart(document.getElementById('c2'), { type: 'line', data: { labels: d.labels, datasets: [{ label: 'Sign-ups', data: d.signups, borderColor: c('--brand-2'), backgroundColor: c('--brand-soft'), fill: true, tension: .3 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales } });
})();
</script>
@endpush
