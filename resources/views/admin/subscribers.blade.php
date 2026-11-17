@extends('layouts.admin', ['title' => 'Subscribers'])
@section('content')
<div class="page-h"><h1>Newsletter subscribers</h1><a class="btn btn-ghost" href="{{ route('admin.subscribers.export') }}"><i class="bi bi-download"></i>Export CSV</a></div>
<div class="card">
    <form class="filters" method="GET"><x-field name="search" label="Search" :value="request('search')" placeholder="Email" /><button class="btn" type="submit"><i class="bi bi-search"></i>Search</button></form>
    <div class="table-wrap"><table class="table"><thead><tr><th>Email</th><th>Subscribed</th><th></th></tr></thead><tbody>
    @forelse ($rows as $s)<tr><td>{{ $s->email }}</td><td>{{ fmt_dt($s->created_at) }}</td><td class="right"><form method="POST" action="{{ route('admin.subscriber.destroy', $s) }}" onsubmit="return confirm('Remove this subscriber?')">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" type="submit"><i class="bi bi-trash"></i></button></form></td></tr>
    @empty<tr><td colspan="3"><x-empty icon="bi-megaphone" text="No subscribers yet" /></td></tr>@endforelse</tbody></table></div>{{ $rows->links() }}</div>
@endsection
