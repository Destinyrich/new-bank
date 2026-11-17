@if (session('success'))<div class="alert alert-success" role="status"><i class="bi bi-check-circle"></i><div>{{ session('success') }}</div></div>@endif
@if (session('error'))<div class="alert alert-error" role="alert"><i class="bi bi-exclamation-octagon"></i><div>{{ session('error') }}</div></div>@endif
@if (session('demo_code'))<div class="alert alert-warn" role="status"><i class="bi bi-envelope-at"></i><div><b>{{ __('Demo mode') }}:</b> {{ __('your code is') }} <b class="amount" style="font-size:1.15rem;letter-spacing:.1em">{{ session('demo_code') }}</b>. {{ __('Turn this off in production by setting BANK_DEMO_OTP=false.') }}</div></div>@endif
@if ($errors->any() && ! $errors->has('identifier') && ! $errors->has('username') && ! $errors->has('code') && $errors->count() > 4)
    <div class="alert alert-error"><i class="bi bi-exclamation-octagon"></i><div>{{ __('Please fix the highlighted fields.') }}</div></div>
@endif
