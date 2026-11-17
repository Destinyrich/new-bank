<form class="filters" method="GET">
    <x-field name="search" label="{{ $label ?? 'Number' }}" :value="request('search')" />
    <x-select name="status" label="Status"><option value="">{{ __('All') }}</option>@foreach ($statuses as $k => $v)<option value="{{ $k }}" @selected(request('status') == $k)>{{ __($v) }}</option>@endforeach</x-select>
    <x-field name="date_from" type="date" label="From" :value="request('date_from')" /><x-field name="date_to" type="date" label="To" :value="request('date_to')" />
    <button class="btn" type="submit"><i class="bi bi-search"></i>{{ __('Filter') }}</button>
</form>
