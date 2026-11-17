<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($title) ? $title . ' · ' : '' }}{{ setting('site_name', 'Online Bank') }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('assets/css/icons.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
<script defer src="{{ asset('assets/js/alpine.min.js') }}"></script>
