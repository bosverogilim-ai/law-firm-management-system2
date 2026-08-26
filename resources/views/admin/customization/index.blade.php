@extends('layouts.admin')
@section('title', 'Customization')
@section('heading', 'Customization')

@section('content')
<div class="page-head"><h1>Customization</h1></div>
<p style="color:#8a91a5;margin-top:-6px">Edit the content, images and visibility of each public page. Toggle any section on or off without touching code.</p>

<div class="stat-grid">
    @foreach($pages as $key => $meta)
        <a href="{{ route('admin.customization.edit', $key) }}" class="stat-card" style="text-decoration:none;cursor:pointer">
            <div class="ic" style="background:#111111"><i class="{{ $meta['icon'] ?? 'ti-layout' }}"></i></div>
            <div>
                <div class="v" style="font-size:18px">{{ $meta['label'] }}</div>
                <div class="l">{{ count($meta['sections']) }} editable section(s) →</div>
            </div>
        </a>
    @endforeach
</div>
@endsection
