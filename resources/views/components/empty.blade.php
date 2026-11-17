@props(['icon' => 'bi-inbox', 'text' => 'Nothing here yet'])
<div class="empty"><i class="bi {{ $icon }}"></i><div>{{ __($text) }}</div>{{ $slot }}</div>
