@props(['name', 'label' => null, 'help' => null, 'required' => false])
<div {{ $attributes->only('class')->merge(['class' => 'field']) }}>
    @if ($label)<label for="f-{{ $name }}">{{ __($label) }}@if ($required) <span class="muted">*</span>@endif</label>@endif
    <select class="select" id="f-{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes->except('class') }}>{{ $slot }}</select>
    @if ($help)<div class="help">{{ $help }}</div>@endif
    @error($name)<div class="err">{{ $message }}</div>@enderror
</div>
