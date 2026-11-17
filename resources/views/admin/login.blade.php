<!doctype html>
<html lang="en" class="admin"><head>@include('partials.head', ['title' => 'Admin sign in'])</head>
<body>
<div class="auth">
    <aside class="auth-art" style="background:linear-gradient(160deg,#1E2A27,#101816)">
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="">{{ setting('site_name', 'Online Bank') }}</a>
        <div><h2>Back office</h2><p>Approve payments, review loans, answer customers.</p></div>
        <span class="small" style="color:#8DA39B">Authorised staff only. Activity is logged.</span>
    </aside>
    <section class="auth-form"><div class="auth-box">
        @include('partials.flash')
        <h1>Administrator sign in</h1>
        <form method="POST" action="{{ route('admin.login.post') }}" class="mt-2">@csrf
            <x-field name="username" label="Username or email" autofocus required />
            <x-field name="password" type="password" label="Password" autocomplete="current-password" required />
            <label class="check mb-2"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="btn btn-block" type="submit">Sign in</button>
        </form>
    </div></section>
</div></body></html>
