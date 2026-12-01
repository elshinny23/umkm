@extends('layouts.app')

@section('title', 'Kontak — '.config('shop.name'))
@section('description', 'Hubungi '.config('shop.name').' untuk konsultasi, penawaran harga, atau pertanyaan seputar pesanan cetak.')

@section('content')
@php($shop = config('shop'))

@include('partials.page-header', [
    'title' => 'Hubungi Kami',
    'subtitle' => 'Tanya harga, konsultasi bahan, atau minta bantuan desain. Kami senang membantu.',
    'crumbs' => [['Kontak']],
])

<section class="section">
    <div class="container contact-grid">
        <div>
            <h2>Informasi kontak</h2>
            <ul class="contact-cards">
                <li>
                    <span class="feature-icon"><x-icon name="map-pin" /></span>
                    <div>
                        <strong>Alamat</strong>
                        <span>{{ $shop['contact']['address'] }}</span>
                        @if (! empty($shop['contact']['maps_url']))
                            <a href="{{ $shop['contact']['maps_url'] }}" target="_blank" rel="noopener" class="map-inline-link">Buka di Google Maps <x-icon name="arrow-right" /></a>
                        @endif
                    </div>
                </li>
                <li><span class="feature-icon"><x-icon name="phone" /></span><div><strong>Telepon / WhatsApp</strong><span>{{ $shop['contact']['phone'] }}</span></div></li>
                <li><span class="feature-icon"><x-icon name="mail" /></span><div><strong>Email</strong><span>{{ $shop['contact']['email'] }}</span></div></li>
                <li><span class="feature-icon"><x-icon name="clock" /></span><div><strong>Jam operasional</strong>
                    @foreach ($shop['contact']['hours'] as $h)<span>{{ $h['day'] }}: {{ $h['time'] }}</span>@endforeach
                </div></li>
            </ul>
            <a href="https://wa.me/{{ $shop['contact']['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><x-icon name="message" /> Chat via WhatsApp</a>

            @include('partials.google-map')

            <h3 class="mt">Rekening pembayaran</h3>
            <ul class="bank-list">
                @foreach ($shop['bank_accounts'] as $bank)
                    <li><strong>{{ $bank['bank'] }}</strong> <span>{{ $bank['number'] }}</span> <small>a.n. {{ $bank['holder'] }}</small></li>
                @endforeach
            </ul>
        </div>

        <div class="card form-card">
            <h2>Kirim pesan</h2>
            <p class="muted">Kami membalas pada jam operasional, biasanya dalam hitungan jam.</p>
            <form action="{{ route('contact.store') }}" method="POST" novalidate>
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="190">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="phone">No. WhatsApp <small>(opsional)</small></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" maxlength="30">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subjek</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150">
                    </div>
                </div>
                <div class="form-group">
                    <label for="body">Pesan</label>
                    <textarea id="body" name="body" rows="6" required maxlength="3000" placeholder="Ceritakan kebutuhan cetak Anda: jenis produk, ukuran, jumlah, dan target waktu.">{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Kirim Pesan <x-icon name="arrow-right" /></button>
            </form>
        </div>
    </div>
</section>

<section class="section section-alt" id="faq">
    <div class="container narrow">
        <div class="section-head">
            <span class="eyebrow">FAQ</span>
            <h2>Pertanyaan yang sering diajukan</h2>
        </div>
        <div class="faq">
            @foreach ($shop['faq'] as $item)
                <details>
                    <summary>{{ $item['q'] }} <x-icon name="chevron-down" /></summary>
                    <p>{{ $item['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
