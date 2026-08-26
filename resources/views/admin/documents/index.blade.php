@extends('layouts.admin')
@section('title', 'Document Repository')
@section('heading', 'Document Repository')

@section('content')
<div class="page-head"><h1>Document Repository</h1>
    <button class="btn btn-primary" onclick="document.getElementById('upDoc').style.display='block'"><i class="ti-upload"></i> Add Document</button>
</div>

<div id="upDoc" class="panel" style="display:none"><div class="panel-body">
    <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-row"><label>Title *</label><input type="text" name="title" required></div>
            <div class="form-row"><label>Type</label><select name="type"><option value="general">General</option><option value="template">Legal Template</option><option value="precedent">Precedent</option></select></div>
            <div class="form-row"><label>Category</label><input type="text" name="category"></div>
            <div class="form-row"><label>Related Matter</label><select name="matter_id"><option value="">—</option>@foreach($matters as $id=>$t)<option value="{{ $id }}">{{ $t }}</option>@endforeach</select></div>
        </div>
        <div class="form-row"><label>File *</label><input type="file" name="file" required></div>
        <button class="btn btn-primary btn-sm">Upload</button>
    </form>
</div></div>

<div class="toolbar" style="margin-bottom:16px">
    <a href="{{ route('admin.documents.index') }}" class="btn btn-sm {{ $filter==='all'?'btn-navy':'btn-light' }}">All ({{ $counts['all'] }})</a>
    <a href="{{ route('admin.documents.index',['filter'=>'templates']) }}" class="btn btn-sm {{ $filter==='templates'?'btn-navy':'btn-light' }}">Templates ({{ $counts['templates'] }})</a>
    <a href="{{ route('admin.documents.index',['filter'=>'precedents']) }}" class="btn btn-sm {{ $filter==='precedents'?'btn-navy':'btn-light' }}">Precedents ({{ $counts['precedents'] }})</a>
    <form method="get" class="search-box"><input type="hidden" name="filter" value="{{ $filter }}"><input type="text" name="q" value="{{ request('q') }}" placeholder="Search documents..."></form>
</div>

<div class="panel">
    <table class="table">
        <thead><tr><th>Title</th><th>Type</th><th>Matter</th><th>Uploaded By</th><th>Date</th><th></th></tr></thead>
        <tbody>
        @forelse($documents as $doc)
            <tr>
                <td><i class="ti-file"></i> <strong>{{ $doc->title }}</strong></td>
                <td>
                    @if($doc->is_template)<span class="badge badge-blue">Template</span>
                    @elseif($doc->is_precedent)<span class="badge badge-amber">Precedent</span>
                    @else<span class="badge badge-gray">{{ ucfirst($doc->category ?? 'General') }}</span>@endif
                </td>
                <td>{{ $doc->matter?->matter_ref ?? '—' }}</td>
                <td>{{ $doc->uploader?->name ?? '—' }}</td>
                <td>{{ $doc->created_at->format('M d, Y') }} <small style="color:#8a91a5">v{{ $doc->version }}</small></td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.documents.history',$doc) }}" class="btn btn-light btn-sm"><i class="ti-time"></i> History</a>
                    <a href="{{ route('admin.documents.download',$doc) }}" class="btn btn-light btn-sm">Download</a>
                    <form method="POST" action="{{ route('admin.documents.destroy',$doc) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-files"></i>No documents in the repository</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $documents->links() }}
@endsection
