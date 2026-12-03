@extends('layouts.admin')
@section('title', 'Evrak ve Şablon Arşivi')
@section('heading', 'Evrak ve Şablon Arşivi')

@section('content')
<div class="page-head"><h1>Evrak ve Şablon Arşivi</h1>
    <button class="btn btn-primary" onclick="document.getElementById('upDoc').style.display='block'"><i class="ti-upload"></i> Evrak Ekle</button>
</div>

<div id="upDoc" class="panel" style="display:none"><div class="panel-body">
    <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-row"><label>Evrak Başlığı *</label><input type="text" name="title" required></div>
            <div class="form-row"><label>Evrak Türü</label><select name="type"><option value="general">Genel Evrak</option><option value="template">Hukuki Şablon / Dilekçe</option><option value="precedent">Emsal Karar / İçtihat</option></select></div>
            <div class="form-row"><label>Kategori</label><input type="text" name="category"></div>
            <div class="form-row"><label>İlgili Dava / Dosya</label><select name="matter_id"><option value="">—</option>@foreach($matters as $id=>$t)<option value="{{ $id }}">{{ $t }}</option>@endforeach</select></div>
        </div>
        <div class="form-row"><label>Dosya *</label><input type="file" name="file" required></div>
        <button class="btn btn-primary btn-sm">Yükle</button>
    </form>
</div></div>

<div class="toolbar" style="margin-bottom:16px">
    <a href="{{ route('admin.documents.index') }}" class="btn btn-sm {{ $filter==='all'?'btn-navy':'btn-light' }}">Tümü ({{ $counts['all'] }})</a>
    <a href="{{ route('admin.documents.index',['filter'=>'templates']) }}" class="btn btn-sm {{ $filter==='templates'?'btn-navy':'btn-light' }}">Şablonlar ({{ $counts['templates'] }})</a>
    <a href="{{ route('admin.documents.index',['filter'=>'precedents']) }}" class="btn btn-sm {{ $filter==='precedents'?'btn-navy':'btn-light' }}">Emsal Kararlar ({{ $counts['precedents'] }})</a>
    <form method="get" class="search-box"><input type="hidden" name="filter" value="{{ $filter }}"><input type="text" name="q" value="{{ request('q') }}" placeholder="Evrak ara..."></form>
</div>

<div class="panel">
    <table class="table">
        <thead><tr><th>Evrak Başlığı</th><th>Tür</th><th>Dosya No</th><th>Yükleyen</th><th>Tarih</th><th></th></tr></thead>
        <tbody>
        @forelse($documents as $doc)
            <tr>
                <td><i class="ti-file"></i> <strong>{{ $doc->title }}</strong></td>
                <td>
                    @if($doc->is_template)<span class="badge badge-blue">Şablon</span>
                    @elseif($doc->is_precedent)<span class="badge badge-amber">Emsal</span>
                    @else<span class="badge badge-gray">{{ ucfirst($doc->category ?? 'Genel') }}</span>@endif
                </td>
                <td>{{ $doc->matter?->matter_ref ?? '—' }}</td>
                <td>{{ $doc->uploader?->name ?? '—' }}</td>
                <td>{{ $doc->created_at->format('d.m.Y') }} <small style="color:#8a91a5">v{{ $doc->version }}</small></td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.documents.history',$doc) }}" class="btn btn-light btn-sm"><i class="ti-time"></i> Sürüm Geçmişi</a>
                    <a href="{{ route('admin.documents.download',$doc) }}" class="btn btn-light btn-sm">İndir</a>
                    <form method="POST" action="{{ route('admin.documents.destroy',$doc) }}" style="display:inline" onsubmit="return confirm('Bu evrağı silmek istediğinize emin misiniz?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-files"></i>Arşivde henüz kayıtlı evrak bulunmuyor</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $documents->links() }}
@endsection
