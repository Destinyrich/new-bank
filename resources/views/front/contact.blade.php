@extends('layouts.public')
@section('content')
<div class="page-banner"><div class="wrap-w"><h1>{{ __('Contact us') }}</h1><p>{{ __('Questions before you sign up? Write to us.') }}</p></div></div>
<section class="section"><div class="wrap-w"><div class="split" style="grid-template-columns:minmax(0,1.4fr) minmax(0,1fr)">
    <form class="card" method="POST" action="{{ route('contact.send') }}">
        @csrf
        <div class="card-b form-grid">
            <x-field name="name" label="Your name" :value="auth()->user()?->name" required />
            <x-field name="email" type="email" label="Email" :value="auth()->user()?->email" required />
            <x-field name="subject" label="Subject" class="full" required />
            <x-textarea name="message" label="Message" rows="6" class="full" required />
            <div class="full"><button class="btn" type="submit">{{ __('Send message') }}</button></div>
        </div>
    </form>
    <div class="grid">
        <div class="card card-b"><h3><i class="bi bi-envelope" style="color:var(--brass)"></i> {{ __('Email') }}</h3><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></div>
        @if (setting('contact_phone'))<div class="card card-b"><h3><i class="bi bi-telephone" style="color:var(--brass)"></i> {{ __('Phone') }}</h3>{{ setting('contact_phone') }}</div>@endif
        @if (setting('contact_address'))<div class="card card-b"><h3><i class="bi bi-geo-alt" style="color:var(--brass)"></i> {{ __('Head office') }}</h3>{{ setting('contact_address') }}</div>@endif
    </div>
</div></div></section>
@endsection
