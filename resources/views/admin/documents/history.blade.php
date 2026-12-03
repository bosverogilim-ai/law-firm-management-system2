@extends('layouts.admin')
@section('title', 'Sürüm Geçmişi')
@section('heading', 'Evrak Sürüm Geçmişi')

@section('content')
<div class="page-head"><h1>{{ $document->title }} <small style="color:#8a91a5">(güncel v{{ $document->version }})</small></h1>
    <a href="{{ route('admin.documents.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Evrak Arşivine Dön</a>
</div>

<div class="panel"><div class="panel-head"><h2>Yeni Sürüm Yükle</h2></div><div class="panel-body">
    <form method="POST" action="{{ route('admin.documents.version', $document) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-row"><label>Yeni Dosya *</label><input type="file" name="file" required></div>
            <div class="form-row"><label>Değişiklik Notu</label><input type="text" name="change_note" placeholder="Bu sürümde neler değişti?"></div>
        </div>
        <button class="btn btn-primary"><i class="ti-upload"></i> v{{ $document->version + 1 }} Olarak Yükle</button>
    </form>
</div></div>

<div class="panel"><div class="panel-head"><h2>Sürüm Zaman Çizelgesi</h2></div>
    <table class="table">
        <thead><tr><th>Sürüm</th><th>Değişiklik Notu</th><th>Yükleyen</th><th>Tarih</th><th></th></tr></thead>
        <tbody>
            <tr style="background:#f3f8ff">
                <td><span class="badge badge-green">v{{ $document->version }} (güncel)</span></td>
                <td>Aktif güncel sürüm</td>
                <td>{{ $document->uploader?->name ?? '—' }}</td>
                <td>{{ $document->updated_at->format('d.m.Y H:i') }}</td>
                <td style="text-align:right"><a href="{{ route('admin.documents.download', $document) }}" class="btn btn-light btn-sm">İndir</a></td>
            </tr>
            @forelse($document->versions as $v)
                <tr>
                    <td>v{{ $v->version }}</td>
                    <td>{{ $v->change_note }}</td>
                    <td>{{ $v->uploader?->name ?? '—' }}</td>
                    <td>{{ $v->created_at->format('d.m.Y H:i') }}</td>
                    <td style="text-align:right"><a href="{{ route('admin.documents.version.download', $v) }}" class="btn btn-light btn-sm">İndir</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Önceki sürüm bulunmuyor — bu ilk yüklenen orijinal dosyadır.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
