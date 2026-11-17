@extends('layouts.user', ['title' => __('Support')])
@section('content')
<div class="page-h"><div><h1>{{ __('Support tickets') }}</h1><p>{{ __('Ask us anything. We reply here and by email.') }}</p></div><a class="btn" href="{{ route('user.tickets.create') }}"><i class="bi bi-plus-lg"></i>{{ __('New ticket') }}</a></div>
<div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>{{ __('Subject') }}</th><th>{{ __('Status') }}</th><th>{{ __('Priority') }}</th><th>{{ __('Last reply') }}</th><th></th></tr></thead><tbody>
@forelse ($tickets as $t)
    <tr><td><a href="{{ route('user.tickets.show', $t) }}"><b>[#{{ $t->ticket_no }}] {{ $t->subject }}</b></a></td><td>{{ badge('ticket', $t->status) }}</td><td>{{ badge('priority', $t->priority) }}</td><td>{{ fmt_dt($t->last_reply_at) }}</td><td class="right"><a class="btn btn-ghost btn-sm" href="{{ route('user.tickets.show', $t) }}">{{ __('Open') }}</a></td></tr>
@empty<tr><td colspan="5"><x-empty icon="bi-life-preserver" text="You have no tickets" /></td></tr>@endforelse</tbody></table></div>{{ $tickets->links() }}</div>
@endsection
