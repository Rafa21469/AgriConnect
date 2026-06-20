<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #0f172a; font-size: 12px; margin: 0; }
        .head-table { width: 100%; border-bottom: 3px solid #059669; padding-bottom: 8px; margin-bottom: 14px; }
        .head-table td { vertical-align: top; }
        .brand { font-size: 20px; font-weight: bold; color: #047857; }
        .brand small { display: block; font-size: 10px; font-weight: normal; color: #64748b; }
        .meta { text-align: right; font-size: 11px; color: #475569; line-height: 1.6; }
        h1 { font-size: 15px; margin: 0 0 2px; }
        .subtitle { font-size: 10px; color: #64748b; margin: 0 0 12px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        table.data thead th { background: #ecfdf5; color: #065f46; font-size: 10px; text-transform: uppercase; }
        .num { text-align: right; }
        tfoot td { font-weight: bold; background: #f8fafc; }
        .empty { text-align: center; color: #64748b; padding: 24px; border: 1px dashed #cbd5e1; }
    </style>
</head>
<body>
    @php
        $totalQty = $rows->sum('qty');
        $totalOrders = $rows->sum('orders');
        $totalRevenue = $rows->sum('revenue');
    @endphp

    <table class="head-table">
        <tr>
            <td>
                <span class="brand">AgriConnect<small>Marketplace Agribisnis</small></span>
            </td>
            <td class="meta">
                <strong>Laporan Penjualan</strong><br>
                Petani: {{ $user->name }}<br>
                Dicetak: {{ $generatedAt->format('d M Y, H:i') }}
            </td>
        </tr>
    </table>

    <h1>Produk Terjual Berdasarkan Statistik Penjualan</h1>
    <p class="subtitle">Berdasarkan pesanan yang sudah terbayar (paid).</p>

    @if ($rows->isEmpty())
        <div class="empty">Belum ada produk yang terjual.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width:30px;">No</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="num">Jumlah Terjual</th>
                    <th class="num">Jumlah Pesanan</th>
                    <th class="num">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->nama_produk }}</td>
                        <td>{{ \App\Models\Product::CATEGORIES[$row->kategori ?? ''] ?? 'Lainnya' }}</td>
                        <td class="num">{{ (int) $row->qty }}</td>
                        <td class="num">{{ (int) $row->orders }}</td>
                        <td class="num">Rp {{ number_format((float) $row->revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td class="num">{{ (int) $totalQty }}</td>
                    <td class="num">{{ (int) $totalOrders }}</td>
                    <td class="num">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif
</body>
</html>
