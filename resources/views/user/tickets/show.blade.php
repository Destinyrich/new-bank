@extends('layouts.user', ['title' => '#' . $ticket->ticket_no])
@section('content')
<div class="page-h"><div><h1>[#{{ $ticket->ticket_no }}] {{ $ticket->subject }}</h1><p>{{ badge('ticket', $ticket->status) }} {{ badge('priority', $ticket->priority) }}</p></div>
    <div class="flex gap-1"><a class="btn btn-ghost" href="{{ route('user.tickets.index') }}"><i class="bi bi-arrow-left"></i>{{ __('Back') }}</a>
    @if ($ticket->status != 3)<form method="POST" action="{{ route('user.tickets.close', $ticket) }}" onsubmit="return confirm(@js(__('Close this ticket?')))">@csrf<button class="btn btn-danger" type="submit">{{ __('Close ticket') }}</button></form>@endif</div></div>
<div class="chat" style="max-width:860px">
    @foreach ($ticket->messages as $m)
    <div class="msg {{ $m->admin_id ? 'staff' : '' }}"><div class="by">{{ $m->admin_id ? ($m->admin->name ?? __('Support')) . ' · ' . __('Staff') : auth()->user()->name }}<span>{{ fmt_dt($m->created_at) }}</span></div><p>{{ $m->message }}</p>
        @if ($m->attachments)<div class="small mt-1">@foreach ($m->attachments as $i => $f)<a href="{{ route('user.tickets.download', [$m, $i]) }}"><i class="bi bi-paperclip"></i>{{ $f['name'] }}</a> @endforeach</div>@endif</div>
    @endforeach
    @if ($ticket->status != 3)
    <form class="card" method="POST" action="{{ route('user.tickets.reply', $ticket) }}" enctype="multipart/form-data">@csrf
        <div class="card-b"><x-textarea name="message" label="Your reply" rows="4" required />
            <div class="field"><label for="f-attachments">{{ __('Attachments') }}</label><input class="input" id="f-attachments" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">@error('attachments.*')<div class="err">{{ $message }}</div>@enderror</div>
            <button class="btn" type="submit">{{ __('Send reply') }}</button></div></form>
    @else<div class="alert alert-info"><i class="bi bi-lock"></i><div>{{ __('This ticket is closed. Open a new ticket if you need more help.') }}</div></div>@endif
</div>
@endsection
