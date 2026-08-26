@extends('layouts.client')
@section('title', 'Notifications')
@section('heading', 'Notifications')

@section('content')
<div class="panel"><div class="panel-body">
    @forelse($notifications as $n)
        <div style="display:flex;gap:14px;padding:14px 0;border-bottom:1px solid #eef0f5">
            <span class="ic" style="width:40px;height:40px;border-radius:8px;background:#019ba5;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="ti-bell"></i></span>
            <div>
                <strong>{{ $n->title }}</strong>
                <p style="margin:2px 0;color:#555">{{ $n->body }}</p>
                <small style="color:#8a91a5">{{ $n->created_at->diffForHumans() }}</small>
            </div>
        </div>
    @empty
        <div class="empty"><i class="ti-bell"></i>No notifications</div>
    @endforelse
</div></div>
{{ $notifications->links() }}
@endsection
