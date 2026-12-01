@php
    $mapsEmbed = config('shop.contact.maps_embed');
    $mapsUrl = config('shop.contact.maps_url');
    $shopName = config('shop.name');
    $frameClass = trim('map-frame '.($class ?? ''));
    $showLink = $showLink ?? true;
@endphp

@if (! empty($mapsEmbed))
    <div class="{{ $frameClass }}">
        <iframe
            src="{{ $mapsEmbed }}"
            title="Peta lokasi {{ $shopName }}"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
        @if ($showLink && ! empty($mapsUrl))
            <div class="map-actions">
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                    <x-icon name="map-pin" /> Buka di Google Maps
                </a>
            </div>
        @endif
    </div>
@endif
