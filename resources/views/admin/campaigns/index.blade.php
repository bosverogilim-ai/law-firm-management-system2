@extends('layouts.admin')
@section('title', 'Email Campaigns')
@section('heading', 'Email Campaigns')

@section('content')
<div class="page-head"><h1>Email Campaigns</h1>
    <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New Campaign</a>
</div>
<p style="color:#8a91a5"><i class="ti-info"></i> {{ $subscribers }} active newsletter subscriber(s) will receive sent campaigns.</p>
<div class="panel">
    <table class="table">
        <thead><tr><th>Name</th><th>Subject</th><th>Status</th><th>Recipients</th><th>Sent</th><th></th></tr></thead>
        <tbody>
        @forelse($campaigns as $c)
            <tr>
                <td><strong>{{ $c->name }}</strong></td>
                <td>{{ Str::limit($c->subject, 40) }}</td>
                <td><span class="badge badge-{{ $c->status==='sent'?'green':'gray' }}">{{ ucfirst($c->status) }}</span></td>
                <td>{{ $c->recipients_count }}</td>
                <td>{{ optional($c->sent_at)->format('M d, Y') ?? '—' }}</td>
                <td style="text-align:right;white-space:nowrap">
                    @if($c->status!=='sent')
                        <a href="{{ route('admin.campaigns.edit',$c) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.campaigns.send',$c) }}" style="display:inline" onsubmit="return confirm('Send this campaign to all active subscribers?')">@csrf<button class="btn btn-primary btn-sm"><i class="ti-email"></i> Send</button></form>
                    @endif
                    <form method="POST" action="{{ route('admin.campaigns.destroy',$c) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-email"></i>No campaigns yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $campaigns->links() }}
@endsection
