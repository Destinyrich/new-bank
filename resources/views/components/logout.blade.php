@props(['route' => 'logout'])
<form method="POST" action="{{ route($route) }}" style="display:inline">@csrf<button type="submit" class="{{ $attributes->get('class', 'link-btn') }}">{{ $slot }}</button></form>
