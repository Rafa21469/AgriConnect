<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\GapoktanMember;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::where('user_id', auth()->id())
            ->with('gapoktan')
            ->latest()
            ->paginate(10);

        return view('petani.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('petani.products.create', [
            'gapoktans' => $this->gapoktanOptions(),
            'ketuaGapoktanIds' => $this->ketuaGapoktanIds(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['user_id'] = auth()->id();
        $validated = $this->applySalesChannelRules($validated);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('products', 's3');
        }

        $product = Product::create($validated);

        $this->notifyKetuaOfPendingProduct($product);

        return redirect()
            ->route('petani.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product = $this->ownedProduct($product);

        $product->load('gapoktan');

        return view('petani.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product = $this->ownedProduct($product);

        return view('petani.products.edit', [
            'product' => $product->load('gapoktan'),
            'gapoktans' => $this->gapoktanOptions(),
            'ketuaGapoktanIds' => $this->ketuaGapoktanIds(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product = $this->ownedProduct($product);
        $validated = $this->validateProduct($request);
        $validated = $this->applySalesChannelRules($validated);

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('s3')->delete($product->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('products', 's3');
        }

        $product->update($validated);

        return redirect()
            ->route('petani.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product = $this->ownedProduct($product);

        // Soft delete: the product is hidden from the marketplace and the
        // farmer's list, but past orders (and their totals) stay intact.
        // The image file is kept so it still shows in order history.
        $product->delete();

        return redirect()
            ->route('petani.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'numeric', 'min:0'],
            'berat_gram' => ['required', 'integer', 'min:1', 'max:1000000'],
            'kategori' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'sales_channel' => [
                'required',
                Rule::in([
                    Product::SALES_CHANNEL_MANDIRI,
                    Product::SALES_CHANNEL_GAPOKTAN,
                ]),
            ],
            'gapoktan_id' => [
                'nullable',
                'required_if:sales_channel,' . Product::SALES_CHANNEL_GAPOKTAN,
                'integer',
                'exists:gapoktans,id',
            ],
        ]);
    }

    private function ownedProduct(Product $product): Product
    {
        abort_unless($product->user_id === auth()->id(), 403);

        return $product;
    }

    private function applySalesChannelRules(array $validated): array
    {
        if ($validated['sales_channel'] === Product::SALES_CHANNEL_GAPOKTAN) {
            $allowedGapoktanIds = $this->gapoktanOptions()->pluck('id')->all();

            abort_unless(in_array((int) $validated['gapoktan_id'], $allowedGapoktanIds, true), 403);

            // Ketua adalah pemegang otoritas approval, jadi produknya sendiri
            // langsung terbit tanpa perlu antre menyetujui dirinya sendiri.
            $validated['status'] = $this->isKetuaOf((int) $validated['gapoktan_id'])
                ? Product::STATUS_PUBLISHED
                : Product::STATUS_PENDING_GAPOKTAN;

            return $validated;
        }

        $validated['gapoktan_id'] = null;
        $validated['status'] = Product::STATUS_PUBLISHED;

        return $validated;
    }

    private function notifyKetuaOfPendingProduct(Product $product): void
    {
        if ($product->status !== Product::STATUS_PENDING_GAPOKTAN || blank($product->gapoktan_id)) {
            return;
        }

        $ketuaIds = GapoktanMember::query()
            ->where('gapoktan_id', $product->gapoktan_id)
            ->where('role', GapoktanMember::ROLE_KETUA)
            ->pluck('user_id');

        foreach ($ketuaIds as $ketuaId) {
            AppNotification::record(
                (int) $ketuaId,
                AppNotification::TYPE_GAPOKTAN_PRODUCT_SUBMITTED,
                'Produk baru menunggu persetujuan',
                auth()->user()->name . ' mengajukan produk "' . $product->nama_produk . '" untuk diterbitkan melalui Gapoktan.',
                route('petani.gapoktan-products.index'),
            );
        }
    }

    private function isKetuaOf(int $gapoktanId): bool
    {
        return in_array($gapoktanId, $this->ketuaGapoktanIds(), true);
    }

    /**
     * @return array<int, int> ID Gapoktan yang diketuai oleh user saat ini.
     */
    private function ketuaGapoktanIds(): array
    {
        $cacheKey = 'ketua_gapoktan_ids_' . auth()->id();

        if (! request()->attributes->has($cacheKey)) {
            $ids = auth()->user()
                ->gapoktanMemberships()
                ->where('role', GapoktanMember::ROLE_KETUA)
                ->pluck('gapoktan_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            request()->attributes->set($cacheKey, $ids);
        }

        return request()->attributes->get($cacheKey);
    }

    private function gapoktanOptions()
    {
        // Use request cache to avoid serialization issues with Collection objects
        $cacheKey = 'gapoktan_options_' . auth()->id();

        if (! request()->attributes->has($cacheKey)) {
            $gapoktans = auth()->user()
                ->gapoktanMemberships()
                ->with('gapoktan')
                ->get()
                ->pluck('gapoktan')
                ->filter()
                ->unique('id')
                ->values();

            request()->attributes->set($cacheKey, $gapoktans);
        }

        return request()->attributes->get($cacheKey);
    }
}
