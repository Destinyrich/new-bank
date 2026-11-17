@extends('layouts.user', ['title' => __('Profile')])
@section('content')
@php $u = auth()->user(); @endphp
<div class="page-h"><div><h1>{{ __('Profile') }}</h1><p>{{ __('Keep your contact details current.') }}</p></div></div>
<div class="split">
    <form class="card" method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-h"><h3>{{ __('Your details') }}</h3></div>
        <div class="card-b">
            <div class="flex items-center gap-2 mb-2">
                <span class="avatar lg">@if ($u->avatar_url)<img src="{{ $u->avatar_url }}" alt="">@else{{ $u->initials }}@endif</span>
                <x-field name="image" type="file" label="Change photo" accept="image/*" class="grow" style="margin:0" />
            </div>
            <div class="form-grid">
                <x-field name="firstname" label="First name" :value="$u->firstname" required />
                <x-field name="lastname" label="Last name" :value="$u->lastname" required />
                <x-field name="state" label="State / region" :value="$u->state" />
                <x-field name="city" label="City" :value="$u->city" required />
                <x-field name="zip" label="Postal code" :value="$u->zip" required />
                <x-field name="address" label="Address" :value="$u->address" required />
            </div>
            <button class="btn" type="submit">{{ __('Save changes') }}</button>
        </div>
    </form>
    <div class="card">
        <div class="card-h"><h3>{{ __('Account') }}</h3></div>
        <dl class="kv card-b">
            <dt>{{ __('Account number') }}</dt><dd>{{ $u->account_number }}</dd>
            <dt>{{ __('Username') }}</dt><dd>{{ $u->username }}</dd>
            <dt>{{ __('Email') }}</dt><dd>{{ $u->email }}</dd>
            <dt>{{ __('Mobile') }}</dt><dd>{{ $u->mobile ?: '—' }}</dd>
            <dt>{{ __('Country') }}</dt><dd>{{ $u->country ?: '—' }}</dd>
            <dt>{{ __('Date of birth') }}</dt><dd>{{ $u->dob ? fmt_date($u->dob) : '—' }}</dd>
            <dt>{{ __('National ID') }}</dt><dd>{{ $u->national_id ?: '—' }}</dd>
            <dt>{{ __('Identity check') }}</dt><dd>{!! badge('active', $u->kyc_verified) !!}</dd>
            <dt>{{ __('Member since') }}</dt><dd>{{ fmt_date($u->created_at) }}</dd>
        </dl>
        <div class="card-f small muted">{{ __('To change your email, mobile number or country, contact support.') }}</div>
    </div>
</div>
@endsection
