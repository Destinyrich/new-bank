<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head')</head>
<body>
<header class="site-h">
    <div class="wrap-w in">
        <a class="logo" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="" class="logo-img">{{ setting('site_name', 'Online Bank') }}</a>
        <nav class="nav-links" id="nav" aria-label="Main">
            <a href="{{ route('home') }}" @class(['on' => request()->routeIs('home')])>{{ __('Home') }}</a>
            <a href="{{ route('about') }}" @class(['on' => request()->routeIs('about')])>{{ __('About') }}</a>
            <a href="{{ route('branches') }}" @class(['on' => request()->routeIs('branches')])>{{ __('Branches') }}</a>
            <a href="{{ route('faq') }}" @class(['on' => request()->routeIs('faq')])>{{ __('FAQ') }}</a>
            <a href="{{ route('contact') }}" @class(['on' => request()->routeIs('contact')])>{{ __('Contact') }}</a>
        </nav>
        <div class="flex items-center gap-1">
            @include('partials.lang')
            @auth
                <a class="btn btn-sm" href="{{ route('user.dashboard') }}">{{ __('Dashboard') }}</a>
            @else
                <a class="btn btn-sm btn-ghost" href="{{ route('login') }}">{{ __('Sign in') }}</a>
                @if (setting('registration_enabled', 1))<a class="btn btn-sm" href="{{ route('register') }}">{{ __('Open an account') }}</a>@endif
            @endauth
            <button class="btn btn-ghost btn-sm burger" type="button" aria-label="Menu" onclick="document.getElementById('nav').classList.toggle('open')"><i class="bi bi-list"></i></button>
        </div>
    </div>
</header>

<main>
    @if (session('success') || session('error'))<div class="wrap-w" style="padding-top:1rem">@include('partials.flash')</div>@endif
    @yield('content')
</main>

<footer class="site-f">
    <div class="wrap-w">
        <div class="cols">
            <div>
                <a class="logo" style="color:#fff" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="">{{ setting('site_name', 'Online Bank') }}</a>
                <p class="small" style="margin-top:.8rem;max-width:34ch">{{ setting('site_tagline') }}</p>
            </div>
            <div>
                <h4>{{ __('Company') }}</h4>
                <a href="{{ route('about') }}">{{ __('About') }}</a><a href="{{ route('branches') }}">{{ __('Branches') }}</a><a href="{{ route('faq') }}">{{ __('FAQ') }}</a><a href="{{ route('contact') }}">{{ __('Contact') }}</a>
            </div>
            <div>
                <h4>{{ __('Policies') }}</h4>
                @foreach (\App\Models\Page::orderBy('id')->get(['slug', 'title']) as $p)<a href="{{ route('page', $p->slug) }}">{{ $p->title }}</a>@endforeach
            </div>
            <div>
                <h4>{{ __('Stay in the loop') }}</h4>
                <form method="POST" action="{{ route('subscribe') }}" class="flex gap-1">
                    @csrf
                    <input class="input" type="email" name="email" required placeholder="{{ __('Your email') }}" aria-label="{{ __('Your email') }}" style="background:#fff2;border-color:#fff3;color:#fff">
                    <button class="btn btn-brass" type="submit">{{ __('Subscribe') }}</button>
                </form>
                @error('email')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="legal"><span>© {{ date('Y') }} {{ setting('site_name', 'Online Bank') }}. {{ __('All rights reserved.') }}</span><span>{{ setting('contact_email') }}</span></div>
    </div>
</footer>

@unless (request()->cookie('cookie_ok'))
<div class="cookie" x-data="{ show: true }" x-show="show" x-cloak>
    <span>{{ __('We use cookies to keep you signed in and to understand how the site is used.') }} <a href="{{ route('page', 'cookie-policy') }}" style="color:#E8CD86">{{ __('Cookie policy') }}</a></span>
    <form method="POST" action="{{ route('cookie.accept') }}">@csrf<button class="btn btn-brass btn-sm" type="submit">{{ __('Got it') }}</button></form>
</div>
@endunless
@stack('scripts')
</body>
</html>
