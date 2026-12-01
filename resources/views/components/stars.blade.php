@props(['value' => 0, 'label' => null])
@php
    $pct = max(0, min(100, ((float) $value) / 5 * 100));
@endphp
{{-- Bintang selalu berderet ke samping; bagian emas dipotong sesuai nilai (mis. 4,5 = 4 setengah bintang). --}}
<span {{ $attributes->class('stars') }} role="img" aria-label="{{ $label ?? 'Rating '.number_format((float) $value, 1, ',', '.').' dari 5' }}"><span class="stars-bg" aria-hidden="true">★★★★★</span><span class="stars-fg" aria-hidden="true" style="width: {{ number_format($pct, 1, '.', '') }}%">★★★★★</span></span>
