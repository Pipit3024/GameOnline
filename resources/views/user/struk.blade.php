@if ($transaksi->status !== 'pending')
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Purchase Receipt</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma; font-size: 14px; padding: 30px; background: #f9fafb; color:#1f2937; }
        .container { max-width: 700px; margin: auto; background:white; border-radius: 12px; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.08); }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { border:1px solid #e5e7eb; padding:10px; }
        th { background:#facc15; }
        .total-row td { background:#f3f4f6; font-weight:bold; }
    </style>
</head>
<body>

<div class="container">

    <h2 style="text-align:center; font-weight:bold;">ARGAME GAMESTORE</h2>
    <p style="text-align:center;">Purchase Receipt #{{ $transaksi->id }}</p>

    <p><strong>Customer:</strong> {{ $transaksi->user->name }}</p>
    <p><strong>Address:</strong> {{ $transaksi->alamat }}</p>
    <p><strong>Phone:</strong> {{ $transaksi->telepon }}</p>
    <p><strong>Payment:</strong> {{ ucfirst($transaksi->metode_pembayaran) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($transaksi->status) }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp

            @foreach ($transaksi->items as $item)
                @php
                    $subtotal = $item->harga * $item->jumlah;
                    $total   += $subtotal;
                @endphp

                <tr>
                    <td>
                        {{ $item->produk->nama }} <br>

                        @if ($transaksi->status === 'approved' && $item->produk->link_itch)
                            <a href="{{ $item->produk->link_itch }}" 
                               target="_blank"
                               style="color: blue; text-decoration: underline;">
                                → Mainkan di Itch.io
                            </a>
                        @endif
                    </td>

                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="3" align="right">Total</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>

@else
<div class="text-center text-red-600 font-bold mt-20">
    Transaksi masih <strong>Pending</strong>. Struk belum tersedia.
</div>
@endif
