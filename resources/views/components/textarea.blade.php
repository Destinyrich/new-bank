@props(['name', 'label' => null, 'value' => null, 'help' => null, 'required' => false, 'rows' => 4])
<div {{ $attributes->only('class')->merge(['class' => 'field']) }}>
    @if ($label)<label for="f-{{ $name }}">{{ __($label) }}@if ($required) <span class="muted">*</span>@endif</label>@endif
    <textarea class="textarea" id="f-{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) {{ $attributes->except('class') }}>{{ old($name, $value) }}</textarea>
    @if ($help)<div class="help">{{ $help }}</div>@endif
    @error($name)<div class="err">{{ $message }}</div>@enderror
</div>
