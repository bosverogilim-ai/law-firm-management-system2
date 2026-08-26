@extends('layouts.client')
@section('title', 'Messages')
@section('heading', 'Secure Messages')

@section('content')
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Send a Message</h2></div><div class="panel-body">
        <form method="POST" action="{{ route('client.messages') }}">
            @csrf
            <div class="form-row"><label>Regarding Case</label><select name="matter_id"><option value="">General</option>@foreach($matters as $id=>$t)<option value="{{ $id }}">{{ $t }}</option>@endforeach</select></div>
            <div class="form-row"><label>Subject</label><input type="text" name="subject"></div>
            <div class="form-row"><label>Message *</label><textarea name="body" required></textarea></div>
            <button class="btn btn-primary"><i class="ti-email"></i> Send to Legal Team</button>
        </form>
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Conversation</h2></div><div class="panel-body">
        @forelse($messages as $msg)
            <div style="border:1px solid #e6e9f0;border-radius:8px;padding:12px 14px;margin-bottom:10px;{{ $msg->sender_id===auth()->id()?'background:#f5f7fb':'' }}">
                <div style="font-size:12px;color:#8a91a5">{{ $msg->sender?->name }} → {{ $msg->recipient?->name ?? 'Legal Team' }} · {{ $msg->created_at->format('M d, H:i') }}</div>
                @if($msg->subject)<strong>{{ $msg->subject }}</strong><br>@endif
                {{ $msg->body }}
            </div>
        @empty<p class="empty">No messages yet</p>@endforelse
        {{ $messages->links() }}
    </div></div>
</div>
@endsection
