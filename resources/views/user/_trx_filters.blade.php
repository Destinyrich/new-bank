<x-field name="search" label="Transaction ID" :value="request('search')" />
<x-select name="trx_type" label="Type"><option value="">{{ __('All') }}</option><option value="+" @selected(request('trx_type') === '+')>{{ __('Money in') }}</option><option value="-" @selected(request('trx_type') === '-')>{{ __('Money out') }}</option></x-select>
<x-select name="remark" label="Category"><option value="">{{ __('All') }}</option>@foreach (remarks() as $k => $v)<option value="{{ $k }}" @selected(request('remark') === $k)>{{ __($v) }}</option>@endforeach</x-select>
<x-field name="date_from" type="date" label="From" :value="request('date_from')" />
<x-field name="date_to" type="date" label="To" :value="request('date_to')" />
