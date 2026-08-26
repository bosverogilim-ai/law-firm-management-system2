@extends('layouts.admin')
@section('title', ($mode==='create'?'New ':'Edit ').$singular)
@section('heading', ($mode==='create'?'New ':'Edit ').$singular)

@section('content')
<div class="page-head">
    <h1>{{ $mode==='create'?'New ':'Edit ' }}{{ $singular }}</h1>
    <a href="{{ route('admin.'.$route.'.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>

<div class="panel">
    <div class="panel-body">
        <form method="POST"
              action="{{ $mode==='create' ? route('admin.'.$route.'.store') : route('admin.'.$route.'.update', $record) }}"
              enctype="multipart/form-data">
            @csrf
            @if($mode!=='create') @method('PUT') @endif

            @foreach($fields as $field)
                @php
                    $name = $field['name'];
                    $type = $field['type'] ?? 'text';
                    $current = old($name, data_get($record, $name));
                    // Format Carbon datetime values for <input type="datetime-local">.
                    if ($type === 'datetime-local' && $current instanceof \Carbon\Carbon) {
                        $current = $current->format('Y-m-d\TH:i');
                    }
                    // Tags array → comma-separated text for the input.
                    if ($name === 'tags' && is_array($current)) {
                        $current = implode(', ', $current);
                    }
                @endphp

                @if($type==='checkbox')
                    <div class="form-row">
                        <label class="check">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1" {{ $current ? 'checked':'' }}>
                            {{ $field['label'] }}
                        </label>
                    </div>
                @elseif($type==='textarea')
                    <div class="form-row">
                        <label>{{ $field['label'] }}</label>
                        <textarea name="{{ $name }}">{{ $current }}</textarea>
                    </div>
                @elseif($type==='wysiwyg')
                    <div class="form-row">
                        <label>{{ $field['label'] }}</label>
                        <textarea name="{{ $name }}" style="min-height:200px">{{ $current }}</textarea>
                        <div class="help">You can use basic HTML for formatting.</div>
                    </div>
                @elseif($type==='select')
                    <div class="form-row">
                        <label>{{ $field['label'] }}</label>
                        <select name="{{ $name }}">
                            <option value="">— Select —</option>
                            @foreach(($field['options'] ?? []) as $k=>$v)
                                <option value="{{ $k }}" {{ (string)$current===(string)$k ? 'selected':'' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif($type==='multiselect')
                    <div class="form-row">
                        <label>{{ $field['label'] }}</label>
                        @php($selected = old($name, $record->exists ? $record->{Str::camel($name)}()->pluck('practice_areas.id')->all() : []))
                        <select name="{{ $name }}[]" multiple size="5">
                            @foreach(($field['options'] ?? []) as $k=>$v)
                                <option value="{{ $k }}" {{ in_array($k, (array)$selected) ? 'selected':'' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                        <div class="help">Hold Ctrl/Cmd to select multiple.</div>
                    </div>
                @elseif($type==='image' || $type==='file')
                    <div class="form-row">
                        <label>{{ $field['label'] }}</label>
                        <input type="file" name="{{ $name }}" {{ $type==='image'?'accept=image/*':'' }}>
                        @if($type==='image' && $current)
                            <img src="{{ media_url($current) }}" class="preview-img" alt="">
                        @endif
                    </div>
                @else
                    <div class="form-row">
                        <label>{{ $field['label'] }}</label>
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ $current }}">
                    </div>
                @endif
            @endforeach

            <div style="margin-top:10px">
                <button type="submit" class="btn btn-primary"><i class="ti-check"></i> Save {{ $singular }}</button>
                <a href="{{ route('admin.'.$route.'.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
