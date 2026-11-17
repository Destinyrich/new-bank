<div class="lang">
    <label class="sr" for="lang-sel">{{ __('Language') }}</label>
    <select id="lang-sel" onchange="location=this.value" aria-label="{{ __('Language') }}">
        @foreach (config('bank.locales') as $code => $name)
            <option value="{{ route('locale', $code) }}" @selected(app()->getLocale() === $code)>{{ $name }}</option>
        @endforeach
    </select>
</div>
