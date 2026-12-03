@extends('layouts.admin')
@section('title', $matter->exists ? 'Dava / Dosya Düzenle' : 'Yeni Dava / Dosya')
@section('heading', $matter->exists ? 'Dava / Dosya Düzenle' : 'Yeni Dava / Dosya')

@section('content')
<div class="page-head"><h1>{{ $matter->exists ? 'Dava / Dosya Düzenle' : 'Yeni Dava / Dosya' }}</h1>
    <a href="{{ route('admin.matters.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Geri</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $matter->exists ? route('admin.matters.update',$matter) : route('admin.matters.store') }}">
    @csrf @if($matter->exists) @method('PUT') @endif
    <div class="form-row"><label>Dosya Konusu *</label><input type="text" name="title" value="{{ old('title',$matter->title) }}" required></div>
    <div class="form-grid">
        <div class="form-row"><label>Müvekkil *</label><select name="client_id" required><option value="">—</option>@foreach($clients as $id=>$n)<option value="{{ $id }}" {{ old('client_id',$matter->client_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Çalışma Alanı</label><select name="practice_area_id"><option value="">—</option>@foreach($practiceAreas as $id=>$t)<option value="{{ $id }}" {{ old('practice_area_id',$matter->practice_area_id)==$id?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
        <div class="form-row"><label>Sorumlu Avukat</label><select name="lead_lawyer_id"><option value="">—</option>@foreach($lawyers as $id=>$n)<option value="{{ $id }}" {{ old('lead_lawyer_id',$matter->lead_lawyer_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Şube / Ofis</label><select name="branch_id"><option value="">—</option>@foreach($branches as $id=>$n)<option value="{{ $id }}" {{ old('branch_id',$matter->branch_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Durum</label><select name="status">@foreach($statuses as $k=>$v)<option value="{{ $k }}" {{ old('status',$matter->status)===$k?'selected':'' }}>{{ match($k){'open'=>'Açık','active'=>'Aktif','in_progress'=>'Devam Ediyor','pending'=>'Beklemede','on_hold'=>'Askıda','closed'=>'Kapalı','archived'=>'Arşivlendi',default=>$v} }}</option>@endforeach</select></div>
        <div class="form-row"><label>Öncelik</label><select name="priority">@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" {{ old('priority',$matter->priority ?? 'medium')===$p?'selected':'' }}>{{ match($p){'low'=>'Düşük','medium'=>'Orta','high'=>'Yüksek','urgent'=>'Acil'} }}</option>@endforeach</select></div>
        <div class="form-row"><label>Mahkeme / Merci</label><input type="text" name="court" value="{{ old('court',$matter->court) }}"></div>
        <div class="form-row"><label>Esas / Dosya No</label><input type="text" name="case_number" value="{{ old('case_number',$matter->case_number) }}"></div>
        <div class="form-row"><label>Karşı Taraf</label><input type="text" name="opposing_party" value="{{ old('opposing_party',$matter->opposing_party) }}"></div>
        <div class="form-row"><label>Karşı Taraf Vekili</label><input type="text" name="opposing_counsel" value="{{ old('opposing_counsel',$matter->opposing_counsel) }}"></div>
        <div class="form-row"><label>Açılış Tarihi</label><input type="date" name="opened_date" value="{{ old('opened_date', optional($matter->opened_date)->format('Y-m-d')) }}"></div>
        <div class="form-row"><label>Dava / Talep Değeri (₺)</label><input type="number" step="0.01" name="estimated_value" value="{{ old('estimated_value',$matter->estimated_value) }}"></div>
    </div>
    <div class="form-row"><label>Açıklama / Dosya Özeti</label><textarea name="description">{{ old('description',$matter->description) }}</textarea></div>
    <button class="btn btn-primary"><i class="ti-check"></i> Dosyayı Kaydet</button>
</form>
</div></div>
@endsection
