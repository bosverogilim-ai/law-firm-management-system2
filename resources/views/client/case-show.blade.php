@extends('layouts.client')
@section('title', $matter->title)
@section('heading', 'Case Details')

@section('content')
<div class="page-head"><h1>{{ $matter->title }} <small style="color:#8a91a5;font-size:14px">{{ $matter->matter_ref }}</small></h1>
    <a href="{{ route('client.cases') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Overview</h2></div><div class="panel-body">
        <p><strong>Status:</strong> <span class="badge badge-blue">{{ Str::headline($matter->status) }}</span></p>
        <p><strong>Practice Area:</strong> {{ $matter->practiceArea?->title ?? '—' }}</p>
        <p><strong>Lead Lawyer:</strong> {{ $matter->leadLawyer?->name ?? '—' }}</p>
        <p><strong>Opened:</strong> {{ optional($matter->opened_date)->format('M d, Y') }}</p>
        <p style="margin-top:10px">{{ $matter->description }}</p>
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Upcoming Court Dates</h2></div>
        <table class="table"><tbody>
        @forelse($matter->courtDates as $cd)
            <tr><td>{{ $cd->title }}<br><small>{{ $cd->court }}</small></td><td>{{ $cd->hearing_at->format('M d, Y H:i') }}</td></tr>
        @empty<tr><td class="empty">None scheduled</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Case Updates</h2></div><div class="panel-body">
        @forelse($matter->notes as $note)
            <div style="border-left:3px solid #019ba5;padding:6px 14px;margin-bottom:10px;background:#fafbfd">
                <small style="color:#8a91a5">{{ $note->created_at->format('M d, Y') }}</small>
                <div>{{ $note->body }}</div>
            </div>
        @empty<p class="empty">No public updates yet</p>@endforelse
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Shared Documents</h2></div>
        <table class="table"><tbody>
        @forelse($matter->documents as $doc)
            <tr><td><i class="ti-file"></i> {{ $doc->title }}</td><td style="text-align:right"><a href="{{ route('client.documents.download',$doc) }}" class="btn btn-light btn-sm">Download</a></td></tr>
        @empty<tr><td class="empty">No shared documents</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
@endsection
