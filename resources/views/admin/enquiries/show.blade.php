@extends('layouts.admin')
@section('title', 'İletişim Mesajı')
@section('heading', 'İletişim Mesajı Detayı')

@section('content')
<div class="page-head"><h1>{{ $enquiry->subject ?: 'İletişim Mesajı' }}</h1>
    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Geri</a>
</div>
<div class="grid-2">
    <div class="panel">
        <div class="panel-head"><h2>Mesaj İçeriği</h2></div>
        <div class="panel-body">
            <p style="white-space:pre-line">{{ $enquiry->message }}</p>
        </div>
    </div>
    <div>
        <div class="panel">
            <div class="panel-head"><h2>Gönderen Bilgileri</h2></div>
            <div class="panel-body">
                <p><strong>Ad Soyad:</strong> {{ $enquiry->name }}</p>
                <p><strong>E-posta:</strong> <a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></p>
                <p><strong>Telefon:</strong> {{ $enquiry->phone ?? '—' }}</p>
                <p><strong>Gönderim Tarihi:</strong> {{ $enquiry->created_at->format('d.m.Y H:i') }}</p>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Durum Güncelle</h2></div>
            <div class="panel-body">
                <form method="POST" action="{{ route('admin.enquiries.update',$enquiry) }}">
                    @csrf @method('PUT')
                    <div class="form-row">
                        <select name="status">
                            @foreach(['new'=>'Yeni','read'=>'Okundu','replied'=>'Yanıtlandı','archived'=>'Arşivlendi'] as $s=>$label)
                                <option value="{{ $s }}" {{ $enquiry->status===$s?'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary">Güncelle</button>
                    <a href="mailto:{{ $enquiry->email }}" class="btn btn-navy">E-posta ile Yanıtla</a>
                </form>
                <form method="POST" action="{{ route('admin.enquiries.destroy',$enquiry) }}" style="margin-top:14px" onsubmit="return confirm('Bu iletişim mesajını silmek istediğinize emin misiniz?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Mesajı Sil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
