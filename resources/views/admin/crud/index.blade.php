@extends('layouts.admin')
@section('title', $plural)
@section('heading', $plural)

@section('content')
<div class="page-head">
    <h1>{{ $plural }}</h1>
    <div class="toolbar">
        <form method="get" class="search-box"><input type="text" name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($plural) }}..."></form>
        <a href="{{ route('admin.'.$route.'.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New {{ $singular }}</a>
    </div>
</div>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                @foreach($columns as $col)<th>{{ $col['label'] }}</th>@endforeach
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($records as $record)
            <tr>
                @foreach($columns as $col)
                    <td>
                        @php($val = data_get($record, $col['field']))
                        @switch($col['type'] ?? 'text')
                            @case('image')
                                @if($val)<img src="{{ media_url($val) }}" class="thumb" alt="">@else <span class="badge badge-gray">—</span>@endif
                                @break
                            @case('bool')
                                <span class="badge badge-{{ $val ? 'green':'gray' }}">{{ $val ? 'Yes':'No' }}</span>
                                @break
                            @default
                                {{ Str::limit((string) $val, 50) ?: '—' }}
                        @endswitch
                    </td>
                @endforeach
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.'.$route.'.edit', $record) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.'.$route.'.destroy', $record) }}" style="display:inline" onsubmit="return confirm('Delete this {{ strtolower($singular) }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($columns)+1 }}" class="empty"><i class="ti-folder"></i>No {{ strtolower($plural) }} yet. Create your first one.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $records->links() }}
@endsection
