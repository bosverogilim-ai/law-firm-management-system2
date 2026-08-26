@extends('layouts.client')
@section('title', 'Appointments')
@section('heading', 'My Appointments')

@section('content')
<div class="panel">
    <table class="table">
        <thead><tr><th>Title</th><th>With</th><th>Case</th><th>When</th><th>Location</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($appointments as $a)
            <tr>
                <td><strong>{{ $a->title }}</strong></td>
                <td>{{ $a->user?->name ?? '—' }}</td>
                <td>{{ $a->matter?->matter_ref ?? '—' }}</td>
                <td>{{ $a->starts_at->format('M d, Y H:i') }}</td>
                <td>{{ $a->location ?? '—' }}</td>
                <td><span class="badge badge-{{ ['confirmed'=>'green','scheduled'=>'blue','completed'=>'gray','cancelled'=>'red'][$a->status] ?? 'gray' }}">{{ ucfirst($a->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-calendar"></i>No appointments</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $appointments->links() }}
@endsection
