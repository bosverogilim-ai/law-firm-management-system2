@extends('layouts.admin')
@section('title', 'Site Settings')
@section('heading', 'Site Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @foreach($settingGroups as $group => $items)
        <div class="panel">
            <div class="panel-head"><h2 style="text-transform:capitalize">{{ $group }}</h2></div>
            <div class="panel-body">
                <div class="form-grid">
                    @foreach($items as $setting)
                        <div class="form-row">
                            <label>{{ Str::headline($setting->key) }}</label>
                            @if($setting->type==='image')
                                <input type="file" name="{{ $setting->key }}" accept="image/*">
                                @if($setting->value)<img src="{{ media_url($setting->value) }}" class="preview-img" alt="">@endif
                            @elseif($setting->type==='textarea')
                                <textarea name="settings[{{ $setting->key }}]">{{ $setting->value }}</textarea>
                            @else
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
    <button type="submit" class="btn btn-primary"><i class="ti-check"></i> Save Settings</button>
</form>
@endsection
