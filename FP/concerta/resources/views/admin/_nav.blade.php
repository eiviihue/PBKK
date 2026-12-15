<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.dashboard') }}" class="nj-folder-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-fill"></i> Dashboard</a>
    <a href="{{ route('admin.events') }}" class="nj-folder-tab {{ request()->routeIs('admin.events*') ? 'active' : '' }}"><i class="bi bi-music-note-list"></i> Events &amp; Tickets</a>
    <a href="{{ route('admin.bookings') }}" class="nj-folder-tab {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Bookings &amp; Payments</a>
    <a href="{{ route('officer.checkin') }}" class="nj-folder-tab {{ request()->routeIs('officer.*') ? 'active' : '' }}"><i class="bi bi-qr-code-scan"></i> QR Check-In</a>
    <a href="{{ route('admin.reports') }}" class="nj-folder-tab {{ request()->routeIs('admin.reports*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.users') }}" class="nj-folder-tab {{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> Users &amp; Roles</a>
    @endif
</div>
