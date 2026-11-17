@extends('layouts.user', ['title' => __('Dashboard')])
@section('content')
@php $u = auth()->user(); @endphp
<div class="grid split">
    <div class="grid">
        <div class="note">
            <div class="lbl">{{ __('Available balance') }}</div>
            <div class="bal">{{ money($u->balance) }}</div>
            <div class="meta">
                <div>{{ __('Account number') }}<b>{{ $u->account_number }}</b></div>
                <div>{{ __('Account holder') }}<b>{{ $u->name }}</b></div>
            </div>
            <div class="acts">
                <a class="btn primary" href="{{ route('user.deposit') }}"><i class="bi bi-plus-lg"></i>{{ __('Deposit') }}</a>
                <a class="btn" href="{{ route('user.transfer.own') }}"><i class="bi bi-send"></i>{{ __('Send money') }}</a>
                <a class="btn" href="{{ route('user.withdraw') }}"><i class="bi bi-box-arrow-up"></i>{{ __('Withdraw') }}</a>
                <a class="btn" href="{{ route('user.topup') }}"><i class="bi bi-phone"></i>{{ __('Top up') }}</a>
            </div>
        </div>
        <div class="card">
            <div class="card-h"><h3>{{ __('Money in and out, last 6 months') }}</h3></div>
            <div class="card-b"><div class="chart-box"><canvas id="flow" aria-label="{{ __('Money in and out per month') }}" role="img"></canvas></div></div>
        </div>
    </div>
    <div class="grid">
        <div class="card">
            <div class="card-h"><h3>{{ __('At a glance') }}</h3></div>
            <dl class="kv card-b">
                <dt>{{ __('Pending deposits') }}</dt><dd class="amount">{{ money($pendingDeposits) }}</dd>
                <dt>{{ __('Pending withdrawals') }}</dt><dd class="amount">{{ money($pendingWithdrawals) }}</dd>
                <dt>{{ __('Transactions today') }}</dt><dd>{{ $todayTrx }}</dd>
                <dt>{{ __('Running FDR') }}</dt><dd><a href="{{ route('user.fdr.index', ['status' => 1]) }}">{{ $runningFdr }}</a></dd>
                <dt>{{ __('Running DPS') }}</dt><dd><a href="{{ route('user.dps.index', ['status' => 1]) }}">{{ $runningDps }}</a></dd>
                <dt>{{ __('Running loans') }}</dt><dd><a href="{{ route('user.loans.index', ['status' => 1]) }}">{{ $runningLoans }}</a></dd>
            </dl>
        </div>
        <div class="card card-b" x-data="{ copied: false }">
            <h3>{{ __('Invite friends') }}</h3>
            <p class="small muted">{{ __('Share your link. You earn a commission when people you invite fund their account.') }}</p>
            <div class="copy">
                <input class="input" readonly value="{{ route('register', ['reference' => $u->username]) }}" x-ref="ref" aria-label="{{ __('Referral link') }}">
                <button class="btn btn-ghost" type="button" @click="navigator.clipboard.writeText($refs.ref.value); copied = true; setTimeout(() => copied = false, 1800)"><i class="bi" :class="copied ? 'bi-check2' : 'bi-clipboard'"></i></button>
            </div>
        </div>
    </div>
</div>

<div class="grid g2 mt-2">
    @foreach ([['Latest credits', $credits, 'credit'], ['Latest debits', $debits, 'debit']] as [$h, $rows, $cls])
    <div class="card">
        <div class="card-h"><h3>{{ __($h) }}</h3><a class="small" href="{{ route('user.transactions', ['trx_type' => $cls === 'credit' ? '+' : '-']) }}">{{ __('View all') }}</a></div>
        <div class="table-wrap"><table class="table"><tbody>
            @forelse ($rows as $t)
                <tr><td><b>{{ $t->details }}</b><div class="small muted">{{ $t->trx }} · {{ fmt_dt($t->created_at) }}</div></td>
                    <td class="num {{ $cls }} amount">{{ $t->trx_type }}{{ money($t->amount) }}</td></tr>
            @empty
                <tr><td><x-empty icon="bi-receipt" text="No transactions yet" /></td></tr>
            @endforelse
        </tbody></table></div>
    </div>
    @endforeach
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/chart.min.js') }}"></script>
<script>
(() => {
  const d = @json($chart), css = getComputedStyle(document.documentElement);
  const c = n => css.getPropertyValue(n).trim();
  new Chart(document.getElementById('flow'), {
    type: 'bar',
    data: { labels: d.labels, datasets: [
      { label: @json(__('Money in')), data: d.in, backgroundColor: c('--brand-2'), borderRadius: 4 },
      { label: @json(__('Money out')), data: d.out, backgroundColor: c('--brass'), borderRadius: 4 } ] },
    options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { color: c('--ink-2') } } },
      scales: { x: { ticks: { color: c('--muted') }, grid: { display: false } }, y: { beginAtZero: true, ticks: { color: c('--muted') }, grid: { color: c('--line-2') } } } }
  });
})();
</script>
@endpush
