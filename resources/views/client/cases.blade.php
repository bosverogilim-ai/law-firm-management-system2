@extends('layouts.client')
@section('title', 'My Cases')
@section('heading', 'My Cases')

@section('content')
<div class="panel">
    <table class="table">
        <thead><tr><th>Ref</th><th>Title</th><th>Practice Area</th><th>Lead Lawyer</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($matters as $m)
            <tr>
                <td>{{ $m->matter_ref }}</td>
                <td><strong>{{ $m->title }}</strong></td>
                <td>{{ $m->practiceArea?->title ?? '—' }}</td>
                <td>{{ $m->leadLawyer?->name ?? '—' }}</td>
                <td><span class="badge badge-blue">{{ Str::headline($m->status) }}</span></td>
                <td style="text-align:right"><a href="{{ route('client.cases.show',$m) }}" class="btn btn-light btn-sm">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-folder"></i>You have no cases yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $matters->links() }}
@endsection
