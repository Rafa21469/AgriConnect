<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan Admin</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #0f172a; font-size: 11px; margin: 0; }
        .head-table { width: 100%; border-bottom: 3px solid #059669; padding-bottom: 8px; margin-bottom: 14px; }
        .head-table td { vertical-align: top; }
        .brand { font-size: 20px; font-weight: bold; color: #047857; }
        .brand small { display: block; font-size: 10px; font-weight: normal; color: #64748b; }
        .meta { text-align: right; font-size: 11px; color: #475569; line-height: 1.6; }
        h1 { font-size: 15px; margin: 0 0 2px; }
        .subtitle { font-size: 10px; color: #64748b; margin: 0 0 12px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 5px 7px; text-align: left; }
        table.data thead th { background: #ecfdf5; color: #065f46; font-size: 9px; text-transform: uppercase; }
        .num { text-align: right; }
        tfoot td { font-weight: bold; background: #f8fafc; }
        .empty { text-align: center; color: #64748b; padding: 24px; border: 1px dashed #cbd5e1; }
    </style>
</head>
<body>
    @php
        $totalSubtotal = $rows->sum('total_price');
        $totalFee = $rows->sum('admin_fee');
        $totalGrand = $rows->sum('grand_total');
    @endphp

    <table class="head-table">
        <tr>
            <td>
                <span class="brand">AgriConnect<small>Marketplace Agribisnis</small></span>
            </td>
            <td class="meta">
                <strong>Laporan Pendapatan Admin</strong><br>
                Total transaksi terbayar: {{ $rows->count() }}<br>
                Dicetak: {{ $generatedAt->format('d M Y, H:i') }}
            </td>
        </tr>
    </table>

    <h1>Pendapatan Admin dari Biaya Layanan</h1>
    <p class="subtitle">Berdasarkan transaksi yang sudah terbayar (paid). Biaya layanan adalah pendapatan platform.</p>

    @if ($rows->isEmpty())
        <div class="empty">Belum ada transaksi terbayar.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width:26px;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Customer</th>
                    <th>Penjual</th>
                    <th>Produk</th>
                    <th class="num">Subtotal</th>
                    <th class="num">Biaya Layanan</th>
                    <th class="num">Total Dibayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ optional($row->paid_at)->format('d-m-Y H:i') ?? '-' }}</td>
                        <td>{{ $row->customer?->name ?? '-' }}</td>
                        <td>{{ $row->seller?->name ?? '-' }}</td>
                        <td>{{ $row->product?->nama_produk ?? '-' }}</td>
                        <td class="num">Rp {{ number_format((float) $row->total_price, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format((float) $row->admin_fee, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format((float) $row->grand_total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5">TOTAL</td>
                    <td class="num">Rp {{ number_format((float) $totalSubtotal, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format((float) $totalFee, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format((float) $totalGrand, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif
</body>
</html>
