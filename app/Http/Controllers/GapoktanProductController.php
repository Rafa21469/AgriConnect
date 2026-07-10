<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\GapoktanMember;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GapoktanProductController extends Controller
{
    public function index(): View
    {
        $memberships = auth()->user()->gapoktanMemberships()->get();
        $memberGapoktanIds = $memberships->pluck('gapoktan_id')->all();
        $ketuaGapoktanIds = $memberships
            ->where('role', GapoktanMember::ROLE_KETUA)
            ->pluck('gapoktan_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $products = Product::query()
            ->with(['user', 'gapoktan'])
            ->where('sales_channel', Product::SALES_CHANNEL_GAPOKTAN)
            ->whereIn('gapoktan_id', $memberGapoktanIds)
            ->where(function ($query) use ($ketuaGapoktanIds) {
                // Ketua: lihat semua status di Gapoktan yang dipimpin (untuk dikelola).
                // Anggota biasa: hanya produk yang sudah terbit (informasi read-only).
                $query->whereIn('gapoktan_id', $ketuaGapoktanIds)
                    ->orWhere('status', Product::STATUS_PUBLISHED);
            })
            ->latest()
            ->paginate(10);

        return view('petani.gapoktan.products.index', compact('products', 'ketuaGapoktanIds'));
    }

    public function publish(Product $product): RedirectResponse
    {
        $this->authorizeKetua($product);

        $product->update(['status' => Product::STATUS_PUBLISHED]);

        AppNotification::record(
            $product->user_id,
            AppNotification::TYPE_GAPOKTAN_PRODUCT_APPROVED,
            'Produk Anda diterbitkan',
            'Produk "' . $product->nama_produk . '" disetujui ketua Gapoktan dan kini tampil di marketplace.',
            route('petani.products.show', $product),
        );

        return back()->with('success', 'Produk berhasil diterbitkan ke marketplace customer.');
    }

    public function reject(Product $product): RedirectResponse
    {
        $this->authorizeKetua($product);

        $product->update(['status' => Product::STATUS_REJECTED]);

        AppNotification::record(
            $product->user_id,
            AppNotification::TYPE_GAPOKTAN_PRODUCT_REJECTED,
            'Produk Anda ditolak',
            'Produk "' . $product->nama_produk . '" ditolak oleh ketua Gapoktan.',
            route('petani.products.show', $product),
        );

        return back()->with('success', 'Produk berhasil ditolak.');
    }

    private function authorizeKetua(Product $product): void
    {
        abort_unless(
            $product->sales_channel === Product::SALES_CHANNEL_GAPOKTAN
                && $product->gapoktan()
                    ->whereHas('members', function ($query) {
                        $query->where('user_id', auth()->id())
                            ->where('role', GapoktanMember::ROLE_KETUA);
                    })
                    ->exists(),
            403
        );
    }
}
