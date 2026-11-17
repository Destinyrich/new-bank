@extends('layouts.public')
@section('content')
<div class="page-banner"><div class="wrap-w"><h1>{{ __('Frequently asked questions') }}</h1></div></div>
<section class="section"><div class="wrap-w" style="max-width:860px">
    @forelse ($faqs as $f)<details class="acc"><summary>{{ $f->question }}</summary><p>{{ $f->answer }}</p></details>
    @empty<x-empty icon="bi-patch-question" text="No questions have been added yet." />@endforelse
    <p class="mt-3 muted">{{ __('Still stuck?') }} <a href="{{ route('contact') }}">{{ __('Contact us') }}</a></p>
</div></section>
@endsection
