@extends('layouts.admin', ['title' => 'Tickets'])
@section('content')
<div class="page-h"><h1>Support tickets</h1></div>
<div class="pills">@foreach (['all' => 'All', 'open' => 'Needs reply', 'answered' => 'Answered', 'closed' => 'Closed'] as $k => $v)<a href="{{ route('admin.tickets', $k) }}" @class(['on' => $status === $k])>{{ $v }}</a>@endforeach</div>
<div class="card">
    <form class="filters" method="GET"><x-field name="search" label="Search" :value="request('search')" placeholder="Ticket no. or subject" /><button class="btn" type="submit"><i class="bi bi-search"></i>Search</button></form>
    <div class="table-wrap"><table class="table"><thead><tr><th>Subject</th><th>Customer</th><th>Status</th><th>Priority</th><th>Last activity</th><th></th></tr></thead><tbody>
    @forelse ($tickets as $t)<tr><td><a href="{{ route('admin.ticket', $t) }}"><b>[#{{ $t->ticket_no }}] {{ $t->subject }}</b></a></td><td><a href="{{ route('admin.users.show', $t->user_id) }}">{{ $t->user->username }}</a></td><td>{{ badge('ticket', $t->status) }}</td><td>{{ badge('priority', $t->priority) }}</td><td>{{ fmt_dt($t->last_reply_at) }}</td><td class="right"><a class="btn btn-ghost btn-sm" href="{{ route('admin.ticket', $t) }}">Open</a></td></tr>
    @empty<tr><td colspan="6"><x-empty icon="bi-life-preserver" text="No tickets found" /></td></tr>@endforelse</tbody></table></div>{{ $tickets->links() }}</div>
@endsection
