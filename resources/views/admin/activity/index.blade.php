@extends('layouts.admin')
@section('title', 'Activity Feed')
@section('heading', 'Team Activity Feed')

@section('content')
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Recent Changes</h2></div><div class="panel-body">
        @forelse($feed as $item)
            <div style="display:flex;gap:12px;padding:11px 0;border-bottom:1px solid #eef0f5">
                <span class="avatar" style="width:34px;height:34px;border-radius:50%;background:#111111;color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0">{{ strtoupper(substr($item->user,0,1)) }}</span>
                <div>
                    <strong>{{ $item->user }}</strong>
                    <span class="badge badge-{{ ['created'=>'green','updated'=>'blue','deleted'=>'red'][$item->action] ?? 'gray' }}">{{ $item->action }}</span>
                    {{ $item->subject }}
                    <div style="font-size:12px;color:#8a91a5">{{ $item->time->diffForHumans() }}</div>
                </div>
            </div>
        @empty
            <div class="empty"><i class="ti-pulse"></i>No activity recorded yet</div>
        @endforelse
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Sign-in Activity</h2></div>
        <table class="table"><thead><tr><th>User</th><th>Action</th><th>When</th></tr></thead><tbody>
        @forelse($activities as $a)
            <tr><td>{{ $a->user?->name ?? '—' }}</td><td>{{ $a->description ?? $a->action }}</td><td>{{ $a->created_at->diffForHumans() }}</td></tr>
        @empty
            <tr><td colspan="3" class="empty">No sign-in activity yet</td></tr>
        @endforelse
        </tbody></table>
    </div>
</div>
@endsection
