<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('shop.name').' — Percetakan Digital & Offset')</title>
    <meta name="description" content="@yield('description', config('shop.tagline'))">
    <meta property="og:title" content="@yield('title', config('shop.name'))">
    <meta property="og:description" content="@yield('description', config('shop.tagline'))">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @stack('head')
</head>
<body class="site">
@php
    $shop = config('shop');
    $wa = 'https://wa.me/'.$shop['contact']['whatsapp'];
    $navItems = [
        ['home', 'Beranda', 'home'],
        ['products.index', 'Produk', 'products.*'],
        ['about', 'Tentang Kami', 'about'],
        ['gallery', 'Galeri', 'gallery'],
        ['videos', 'Video', 'videos'],
        ['guide', 'Panduan Cetak', 'guide'],
        ['contact', 'Kontak', 'contact'],
    ];
@endphp

<a href="#konten" class="skip-link">Lompat ke konten</a>

<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span><x-icon name="clock" /> Senin–Sabtu 08.00–20.00</span>
            <span class="topbar-right">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $shop['contact']['phone']) }}"><x-icon name="phone" /> {{ $shop['contact']['phone'] }}</a>
                <a href="{{ $wa }}" target="_blank" rel="noopener"><x-icon name="message" /> WhatsApp</a>
            </span>
        </div>
    </div>

    <div class="container nav-wrap">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $shop['name'] }} — beranda">
            <span class="brand-dots" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span class="brand-name">{{ $shop['name'] }}</span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="main-nav" data-nav-toggle>
            <x-icon name="menu" />
        </button>

        <nav id="main-nav" class="main-nav" aria-label="Menu utama">
            <ul>
                @foreach ($navItems as [$route, $label, $pattern])
                    <li><a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a></li>
                @endforeach
            </ul>

            <div class="nav-actions">
                <a href="{{ route('cart.index') }}" class="cart-link" aria-label="Keranjang ({{ $cartCount }} item)">
                    <x-icon name="cart" />
                    @if ($cartCount > 0)<span class="cart-count">{{ $cartCount }}</span>@endif
                </a>

                @auth
                    <details class="user-menu">
                        <summary>
                            <x-avatar :user="auth()->user()" />
                            <span class="user-name">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</span>
                            <x-icon name="chevron-down" />
                        </summary>
                        <div class="user-dropdown">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"><x-icon name="grid" /> Dashboard Admin</a>
                            @endif
                            <a href="{{ route('orders.index') }}"><x-icon name="box" /> Pesanan Saya</a>
                            <a href="{{ route('account.edit') }}"><x-icon name="user" /> Profil & Password</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"><x-icon name="log-out" /> Keluar</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<main id="konten">
    @if (session('success') || session('error') || $errors->any())
        <div class="container flash-wrap">
            @include('partials.flash')
        </div>
    @endif

    @yield('content')
</main>

<section class="cta-band">
    <div class="container cta-inner">
        <div>
            <h2>Siap mencetak? Konsultasikan kebutuhan Anda gratis.</h2>
            <p>Tim kami membantu memilih bahan, ukuran, dan finishing terbaik sesuai anggaran Anda.</p>
        </div>
        <div class="cta-actions">
            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Lihat Produk</a>
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><x-icon name="message" /> Chat WhatsApp</a>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a href="{{ route('home') }}" class="brand brand-light">
                <span class="brand-dots" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                <span class="brand-name">{{ $shop['name'] }}</span>
            </a>
            <p class="footer-about">{{ $shop['tagline'] }} Melayani cetak digital, offset, banner, stiker, merchandise, dan kemasan sejak {{ $shop['founded'] }}.</p>
            <div class="social">
                <a href="{{ $shop['social']['instagram'] }}" target="_blank" rel="noopener">Instagram</a>
                <a href="{{ $shop['social']['facebook'] }}" target="_blank" rel="noopener">Facebook</a>
                <a href="{{ $shop['social']['tiktok'] }}" target="_blank" rel="noopener">TikTok</a>
            </div>
        </div>
        <div>
            <h4>Menu</h4>
            <ul>
                @foreach ($navItems as [$route, $label])
                    <li><a href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h4>Hubungi Kami</h4>
            <ul class="contact-list">
                <li>
                    <x-icon name="map-pin" />
                    <span>
                        @if (! empty($shop['contact']['maps_url']))
                            <a href="{{ $shop['contact']['maps_url'] }}" target="_blank" rel="noopener">{{ $shop['contact']['address'] }}</a>
                        @else
                            {{ $shop['contact']['address'] }}
                        @endif
                    </span>
                </li>
                <li><x-icon name="phone" /> <span>{{ $shop['contact']['phone'] }}</span></li>
                <li><x-icon name="mail" /> <span>{{ $shop['contact']['email'] }}</span></li>
            </ul>
        </div>
        <div>
            <h4>Jam Operasional</h4>
            <ul class="hours-list">
                @foreach ($shop['contact']['hours'] as $h)
                    <li><strong>{{ $h['day'] }}</strong><span>{{ $h['time'] }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>&copy; {{ date('Y') }} {{ $shop['name'] }}. Seluruh hak cipta dilindungi.</span>
            <span><a href="{{ route('guide') }}">Panduan Cetak</a> · <a href="{{ route('contact') }}">Bantuan</a></span>
        </div>
    </div>
</footer>

<a href="{{ $wa }}" class="wa-float" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
    <x-icon name="message" />
</a>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
