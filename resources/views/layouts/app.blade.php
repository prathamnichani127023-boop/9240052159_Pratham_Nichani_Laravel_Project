<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hotel Booking') · Hotel Booking System</title>
    <script>try{var t=localStorage.getItem('theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');document.documentElement.setAttribute('data-bs-theme',t)}catch(e){}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/hotel.css') }}" rel="stylesheet">
</head>
<body>
@php
    $isAdmin = auth()->user()->isAdmin();
    $menu = $isAdmin ? [
        ['admin.dashboard', 'admin.dashboard', '📊', 'Dashboard'],
        ['admin.rooms.index', 'admin.rooms.*', '🛏️', 'Rooms'],
        ['admin.categories.index', 'admin.categories.*', '🏷️', 'Categories'],
        ['admin.customers.index', 'admin.customers.*', '👥', 'Customers'],
        ['admin.bookings.index', 'admin.bookings.*', '📅', 'Bookings'],
        ['admin.payments.index', 'admin.payments.*', '💳', 'Payments'],
        ['admin.reports', 'admin.reports', '📈', 'Reports'],
    ] : [
        ['user.dashboard', 'user.dashboard', '🏠', 'Dashboard'],
        ['user.rooms.index', 'user.rooms.*', '🛏️', 'View Rooms'],
        ['user.bookings.create', 'user.bookings.create', '➕', 'Book Room'],
        ['user.bookings.index', 'user.bookings.index', '📅', 'My Bookings'],
        ['user.bookings.history', 'user.bookings.history', '🕘', 'History'],
        ['user.payments.index', 'user.payments.*', '💳', 'Payments'],
        ['user.profile', 'user.profile*', '👤', 'Profile'],
    ];
@endphp
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ url('/') }}"><i>🏨</i> Hotel Booking</a>
        <div class="nav-label">{{ $isAdmin ? 'Administration' : 'Menu' }}</div>
        @foreach($menu as [$route, $pattern, $icon, $label])
            <a href="{{ route($route) }}" class="side-link {{ request()->routeIs($pattern) ? 'active' : '' }}"><span class="ic">{{ $icon }}</span>{{ $label }}</a>
        @endforeach
        <div class="side-foot">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="lh-sm overflow-hidden"><div class="text-white fw-semibold text-truncate">{{ auth()->user()->name }}</div><small class="opacity-75 text-capitalize">{{ auth()->user()->role }}</small></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm w-100 btn-outline-light">Logout</button></form>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <button class="icon-btn menu-btn" id="menuBtn" aria-label="Menu">☰</button>
            <h1>@yield('title')</h1>
            <button class="icon-btn ms-auto" id="themeBtn" aria-label="Toggle theme">🌙</button>
        </header>
        <main class="content">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/hotel.js') }}"></script>
@stack('scripts')
</body>
</html>
