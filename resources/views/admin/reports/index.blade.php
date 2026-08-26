@extends('layouts.admin')
@section('title', 'Reports')
@section('heading', 'Reports &amp; Analytics')

@section('content')
<div class="page-head"><h1>Reports &amp; Analytics</h1>
    <form method="get" class="toolbar">
        <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" style="padding:8px;border:1px solid #e6e9f0;border-radius:6px">
        <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" style="padding:8px;border:1px solid #e6e9f0;border-radius:6px">
        <button class="btn btn-navy btn-sm">Filter</button>
    </form>
</div>

<div class="stat-grid">
    <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-folder"></i></div><div><div class="v">{{ $cases['total'] }}</div><div class="l">Cases (period)</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#111111"><i class="ti-receipt"></i></div><div><div class="v">${{ number_format($finance['billed'],0) }}</div><div class="l">Billed</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#2e9e6b"><i class="ti-wallet"></i></div><div><div class="v">${{ number_format($finance['collected'],0) }}</div><div class="l">Collected</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#d9534f"><i class="ti-shopping-cart"></i></div><div><div class="v">${{ number_format($finance['expenses'],0) }}</div><div class="l">Expenses</div></div></div>
</div>

<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Cases by Status</h2><a href="{{ route('admin.reports.cases.export') }}" class="btn btn-light btn-sm"><i class="ti-download"></i> Export CSV</a></div>
        <table class="table"><thead><tr><th>Status</th><th>Count</th></tr></thead><tbody>
        @foreach($cases['byStatus'] as $status => $count)
            <tr><td>{{ Str::headline($status) }}</td><td>{{ $count }}</td></tr>
        @endforeach
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Lawyer Performance</h2><a href="{{ route('admin.reports.finance.export') }}" class="btn btn-light btn-sm"><i class="ti-download"></i> Finance CSV</a></div>
        <table class="table"><thead><tr><th>Lawyer</th><th>Cases Led</th></tr></thead><tbody>
        @foreach($lawyers as $lawyer)
            <tr><td>{{ $lawyer->name }}</td><td>{{ $lawyer->led_matters_count }}</td></tr>
        @endforeach
        </tbody></table>
    </div>
</div>
<p style="color:#8a91a5"><i class="ti-info"></i> Use the <strong>Print / PDF</strong> option in your browser for printable reports, and the CSV exports open directly in Excel.</p>
@endsection
