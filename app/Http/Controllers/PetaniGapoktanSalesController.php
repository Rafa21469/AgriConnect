<?php

namespace App\Http\Controllers;

use App\Models\GapoktanDisbursement;
use Illuminate\View\View;

class PetaniGapoktanSalesController extends Controller
{
    /**
     * Riwayat penuh penjualan via gapoktan milik petani (paginated), beserta
     * ringkasan total. Sumber: gapoktan_disbursements milik petani ini.
     */
    public function index(): View
    {
        $userId = auth()->id();

        $totals = GapoktanDisbursement::query()
            ->where('gapoktan_disbursements.petani_id', $userId)
            ->where('gapoktan_disbursements.status', GapoktanDisbursement::STATUS_COMPLETED)
            ->join('gapoktan_transactions', 'gapoktan_disbursements.gapoktan_transaction_id', '=', 'gapoktan_transactions.id')
            ->selectRaw('coalesce(sum(gapoktan_disbursements.amount), 0) as net')
            ->selectRaw('coalesce(sum(gapoktan_transactions.komisi_amount), 0) as komisi')
            ->selectRaw('coalesce(sum(gapoktan_transactions.gross_amount), 0) as gross')
            ->selectRaw('count(*) as cnt')
            ->first();

        $disbursements = GapoktanDisbursement::query()
            ->where('petani_id', $userId)
            ->with(['gapoktan', 'transaction.customerOrder.product'])
            ->latest()
            ->paginate(15);

        return view('petani.gapoktan-sales.index', [
            'gapoktanNetTotal' => (float) ($totals->net ?? 0),
            'gapoktanKomisiTotal' => (float) ($totals->komisi ?? 0),
            'gapoktanGrossTotal' => (float) ($totals->gross ?? 0),
            'gapoktanSalesCount' => (int) ($totals->cnt ?? 0),
            'disbursements' => $disbursements,
        ]);
    }
}
