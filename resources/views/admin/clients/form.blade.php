@extends('layouts.admin')
@section('title', $client->exists ? 'Müvekkil Düzenle' : 'Yeni Müvekkil')
@section('heading', $client->exists ? 'Müvekkil Düzenle' : 'Yeni Müvekkil')

@section('content')
<div class="page-head"><h1>{{ $client->exists ? 'Müvekkil Düzenle' : 'Yeni Müvekkil' }}</h1>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Geri</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $client->exists ? route('admin.clients.update',$client) : route('admin.clients.store') }}">
    @csrf @if($client->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="form-row"><label>Müvekkil Türü</label><select name="type"><option value="individual" {{ $client->type==='individual'?'selected':'' }}>Gerçek Kişi</option><option value="company" {{ $client->type==='company'?'selected':'' }}>Tüzel Kişi / Şirket</option></select></div>
        <div class="form-row"><label>Ad Soyad / Yetkili Adı *</label><input type="text" name="name" value="{{ old('name',$client->name) }}" required></div>
        <div class="form-row"><label>Şirket / Kurum Ünvanı</label><input type="text" name="company_name" value="{{ old('company_name',$client->company_name) }}"></div>
        <div class="form-row"><label>E-posta</label><input type="email" name="email" value="{{ old('email',$client->email) }}"></div>
        <div class="form-row"><label>Telefon</label><input type="text" name="phone" value="{{ old('phone',$client->phone) }}"></div>
        <div class="form-row"><label>T.C. Kimlik / Vergi No</label><input type="text" name="id_number" value="{{ old('id_number',$client->id_number) }}"></div>
        <div class="form-row"><label>İl / Şehir</label><input type="text" name="city" value="{{ old('city',$client->city) }}"></div>
        <div class="form-row"><label>Ülke</label><input type="text" name="country" value="{{ old('country',$client->country) }}"></div>
        <div class="form-row"><label>Şube / Ofis</label><select name="branch_id"><option value="">—</option>@foreach($branches as $id=>$n)<option value="{{ $id }}" {{ $client->branch_id==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Durum</label><input type="text" name="status" value="{{ old('status',$client->status ?? 'active') }}"></div>
    </div>
    <div class="form-row"><label>Adres</label><textarea name="address">{{ old('address',$client->address) }}</textarea></div>
    <div class="form-row"><label>Notlar</label><textarea name="notes">{{ old('notes',$client->notes) }}</textarea></div>
    @if(!$client->exists)
        <div class="form-row"><label class="check"><input type="checkbox" name="create_login" value="1"> Müvekkil portalı giriş hesabı oluştur (e-posta adresi zorunludur)</label>
            <div class="help">Boş bırakırsanız sistem güçlü bir şifre üretir ve kaydettikten sonra bir kez gösterir.</div>
            <input type="text" name="password" placeholder="Portal şifresi (isteğe bağlı — en az 8 karakter)" style="margin-top:8px">
        </div>
    @endif
    <button class="btn btn-primary"><i class="ti-check"></i> Müvekkili Kaydet</button>
</form>
</div></div>
@endsection
