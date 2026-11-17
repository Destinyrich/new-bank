@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'help' => null, 'required' => false, 'prefix' => null, 'suffix' => null])
@php($isPassword = $type === 'password')
<div {{ $attributes->only('class')->merge(['class' => 'field']) }}>
    @if ($label)<label for="f-{{ $name }}">{{ __($label) }}@if ($required) <span class="muted">*</span>@endif</label>@endif
    @if ($prefix || $suffix || $isPassword)<div class="input-group" @if($isPassword) style="position: relative;" @endif>@endif
    @if ($prefix)<span class="addon">{{ $prefix }}</span>@endif
    <input class="input" id="f-{{ $name }}" type="{{ $type }}" name="{{ $name }}"
        @if (! $isPassword && $type !== 'file') value="{{ old($name, $value) }}" @endif
        @required($required)
        @if ($isPassword && ! $suffix) style="padding-right: 2.5rem;" @endif
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" {{ $attributes->except('class') }}>
    @if ($isPassword)
        <button type="button" class="pw-toggle" aria-label="{{ __('Toggle visibility') }}"
            onclick="const i=document.getElementById('f-{{ $name }}'),ic=this.querySelector('i');i.type=i.type==='password'?'text':'password';ic.classList.toggle('bi-eye');ic.classList.toggle('bi-eye-slash');"
            style="{{ $suffix ? 'background:none;border:0;padding:0 .65rem;cursor:pointer;color:inherit;' : 'position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:0;padding:0;cursor:pointer;color:inherit;opacity:.7;' }}">
            <i class="bi bi-eye"></i>
        </button>
    @endif
    @if ($suffix)<span class="addon">{{ $suffix }}</span>@endif
    @if ($prefix || $suffix || $isPassword)</div>@endif
    @if ($help)<div class="help">{{ __($help) }}</div>@endif
    @error($name)<div class="err">{{ $message }}</div>@enderror
</div>
