@php
    $providers = collect(['google' => ['google', 'Google', 'bi-google'], 'facebook' => ['facebook', 'Facebook', 'bi-facebook'], 'linkedin' => ['linkedin-openid', 'LinkedIn', 'bi-linkedin']])
        ->filter(fn ($p) => config("services.{$p[0]}.client_id") && class_exists(\Laravel\Socialite\Facades\Socialite::class));
@endphp
@if ($providers->isNotEmpty())
<div class="divider">{{ __('or continue with') }}</div>
<div class="social">
    @foreach ($providers as $key => [$driver, $label, $icon])
        <a class="btn btn-ghost" href="{{ route('social.redirect', $key) }}"><i class="bi {{ $icon }}"></i>{{ $label }}</a>
    @endforeach
</div>
@endif
