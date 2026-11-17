<!doctype html>
<html lang="en" class="admin">
<head>@include('partials.head')</head>
<body x-data="{ nav: false }">
@php
    $a = auth('admin')->user();
    $pending = [
        'deposits' => \App\Models\Deposit::where('status', 2)->count(),
        'withdrawals' => \App\Models\Withdrawal::where('status', 2)->count(),
        'transfers' => \App\Models\Transfer::where('status', 0)->count(),
        'loans' => \App\Models\Loan::where('status', 0)->count(),
        'topups' => \App\Models\Topup::where('status', 2)->count(),
        'tickets' => \App\Models\Ticket::whereIn('status', [0, 2])->count(),
        'messages' => \App\Models\ContactMessage::where('is_read', false)->count(),
    ];
    $res = fn ($k) => ['admin.resource.index', config("admin_resources.$k.icon"), config("admin_resources.$k.title"), "resource:$k", null, $k];
    $menu = [
        [null, [['admin.dashboard', 'bi-speedometer2', 'Dashboard', 'admin.dashboard']]],
        ['Customers', [
            ['admin.users', 'bi-people', 'Customers', 'admin.users*'],
            ['admin.logins', 'bi-clock-history', 'Login history', 'admin.logins'],
        ]],
        ['Money', [
            ['admin.deposits', 'bi-box-arrow-in-down', 'Deposits', 'admin.deposit*', $pending['deposits'], 'pending'],
            ['admin.withdrawals', 'bi-box-arrow-up', 'Withdrawals', 'admin.withdrawal*', $pending['withdrawals'], 'pending'],
            ['admin.transfers', 'bi-arrow-left-right', 'Transfers', 'admin.transfer*', $pending['transfers']],
            ['admin.topups', 'bi-phone', 'Top ups', 'admin.topup*', $pending['topups'], 'pending'],
            ['admin.transactions', 'bi-receipt', 'Transactions', 'admin.transactions'],
        ]],
        ['Schemes', [
            ['admin.loans', 'bi-cash-coin', 'Loans', 'admin.loan*', $pending['loans'], 'pending'],
            ['admin.fdrs', 'bi-safe', 'FDR accounts', 'admin.fdrs'],
            ['admin.dps', 'bi-piggy-bank', 'DPS accounts', 'admin.dps'],
        ]],
        ['Support', [
            ['admin.tickets', 'bi-life-preserver', 'Tickets', 'admin.ticket*', $pending['tickets'], 'open'],
            ['admin.messages', 'bi-envelope', 'Contact inbox', 'admin.message*', $pending['messages']],
            ['admin.subscribers', 'bi-megaphone', 'Subscribers', 'admin.subscriber*'],
        ]],
        ['Configure', array_merge(
            array_map(fn ($k) => [$k, config("admin_resources.$k.icon"), config("admin_resources.$k.title")], ['deposit-methods', 'withdraw-methods', 'other-banks', 'fdr-plans', 'dps-plans', 'loan-plans', 'topup-countries', 'topup-operators']),
        )],
        ['Content', array_map(fn ($k) => [$k, config("admin_resources.$k.icon"), config("admin_resources.$k.title")], ['faqs', 'testimonials', 'branches', 'pages'])],
    ];
    if ($a->is_super) {
        $menu[] = ['System', [['settings', 'bi-gear', 'Settings', 'admin.settings*'], ['staff', 'bi-person-badge', 'Staff', null]]];
    }
    $cur = request()->route('resource');
@endphp
<div class="shell">
    <aside class="side" :class="{ open: nav }">
        <a class="brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="">{{ __('Admin') }}</a>
        @foreach ($menu as [$group, $items])
            @if ($group)<div class="grp">{{ $group }}</div>@endif
            @foreach ($items as $it)
                @php
                    if (in_array($it[0], array_keys(config('admin_resources')))) {
                        $href = route('admin.resource.index', $it[0]); $on = $cur === $it[0]; $count = null;
                    } elseif ($it[0] === 'settings') {
                        $href = route('admin.settings'); $on = request()->routeIs('admin.settings*'); $count = null;
                    } else {
                        $href = isset($it[5]) ? route($it[0], $it[5]) : route($it[0]); $on = request()->routeIs($it[3]); $count = $it[4] ?? null;
                    }
                @endphp
                <a class="nav {{ $on ? 'on' : '' }}" href="{{ $href }}"><i class="bi {{ $it[1] }}"></i>{{ $it[2] }}@if ($count)<span class="count">{{ $count }}</span>@endif</a>
            @endforeach
        @endforeach
        <div style="margin-top:auto;padding-top:1rem"><a class="nav" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>{{ __('View site') }}</a></div>
    </aside>
    <div class="scrim" x-show="nav" x-cloak @click="nav = false"></div>
    <div class="main">
        <header class="top">
            <div class="flex items-center gap-1">
                <button class="btn btn-ghost btn-sm burger" type="button" @click="nav = !nav" aria-label="Menu"><i class="bi bi-list"></i></button>
                <strong>@yield('crumb', $title ?? '')</strong>
            </div>
            <div class="dd" x-data="{ o: false }" @click.outside="o = false">
                <button class="btn btn-ghost btn-sm" type="button" @click="o = !o"><span class="avatar">{{ strtoupper(substr($a->name, 0, 1)) }}</span>{{ $a->name }}<i class="bi bi-chevron-down"></i></button>
                <div class="dd-menu" x-show="o" x-cloak>
                    <a href="{{ route('admin.profile') }}"><i class="bi bi-person"></i>Profile & password</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit"><i class="bi bi-box-arrow-right"></i>Sign out</button></form>
                </div>
            </div>
        </header>
        <div class="content">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
