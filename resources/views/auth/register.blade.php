@extends('layouts.app')

@section('title', 'Daftar — '.config('shop.name'))

@section('content')
<section class="section auth-section">
    <div class="container auth-wrap">
        <div class="auth-card">
            <h1>Buat akun</h1>
            <p class="muted">Gratis dan hanya butuh satu menit.</p>

            <form action="{{ route('register') }}" method="POST" novalidate>
                @csrf
                <div class="form-group">
                    <label for="name">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="120">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" maxlength="190">
                </div>
                <div class="form-group">
                    <label for="phone">No. WhatsApp <small>(opsional)</small></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="30">
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" minlength="8">
                    </div>
                </div>
                <small class="hint">Minimal 8 karakter.</small>
                <button type="submit" class="btn btn-primary btn-lg btn-block">Daftar</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
        <aside class="auth-aside">
            <h2>Keuntungan member</h2>
            <ul class="check-list simple">
                <li><x-icon name="check" /><div><span>Riwayat pesanan tersimpan dan mudah dipesan ulang.</span></div></li>
                <li><x-icon name="check" /><div><span>Status produksi diperbarui langsung di akun.</span></div></li>
                <li><x-icon name="check" /><div><span>Konfirmasi harga dan estimasi dari admin sebelum bayar.</span></div></li>
            </ul>
        </aside>
    </div>
</section>
@endsection
