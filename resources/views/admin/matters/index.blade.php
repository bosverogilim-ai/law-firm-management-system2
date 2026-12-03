@extends('layouts.admin')
@section('title', 'Dava ve Dosyalar')
@section('heading', 'Dava ve Dosyalar')

@section('content')
<div class="page-head"><h1>Dava ve Dosyalar</h1>
    <div class="toolbar">
        <form method="get" class="search-box"><input type="text" name="q" value="{{ request('q') }}" placeholder="Dosya ara..."></form>
        <a href="{{ route('admin.matters.create') }}" class="btn btn-primary"><i class="ti-plus"></i> Yeni Dava / Dosya</a>
    </div>
</div>
<div class="toolbar" style="margin-bottom:16px">
    <a href="{{ route('admin.matters.index') }}" class="btn btn-sm {{ !request('status')?'btn-navy':'btn-light' }}">Tümü</a>
    @foreach($statuses as $k=>$v)
        <a href="{{ route('admin.matters.index',['status'=>$k]) }}" class="btn btn-sm {{ request('status')===$k?'btn-navy':'btn-light' }}">{{ match($k){'open'=>'Açık','active'=>'Aktif','in_progress'=>'Devam Ediyor','pending'=>'Beklemede','on_hold'=>'Askıda','closed'=>'Kapalı','archived'=>'Arşivlendi',default=>$v} }}</a>
    @endforeach
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Dosya No</th><th>Konu</th><th>Müvekkil</th><th>Çalışma Alanı</th><th>Sorumlu Avukat</th><th>Öncelik</th><th>Durum</th></tr></thead>
        <tbody>
        @forelse($matters as $m)
            <tr>
                <td><a href="{{ route('admin.matters.show',$m) }}"><strong>{{ $m->matter_ref }}</strong></a></td>
                <td>{{ Str::limit($m->title,32) }}</td>
                <td>{{ $m->client?->name }}</td>
                <td>{{ $m->practiceArea?->title ?? '—' }}</td>
                <td>{{ $m->leadLawyer?->name ?? '—' }}</td>
                <td><span class="badge badge-{{ in_array($m->priority,['high','urgent'])?'red':'amber' }}">{{ match($m->priority){'urgent'=>'Acil','high'=>'Yüksek','medium'=>'Orta','low'=>'Düşük',default=>ucfirst($m->priority)} }}</span></td>
                <td><span class="badge badge-blue">{{ match($m->status){'open'=>'Açık','active'=>'Aktif','in_progress'=>'Devam Ediyor','pending'=>'Beklemede','on_hold'=>'Askıda','closed'=>'Kapalı','archived'=>'Arşivlendi',default=>($statuses[$m->status] ?? Str::headline($m->status))} }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-folder"></i>Henüz kayıtlı dava veya dosya bulunmuyor</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $matters->links() }}
@endsection
