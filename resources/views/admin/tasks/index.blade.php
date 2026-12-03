@extends('layouts.admin')
@section('title', 'Görevler')
@section('heading', 'Görev Panosu')

@section('content')
<div class="page-head"><h1>Görev Panosu</h1>
    <button class="btn btn-primary" onclick="document.getElementById('newTask').style.display='block'"><i class="ti-plus"></i> Yeni Görev</button>
</div>

<div id="newTask" class="panel" style="display:none"><div class="panel-body">
    <form method="POST" action="{{ route('admin.tasks.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-row"><label>Görev Başlığı *</label><input type="text" name="title" required></div>
            <div class="form-row"><label>Atanan Kişi</label><select name="assigned_to"><option value="">—</option>@foreach($lawyers as $id=>$n)<option value="{{ $id }}">{{ $n }}</option>@endforeach</select></div>
            <div class="form-row"><label>İlgili Dava / Dosya</label><select name="matter_id"><option value="">—</option>@foreach($matters as $id=>$t)<option value="{{ $id }}">{{ $t }}</option>@endforeach</select></div>
            <div class="form-row"><label>Öncelik</label><select name="priority">@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" {{ $p==='medium'?'selected':'' }}>{{ match($p){'low'=>'Düşük','medium'=>'Orta','high'=>'Yüksek','urgent'=>'Acil'} }}</option>@endforeach</select></div>
            <div class="form-row"><label>Durum</label><select name="status">@foreach(['todo'=>'Yapılacak','in_progress'=>'Devam Ediyor','completed'=>'Tamamlandı'] as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
            <div class="form-row"><label>Son Tarih</label><input type="date" name="due_date"></div>
        </div>
        <button class="btn btn-primary btn-sm">Görevi Oluştur</button>
    </form>
</div></div>

<div class="kanban">
    @foreach($columns as $key => $label)
        <div class="kanban-col">
            <h3>{{ match($key){'todo'=>'Yapılacak','in_progress'=>'Devam Ediyor','completed'=>'Tamamlandı','review'=>'İncelemede',default=>$label} }} <span class="badge badge-gray">{{ optional($tasks->get($key))->count() ?? 0 }}</span></h3>
            @forelse(($tasks->get($key) ?? []) as $task)
                <div class="kanban-card">
                    <div class="t">{{ $task->title }}</div>
                    <div class="m">
                        {{ $task->assignee?->name ?? 'Atanmadı' }}
                        @if($task->matter) · {{ $task->matter->matter_ref }} @endif
                        <span class="badge badge-{{ in_array($task->priority,['high','urgent'])?'red':'amber' }}">{{ match($task->priority){'urgent'=>'Acil','high'=>'Yüksek','medium'=>'Orta','low'=>'Düşük',default=>ucfirst($task->priority)} }}</span>
                    </div>
                    <div style="margin-top:8px;display:flex;gap:6px">
                        <form method="POST" action="{{ route('admin.tasks.update',$task) }}">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" style="font-size:12px;padding:4px;border:1px solid #e6e9f0;border-radius:5px">
                                @foreach($columns as $k=>$v)<option value="{{ $k }}" {{ $task->status===$k?'selected':'' }}>{{ match($k){'todo'=>'Yapılacak','in_progress'=>'Devam Ediyor','completed'=>'Tamamlandı','review'=>'İncelemede',default=>$v} }}</option>@endforeach
                            </select>
                        </form>
                        <form method="POST" action="{{ route('admin.tasks.destroy',$task) }}" onsubmit="return confirm('Bu görevi silmek istediğinize emin misiniz?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form>
                    </div>
                </div>
            @empty
                <p style="color:#8a91a5;font-size:13px;text-align:center;padding:20px 0">Görev bulunmuyor</p>
            @endforelse
        </div>
    @endforeach
</div>
@endsection
