<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PetaniSalesController extends Controller
{
    /**
     * Statistik produk terjual (pesanan terbayar) milik petani yang login.
     */
    private function salesStatistics(): Collection
    {
        return CustomerOrder::query()
            ->where('customer_orders.seller_id', auth()->id())
            ->where('customer_orders.payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->join('products', 'customer_orders.product_id', '=', 'products.id')
            ->selectRaw('products.nama_produk as nama_produk, products.kategori as kategori, '
                . 'SUM(customer_orders.quantity) as qty, COUNT(*) as orders, SUM(customer_orders.total_price) as revenue')
            ->groupBy('products.id', 'products.nama_produk', 'products.kategori')
            ->orderByDesc('revenue')
            ->get();
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = $this->salesStatistics();
        $filename = 'penjualan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca di Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Produk', 'Kategori', 'Jumlah Terjual', 'Jumlah Pesanan', 'Total Pendapatan (Rp)']);

            $no = 1;
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $no++,
                    $row->nama_produk,
                    Product::CATEGORIES[$row->kategori ?? ''] ?? 'Lainnya',
                    (int) $row->qty,
                    (int) $row->orders,
                    number_format((float) $row->revenue, 0, ',', '.'),
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                '',
                'TOTAL',
                '',
                (int) $rows->sum('qty'),
                (int) $rows->sum('orders'),
                number_format((float) $rows->sum('revenue'), 0, ',', '.'),
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(): Response
    {
        $pdf = Pdf::loadView('petani.sales-pdf', [
            'rows' => $this->salesStatistics(),
            'user' => auth()->user(),
            'generatedAt' => now(),
        ])->setPaper('a4');

        return $pdf->download('penjualan-' . now()->format('Ymd-His') . '.pdf');
    }
}
