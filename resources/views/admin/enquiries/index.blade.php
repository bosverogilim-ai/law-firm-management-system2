@extends('layouts.admin')
@section('title', 'İletişim Mesajları')
@section('heading', 'İletişim Formu Mesajları')

@section('content')
<div class="page-head"><h1>İletişim Formu Mesajları</h1>
    <div class="toolbar">
        @foreach(['' => 'Tümü', 'new' => 'Yeni', 'read' => 'Okundu', 'replied' => 'Yanıtlandı', 'archived' => 'Arşivlendi'] as $k => $v)
            <a href="{{ route('admin.enquiries.index', array_filter(['status'=>$k])) }}" class="btn btn-sm {{ request('status')===$k || (request('status')===null && $k==='') ? 'btn-navy':'btn-light' }}">{{ $v }}</a>
        @endforeach
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Ad Soyad</th><th>E-posta</th><th>Konu</th><th>Tarih</th><th>Durum</th><th></th></tr></thead>
        <tbody>
        @forelse($enquiries as $e)
            <tr>
                <td><a href="{{ route('admin.enquiries.show',$e) }}"><strong>{{ $e->name }}</strong></a></td>
                <td>{{ $e->email }}</td>
                <td>{{ Str::limit($e->subject ?? $e->message, 40) }}</td>
                <td>{{ $e->created_at->format('d.m.Y') }}</td>
                <td><span class="badge badge-{{ ['new'=>'blue','read'=>'gray','replied'=>'green','archived'=>'gray'][$e->status] ?? 'gray' }}">{{ ['new'=>'Yeni','read'=>'Okundu','replied'=>'Yanıtlandı','archived'=>'Arşivlendi'][$e->status] ?? ucfirst($e->status) }}</span></td>
                <td style="text-align:right"><a href="{{ route('admin.enquiries.show',$e) }}" class="btn btn-light btn-sm">Görüntüle</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-email"></i>Henüz iletişim mesajı bulunmuyor</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $enquiries->links() }}
@endsection
