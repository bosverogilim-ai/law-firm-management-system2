@extends('layouts.admin')
@section('title', 'Newsletter')
@section('heading', 'Newsletter Subscribers')

@section('content')
<div class="page-head"><h1>Newsletter Subscribers</h1>
    <a href="{{ route('admin.newsletter.export') }}" class="btn btn-light"><i class="ti-download"></i> Export CSV</a>
</div>
<div class="stat-grid">
    <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-email"></i></div><div><div class="v">{{ $total }}</div><div class="l">Total Subscribers</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#2e9e6b"><i class="ti-check"></i></div><div><div class="v">{{ $active }}</div><div class="l">Active</div></div></div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Email</th><th>Name</th><th>Status</th><th>Subscribed</th><th></th></tr></thead>
        <tbody>
        @forelse($subscribers as $s)
            <tr>
                <td><strong>{{ $s->email }}</strong></td>
                <td>{{ $s->name ?? '—' }}</td>
                <td><span class="badge badge-{{ $s->is_active?'green':'gray' }}">{{ $s->is_active?'Active':'Unsubscribed' }}</span></td>
                <td>{{ $s->created_at->format('M d, Y') }}</td>
                <td style="text-align:right"><form method="POST" action="{{ route('admin.newsletter.destroy',$s) }}" onsubmit="return confirm('Remove subscriber?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form></td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty"><i class="ti-email"></i>No subscribers yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $subscribers->links() }}
@endsection
