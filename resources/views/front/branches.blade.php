@extends('layouts.public')
@section('content')
<div class="page-banner"><div class="wrap-w"><h1>{{ __('Branches') }}</h1><p>{{ __('Visit us in person.') }}</p></div></div>
<section class="section"><div class="wrap-w">
    @if ($branches->isEmpty())
        <x-empty icon="bi-geo-alt" text="No branches are listed yet." />
    @else
    <div class="grid g3">
        @foreach ($branches as $b)
        <article class="branch" x-data>
            <h3>{{ $b->name }}</h3>
            <div class="row"><i class="bi bi-geo-alt"></i><span>{{ $b->address }}</span></div>
            @if ($b->phone)<div class="row"><i class="bi bi-telephone"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $b->phone) }}">{{ $b->phone }}</a></div>@endif
            @if ($b->email)<div class="row"><i class="bi bi-envelope"></i><a href="mailto:{{ $b->email }}">{{ $b->email }}</a></div>@endif
            @if ($b->routing_no)<div class="row"><i class="bi bi-hash"></i><span>{{ __('Routing no.') }} {{ $b->routing_no }}</span></div>@endif
            @if ($b->map_url)
                <div class="mt-1"><button class="btn btn-ghost btn-sm" type="button" @click="$refs.map.showModal(); $refs.frame.src = $refs.frame.dataset.src"><i class="bi bi-map"></i> {{ __('View map') }}</button></div>
                <dialog class="modal" x-ref="map" style="max-width:min(720px,94vw)">
                    <div class="m-h"><h3>{{ $b->name }}</h3><button class="x" type="button" @click="$refs.map.close()" aria-label="Close">×</button></div>
                    <iframe x-ref="frame" data-src="{{ $b->map_url }}" title="{{ $b->name }}" style="width:100%;height:380px;border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </dialog>
            @endif
        </article>
        @endforeach
    </div>
    @endif
</div></section>
@endsection
