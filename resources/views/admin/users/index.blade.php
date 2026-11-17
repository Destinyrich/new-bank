@extends('layouts.admin', ['title' => 'Customers'])
@section('content')
<div class="page-h"><h1>Customers</h1></div>
<div class="pills">@foreach (['all' => 'All', 'active' => 'Active', 'banned' => 'Banned', 'email-unverified' => 'Email unverified', 'mobile-unverified' => 'Mobile unverified', 'kyc-pending' => 'ID check pending', 'with-balance' => 'With balance'] as $k => $v)<a href="{{ route('admin.users', $k) }}" @class(['on' => $filter === $k])>{{ $v }}</a>@endforeach</div>
<div class="card">
    @include('admin._filters')
    <div class="table-wrap"><table class="table"><thead><tr><th>Customer</th><th>Account</th><th>Country</th><th class="num">Balance</th><th>Joined</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse ($users as $u)
    <tr><td><div class="flex items-center gap-1"><span class="avatar">@if ($u->avatar_url)<img src="{{ $u->avatar_url }}" alt="">@else{{ $u->initials }}@endif</span><div><a href="{{ route('admin.users.show', $u) }}"><b>{{ $u->name }}</b></a><div class="small muted">{{ $u->email }}</div></div></div></td>
        <td>{{ $u->account_number }}<div class="small muted">{{ $u->username }}</div></td><td>{{ $u->country ?: '—' }}</td><td class="num amount">{{ money($u->balance) }}</td><td class="nowrap">{{ fmt_date($u->created_at) }}</td>
        <td>{{ badge('user', $u->status) }}@unless ($u->ev)<div><span class="badge badge-warn">Email?</span></div>@endunless</td>
        <td class="right"><a class="btn btn-ghost btn-sm" href="{{ route('admin.users.show', $u) }}">Manage</a></td></tr>
    @empty<tr><td colspan="7"><x-empty icon="bi-people" text="No customers match" /></td></tr>@endforelse</tbody></table></div>
    {{ $users->links() }}
</div>
@endsection
