<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head')</head>
<body>
<div class="auth">
    <aside class="auth-art">
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="">{{ setting('site_name', 'Online Bank') }}</a>
        <div>
            <h2>{{ __('Your money, in plain sight.') }}</h2>
            <p>{{ __('Every deposit, transfer and installment is recorded the moment it happens, and you can see it all in one place.') }}</p>
        </div>
        <span class="small" style="color:#9FBFB2">© {{ date('Y') }} {{ setting('site_name', 'Online Bank') }}</span>
    </aside>
    <section class="auth-form">
        <div class="auth-box">
            <div class="flex between items-center mb-2">
                <a href="{{ route('home') }}" class="small"><i class="bi bi-arrow-left"></i> {{ __('Back to site') }}</a>
                @include('partials.lang')
            </div>
            @include('partials.flash')
            @yield('content')
        </div>
    </section>
</div>
@stack('scripts')
</body>
</html>
