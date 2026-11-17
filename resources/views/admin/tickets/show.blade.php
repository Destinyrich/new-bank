@extends('layouts.admin', ['title' => '#' . $ticket->ticket_no])
@section('content')
<div class="page-h"><div><h1>[#{{ $ticket->ticket_no }}] {{ $ticket->subject }}</h1><p>{{ badge('ticket', $ticket->status) }} {{ badge('priority', $ticket->priority) }} · <a href="{{ route('admin.users.show', $ticket->user_id) }}">{{ $ticket->user->name }}</a></p></div>
    <div class="flex gap-1"><a class="btn btn-ghost" href="{{ route('admin.tickets') }}"><i class="bi bi-arrow-left"></i>Back</a>@if ($ticket->status != 3)<form method="POST" action="{{ route('admin.ticket.close', $ticket) }}" onsubmit="return confirm('Close this ticket?')">@csrf<button class="btn btn-danger" type="submit">Close ticket</button></form>@endif</div></div>
<div class="chat" style="max-width:860px">
    @foreach ($ticket->messages as $m)
    <div class="msg {{ $m->admin_id ? 'staff' : '' }}"><div class="by">{{ $m->admin_id ? ($m->admin->name ?? 'Staff') . ' · Staff' : $ticket->user->name }}<span>{{ fmt_dt($m->created_at) }}</span></div><p>{{ $m->message }}</p>
        @if ($m->attachments)<div class="small mt-1">@foreach ($m->attachments as $i => $f)<a href="{{ route('admin.ticket.download', [$m, $i]) }}"><i class="bi bi-paperclip"></i>{{ $f['name'] }}</a> @endforeach</div>@endif</div>
    @endforeach
    <form class="card" method="POST" action="{{ route('admin.ticket.reply', $ticket) }}">@csrf<div class="card-b"><x-textarea name="message" label="Reply to customer" rows="5" required /><button class="btn" type="submit">Send reply</button></div></form>
</div>
@endsection
