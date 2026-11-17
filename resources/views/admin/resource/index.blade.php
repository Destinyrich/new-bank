@extends('layouts.admin', ['title' => $cfg['title']])
@section('content')
<div class="page-h"><div><h1>{{ $cfg['title'] }}</h1></div>@unless (! empty($cfg['no_create']))<a class="btn" href="{{ route('admin.resource.create', $cfg['key']) }}"><i class="bi bi-plus-lg"></i>Add {{ $cfg['singular'] }}</a>@endunless</div>
<div class="card"><div class="table-wrap"><table class="table"><thead><tr>@foreach ($cfg['columns'] as $c)<th>{{ $c[1] }}</th>@endforeach<th></th></tr></thead><tbody>
@forelse ($rows as $r)
<tr>@foreach ($cfg['columns'] as $c)
    @php $v = data_get($r, $c[0]); $fmt = $c[2] ?? 'text'; @endphp
    <td>@switch($fmt)
        @case('money'){{ money($v) }}@break
        @case('percent'){{ $v + 0 }}%@break
        @case('days'){{ $v }} days@break
        @case('active'){{ badge('active', $v) }}@break
        @case('yesno'){{ $v ? 'Yes' : 'No' }}@break
        @case('date'){{ fmt_date($v) }}@break
        @default{{ \Illuminate\Support\Str::limit((string) $v, 70) }}
    @endswitch</td>
@endforeach
<td class="right nowrap"><a class="btn btn-ghost btn-sm" href="{{ route('admin.resource.edit', [$cfg['key'], $r->id]) }}"><i class="bi bi-pencil"></i> Edit</a>
    @unless (! empty($cfg['no_delete']))<form method="POST" action="{{ route('admin.resource.destroy', [$cfg['key'], $r->id]) }}" style="display:inline" onsubmit="return confirm('Delete this {{ $cfg['singular'] }}?')">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" type="submit" aria-label="Delete"><i class="bi bi-trash"></i></button></form>@endunless</td></tr>
@empty<tr><td colspan="{{ count($cfg['columns']) + 1 }}"><x-empty icon="bi-inbox" text="Nothing here yet" /></td></tr>@endforelse</tbody></table></div>{{ $rows->links() }}</div>
@endsection
