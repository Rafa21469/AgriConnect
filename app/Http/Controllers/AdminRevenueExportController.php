<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminRevenueExportController extends Controller
{
    /**
     * Transaksi terbayar beserta biaya layanan (pendapatan admin).
     */
    private function paidTransactions(): Collection
    {
        return CustomerOrder::query()
            ->with(['customer', 'seller', 'product'])
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->orderByDesc('paid_at')
            ->get();
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = $this->paidTransactions();
        $filename = 'pendapatan-admin-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca di Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Tanggal Bayar', 'Customer', 'Penjual', 'Produk', 'Subtotal (Rp)', 'Biaya Layanan (Rp)', 'Total Dibayar (Rp)']);

            $no = 1;
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $no++,
                    optional($row->paid_at)->format('d-m-Y H:i') ?? '-',
                    $row->customer?->name ?? '-',
                    $row->seller?->name ?? '-',
                    $row->product?->nama_produk ?? '-',
                    number_format((float) $row->total_price, 0, ',', '.'),
                    number_format((float) $row->admin_fee, 0, ',', '.'),
                    number_format((float) $row->grand_total, 0, ',', '.'),
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                '',
                'TOTAL',
                '',
                '',
                '',
                number_format((float) $rows->sum('total_price'), 0, ',', '.'),
                number_format((float) $rows->sum('admin_fee'), 0, ',', '.'),
                number_format((float) $rows->sum('grand_total'), 0, ',', '.'),
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(): Response
    {
        $pdf = Pdf::loadView('admin.revenue-pdf', [
            'rows' => $this->paidTransactions(),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('pendapatan-admin-' . now()->format('Ymd-His') . '.pdf');
    }
}
