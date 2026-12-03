@extends('layouts.admin')
@section('title', $matter->matter_ref)
@section('heading', 'Dava Dosyası')

@section('content')
<div class="page-head"><h1>{{ $matter->title }} <small style="color:#8a91a5;font-size:14px">{{ $matter->matter_ref }}</small></h1>
    <div class="toolbar">
        <span class="badge badge-blue">{{ match($matter->status){'open'=>'Açık','active'=>'Aktif','in_progress'=>'Devam Ediyor','pending'=>'Beklemede','on_hold'=>'Askıda','closed'=>'Kapalı','archived'=>'Arşivlendi',default=>Str::headline($matter->status)} }}</span>
        <a href="{{ route('admin.matters.edit',$matter) }}" class="btn btn-light"><i class="ti-pencil"></i> Düzenle</a>
    </div>
</div>
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Dosya Özeti</h2></div><div class="panel-body">
        <p><strong>Müvekkil:</strong> {{ $matter->client?->name }}</p>
        <p><strong>Çalışma Alanı:</strong> {{ $matter->practiceArea?->title ?? '—' }}</p>
        <p><strong>Sorumlu Avukat:</strong> {{ $matter->leadLawyer?->name ?? '—' }}</p>
        <p><strong>Mahkeme / Merci:</strong> {{ $matter->court ?? '—' }} ({{ $matter->case_number ?? 'Belirtilmemiş' }})</p>
        <p><strong>Karşı Taraf:</strong> {{ $matter->opposing_party ?? '—' }}</p>
        <p><strong>Öncelik:</strong> {{ match($matter->priority){'urgent'=>'Acil','high'=>'Yüksek','medium'=>'Orta','low'=>'Düşük',default=>ucfirst($matter->priority)} }}</p>
        <p><strong>Açılış Tarihi:</strong> {{ optional($matter->opened_date)->format('d.m.Y') }}</p>
        <p style="margin-top:12px">{{ $matter->description }}</p>
    </div></div>

    <div class="panel"><div class="panel-head"><h2>Dosya Ekibi</h2></div><div class="panel-body">
        @forelse($matter->team as $member)
            <p><strong>{{ $member->name }}</strong> — {{ $member->pivot->role_on_matter ?? $member->position }}</p>
        @empty <p class="empty">Atanmış ekip üyesi bulunmuyor</p>@endforelse
    </div></div>

    <div class="panel"><div class="panel-head"><h2>Duruşma Tarihleri</h2></div>
        <table class="table"><tbody>
        @forelse($matter->courtDates as $cd)
            <tr><td><strong>{{ $cd->title }}</strong><br><small>{{ $cd->court }}</small></td><td>{{ $cd->hearing_at->format('d.m.Y H:i') }}</td><td><span class="badge badge-amber">{{ match($cd->status){'scheduled'=>'Planlandı','completed'=>'Tamamlandı','postponed'=>'Ertelendi','cancelled'=>'İptal Edildi',default=>ucfirst($cd->status)} }}</span></td></tr>
        @empty<tr><td class="empty">Planlanmış duruşma bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Yasal Süreler &amp; Tarihler</h2></div>
        <table class="table"><tbody>
        @forelse($matter->deadlines as $d)
            <tr><td>{{ $d->title }}</td><td>{{ $d->due_at->format('d.m.Y') }}</td><td><span class="badge badge-{{ $d->completed?'green':'red' }}">{{ $d->completed?'Tamamlandı':'Bekliyor' }}</span></td></tr>
        @empty<tr><td class="empty">Kayıtlı süre bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Görevler</h2></div>
        <table class="table"><tbody>
        @forelse($matter->tasks as $t)
            <tr><td>{{ $t->title }}</td><td>{{ $t->assignee?->name }}</td><td><span class="badge badge-{{ $t->status==='completed'?'green':'amber' }}">{{ match($t->status){'completed'=>'Tamamlandı','in_progress'=>'Devam Ediyor','pending'=>'Bekliyor','cancelled'=>'İptal',default=>Str::headline($t->status)} }}</span></td></tr>
        @empty<tr><td class="empty">Atanmış görev bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Dosya Evrakları</h2></div>
        <table class="table"><tbody>
        @forelse($matter->documents as $doc)
            <tr><td><i class="ti-file"></i> {{ $doc->title }}</td><td>{{ ucfirst($doc->category) }}</td></tr>
        @empty<tr><td class="empty">Kayıtlı evrak bulunmuyor</td></tr>@endforelse
        </tbody></table>
    </div>
</div>

<div class="panel"><div class="panel-head"><h2>Dosya Notları</h2></div><div class="panel-body">
    <form method="POST" action="{{ route('admin.matters.notes.store',$matter) }}" style="margin-bottom:18px">
        @csrf
        <div class="form-row"><textarea name="body" placeholder="Dosya notu ekleyin..." required></textarea></div>
        <label class="check"><input type="checkbox" name="is_private" value="1" checked> Büro içi gizli not (müvekkil portalında görünmez)</label>
        <div style="margin-top:10px"><button class="btn btn-primary btn-sm">Not Ekle</button></div>
    </form>
    @forelse($matter->notes as $note)
        <div style="border-left:3px solid #019ba5;padding:8px 14px;margin-bottom:12px;background:#fafbfd">
            <div style="font-size:12px;color:#8a91a5">{{ $note->user?->name }} · {{ $note->created_at->format('d.m.Y H:i') }} {!! $note->is_private?'<span class="badge badge-gray">Gizli</span>':'<span class="badge badge-green">Müvekkile Görünür</span>' !!}</div>
            <div>{{ $note->body }}</div>
        </div>
    @empty <p class="empty">Henüz dosya notu eklenmemiş</p>@endforelse
</div></div>
@endsection
