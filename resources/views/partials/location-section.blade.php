@php
    $shop = config('shop');
    $alt = $alt ?? false;
@endphp

<section class="section {{ $alt ? 'section-alt' : '' }}" id="lokasi">
    <div class="container">
        <div class="grid grid-2">
            <div>
                <span class="eyebrow">Kunjungi Kami</span>
                <h2>Datang langsung ke toko</h2>
                <p>Anda dapat berkonsultasi, melihat contoh bahan, dan mengambil pesanan langsung di toko kami.</p>
                <ul class="contact-list dark">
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
            <div class="card">
                <h3>Jam operasional</h3>
                <ul class="hours-list dark">
                    @foreach ($shop['contact']['hours'] as $h)
                        <li><strong>{{ $h['day'] }}</strong><span>{{ $h['time'] }}</span></li>
                    @endforeach
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-sm">Hubungi Kami</a>
            </div>
        </div>

        @include('partials.google-map', ['class' => 'map-frame-lg mt'])
    </div>
</section>
