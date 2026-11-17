<div class="field">
    <span class="label">{{ __('Confirm with') }}</span>
    <div class="seg" role="radiogroup">
        @php($m = old('auth_mode', 'pin'))
        <label><input type="radio" name="auth_mode" value="pin" @checked($m === 'pin')><span><i class="bi bi-shield-lock"></i> {{ __('Transaction PIN') }}</span></label>
        <label><input type="radio" name="auth_mode" value="email" @checked($m === 'email')><span><i class="bi bi-envelope"></i> {{ __('Email code') }}</span></label>
        <label><input type="radio" name="auth_mode" value="sms" @checked($m === 'sms')><span><i class="bi bi-chat-dots"></i> {{ __('SMS code') }}</span></label>
    </div>
    @error('auth_mode')<div class="err">{{ $message }}</div>@enderror
</div>
