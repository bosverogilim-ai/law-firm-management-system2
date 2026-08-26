@extends('layouts.admin')
@section('title', 'Leave Requests')
@section('heading', 'HR — Leave Requests')

@section('content')
<div class="page-head"><h1>Leave Requests</h1>
    <button class="btn btn-primary" onclick="document.getElementById('newLeave').style.display='block'"><i class="ti-plus"></i> Record Leave</button>
</div>

<div id="newLeave" class="panel" style="display:none"><div class="panel-body">
    <form method="POST" action="{{ route('admin.hr.leave.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-row"><label>Employee *</label><select name="user_id" required><option value="">—</option>@foreach($staff as $id=>$n)<option value="{{ $id }}">{{ $n }}</option>@endforeach</select></div>
            <div class="form-row"><label>Type</label><select name="type">@foreach(['annual'=>'Annual','sick'=>'Sick','unpaid'=>'Unpaid','maternity'=>'Maternity'] as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
            <div class="form-row"><label>Start Date *</label><input type="date" name="start_date" required></div>
            <div class="form-row"><label>End Date *</label><input type="date" name="end_date" required></div>
        </div>
        <div class="form-row"><label>Reason</label><textarea name="reason"></textarea></div>
        <button class="btn btn-primary btn-sm">Submit</button>
    </form>
</div></div>

<div class="toolbar" style="margin-bottom:16px">
    <a href="{{ route('admin.hr.leave.index') }}" class="btn btn-sm {{ !request('status')?'btn-navy':'btn-light' }}">All</a>
    @foreach(['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $k=>$v)
        <a href="{{ route('admin.hr.leave.index',['status'=>$k]) }}" class="btn btn-sm {{ request('status')===$k?'btn-navy':'btn-light' }}">{{ $v }}</a>
    @endforeach
</div>

<div class="panel">
    <table class="table">
        <thead><tr><th>Employee</th><th>Type</th><th>Period</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($requests as $req)
            <tr>
                <td><strong>{{ $req->user?->name }}</strong></td>
                <td>{{ ucfirst($req->type) }}</td>
                <td>{{ $req->start_date->format('M d') }} – {{ $req->end_date->format('M d, Y') }}</td>
                <td>{{ Str::limit($req->reason, 30) ?: '—' }}</td>
                <td><span class="badge badge-{{ ['pending'=>'amber','approved'=>'green','rejected'=>'red'][$req->status] }}">{{ ucfirst($req->status) }}</span></td>
                <td style="white-space:nowrap">
                    @if($req->status==='pending')
                        <form method="POST" action="{{ route('admin.hr.leave.update',$req) }}" style="display:inline">@csrf @method('PUT')<input type="hidden" name="status" value="approved"><button class="btn btn-light btn-sm" style="color:#1e7e51">Approve</button></form>
                        <form method="POST" action="{{ route('admin.hr.leave.update',$req) }}" style="display:inline">@csrf @method('PUT')<input type="hidden" name="status" value="rejected"><button class="btn btn-light btn-sm" style="color:#b71c1c">Reject</button></form>
                    @else
                        <small>by {{ $req->approver?->name }}</small>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-time"></i>No leave requests</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $requests->links() }}
@endsection
