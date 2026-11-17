@extends('layouts.admin', ['title' => 'Contact inbox'])
@section('content')
<div class="page-h"><h1>Contact inbox</h1></div>
<div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>From</th><th>Subject</th><th>Received</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($messages as $m)<tr @style(['font-weight:600' => ! $m->is_read])><td>{{ $m->name }}<div class="small muted" style="font-weight:400">{{ $m->email }}</div></td><td><a href="{{ route('admin.message', $m) }}">{{ $m->subject }}</a></td><td>{{ fmt_dt($m->created_at) }}</td>
    <td>@if ($m->reply)<span class="badge badge-ok">Replied</span>@elseif ($m->is_read)<span class="badge badge-muted">Read</span>@else<span class="badge badge-warn">New</span>@endif</td><td class="right"><a class="btn btn-ghost btn-sm" href="{{ route('admin.message', $m) }}">Open</a></td></tr>
@empty<tr><td colspan="5"><x-empty icon="bi-envelope" text="The inbox is empty" /></td></tr>@endforelse</tbody></table></div>{{ $messages->links() }}</div>
@endsection
