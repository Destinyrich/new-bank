<form class="filters" method="GET">
    <x-field name="search" label="Search" :value="request('search')" placeholder="Reference, user, email…" />
    @if (request()->routeIs('admin.transfers'))
        <x-select name="type" label="Type">
            <option value="">All</option>
            @foreach (['own' => 'Within bank', 'other' => 'Other bank', 'wire' => 'Wire'] as $k => $v)
                <option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>
            @endforeach
        </x-select>
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    @endif
    <button class="btn" type="submit"><i class="bi bi-search"></i>Search</button>
    @if (request()->query())<a class="btn btn-ghost" href="{{ url()->current() }}">Clear</a>@endif
</form>
