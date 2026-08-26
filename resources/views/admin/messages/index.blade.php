@extends('layouts.admin')
@section('title', 'Internal Messages')
@section('heading', 'Internal Messaging')

@section('content')
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>New Message</h2></div><div class="panel-body">
        <form method="POST" action="{{ route('admin.messages.store') }}">
            @csrf
            <div class="form-row"><label>To *</label><select name="recipient_id" required><option value="">— Select colleague —</option>@foreach($staff as $id=>$n)<option value="{{ $id }}">{{ $n }}</option>@endforeach</select></div>
            <div class="form-row"><label>Subject</label><input type="text" name="subject"></div>
            <div class="form-row"><label>Message *</label><textarea name="body" required></textarea></div>
            <button class="btn btn-primary"><i class="ti-email"></i> Send Message</button>
        </form>
    </div></div>
    <div>
        <div class="panel"><div class="panel-head"><h2>Inbox</h2></div><div class="panel-body">
            @forelse($inbox as $m)
                <div style="border:1px solid #e6e9f0;border-radius:8px;padding:12px 14px;margin-bottom:10px">
                    <div style="font-size:12px;color:#8a91a5">From {{ $m->sender?->name }} · {{ $m->created_at->diffForHumans() }}</div>
                    @if($m->subject)<strong>{{ $m->subject }}</strong><br>@endif{{ $m->body }}
                </div>
            @empty<p class="empty">Inbox is empty</p>@endforelse
        </div></div>
        <div class="panel"><div class="panel-head"><h2>Sent</h2></div><div class="panel-body">
            @forelse($sent as $m)
                <div style="border:1px solid #eef0f5;border-radius:8px;padding:10px 14px;margin-bottom:8px;background:#fafbfd">
                    <div style="font-size:12px;color:#8a91a5">To {{ $m->recipient?->name }} · {{ $m->created_at->diffForHumans() }}</div>
                    {{ Str::limit($m->body, 80) }}
                </div>
            @empty<p class="empty">No sent messages</p>@endforelse
        </div></div>
    </div>
</div>
@endsection
