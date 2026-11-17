<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head')</head>
<body x-data="{ nav: false }">
@php
    $u = auth()->user();
    $menu = [
        [null, [['user.dashboard', 'bi-grid-1x2', 'Dashboard', 'user.dashboard']]],
        ['Money', [
            ['user.deposit', 'bi-box-arrow-in-down', 'Deposit', 'user.deposit*'],
            ['user.withdraw', 'bi-box-arrow-up', 'Withdraw', 'user.withdraw*'],
            ['user.transfer.own', 'bi-arrow-left-right', 'Transfer', 'user.transfer.*|user.beneficiaries*'],
            ['user.topup', 'bi-phone', 'Mobile top up', 'user.topup*'],
            ['user.transactions', 'bi-receipt', 'Transactions', 'user.transactions'],
            ['user.statement', 'bi-file-earmark-text', 'Statement', 'user.statement*'],
        ]],
        ['Savings & credit', [
            ['user.fdr.index', 'bi-safe', 'Fixed deposit (FDR)', 'user.fdr.*'],
            ['user.dps.index', 'bi-piggy-bank', 'Pension scheme (DPS)', 'user.dps.*'],
            ['user.loans.index', 'bi-cash-coin', 'Loans', 'user.loan*'],
        ]],
        ['Account', [
            ['user.referral', 'bi-people', 'Referrals', 'user.referral'],
            ['user.tickets.index', 'bi-life-preserver', 'Support', 'user.tickets.*'],
            ['user.profile', 'bi-person', 'Profile', 'user.profile'],
            ['user.password', 'bi-shield-lock', 'Security', 'user.password|user.2fa'],
        ]],
    ];
@endphp
<div class="shell">
    <aside class="side" :class="{ open: nav }" id="side">
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="">{{ setting('site_name', 'Online Bank') }}</a>
        @foreach ($menu as [$group, $items])
            @if ($group)<div class="grp">{{ __($group) }}</div>@endif
            @foreach ($items as [$route, $icon, $label, $match])
                <a class="nav {{ collect(explode('|', $match))->contains(fn ($m) => request()->routeIs($m)) ? 'on' : '' }}" href="{{ route($route) }}"><i class="bi {{ $icon }}"></i>{{ __($label) }}</a>
            @endforeach
        @endforeach
    </aside>
    <div class="scrim" x-show="nav" x-cloak @click="nav = false"></div>

    <div class="main">
        <header class="top">
            <div class="flex items-center gap-1">
                <button class="btn btn-ghost btn-sm burger" type="button" @click="nav = !nav" aria-label="Menu"><i class="bi bi-list"></i></button>
                <strong>@yield('crumb', $title ?? '')</strong>
            </div>
            <div class="who">
                @include('partials.lang')
                <div class="dd" x-data="{ o: false }" @click.outside="o = false">
                    <button class="btn btn-ghost btn-sm" type="button" @click="o = !o" aria-haspopup="true" :aria-expanded="o">
                        <span class="avatar">@if ($u->avatar_url)<img src="{{ $u->avatar_url }}" alt="">@else{{ $u->initials }}@endif</span>
                        <span class="hide-sm">{{ $u->firstname }}</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="dd-menu" x-show="o" x-cloak>
                        <a href="{{ route('user.profile') }}"><i class="bi bi-person"></i>{{ __('Profile') }}</a>
                        <a href="{{ route('user.password') }}"><i class="bi bi-shield-lock"></i>{{ __('Security') }}</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><i class="bi bi-box-arrow-right"></i>{{ __('Sign out') }}</button></form>
                    </div>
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
