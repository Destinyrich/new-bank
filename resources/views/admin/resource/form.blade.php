@php $editing = $row->exists; @endphp
@extends('layouts.admin', ['title' => ($editing ? 'Edit ' : 'Add ') . $cfg['singular']])
@section('content')
<div class="page-h"><h1>{{ $editing ? 'Edit' : 'Add' }} {{ $cfg['singular'] }}</h1><a class="btn btn-ghost" href="{{ route('admin.resource.index', $cfg['key']) }}"><i class="bi bi-arrow-left"></i>Back</a></div>
<form class="card" style="max-width:760px" method="POST" action="{{ $editing ? route('admin.resource.update', [$cfg['key'], $row->id]) : route('admin.resource.store', $cfg['key']) }}">
    @csrf @if ($editing) @method('PUT') @endif
    <div class="card-b form-grid">
    @foreach ($cfg['fields'] as $name => $f)
        @php $label = $f['label'] ?? ucfirst(str_replace('_', ' ', $name)); $full = in_array($f['type'], ['textarea', 'checkbox']) || in_array($name, ['question', 'address', 'map_url']) ? 'full' : ''; @endphp
        @switch($f['type'])
            @case('textarea')<x-textarea :name="$name" :label="$label" :value="$row->$name" :rows="$f['rows'] ?? 4" :help="$f['help'] ?? null" class="full" />@break
            @case('select')
                <x-select :name="$name" :label="$label" :help="$f['help'] ?? null" :class="$full">
                    @if (isset($f['model']))@foreach ($f['model']::orderBy($f['option_label'])->get() as $o)<option value="{{ $o->id }}" @selected(old($name, $row->$name) == $o->id)>{{ $o->{$f['option_label']} }}</option>@endforeach
                    @else @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected(old($name, $row->$name) == $k)>{{ $v }}</option>@endforeach @endif
                </x-select>@break
            @case('checkbox')<div class="field full"><label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $editing ? $row->$name : true))>{{ $label }}</label></div>@break
            @case('password')<x-field :name="$name" type="password" :label="$label" :help="$f['help'] ?? null" :required="! $editing" autocomplete="new-password" />@break
            @default<x-field :name="$name" :type="$f['type']" :label="$label" :value="$row->$name" :help="$f['help'] ?? null" :step="$f['type'] === 'number' ? ($f['step'] ?? '0.01') : null" :class="$full" />
        @endswitch
    @endforeach
    </div>
    <div class="card-f"><button class="btn" type="submit">{{ $editing ? 'Save changes' : 'Create' }}</button></div>
</form>
@endsection
