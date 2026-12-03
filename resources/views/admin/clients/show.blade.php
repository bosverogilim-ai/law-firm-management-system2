@extends('layouts.admin')
@section('title', $client->name)
@section('heading', 'Müvekkil Profili')

@section('content')
<div class="page-head"><h1>{{ $client->name }} <small style="color:#8a91a5;font-size:14px">{{ $client->client_ref }}</small></h1>
    <div class="toolbar">
        <a href="{{ route('admin.clients.edit',$client) }}" class="btn btn-light"><i class="ti-pencil"></i> Düzenle</a>
        <a href="{{ route('admin.matters.create') }}" class="btn btn-primary"><i class="ti-plus"></i> Yeni Dava / Dosya</a>
    </div>
</div>
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Müvekkil Bilgileri</h2></div><div class="panel-body">
        <p><strong>Müvekkil Türü:</strong> {{ match($client->type){'individual'=>'Gerçek Kişi','corporate','company'=>'Tüzel Kişi / Kurum',default=>ucfirst($client->type)} }}</p>
        <p><strong>E-posta:</strong> {{ $client->email ?? '—' }}</p>
        <p><strong>Telefon:</strong> {{ $client->phone ?? '—' }}</p>
        <p><strong>Adres:</strong> {{ $client->address ?? '—' }}, {{ $client->city }} {{ $client->country }}</p>
        <p><strong>Portal Erişimi:</strong> {{ $client->user_id ? 'Aktif' : 'Tanımlanmamış' }}</p>
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Dava ve Dosyalar ({{ $client->matters->count() }})</h2></div>
        <table class="table"><tbody>
        @forelse($client->matters as $m)
            <tr><td><a href="{{ route('admin.matters.show',$m) }}">{{ $m->matter_ref }}</a><br><small>{{ $m->title }}</small></td><td><span class="badge badge-blue">{{ match($m->status){'open'=>'Açık','active'=>'Aktif','pending'=>'Beklemede','closed'=>'Kapalı','archived'=>'Arşivlendi',default=>Str::headline($m->status)} }}</span></td></tr>
        @empty<tr><td class="empty">Kayıtlı dosya bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Faturalar</h2></div>
        <table class="table"><tbody>
        @forelse($client->invoices as $inv)
            <tr><td><a href="{{ route('admin.invoices.show',$inv) }}">{{ $inv->invoice_number }}</a></td><td>₺{{ number_format($inv->total, 2, ',', '.') }}</td><td><span class="badge badge-{{ $inv->status==='paid'?'green':'amber' }}">{{ match($inv->status){'paid'=>'Ödendi','unpaid'=>'Ödenmedi','partial'=>'Kısmi Ödendi','overdue'=>'Gecikmiş','cancelled'=>'İptal',default=>ucfirst($inv->status)} }}</span></td></tr>
        @empty<tr><td class="empty">Kayıtlı fatura bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Randevular</h2></div>
        <table class="table"><tbody>
        @forelse($client->appointments as $a)
            <tr><td>{{ $a->title }}</td><td>{{ $a->starts_at->format('d.m.Y H:i') }}</td></tr>
        @empty<tr><td class="empty">Kayıtlı randevu bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
@endsection
