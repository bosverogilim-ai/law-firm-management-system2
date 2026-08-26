@extends('layouts.admin')
@section('title', 'Version History')
@section('heading', 'Document Version History')

@section('content')
<div class="page-head"><h1>{{ $document->title }} <small style="color:#8a91a5">(current v{{ $document->version }})</small></h1>
    <a href="{{ route('admin.documents.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back to Repository</a>
</div>

<div class="panel"><div class="panel-head"><h2>Upload New Version</h2></div><div class="panel-body">
    <form method="POST" action="{{ route('admin.documents.version', $document) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-row"><label>New file *</label><input type="file" name="file" required></div>
            <div class="form-row"><label>Change note</label><input type="text" name="change_note" placeholder="What changed in this version?"></div>
        </div>
        <button class="btn btn-primary"><i class="ti-upload"></i> Upload as v{{ $document->version + 1 }}</button>
    </form>
</div></div>

<div class="panel"><div class="panel-head"><h2>Version Timeline</h2></div>
    <table class="table">
        <thead><tr><th>Version</th><th>Change Note</th><th>Uploaded By</th><th>Date</th><th></th></tr></thead>
        <tbody>
            <tr style="background:#f3f8ff">
                <td><span class="badge badge-green">v{{ $document->version }} (current)</span></td>
                <td>Live version</td>
                <td>{{ $document->uploader?->name ?? '—' }}</td>
                <td>{{ $document->updated_at->format('M d, Y H:i') }}</td>
                <td style="text-align:right"><a href="{{ route('admin.documents.download', $document) }}" class="btn btn-light btn-sm">Download</a></td>
            </tr>
            @forelse($document->versions as $v)
                <tr>
                    <td>v{{ $v->version }}</td>
                    <td>{{ $v->change_note }}</td>
                    <td>{{ $v->uploader?->name ?? '—' }}</td>
                    <td>{{ $v->created_at->format('M d, Y H:i') }}</td>
                    <td style="text-align:right"><a href="{{ route('admin.documents.version.download', $v) }}" class="btn btn-light btn-sm">Download</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No previous versions — this is the original upload.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
