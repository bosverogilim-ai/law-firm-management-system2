@extends('layouts.admin')
@section('title', 'Attendance')
@section('heading', 'HR — Attendance')

@section('content')
<div class="page-head"><h1>Attendance — {{ $date->format('M d, Y') }}</h1>
    <form method="get" class="toolbar"><input type="date" name="date" value="{{ $date->toDateString() }}" style="padding:8px;border:1px solid #e6e9f0;border-radius:6px"><button class="btn btn-navy btn-sm">View</button></form>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Employee</th><th>Status</th><th>Clock In</th><th>Clock Out</th><th>Record</th></tr></thead>
        <tbody>
        @foreach($staff as $member)
            @php($rec = $records->get($member->id))
            <tr>
                <td><strong>{{ $member->name }}</strong><br><small>{{ $member->position }}</small></td>
                <td>
                    @if($rec)<span class="badge badge-{{ ['present'=>'green','remote'=>'blue','late'=>'amber','absent'=>'red','leave'=>'gray'][$rec->status] ?? 'gray' }}">{{ ucfirst($rec->status) }}</span>
                    @else<span class="badge badge-gray">Not recorded</span>@endif
                </td>
                <td>{{ $rec && $rec->clock_in ? $rec->clock_in->format('H:i') : '—' }}</td>
                <td>{{ $rec && $rec->clock_out ? $rec->clock_out->format('H:i') : '—' }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.hr.attendance.store') }}" style="display:flex;gap:6px;align-items:center">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $member->id }}">
                        <input type="hidden" name="work_date" value="{{ $date->toDateString() }}">
                        <select name="status" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                            @foreach(['present','remote','late','absent','leave'] as $s)<option value="{{ $s }}" {{ $rec && $rec->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
                        </select>
                        <input type="time" name="clock_in" value="{{ $rec && $rec->clock_in ? $rec->clock_in->format('H:i') : '' }}" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                        <input type="time" name="clock_out" value="{{ $rec && $rec->clock_out ? $rec->clock_out->format('H:i') : '' }}" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px">
                        <button class="btn btn-primary btn-sm">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
