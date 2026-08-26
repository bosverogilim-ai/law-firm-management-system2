@extends('layouts.client')
@section('title', 'Documents')
@section('heading', 'My Documents')

@section('content')
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Upload Document</h2></div><div class="panel-body">
        <form method="POST" action="{{ route('client.documents.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row"><label>Title *</label><input type="text" name="title" required></div>
            <div class="form-row"><label>File *</label><input type="file" name="file" required></div>
            <div class="help">Accepted: PDF, DOC, DOCX, JPG, PNG (max 10MB)</div>
            <button class="btn btn-primary" style="margin-top:12px"><i class="ti-upload"></i> Upload</button>
        </form>
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Your Documents</h2></div>
        <table class="table"><tbody>
        @forelse($documents as $doc)
            <tr><td><i class="ti-file"></i> {{ $doc->title }}<br><small>{{ $doc->created_at->format('M d, Y') }}</small></td><td style="text-align:right"><a href="{{ route('client.documents.download',$doc) }}" class="btn btn-light btn-sm">Download</a></td></tr>
        @empty<tr><td class="empty">No documents</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
{{ $documents->links() }}
@endsection
