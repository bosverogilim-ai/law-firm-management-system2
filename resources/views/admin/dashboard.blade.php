@extends('layouts.admin')
@section('title', 'Kontrol Paneli')
@section('heading', 'Yönetim Paneli')

@section('content')
@php
    $money = fn($v) => '₺' . number_format((float)$v, 0, ',', '.');
@endphp

<div class="stat-grid">
    <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-folder"></i></div><div><div class="v">{{ $stats['active_cases'] }}</div><div class="l">Aktif Dosyalar</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#2e9e6b"><i class="ti-users"></i></div><div><div class="v">{{ $stats['total_clients'] }}</div><div class="l">Toplam Müvekkil ({{ $stats['new_clients'] }} yeni)</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#019ba5"><i class="ti-wallet"></i></div><div><div class="v">{{ $money($stats['revenue']) }}</div><div class="l">Tahsil Edilen Tutar</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#d9534f"><i class="ti-receipt"></i></div><div><div class="v">{{ $money($stats['outstanding']) }}</div><div class="l">Bekleyen Alacak</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#7e57c2"><i class="ti-calendar"></i></div><div><div class="v">{{ $stats['pending_consults'] }}</div><div class="l">Bekleyen Görüşmeler</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#e0a800"><i class="ti-email"></i></div><div><div class="v">{{ $stats['new_enquiries'] }}</div><div class="l">Yeni İletişim Mesajları</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#16a2b8"><i class="ti-target"></i></div><div><div class="v">{{ $stats['open_leads'] }}</div><div class="l">Açık Adaylar</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#546e7a"><i class="ti-check-box"></i></div><div><div class="v">{{ $stats['open_tasks'] }}</div><div class="l">Açık Görevler</div></div></div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-head"><h2>Yaklaşan Süreler ve Duruşmalar</h2><a href="{{ route('admin.matters.index') }}" class="btn btn-light btn-sm">Tüm Dosyalar</a></div>
        <table class="table">
            <thead><tr><th>Konu</th><th>Dosya No</th><th>Son Tarih</th><th>Öncelik</th></tr></thead>
            <tbody>
            @forelse($upcomingDeadlines as $d)
                <tr>
                    <td>{{ $d->title }}</td>
                    <td>{{ $d->matter?->matter_ref }}</td>
                    <td>{{ $d->due_at->format('d.m.Y') }}</td>
                    <td><span class="badge badge-{{ $d->priority==='high'?'red':'amber' }}">{{ $d->priority==='high'?'Yüksek':($d->priority==='medium'?'Orta':'Normal') }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Yaklaşan süre veya duruşma bulunmuyor</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Bugünkü Randevular</h2></div>
        <table class="table">
            <thead><tr><th>Saat</th><th>Konu</th><th>Müvekkil</th></tr></thead>
            <tbody>
            @forelse($todayAppointments as $a)
                <tr><td>{{ $a->starts_at->format('H:i') }}</td><td>{{ $a->title }}</td><td>{{ $a->client?->name }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">Bugün için planlanmış randevu bulunmuyor</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Bekleyen Görüşme Talepleri</h2><a href="{{ route('admin.consultations.index') }}" class="btn btn-light btn-sm">Tümünü Gör</a></div>
        <table class="table">
            <thead><tr><th>Ad Soyad</th><th>Alan</th><th>Tercih Edilen Tarih</th></tr></thead>
            <tbody>
            @forelse($pendingConsults as $c)
                <tr><td>{{ $c->name }}</td><td>{{ $c->practiceArea?->title ?? '—' }}</td><td>{{ optional($c->preferred_date)->format('d.m.Y') ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">Bekleyen görüşme talebi bulunmuyor</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Son İletişim Mesajları</h2><a href="{{ route('admin.enquiries.index') }}" class="btn btn-light btn-sm">Tümünü Gör</a></div>
        <table class="table">
            <thead><tr><th>Ad Soyad</th><th>Konu</th><th>Durum</th></tr></thead>
            <tbody>
            @forelse($recentEnquiries as $e)
                <tr><td><a href="{{ route('admin.enquiries.show',$e) }}">{{ $e->name }}</a></td><td>{{ Str::limit($e->subject ?? $e->message, 28) }}</td><td><span class="badge badge-{{ $e->status==='new'?'blue':'gray' }}">{{ $e->status==='new'?'Yeni':'İncelendi' }}</span></td></tr>
            @empty
                <tr><td colspan="3" class="empty">İletişim mesajı bulunmuyor</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Son Tahsilatlar</h2></div>
        <table class="table">
            <thead><tr><th>Makbuz No</th><th>Müvekkil</th><th>Tutar</th><th>Tarih</th></tr></thead>
            <tbody>
            @forelse($recentPayments as $p)
                <tr><td>{{ $p->payment_ref }}</td><td>{{ $p->client?->name }}</td><td>{{ $money($p->amount) }}</td><td>{{ $p->paid_on->format('d.m.Y') }}</td></tr>
            @empty
                <tr><td colspan="4" class="empty">Henüz tahsilat kaydı bulunmuyor</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Son Dava ve Dosyalar</h2><a href="{{ route('admin.matters.index') }}" class="btn btn-light btn-sm">Tümünü Gör</a></div>
        <table class="table">
            <thead><tr><th>Dosya No</th><th>Konu</th><th>Durum</th></tr></thead>
            <tbody>
            @forelse($recentMatters as $m)
                <tr><td><a href="{{ route('admin.matters.show',$m) }}">{{ $m->matter_ref }}</a></td><td>{{ Str::limit($m->title,26) }}</td><td><span class="badge badge-blue">{{ match($m->status){'open'=>'Açık','active'=>'Aktif','pending'=>'Beklemede','closed'=>'Kapalı','archived'=>'Arşivlendi',default=>Str::headline($m->status)} }}</span></td></tr>
            @empty
                <tr><td colspan="3" class="empty">Henüz dosya kaydı bulunmuyor</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
