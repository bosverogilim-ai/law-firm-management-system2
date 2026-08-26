<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Valour Chambers Admin</title>
    <link href="{{ asset('assets/css/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php($u = auth()->user())
<div class="app">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}">Valour<span>Chambers</span></a>
        </div>
        <nav class="sidebar-nav">
            @php($r = request()->route()->getName())
            <a href="{{ route('admin.dashboard') }}" class="{{ $r==='admin.dashboard'?'active':'' }}"><i class="ti-dashboard"></i> Dashboard</a>

            <span class="nav-label">Website</span>
            <a href="{{ route('admin.customization.index') }}" class="{{ str_starts_with($r,'admin.customization')?'active':'' }}"><i class="ti-paint-roller"></i> Customization</a>
            <a href="{{ route('admin.practice-areas.index') }}" class="{{ str_starts_with($r,'admin.practice-areas')?'active':'' }}"><i class="ti-briefcase"></i> Practice Areas</a>
            <a href="{{ route('admin.attorneys.index') }}" class="{{ str_starts_with($r,'admin.attorneys')?'active':'' }}"><i class="ti-user"></i> Attorneys</a>
            <a href="{{ route('admin.case-studies.index') }}" class="{{ str_starts_with($r,'admin.case-studies')?'active':'' }}"><i class="ti-medall"></i> Case Studies</a>
            <a href="{{ route('admin.testimonials.index') }}" class="{{ str_starts_with($r,'admin.testimonials')?'active':'' }}"><i class="ti-comments"></i> Testimonials</a>
            @php($blogOpen = str_starts_with($r,'admin.blog'))
            <div class="nav-group" data-group="blog">
                <button type="button" class="nav-group-toggle {{ $blogOpen?'active':'' }}" aria-expanded="{{ $blogOpen?'true':'false' }}">
                    <span><i class="ti-write"></i> Blog</span>
                    <i class="ti-angle-down chev"></i>
                </button>
                <div class="nav-group-body" @if(!$blogOpen) hidden @endif>
                    <a href="{{ route('admin.blog.index') }}" class="sub {{ $r==='admin.blog.index'?'active':'' }}">All Posts</a>
                    <a href="{{ route('admin.blog.create') }}" class="sub {{ $r==='admin.blog.create'?'active':'' }}">New Post</a>
                    <a href="{{ route('admin.blog.categories.index') }}" class="sub {{ str_starts_with($r,'admin.blog.categories')?'active':'' }}">Categories</a>
                </div>
            </div>
            <a href="{{ route('admin.faqs.index') }}" class="{{ str_starts_with($r,'admin.faqs')?'active':'' }}"><i class="ti-help"></i> FAQs</a>
            <a href="{{ route('admin.careers.index') }}" class="{{ str_starts_with($r,'admin.careers')?'active':'' }}"><i class="ti-id-badge"></i> Careers</a>
            <a href="{{ route('admin.resources.index') }}" class="{{ str_starts_with($r,'admin.resources')?'active':'' }}"><i class="ti-download"></i> Resources</a>
            <a href="{{ route('admin.locations.index') }}" class="{{ str_starts_with($r,'admin.locations')?'active':'' }}"><i class="ti-location-pin"></i> Office Locations</a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ str_starts_with($r,'admin.settings')?'active':'' }}"><i class="ti-settings"></i> Site Settings</a>

            <span class="nav-label">CRM</span>
            <a href="{{ route('admin.enquiries.index') }}" class="{{ str_starts_with($r,'admin.enquiries')?'active':'' }}"><i class="ti-email"></i> Enquiries</a>
            <a href="{{ route('admin.consultations.index') }}" class="{{ str_starts_with($r,'admin.consultations')?'active':'' }}"><i class="ti-calendar"></i> Consultations</a>
            <a href="{{ route('admin.leads.index') }}" class="{{ str_starts_with($r,'admin.leads')?'active':'' }}"><i class="ti-target"></i> Leads</a>
            <a href="{{ route('admin.follow-ups.index') }}" class="{{ str_starts_with($r,'admin.follow-ups')?'active':'' }}"><i class="ti-bell"></i> Follow-ups</a>
            <a href="{{ route('admin.referrals.index') }}" class="{{ str_starts_with($r,'admin.referrals')?'active':'' }}"><i class="ti-share"></i> Referrals</a>
            <a href="{{ route('admin.newsletter.index') }}" class="{{ str_starts_with($r,'admin.newsletter')?'active':'' }}"><i class="ti-rss"></i> Newsletter</a>
            <a href="{{ route('admin.campaigns.index') }}" class="{{ str_starts_with($r,'admin.campaigns')?'active':'' }}"><i class="ti-email"></i> Email Campaigns</a>

            <span class="nav-label">Practice</span>
            <a href="{{ route('admin.clients.index') }}" class="{{ str_starts_with($r,'admin.clients')?'active':'' }}"><i class="ti-users"></i> Clients</a>
            <a href="{{ route('admin.matters.index') }}" class="{{ str_starts_with($r,'admin.matters')?'active':'' }}"><i class="ti-folder"></i> Cases / Matters</a>
            <a href="{{ route('admin.tasks.index') }}" class="{{ str_starts_with($r,'admin.tasks')?'active':'' }}"><i class="ti-check-box"></i> Tasks</a>
            <a href="{{ route('admin.conflict-checks.index') }}" class="{{ str_starts_with($r,'admin.conflict-checks')?'active':'' }}"><i class="ti-search"></i> Conflict Check</a>
            <a href="{{ route('admin.documents.index') }}" class="{{ str_starts_with($r,'admin.documents')?'active':'' }}"><i class="ti-files"></i> Document Repository</a>
            <a href="{{ route('admin.knowledge.index') }}" class="{{ str_starts_with($r,'admin.knowledge')?'active':'' }}"><i class="ti-book"></i> Knowledge Base</a>

            <span class="nav-label">Finance</span>
            <a href="{{ route('admin.invoices.index') }}" class="{{ str_starts_with($r,'admin.invoices')?'active':'' }}"><i class="ti-receipt"></i> Invoices</a>
            <a href="{{ route('admin.expenses.index') }}" class="{{ str_starts_with($r,'admin.expenses')?'active':'' }}"><i class="ti-wallet"></i> Expenses</a>
            <a href="{{ route('admin.reports.index') }}" class="{{ str_starts_with($r,'admin.reports')?'active':'' }}"><i class="ti-bar-chart"></i> Reports</a>

            <span class="nav-label">HR &amp; Comms</span>
            <a href="{{ route('admin.hr.leave.index') }}" class="{{ $r==='admin.hr.leave.index'?'active':'' }}"><i class="ti-time"></i> Leave Requests</a>
            <a href="{{ route('admin.hr.attendance.index') }}" class="{{ $r==='admin.hr.attendance.index'?'active':'' }}"><i class="ti-calendar"></i> Attendance</a>
            <a href="{{ route('admin.performance-reviews.index') }}" class="{{ str_starts_with($r,'admin.performance-reviews')?'active':'' }}"><i class="ti-star"></i> Performance</a>
            <a href="{{ route('admin.messages.index') }}" class="{{ str_starts_with($r,'admin.messages')?'active':'' }}"><i class="ti-comment-alt"></i> Internal Messages</a>
            <a href="{{ route('admin.activity.index') }}" class="{{ str_starts_with($r,'admin.activity')?'active':'' }}"><i class="ti-pulse"></i> Activity Feed</a>
            <a href="{{ route('admin.announcements.index') }}" class="{{ str_starts_with($r,'admin.announcements')?'active':'' }}"><i class="ti-announcement"></i> Announcements</a>

            @if($u->isAdmin())
                <span class="nav-label">Administration</span>
                <a href="{{ route('admin.users.index') }}" class="{{ str_starts_with($r,'admin.users')?'active':'' }}"><i class="ti-shield"></i> Users</a>
                <a href="{{ route('admin.roles.index') }}" class="{{ str_starts_with($r,'admin.roles')?'active':'' }}"><i class="ti-key"></i> Roles &amp; Permissions</a>
                <a href="{{ route('admin.branches.index') }}" class="{{ str_starts_with($r,'admin.branches')?'active':'' }}"><i class="ti-layout-grid2"></i> Branches</a>
                <a href="{{ route('admin.workflows.index') }}" class="{{ str_starts_with($r,'admin.workflows')?'active':'' }}"><i class="ti-control-shuffle"></i> Workflow Automation</a>
                <a href="{{ route('admin.compliance.index') }}" class="{{ str_starts_with($r,'admin.compliance')?'active':'' }}"><i class="ti-clipboard"></i> Compliance</a>
                <a href="{{ route('admin.audit-logs.index') }}" class="{{ str_starts_with($r,'admin.audit-logs')?'active':'' }}"><i class="ti-list"></i> Audit Logs</a>
            @endif
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">
        <header class="topbar">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="ti-menu"></i></button>
            <h1>@yield('heading', 'Dashboard')</h1>
            <div class="topbar-right">
                <a href="{{ route('home') }}" target="_blank" class="view-site"><i class="ti-world"></i> View Site</a>
                <div class="user-chip">
                    <span class="avatar">{{ strtoupper(substr($u->name,0,1)) }}</span>
                    <div class="u-meta">
                        <strong>{{ $u->name }}</strong>
                        <small>{{ $u->role?->label }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Logout"><i class="ti-power-off"></i></button></form>
                </div>
            </div>
        </header>

        <main class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-error"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
<script>
    // Sidebar collapsible groups (Blog, etc.) — remember open state per group.
    (function () {
        document.querySelectorAll('.sidebar-nav .nav-group').forEach(function (group) {
            var key = 'nav-group:' + group.dataset.group;
            var btn = group.querySelector('.nav-group-toggle');
            var body = group.querySelector('.nav-group-body');
            if (!btn || !body) return;

            // Restore remembered state, but never collapse if we're on a route
            // that belongs to this group (so the current page is always reachable).
            var onActivePage = btn.classList.contains('active');
            var stored = localStorage.getItem(key);
            if (!onActivePage && stored === 'closed') {
                body.hidden = true;
                btn.setAttribute('aria-expanded', 'false');
            } else if (stored === 'open' || onActivePage) {
                body.hidden = false;
                btn.setAttribute('aria-expanded', 'true');
            }

            btn.addEventListener('click', function () {
                var willOpen = body.hidden;
                body.hidden = !willOpen;
                btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                localStorage.setItem(key, willOpen ? 'open' : 'closed');
            });
        });
    })();
</script>
</body>
</html>
