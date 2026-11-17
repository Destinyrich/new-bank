@extends('layouts.user', ['title' => __('New ticket')])
@section('content')
<div class="page-h"><h1>{{ __('Open a support ticket') }}</h1><a class="btn btn-ghost" href="{{ route('user.tickets.index') }}"><i class="bi bi-arrow-left"></i>{{ __('Back') }}</a></div>
<form class="card" style="max-width:760px" method="POST" action="{{ route('user.tickets.store') }}" enctype="multipart/form-data">@csrf
    <div class="card-b form-grid">
        <x-field name="subject" label="Subject" required />
        <x-select name="priority" label="Priority" required>@foreach ([1 => 'Low', 2 => 'Medium', 3 => 'High'] as $k => $v)<option value="{{ $k }}" @selected(old('priority', 2) == $k)>{{ __($v) }}</option>@endforeach</x-select>
        <x-textarea name="message" label="How can we help?" rows="7" class="full" required />
        <div class="full field"><label for="f-attachments">{{ __('Attachments') }}</label><input class="input" id="f-attachments" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"><div class="help">{{ __('Up to 5 files (JPG, PNG, PDF, DOC), 5 MB each.') }}</div>@error('attachments.*')<div class="err">{{ $message }}</div>@enderror @error('attachments')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="full"><button class="btn" type="submit">{{ __('Submit ticket') }}</button></div>
    </div>
</form>
@endsection
