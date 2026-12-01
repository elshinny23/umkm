<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — Admin {{ config('shop.name') }}</title>
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="admin-body">
@php
    $menu = [
        ['admin.dashboard', 'Dashboard', 'grid', 'admin.dashboard'],
        ['admin.orders.index', 'Pesanan', 'box', 'admin.orders.*'],
        ['admin.products.index', 'Produk', 'tag', 'admin.products.*'],
        ['admin.categories.index', 'Kategori', 'layers', 'admin.categories.*'],
        ['admin.gallery.index', 'Galeri', 'image', 'admin.gallery.*'],
        ['admin.videos.index', 'Video', 'video', 'admin.videos.*'],
        ['admin.reviews.index', 'Ulasan', 'star', 'admin.reviews.*'],
        ['admin.messages.index', 'Pesan Masuk', 'inbox', 'admin.messages.*'],
        ['admin.users.index', 'Pengguna', 'users', 'admin.users.*'],
    ];
    $unreadMessages = \App\Models\Message::where('is_read', false)->count();
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
@endphp

<div class="admin-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand brand-light">
            <span class="brand-dots" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span class="brand-name">{{ config('shop.name') }}</span>
        </a>
        <span class="sidebar-label">Panel Admin</span>
        <nav aria-label="Menu admin">
            <ul>
                @foreach ($menu as [$route, $label, $icon, $pattern])
                    <li>
                        <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                            <x-icon name="{{ $icon }}" /> <span>{{ $label }}</span>
                            @if ($route === 'admin.messages.index' && $unreadMessages > 0)<b class="pill">{{ $unreadMessages }}</b>@endif
                            @if ($route === 'admin.orders.index' && $pendingOrders > 0)<b class="pill">{{ $pendingOrders }}</b>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="sidebar-foot">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="home" /> <span>Lihat Website</span></a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"><x-icon name="log-out" /> <span>Keluar</span></button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="nav-toggle" aria-label="Menu" data-sidebar-toggle><x-icon name="menu" /></button>
            <h1>@yield('heading', 'Dashboard')</h1>
            <div class="admin-user">
                <x-avatar :user="auth()->user()" />
                <span>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator</small>
                </span>
            </div>
        </header>

        <main class="admin-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
