<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Portal') | Valour Chambers</title>
    <link href="{{ asset('assets/css/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php($u = auth()->user())
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><a href="{{ route('client.dashboard') }}">Valour<span>Chambers</span></a></div>
        <nav class="sidebar-nav">
            @php($r = request()->route()->getName())
            <span class="nav-label">Client Portal</span>
            <a href="{{ route('client.dashboard') }}" class="{{ $r==='client.dashboard'?'active':'' }}"><i class="ti-dashboard"></i> Dashboard</a>
            <a href="{{ route('client.cases') }}" class="{{ str_starts_with($r,'client.cases')?'active':'' }}"><i class="ti-folder"></i> My Cases</a>
            <a href="{{ route('client.appointments') }}" class="{{ $r==='client.appointments'?'active':'' }}"><i class="ti-calendar"></i> Appointments</a>
            <a href="{{ route('client.messages') }}" class="{{ $r==='client.messages'?'active':'' }}"><i class="ti-comments"></i> Messages</a>
            <a href="{{ route('client.documents') }}" class="{{ $r==='client.documents'?'active':'' }}"><i class="ti-files"></i> Documents</a>
            <a href="{{ route('client.invoices') }}" class="{{ str_starts_with($r,'client.invoices')?'active':'' }}"><i class="ti-receipt"></i> Invoices</a>
            <a href="{{ route('client.notifications') }}" class="{{ $r==='client.notifications'?'active':'' }}"><i class="ti-bell"></i> Notifications</a>
        </nav>
    </aside>
    <div class="main">
        <header class="topbar">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="ti-menu"></i></button>
            <h1>@yield('heading', 'Dashboard')</h1>
            <div class="topbar-right">
                <a href="{{ route('home') }}" target="_blank" class="view-site"><i class="ti-world"></i> Website</a>
                <div class="user-chip">
                    <span class="avatar">{{ strtoupper(substr($u->name,0,1)) }}</span>
                    <div class="u-meta"><strong>{{ $u->name }}</strong><small>Client</small></div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Logout"><i class="ti-power-off"></i></button></form>
                </div>
            </div>
        </header>
        <main class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
