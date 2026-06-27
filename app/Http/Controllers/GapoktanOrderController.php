<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\CustomerOrder;
use App\Models\GapoktanMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GapoktanOrderController extends Controller
{
    /** Peran yang boleh menugaskan kurir atas nama gapoktan. */
    private const MANAGER_ROLES = [
        GapoktanMember::ROLE_KETUA,
        GapoktanMember::ROLE_SEKRETARIS,
        GapoktanMember::ROLE_BENDAHARA,
    ];

    /**
     * Daftar pesanan terbayar untuk produk gapoktan yang dikelola pengurus
     * (ketua/sekretaris/bendahara) — siap ditugaskan kurir/ekspedisi.
     */
    public function index(Request $request): View
    {
        $gapoktanIds = $this->managedGapoktanIds();
        $filter = $request->query('status');

        $orders = CustomerOrder::query()
            ->whereIn('gapoktan_id', $gapoktanIds ?: [0])
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->when(
                in_array($filter, [
                    CustomerOrder::FULFILLMENT_PENDING,
                    CustomerOrder::FULFILLMENT_PROCESSING,
                    CustomerOrder::FULFILLMENT_SHIPPED,
                    CustomerOrder::FULFILLMENT_COMPLETED,
                ], true),
                fn ($query) => $query->where('fulfillment_status', $filter)
            )
            ->with(['customer', 'product', 'seller', 'gapoktan', 'assignedBy'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = CustomerOrder::query()
            ->whereIn('gapoktan_id', $gapoktanIds ?: [0])
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->selectRaw('fulfillment_status, count(*) as total')
            ->groupBy('fulfillment_status')
            ->pluck('total', 'fulfillment_status');

        return view('petani.gapoktan-orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'filter' => $filter,
        ]);
    }

    /**
     * Tugaskan kurir internal / ekspedisi lalu tandai pesanan sebagai dikirim.
     */
    public function assignCourier(Request $request, CustomerOrder $order): RedirectResponse
    {
        $this->authorizeManager($order);

        abort_unless(
            in_array($order->fulfillment_status, [
                CustomerOrder::FULFILLMENT_PENDING,
                CustomerOrder::FULFILLMENT_PROCESSING,
            ], true),
            422,
            'Pesanan sudah dikirim atau selesai, tidak bisa ditugaskan ulang.'
        );

        $validated = $request->validate([
            'gapoktan_courier_type' => ['required', Rule::in([
                CustomerOrder::COURIER_TYPE_INTERNAL,
                CustomerOrder::COURIER_TYPE_EKSPEDISI,
            ])],
            'gapoktan_courier_name' => ['required', 'string', 'max:255'],
            'gapoktan_courier_phone' => [
                'nullable',
                'required_if:gapoktan_courier_type,' . CustomerOrder::COURIER_TYPE_INTERNAL,
                'string', 'max:30',
            ],
            'gapoktan_tracking_number' => ['nullable', 'string', 'max:100'],
        ], [
            'gapoktan_courier_name.required' => 'Nama kurir/ekspedisi wajib diisi.',
            'gapoktan_courier_phone.required_if' => 'Nomor HP kurir wajib diisi untuk kurir internal.',
        ]);

        $isInternal = $validated['gapoktan_courier_type'] === CustomerOrder::COURIER_TYPE_INTERNAL;

        $order->update([
            'gapoktan_courier_type' => $validated['gapoktan_courier_type'],
            'gapoktan_courier_name' => $validated['gapoktan_courier_name'],
            'gapoktan_courier_phone' => $isInternal ? $validated['gapoktan_courier_phone'] : null,
            'gapoktan_tracking_number' => $isInternal ? null : ($validated['gapoktan_tracking_number'] ?? null),
            'gapoktan_assigned_by' => auth()->id(),
            'gapoktan_assigned_at' => now(),
            'fulfillment_status' => CustomerOrder::FULFILLMENT_SHIPPED,
            'processed_at' => $order->processed_at ?? now(),
            'shipped_at' => now(),
        ]);

        $courierLabel = $order->gapoktanCourierTypeLabel() . ' ' . $order->gapoktan_courier_name;

        // Notifikasi ke customer.
        AppNotification::record(
            $order->customer_id,
            AppNotification::TYPE_ORDER_SHIPPED,
            'Pesanan #' . $order->id . ' dikirim',
            'Gapoktan mengirim pesananmu via ' . $courierLabel . '. Konfirmasi setelah barang diterima.',
            route('customer.orders.status', $order),
        );

        // Notifikasi ke petani penjual.
        AppNotification::record(
            $order->seller_id,
            AppNotification::TYPE_ORDER_SHIPPED,
            'Pesanan #' . $order->id . ' dikirim gapoktan',
            'Pengurus gapoktan menugaskan ' . $courierLabel . ' untuk mengirim pesanan ini.',
            route('petani.orders.show', $order),
        );

        return back()->with('success', 'Kurir ditugaskan dan pesanan ditandai dikirim.');
    }

    /** ID gapoktan yang dikelola user ini sebagai pengurus (approved). */
    private function managedGapoktanIds(): array
    {
        return GapoktanMember::query()
            ->where('user_id', auth()->id())
            ->where('status', GapoktanMember::STATUS_APPROVED)
            ->whereIn('role', self::MANAGER_ROLES)
            ->pluck('gapoktan_id')
            ->all();
    }

    private function authorizeManager(CustomerOrder $order): void
    {
        abort_unless(
            $order->isGapoktanChannel()
                && $order->isPaid()
                && in_array($order->gapoktan_id, $this->managedGapoktanIds(), true),
            403
        );
    }
}
