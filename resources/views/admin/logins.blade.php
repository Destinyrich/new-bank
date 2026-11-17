@extends('layouts.admin', ['title' => 'Login history'])
@section('content')
<div class="page-h"><h1>Customer login history</h1></div>
<div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>Customer</th><th>IP address</th><th>Browser</th><th>OS</th><th>When</th></tr></thead><tbody>
@forelse ($logins as $l)<tr><td><a href="{{ route('admin.users.show', $l->user_id) }}">{{ $l->user->username }}</a></td><td>{{ $l->ip }}</td><td>{{ $l->browser }}</td><td>{{ $l->os }}</td><td>{{ fmt_dt($l->created_at) }}</td></tr>
@empty<tr><td colspan="5"><x-empty icon="bi-clock-history" text="No sign-ins recorded yet" /></td></tr>@endforelse</tbody></table></div>{{ $logins->links() }}</div>
@endsection
