@extends('layouts.admin', ['title' => $message->subject])
@section('content')
<div class="page-h"><div><h1>{{ $message->subject }}</h1><p>{{ $message->name }} &lt;{{ $message->email }}&gt; · {{ fmt_dt($message->created_at) }}</p></div>
    <div class="flex gap-1"><a class="btn btn-ghost" href="{{ route('admin.messages') }}"><i class="bi bi-arrow-left"></i>Back</a>
    <form method="POST" action="{{ route('admin.message.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form></div></div>
<div class="chat" style="max-width:860px">
    <div class="msg"><div class="by">{{ $message->name }}<span>{{ fmt_dt($message->created_at) }}</span></div><p>{{ $message->message }}</p></div>
    @if ($message->reply)<div class="msg staff"><div class="by">Your reply<span>{{ fmt_dt($message->updated_at) }}</span></div><p>{{ $message->reply }}</p></div>@endif
    <form class="card" method="POST" action="{{ route('admin.message.reply', $message) }}">@csrf<div class="card-b"><x-textarea name="reply" label="Reply by email" rows="5" required /><button class="btn" type="submit">Send reply</button></div></form>
</div>
@endsection
