@extends('layouts.public')
@section('content')
<div class="page-banner"><div class="wrap-w"><h1>{{ $page->title }}</h1><p>{{ __('Last updated') }} {{ fmt_date($page->updated_at) }}</p></div></div>
<section class="section"><div class="wrap-w"><div class="prose">{!! $page->content !!}</div></div></section>
@endsection
