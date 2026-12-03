@extends('layouts.admin')
@section('title', 'Görüşme Talepleri')
@section('heading', 'Görüşme Randevuları')

@section('content')
<div class="page-head"><h1>Görüşme Randevuları</h1>
    <div class="toolbar">
        @foreach(['' => 'Tümü', 'pending' => 'Beklemede', 'confirmed' => 'Onaylandı', 'completed' => 'Tamamlandı', 'cancelled' => 'İptal Edildi'] as $k => $v)
            <a href="{{ route('admin.consultations.index', array_filter(['status'=>$k])) }}" class="btn btn-sm {{ request('status')===$k || (request('status')===null && $k==='') ? 'btn-navy':'btn-light' }}">{{ $v }}</a>
        @endforeach
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Ad Soyad</th><th>İletişim</th><th>Çalışma Alanı</th><th>Tercih Edilen Tarih</th><th>Avukat Atama &amp; İşlem</th><th>Durum</th></tr></thead>
        <tbody>
        @forelse($consultations as $c)
            <tr>
                <td><strong>{{ $c->name }}</strong></td>
                <td>{{ $c->email }}<br><small>{{ $c->phone }}</small></td>
                <td>{{ $c->practiceArea?->title ?? '—' }}</td>
                <td>{{ optional($c->preferred_date)->format('d.m.Y') ?? '—' }} {{ $c->preferred_time }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.consultations.update',$c) }}" style="display:flex;gap:6px">
                        @csrf @method('PUT')
                        <select name="assigned_to" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                            <option value="">Atanmadı</option>
                            @foreach($lawyers as $l)<option value="{{ $l->id }}" {{ $c->assigned_to==$l->id?'selected':'' }}>{{ $l->name }}</option>@endforeach
                        </select>
                        <select name="status" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                            @foreach(['pending'=>'Beklemede','confirmed'=>'Onaylandı','completed'=>'Tamamlandı','cancelled'=>'İptal Edildi'] as $s=>$label)<option value="{{ $s }}" {{ $c->status===$s?'selected':'' }}>{{ $label }}</option>@endforeach
                        </select>
                        <button class="btn btn-primary btn-sm">Kaydet</button>
                    </form>
                </td>
                <td><span class="badge badge-{{ ['pending'=>'amber','confirmed'=>'blue','completed'=>'green','cancelled'=>'red'][$c->status] ?? 'gray' }}">{{ ['pending'=>'Beklemede','confirmed'=>'Onaylandı','completed'=>'Tamamlandı','cancelled'=>'İptal Edildi'][$c->status] ?? ucfirst($c->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-calendar"></i>Henüz kayıtlı görüşme talebi bulunmuyor</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $consultations->links() }}
@endsection
