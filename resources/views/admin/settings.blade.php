@extends('layouts.admin', ['title' => 'Settings'])
@section('content')
@php
    $tabs = ['general' => 'General', 'access' => 'Sign-up & access', 'transfers' => 'Transfer limits', 'finance' => 'Charges & referrals'];
    $s = fn ($k, $d = null) => old($k, setting($k, $d));
@endphp
<div class="page-h"><h1>Settings</h1></div>
<div class="pills">@foreach ($tabs as $k => $v)<a href="{{ route('admin.settings', $k) }}" @class(['on' => $group === $k])>{{ $v }}</a>@endforeach</div>
<form class="card" style="max-width:820px" method="POST" action="{{ route('admin.settings.update', $group) }}">@csrf
<div class="card-b">
@if ($group === 'general')
    <div class="form-grid">
        <x-field name="site_name" label="Site name" :value="$s('site_name')" required /><x-field name="site_tagline" label="Tagline" :value="$s('site_tagline')" />
        <x-field name="currency_code" label="Currency code" :value="$s('currency_code', 'USD')" required /><x-field name="currency_symbol" label="Currency symbol" :value="$s('currency_symbol', '$')" required />
        <x-field name="contact_email" type="email" label="Contact email" :value="$s('contact_email')" required /><x-field name="contact_phone" label="Contact phone" :value="$s('contact_phone')" />
        <x-field name="contact_address" label="Head office address" class="full" :value="$s('contact_address')" />
        <x-field name="hero_title" label="Home page headline" class="full" :value="$s('hero_title')" required /><x-field name="hero_text" label="Home page intro" class="full" :value="$s('hero_text')" required />
        <x-textarea name="about_text" label="About page text" class="full" rows="7" :value="$s('about_text')" help="Separate paragraphs with a blank line." />
    </div>
@elseif ($group === 'access')
    @foreach (['registration_enabled' => ['Allow new customers to register', 'Turn this off to close sign-ups.'], 'email_verification' => ['Require email verification', 'New customers must enter a code sent to their email before using the account.'], 'sms_verification' => ['Require mobile verification', 'Codes are written to storage/logs until you connect an SMS gateway (see README).']] as $k => [$l, $h])
        <div class="field"><label class="check"><input type="checkbox" name="{{ $k }}" value="1" @checked((int) setting($k, $k === 'registration_enabled' ? 1 : 0))><span><b>{{ $l }}</b><div class="help">{{ $h }}</div></span></label></div>
    @endforeach
@elseif ($group === 'transfers')
    <h3>Within this bank</h3>
    <div class="form-grid">@foreach (['own_min' => 'Minimum per transfer', 'own_max' => 'Maximum per transfer', 'own_daily' => 'Daily maximum amount', 'own_monthly' => 'Monthly maximum amount', 'own_daily_count' => 'Daily maximum transfers', 'own_monthly_count' => 'Monthly maximum transfers', 'own_fixed' => 'Fixed charge', 'own_percent' => 'Percent charge (%)'] as $k => $l)<x-field :name="$k" type="number" step="0.01" :label="$l" :value="$s($k)" required />@endforeach</div>
    <h3 class="mt-3">Wire transfers</h3>
    <div class="form-grid">@foreach (['wire_min' => 'Minimum per transfer', 'wire_max' => 'Maximum per transfer', 'wire_daily' => 'Daily maximum amount', 'wire_monthly' => 'Monthly maximum amount', 'wire_daily_count' => 'Daily maximum transfers', 'wire_monthly_count' => 'Monthly maximum transfers', 'wire_fixed' => 'Fixed charge', 'wire_percent' => 'Percent charge (%)'] as $k => $l)<x-field :name="$k" type="number" step="0.01" :label="$l" :value="$s($k)" required />@endforeach
        <x-textarea name="wire_instruction" label="Instructions shown to customers" class="full" :value="$s('wire_instruction')" /></div>
    <p class="help">Other-bank limits and charges are set per bank under Configure → Other banks.</p>
@else
    <h3>Fees</h3>
    <div class="form-grid"><x-field name="statement_charge" type="number" step="0.01" label="Statement download fee" :value="$s('statement_charge', 0)" help="0 makes downloads free." required />
        <x-field name="late_fee_percent" type="number" step="0.01" label="Late installment fee (%)" :value="$s('late_fee_percent', 2)" help="Added to a DPS or loan installment paid after the grace period." required />
        <x-field name="grace_days" type="number" step="1" label="Grace period (days)" :value="$s('grace_days', 3)" required /></div>
    <h3 class="mt-3">Referral commission</h3><p class="small muted">Paid to up to three levels of referrers when a referred customer’s deposit is approved. Percentage of the deposit amount.</p>
    <div class="form-grid">@foreach ([1, 2, 3] as $n)<x-field :name="'referral_' . $n" type="number" step="0.01" :label="'Level ' . $n . ' (%)'" :value="$s('referral_' . $n, 0)" required />@endforeach</div>
@endif
</div>
<div class="card-f"><button class="btn" type="submit">Save settings</button></div>
</form>
@if ($group === 'finance')
<div class="card mt-2" style="max-width:820px"><div class="card-h"><h3>Scheduler</h3></div><div class="card-b flex between items-center wrap gap-2"><div>Last run: <b>{{ setting('last_cron') ? fmt_dt(setting('last_cron')) : 'never' }}</b><div class="small muted">Pays FDR profit and collects due DPS and loan installments. Runs hourly via cron; you can also run it now.</div></div>
    <form method="POST" action="{{ route('admin.cron.run') }}">@csrf<button class="btn btn-ghost" type="submit"><i class="bi bi-play-circle"></i>Run now</button></form></div></div>
@endif
@endsection
