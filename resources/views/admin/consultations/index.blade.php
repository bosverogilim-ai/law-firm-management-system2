@extends('layouts.admin')
@section('title', 'Consultations')
@section('heading', 'Consultation Bookings')

@section('content')
<div class="page-head"><h1>Consultation Bookings</h1>
    <div class="toolbar">
        @foreach(['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $v)
            <a href="{{ route('admin.consultations.index', array_filter(['status'=>$k])) }}" class="btn btn-sm {{ request('status')===$k || (request('status')===null && $k==='') ? 'btn-navy':'btn-light' }}">{{ $v }}</a>
        @endforeach
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Name</th><th>Contact</th><th>Practice Area</th><th>Preferred</th><th>Assigned</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($consultations as $c)
            <tr>
                <td><strong>{{ $c->name }}</strong></td>
                <td>{{ $c->email }}<br><small>{{ $c->phone }}</small></td>
                <td>{{ $c->practiceArea?->title ?? '—' }}</td>
                <td>{{ optional($c->preferred_date)->format('M d, Y') ?? '—' }} {{ $c->preferred_time }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.consultations.update',$c) }}" style="display:flex;gap:6px">
                        @csrf @method('PUT')
                        <select name="assigned_to" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                            <option value="">Unassigned</option>
                            @foreach($lawyers as $l)<option value="{{ $l->id }}" {{ $c->assigned_to==$l->id?'selected':'' }}>{{ $l->name }}</option>@endforeach
                        </select>
                        <select name="status" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                            @foreach(['pending','confirmed','completed','cancelled'] as $s)<option value="{{ $s }}" {{ $c->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
                        </select>
                        <button class="btn btn-primary btn-sm">Save</button>
                    </form>
                </td>
                <td><span class="badge badge-{{ ['pending'=>'amber','confirmed'=>'blue','completed'=>'green','cancelled'=>'red'][$c->status] ?? 'gray' }}">{{ ucfirst($c->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-calendar"></i>No consultation bookings</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $consultations->links() }}
@endsection
