@extends('layouts.admin', ['title' => 'My profile'])
@section('content')
<div class="page-h"><h1>My profile</h1></div>
<form class="card" style="max-width:560px" method="POST" action="{{ route('admin.profile.update') }}">@csrf
    <div class="card-b"><x-field name="name" label="Name" :value="auth('admin')->user()->name" required /><x-field name="email" type="email" label="Email" :value="auth('admin')->user()->email" required />
        <h3 class="mt-3">Change password</h3><p class="small muted">Leave blank to keep your current password.</p>
        <x-field name="current_password" type="password" label="Current password" autocomplete="current-password" /><x-field name="password" type="password" label="New password" autocomplete="new-password" /><x-field name="password_confirmation" type="password" label="Confirm new password" autocomplete="new-password" />
        <button class="btn" type="submit">Save</button></div>
</form>
@endsection
