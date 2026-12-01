<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Invoice {{ $order->code }} — {{ config('shop.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
<div class="invoice">
    <div class="invoice-head">
        <div>
            <strong style="font-size:1.4rem">{{ config('shop.name') }}</strong><br>
            <small>{{ config('shop.contact.address') }}<br>{{ config('shop.contact.phone') }} · {{ config('shop.contact.email') }}</small>
        </div>
        <div class="text-right">
            <strong>INVOICE</strong><br>{{ $order->code }}<br>
            <small>{{ $order->created_at->translatedFormat('d F Y') }}</small>
        </div>
    </div>

    <p><strong>Kepada:</strong> {{ $order->customer_name }}<br>
        {{ $order->customer_phone }}
        @if ($order->shipping_address)<br>{{ $order->shipping_address }}@endif
    </p>

    <table class="table">
        <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}@if ($item->spec_notes)<br><small>{{ $item->spec_notes }}</small>@endif</td>
                    <td>@rupiah($item->price)</td>
                    <td>{{ number_format($item->quantity, 0, ',', '.') }} {{ $item->unit }}</td>
                    <td class="text-right">@rupiah($item->line_total)</td>
                </tr>
            @endforeach
            <tr><td colspan="3" class="text-right">Subtotal</td><td class="text-right">@rupiah($order->subtotal)</td></tr>
            <tr><td colspan="3" class="text-right">Ongkos kirim</td><td class="text-right">@rupiah($order->shipping_cost)</td></tr>
            <tr class="invoice-total"><td colspan="3" class="text-right">TOTAL</td><td class="text-right">@rupiah($order->total)</td></tr>
        </tbody>
    </table>

    <p>Status pembayaran: <strong>{{ $order->payment_label }}</strong> ({{ $order->payment_method_label }})</p>
    @if ($order->payment_method === 'transfer')
        <p><small>Transfer ke:
            @foreach (config('shop.bank_accounts') as $bank){{ $bank['bank'] }} {{ $bank['number'] }} a.n. {{ $bank['holder'] }}@if (! $loop->last) · @endif @endforeach
        </small></p>
    @endif

    <p class="no-print"><button class="btn btn-primary" onclick="window.print()">Cetak</button></p>
</div>
</body>
</html>
