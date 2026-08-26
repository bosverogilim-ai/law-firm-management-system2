@extends('layouts.admin')
@section('title', 'Edit '.$meta['label'])
@section('heading', 'Customize: '.$meta['label'])

@php
    function fieldLabel($f){ return \Illuminate\Support\Str::headline($f); }
@endphp

@section('content')
<div class="page-head"><h1>{{ $meta['label'] }}</h1>
    <div>
        <a href="{{ url($page === 'home' ? '/' : '/'.$page) }}" target="_blank" class="btn btn-light"><i class="ti-eye"></i> View Page</a>
        <a href="{{ route('admin.customization.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
    </div>
</div>

<div class="cust-wrap">
    {{-- Section tabs --}}
    <div class="cust-tabs">
        @foreach($meta['sections'] as $key => $cfg)
            @php($sec = $sections->get($key))
            <button type="button" class="cust-tab {{ $loop->first ? 'active' : '' }}" data-tab="tab-{{ $key }}">
                <span>{{ $cfg['label'] }}</span>
                <span class="dot {{ $sec && $sec->is_active ? 'on' : 'off' }}" title="{{ $sec && $sec->is_active ? 'Visible' : 'Hidden' }}"></span>
            </button>
        @endforeach
    </div>

    {{-- Section panes --}}
    <div class="cust-panes">
        @foreach($meta['sections'] as $key => $cfg)
            @php($sec = $sections->get($key))
            <div class="cust-pane {{ $loop->first ? 'active' : '' }}" id="tab-{{ $key }}">
                <form method="POST" action="{{ route('admin.customization.section.update', $sec) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="pane-head">
                        <h2>{{ $cfg['label'] }}</h2>
                        <label class="switch">
                            <input type="checkbox" name="is_active" value="1" {{ $sec->is_active ? 'checked' : '' }}>
                            <span class="slider-sw"></span>
                            <span class="switch-label">{{ $sec->is_active ? 'Visible' : 'Hidden' }}</span>
                        </label>
                    </div>

                    {{-- Simple fields --}}
                    @foreach($cfg['fields'] ?? [] as $field)
                        @if($field === 'image')
                            <div class="form-row"><label>Image</label>
                                @if($sec->image)<div class="img-prev"><img src="{{ media_url($sec->image) }}" alt></div>@endif
                                <input type="file" name="image" accept="image/*">
                                <small>Leave empty to keep the current image.</small>
                            </div>
                        @elseif($field === 'body')
                            <div class="form-row"><label>Body Text</label><textarea name="body" rows="3">{{ $sec->body }}</textarea></div>
                        @else
                            <div class="form-row"><label>{{ fieldLabel($field) }}</label><input type="text" name="{{ $field }}" value="{{ $sec->$field }}"></div>
                        @endif
                    @endforeach

                    {{-- Flat extra fields --}}
                    @foreach($cfg['extra'] ?? [] as $ek => $etype)
                        @if($etype === 'image')
                            <div class="form-row"><label>{{ fieldLabel($ek) }}</label>
                                @if($sec->extra($ek))<div class="img-prev"><img src="{{ media_url($sec->extra($ek)) }}" alt></div>@endif
                                <input type="file" name="extra_{{ $ek }}" accept="image/*">
                            </div>
                        @elseif($etype === 'textarea')
                            <div class="form-row"><label>{{ fieldLabel($ek) }}</label><textarea name="extra[{{ $ek }}]" rows="2">{{ $sec->extra($ek) }}</textarea></div>
                        @else
                            <div class="form-row"><label>{{ fieldLabel($ek) }}</label><input type="text" name="extra[{{ $ek }}]" value="{{ $sec->extra($ek) }}"></div>
                        @endif
                    @endforeach

                    {{-- Repeatable rows (slides / feature items) --}}
                    @isset($cfg['repeatable'])
                        @php($rk = $cfg['repeatable']['key'])
                        @php($rows = $sec->extra($rk, []))
                        <div class="repeat-head"><h3>{{ $cfg['repeatable']['label'] }}</h3></div>
                        <div class="repeat-list" data-key="{{ $key }}">
                            @forelse($rows as $i => $row)
                                <div class="repeat-row">
                                    <div class="repeat-grid">
                                    @foreach($cfg['repeatable']['fields'] as $fk => $ftype)
                                        @if($ftype === 'image')
                                            <div class="form-row"><label>{{ fieldLabel($fk) }}</label>
                                                @if(!empty($row[$fk]))<div class="img-prev sm"><img src="{{ media_url($row[$fk]) }}" alt></div>@endif
                                                <input type="hidden" name="rows[{{ $i }}][{{ $fk }}]" value="{{ $row[$fk] ?? '' }}">
                                                <input type="file" name="rowfile_{{ $i }}_{{ $fk }}" accept="image/*">
                                            </div>
                                        @elseif($ftype === 'textarea')
                                            <div class="form-row"><label>{{ fieldLabel($fk) }}</label><textarea name="rows[{{ $i }}][{{ $fk }}]" rows="2">{{ $row[$fk] ?? '' }}</textarea></div>
                                        @else
                                            <div class="form-row"><label>{{ fieldLabel($fk) }}</label><input type="text" name="rows[{{ $i }}][{{ $fk }}]" value="{{ $row[$fk] ?? '' }}"></div>
                                        @endif
                                    @endforeach
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm rm-row"><i class="ti-trash"></i></button>
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <button type="button" class="btn btn-light btn-sm add-row"
                            data-next="{{ count($rows) }}"
                            data-fields='@json($cfg['repeatable']['fields'])'><i class="ti-plus"></i> Add {{ Str::singular($cfg['repeatable']['label']) }}</button>
                    @endisset

                    <div style="margin-top:20px"><button class="btn btn-primary"><i class="ti-check"></i> Save {{ $cfg['label'] }}</button></div>
                </form>
            </div>
        @endforeach
    </div>
</div>

<style>
.cust-wrap{display:grid;grid-template-columns:230px 1fr;gap:20px;align-items:start}
.cust-tabs{display:flex;flex-direction:column;gap:4px;background:#fff;border:1px solid #eef0f5;border-radius:10px;padding:8px}
.cust-tab{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:10px 12px;border:0;background:transparent;border-radius:7px;cursor:pointer;text-align:left;font-size:14px;color:#33384a}
.cust-tab:hover{background:#f5f7fb}
.cust-tab.active{background:#111111;color:#fff}
.cust-tab .dot{width:9px;height:9px;border-radius:50%;flex-shrink:0}
.cust-tab .dot.on{background:#2e9e6b}.cust-tab .dot.off{background:#c4c9d4}
.cust-pane{display:none;background:#fff;border:1px solid #eef0f5;border-radius:10px;padding:22px}
.cust-pane.active{display:block}
.pane-head{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #eef0f5;padding-bottom:14px;margin-bottom:18px}
.pane-head h2{margin:0;font-size:18px}
.switch{display:inline-flex;align-items:center;gap:8px;cursor:pointer}
.switch input{display:none}
.slider-sw{width:42px;height:23px;background:#c4c9d4;border-radius:20px;position:relative;transition:.2s}
.slider-sw:after{content:'';position:absolute;width:17px;height:17px;border-radius:50%;background:#fff;top:3px;left:3px;transition:.2s}
.switch input:checked + .slider-sw{background:#2e9e6b}
.switch input:checked + .slider-sw:after{left:22px}
.switch-label{font-size:13px;color:#8a91a5}
.img-prev{margin-bottom:8px}.img-prev img{max-height:90px;border-radius:8px;border:1px solid #eef0f5}
.img-prev.sm img{max-height:54px}
.repeat-head{margin:22px 0 10px;border-top:1px dashed #e6e9f0;padding-top:16px}
.repeat-head h3{font-size:15px;margin:0}
.repeat-row{display:flex;gap:10px;align-items:flex-start;border:1px solid #eef0f5;border-radius:9px;padding:12px;margin-bottom:10px;background:#fafbfd}
.repeat-grid{flex:1;display:grid;grid-template-columns:1fr 1fr;gap:10px}
</style>
<script>
document.querySelectorAll('.cust-tab').forEach(t=>t.addEventListener('click',()=>{
    document.querySelectorAll('.cust-tab').forEach(x=>x.classList.remove('active'));
    document.querySelectorAll('.cust-pane').forEach(x=>x.classList.remove('active'));
    t.classList.add('active');
    document.getElementById(t.dataset.tab).classList.add('active');
}));
document.querySelectorAll('.switch input').forEach(c=>c.addEventListener('change',function(){
    this.parentElement.querySelector('.switch-label').textContent=this.checked?'Visible':'Hidden';
}));
document.querySelectorAll('.rm-row').forEach(b=>b.addEventListener('click',function(){this.closest('.repeat-row').remove();}));
document.querySelectorAll('.add-row').forEach(btn=>btn.addEventListener('click',function(){
    let i=parseInt(this.dataset.next);this.dataset.next=i+1;
    const fields=JSON.parse(this.dataset.fields);const list=this.previousElementSibling;
    let html='<div class="repeat-row"><div class="repeat-grid">';
    for(const[fk,ft]of Object.entries(fields)){
        const lbl=fk.charAt(0).toUpperCase()+fk.slice(1).replace(/_/g,' ');
        if(ft==='image'){html+=`<div class="form-row"><label>${lbl}</label><input type="hidden" name="rows[${i}][${fk}]" value=""><input type="file" name="rowfile_${i}_${fk}" accept="image/*"></div>`;}
        else if(ft==='textarea'){html+=`<div class="form-row"><label>${lbl}</label><textarea name="rows[${i}][${fk}]" rows="2"></textarea></div>`;}
        else{html+=`<div class="form-row"><label>${lbl}</label><input type="text" name="rows[${i}][${fk}]" value=""></div>`;}
    }
    html+='</div><button type="button" class="btn btn-danger btn-sm rm-row"><i class="ti-trash"></i></button></div>';
    list.insertAdjacentHTML('beforeend',html);
    list.lastElementChild.querySelector('.rm-row').addEventListener('click',function(){this.closest('.repeat-row').remove();});
}));
</script>
@endsection
