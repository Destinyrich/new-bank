@extends('layouts.auth', ['title' => __('Complete your profile')])
@section('content')
<h1>{{ __('One last step, :n', ['n' => auth()->user()->firstname]) }}</h1>
<p class="muted">{{ __('We need a few details before you can use your account. This is only asked once.') }}</p>
<form method="POST" action="{{ route('user.profile.complete.post') }}" enctype="multipart/form-data" class="mt-2">@csrf
    <div class="form-grid">
        <x-select name="country" label="Country" class="full" required>
            <option value="">{{ __('Select…') }}</option>
            @foreach (countries() as $c)<option @selected(old('country') === $c)>{{ $c }}</option>@endforeach
        </x-select>
        <x-field name="mobile" label="Mobile number" help="With country code, e.g. +2348012345678" autocomplete="tel" required />
        <x-field name="dob" type="date" label="Date of birth" autocomplete="bday" required />
        <x-field name="national_id" label="National ID number" class="full" required />
        <x-field name="address" label="Address" class="full" autocomplete="street-address" required />
        <x-field name="city" label="City" required />
        <x-field name="state" label="State / region" />
        <x-field name="zip" label="Postal code" required />
        <x-field name="image" type="file" label="Profile photo (optional)" accept="image/*" />
    </div>
    <button class="btn btn-block" type="submit">{{ __('Save and continue') }}</button>
</form>
<p class="center mt-3"><x-logout>{{ __('Sign out') }}</x-logout></p>
@endsection
