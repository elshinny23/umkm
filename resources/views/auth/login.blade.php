@extends('layouts.app')

@section('title', 'Masuk — '.config('shop.name'))

@section('content')
<section class="section auth-section">
    <div class="container auth-wrap">
        <div class="auth-card">
            <h1>Masuk</h1>
            <p class="muted">Masuk untuk memesan dan memantau status pesanan Anda.</p>

            <form action="{{ route('login') }}" method="POST" novalidate>
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
        </div>
        <aside class="auth-aside">
            <h2>Kenapa membuat akun?</h2>
            <ul class="check-list simple">
                <li><x-icon name="check" /><div><span>Pantau status produksi pesanan Anda.</span></div></li>
                <li><x-icon name="check" /><div><span>Unggah file desain dan bukti pembayaran dengan aman.</span></div></li>
                <li><x-icon name="check" /><div><span>Pesan ulang lebih cepat dengan data tersimpan.</span></div></li>
            </ul>
        </aside>
    </div>
</section>
@endsection
