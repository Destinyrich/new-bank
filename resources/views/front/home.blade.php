@extends('layouts.public')
@section('content')
<section class="hero">
    <div class="wrap-w in">
        <div>
            <h1>{{ setting('hero_title') }}</h1>
            <p class="lead">{{ setting('hero_text') }}</p>
            <div class="flex gap-1 wrap">
                @auth
                    <a class="btn btn-brass" href="{{ route('user.dashboard') }}">{{ __('Go to your dashboard') }}</a>
                @else
                    @if (setting('registration_enabled', 1))<a class="btn btn-brass" href="{{ route('register') }}">{{ __('Open an account') }}</a>@endif
                    <a class="btn btn-ghost" href="{{ route('login') }}">{{ __('Sign in') }}</a>
                @endauth
            </div>
        </div>
        <div class="hero-note" aria-hidden="true">
            <div class="note">
                <div class="lbl">{{ __('Available balance') }}</div>
                <div class="bal">{{ cur_sym() }}12,480.50</div>
                <div class="meta"><div>{{ __('Account number') }}<b>AC 4821 7730 19</b></div><div>{{ __('Holder') }}<b>{{ __('Sample account') }}</b></div></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap-w">
        <div class="section-h"><h2>{{ __('Everyday banking and long-term saving, under one login') }}</h2><p>{{ __('Move money today, put some aside for later, borrow when you need to. Each of them follows rules you can read before you commit.') }}</p></div>
        <div class="feat">
            <div><i class="bi bi-arrow-left-right"></i><h3>{{ __('Transfers') }}</h3><p>{{ __('Instant between accounts here. To other banks and abroad by wire, with the charge shown before you confirm.') }}</p></div>
            <div><i class="bi bi-safe"></i><h3>{{ __('Fixed deposits') }}</h3><p>{{ __('Lock a sum for a set period and receive profit on a regular schedule.') }}</p></div>
            <div><i class="bi bi-piggy-bank"></i><h3>{{ __('Pension savings') }}</h3><p>{{ __('Save a fixed amount every interval and collect the total, with interest, at maturity.') }}</p></div>
            <div><i class="bi bi-cash-coin"></i><h3>{{ __('Loans') }}</h3><p>{{ __('Pick a plan, see the installment up front, and track every repayment.') }}</p></div>
            <div><i class="bi bi-phone"></i><h3>{{ __('Mobile top up') }}</h3><p>{{ __('Recharge a phone in another country from your balance.') }}</p></div>
            <div><i class="bi bi-file-earmark-text"></i><h3>{{ __('Statements') }}</h3><p>{{ __('Filter your ledger by date, type or amount and export it when you need it.') }}</p></div>
            <div><i class="bi bi-shield-lock"></i><h3>{{ __('Layered security') }}</h3><p>{{ __('A transaction PIN, one-time codes and authenticator-app sign-in protect every payment.') }}</p></div>
            <div><i class="bi bi-people"></i><h3>{{ __('Referrals') }}</h3><p>{{ __('Invite friends with your link and earn a commission when they fund their account.') }}</p></div>
        </div>
    </div>
</section>

@if ($dpsPlans->count() || $fdrPlans->count() || $loanPlans->count())
<section class="section alt" x-data="{ tab: '{{ $dpsPlans->count() ? 'dps' : ($fdrPlans->count() ? 'fdr' : 'loan') }}' }">
    <div class="wrap-w">
        <div class="section-h"><h2>{{ __('Plans') }}</h2><p>{{ __('A selection of what is open right now. Sign in to see them all.') }}</p></div>
        <div class="pills" role="tablist">
            @if ($dpsPlans->count())<a href="#" role="tab" :class="{ on: tab === 'dps' }" @click.prevent="tab = 'dps'">{{ __('Pension savings (DPS)') }}</a>@endif
            @if ($fdrPlans->count())<a href="#" role="tab" :class="{ on: tab === 'fdr' }" @click.prevent="tab = 'fdr'">{{ __('Fixed deposits (FDR)') }}</a>@endif
            @if ($loanPlans->count())<a href="#" role="tab" :class="{ on: tab === 'loan' }" @click.prevent="tab = 'loan'">{{ __('Loans') }}</a>@endif
        </div>
        <div class="plans" x-show="tab === 'dps'" x-cloak>
            @foreach ($dpsPlans as $p)
            <div class="plan"><h3>{{ $p->name }}</h3><div class="big">{{ money($p->per_installment) }} <small>/ {{ $p->interval_days }} {{ __('days') }}</small></div>
                <ul><li><span>{{ __('Installments') }}</span><b>{{ $p->total_installment }}</b></li><li><span>{{ __('Total deposit') }}</span><b>{{ money($p->per_installment * $p->total_installment) }}</b></li><li><span>{{ __('Interest at maturity') }}</span><b>{{ $p->interest_rate + 0 }}%</b></li><li><span>{{ __('You get') }}</span><b>{{ money($p->per_installment * $p->total_installment * (1 + $p->interest_rate / 100)) }}</b></li></ul>
                <a class="btn" href="{{ auth()->check() ? route('user.dps.plans') : route('register') }}">{{ __('Start saving') }}</a></div>
            @endforeach
        </div>
        <div class="plans" x-show="tab === 'fdr'" x-cloak>
            @foreach ($fdrPlans as $p)
            <div class="plan"><h3>{{ $p->name }}</h3><div class="big">{{ $p->interest_rate + 0 }}% <small>{{ __('every') }} {{ $p->interval_days }} {{ __('days') }}</small></div>
                <ul><li><span>{{ __('Lock-in period') }}</span><b>{{ $p->locked_days }} {{ __('days') }}</b></li><li><span>{{ __('Minimum') }}</span><b>{{ money($p->min_amount) }}</b></li><li><span>{{ __('Maximum') }}</span><b>{{ money($p->max_amount) }}</b></li></ul>
                <a class="btn" href="{{ auth()->check() ? route('user.fdr.plans') : route('register') }}">{{ __('Open a fixed deposit') }}</a></div>
            @endforeach
        </div>
        <div class="plans" x-show="tab === 'loan'" x-cloak>
            @foreach ($loanPlans as $p)
            <div class="plan"><h3>{{ $p->name }}</h3><div class="big">{{ $p->per_installment_percent + 0 }}% <small>{{ __('per installment') }}</small></div>
                <ul><li><span>{{ __('Amount') }}</span><b>{{ money($p->min_amount) }} – {{ money($p->max_amount) }}</b></li><li><span>{{ __('Installments') }}</span><b>{{ $p->total_installment }} {{ __('every') }} {{ $p->interval_days }} {{ __('days') }}</b></li></ul>
                <a class="btn" href="{{ auth()->check() ? route('user.loan.plans') : route('register') }}">{{ __('Apply for a loan') }}</a></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="wrap-w">
        <div class="section-h"><h2>{{ __('From sign-up to your first transfer') }}</h2></div>
        <ol class="steps">
            <li><h3>{{ __('Create your account') }}</h3><p>{{ __('Choose a username, a password and a 6-digit transaction PIN. You get an account number straight away.') }}</p></li>
            <li><h3>{{ __('Complete your profile') }}</h3><p>{{ __('Add your address, ID number and date of birth once, so payments and loans can be approved without delay.') }}</p></li>
            <li><h3>{{ __('Fund your account') }}</h3><p>{{ __('Pay in using one of our deposit methods and upload your receipt. Your balance updates when we confirm it.') }}</p></li>
            <li><h3>{{ __('Move, save or borrow') }}</h3><p>{{ __('Send money, open a deposit scheme or apply for a loan from the same dashboard.') }}</p></li>
        </ol>
    </div>
</section>

@if ($testimonials->count())
<section class="section alt">
    <div class="wrap-w">
        <div class="section-h"><h2>{{ __('What customers say') }}</h2></div>
        <div class="grid g3">
            @foreach ($testimonials as $t)
            <figure class="quote" style="margin:0"><p>“{{ $t->quote }}”</p><figcaption class="small"><b>{{ $t->name }}</b>@if ($t->role)<span class="muted"> — {{ $t->role }}</span>@endif</figcaption></figure>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($faqs->count())
<section class="section">
    <div class="wrap-w" style="max-width:860px">
        <div class="section-h"><h2>{{ __('Common questions') }}</h2></div>
        @foreach ($faqs as $f)<details class="acc"><summary>{{ $f->question }}</summary><p>{{ $f->answer }}</p></details>@endforeach
        <p class="mt-2"><a href="{{ route('faq') }}">{{ __('See all questions') }}</a></p>
    </div>
</section>
@endif

<section class="section" style="padding-top:0">
    <div class="wrap-w"><div class="cta-band"><div><h2>{{ __('Ready when you are.') }}</h2><p style="margin:.4rem 0 0;color:#BBD3C9">{{ __('Opening an account takes about two minutes.') }}</p></div>
        @auth<a class="btn btn-brass" href="{{ route('user.dashboard') }}">{{ __('Go to your dashboard') }}</a>@else<a class="btn btn-brass" href="{{ route('register') }}">{{ __('Open an account') }}</a>@endauth</div></div>
</section>
@endsection
