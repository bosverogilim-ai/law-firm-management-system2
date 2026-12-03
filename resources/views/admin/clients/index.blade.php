@extends('layouts.admin')
@section('title', 'Müvekkiller')
@section('heading', 'Müvekkiller')

@section('content')
<div class="page-head"><h1>Müvekkiller</h1>
    <div class="toolbar">
        <form method="get" class="search-box"><input type="text" name="q" value="{{ request('q') }}" placeholder="Müvekkil ara..."></form>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary"><i class="ti-plus"></i> Yeni Müvekkil</a>
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Müvekkil No</th><th>Ad Soyad / Ünvan</th><th>Tür</th><th>İletişim</th><th>Dosya Sayısı</th><th>Durum</th><th></th></tr></thead>
        <tbody>
        @forelse($clients as $c)
            <tr>
                <td>{{ $c->client_ref }}</td>
                <td><a href="{{ route('admin.clients.show',$c) }}"><strong>{{ $c->name }}</strong></a></td>
                <td>{{ match($c->type){'individual'=>'Gerçek Kişi','corporate','company'=>'Tüzel Kişi / Kurum',default=>ucfirst($c->type)} }}</td>
                <td>{{ $c->email }}<br><small>{{ $c->phone }}</small></td>
                <td>{{ $c->matters_count }}</td>
                <td><span class="badge badge-{{ $c->status==='active'?'green':'gray' }}">{{ $c->status==='active'?'Aktif':'Pasif' }}</span></td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.clients.show',$c) }}" class="btn btn-light btn-sm">Görüntüle</a>
                    <a href="{{ route('admin.clients.edit',$c) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-users"></i>Henüz kayıtlı müvekkil bulunmuyor</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $clients->links() }}
@endsection
