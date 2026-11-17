@extends('layouts.public')
@section('content')
<div class="page-banner"><div class="wrap-w"><h1>{{ __('About us') }}</h1><p>{{ setting('site_tagline') }}</p></div></div>
<section class="section"><div class="wrap-w">
    <div class="grid g2" style="gap:3rem;align-items:start">
        <div class="prose">
            <h2 class="mt-0">{{ __('How we work') }}</h2>
            @foreach (preg_split('/\R{2,}/', (string) setting('about_text')) as $para)<p>{{ $para }}</p>@endforeach
        </div>
        <div class="grid" style="gap:1.5rem">
            <div><h3>{{ __('Nothing hidden') }}</h3><p class="muted">{{ __('Charges, limits and processing times are shown before you confirm anything. Every movement of money leaves a line in your ledger.') }}</p></div>
            <div><h3>{{ __('Your approvals, in your hands') }}</h3><p class="muted">{{ __('Transfers and withdrawals ask for your transaction PIN or a one-time code, so only you can authorise them.') }}</p></div>
            <div><h3>{{ __('Real people behind the screen') }}</h3><p class="muted">{{ __('Open a support ticket and a member of staff answers it. Or visit one of our branches.') }}</p></div>
            <div><a class="btn" href="{{ route('branches') }}">{{ __('Find a branch') }}</a></div>
        </div>
    </div>
</div></section>
@endsection
