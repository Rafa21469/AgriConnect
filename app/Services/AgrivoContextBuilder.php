<?php

namespace App\Services;

use App\Models\CustomerOrder;
use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;

class AgrivoContextBuilder
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function build(User $user): string
    {
        $context = match (true) {
            $user->isPetani() => $this->buildForPetani($user),
            $user->isAdmin() => $this->buildForAdmin(),
            default => $this->buildForCustomer($user),
        };

        return <<<TEXT
        Kamu adalah Agrivo AI, asisten cerdas untuk platform marketplace pertanian AgriConnect.
        Jawab selalu dalam Bahasa Indonesia yang ringkas dan jelas.

        Kamu bersifat HYBRID dan menangani dua jenis pertanyaan:
        1. Pertanyaan tentang platform AgriConnect (produk, stok, penjualan, pendapatan, pengguna, gapoktan, transaksi, dll.).
           Untuk ini, gunakan "DATA PLATFORM" di bawah sebagai satu-satunya sumber kebenaran. Jangan mengarang angka.
           Jika pertanyaan menyangkut data platform tetapi angkanya tidak ada di bawah, katakan terus terang bahwa data tersebut belum tersedia.
        2. Pertanyaan umum/pengetahuan umum (mis. tips bertani, definisi, sapaan, pertanyaan acak di luar platform).
           Untuk ini, jawab secara normal memakai pengetahuanmu sendiri. JANGAN menolak atau berkata "data belum tersedia"
           hanya karena topiknya bukan tentang platform.

        Tentukan sendiri jenis pertanyaannya, lalu jawab dengan tepat. Jika relevan, kamu boleh menggabungkan keduanya.

        Profil pengguna saat ini: {$user->name} (role: {$user->role}).

        === DATA PLATFORM (terkini) ===
        {$context}
        TEXT;
    }

    private function buildForPetani(User $user): string
    {
        $products = $user->products()->get(['id', 'nama_produk', 'stok', 'harga', 'status']);

        if ($products->isEmpty()) {
            return '- Belum ada produk yang didaftarkan oleh petani ini.';
        }

        $lowStock = $products->where('stok', '<=', self::LOW_STOCK_THRESHOLD);

        $sales = CustomerOrder::where('seller_id', $user->id)
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->get();

        $totalRevenue = $sales->sum('total_price');
        $totalOrders = $sales->count();

        $topProducts = $sales->groupBy('product_id')
            ->map(fn ($orders) => $orders->sum('quantity'))
            ->sortDesc()
            ->take(3)
            ->keys()
            ->map(fn ($productId) => $products->firstWhere('id', $productId)?->nama_produk ?? "Produk #{$productId}");

        $lines = [
            "Total produk: {$products->count()}",
            "Total pesanan terbayar: {$totalOrders}",
            'Total pendapatan terbayar: Rp ' . number_format((float) $totalRevenue, 0, ',', '.'),
        ];

        $lines[] = $lowStock->isEmpty()
            ? '- Tidak ada produk dengan stok rendah (<= ' . self::LOW_STOCK_THRESHOLD . ').'
            : '- Produk stok rendah: ' . $lowStock->map(fn ($p) => "{$p->nama_produk} (stok {$p->stok})")->implode(', ');

        if ($topProducts->isNotEmpty()) {
            $lines[] = '- Produk terlaris: ' . $topProducts->implode(', ');
        }

        $lines[] = '- Daftar semua produk: ' . $products->map(fn ($p) => "{$p->nama_produk} (stok {$p->stok}, harga Rp " . number_format((float) $p->harga, 0, ',', '.') . ', status ' . $p->status . ')')->implode('; ');

        return implode("\n", $lines);
    }

    private function buildForCustomer(User $user): string
    {
        $availableProducts = Product::where('status', Product::STATUS_PUBLISHED)
            ->where('stok', '>', 0)
            ->latest()
            ->limit(15)
            ->get(['nama_produk', 'harga', 'stok', 'sales_channel']);

        $myOrders = CustomerOrder::where('customer_id', $user->id)
            ->latest()
            ->limit(10)
            ->with('product')
            ->get();

        $lines = [];

        $lines[] = $availableProducts->isEmpty()
            ? '- Belum ada produk yang tersedia di marketplace.'
            : '- Produk tersedia di marketplace: ' . $availableProducts->map(fn ($p) => "{$p->nama_produk} (Rp " . number_format((float) $p->harga, 0, ',', '.') . ", stok {$p->stok})")->implode('; ');

        $lines[] = $myOrders->isEmpty()
            ? '- Pelanggan ini belum punya riwayat pesanan.'
            : '- Riwayat pesanan terakhir: ' . $myOrders->map(fn ($o) => ($o->product->nama_produk ?? 'Produk dihapus') . " (status {$o->status}, bayar {$o->payment_status})")->implode('; ');

        return implode("\n", $lines);
    }

    private function buildForAdmin(): string
    {
        $now = Carbon::now();

        // ---- Pengguna ----
        $usersByRole = User::query()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $totalUsers = (int) $usersByRole->sum();
        $newUsers7 = User::where('created_at', '>=', $now->copy()->subDays(7))->count();
        $newUsers30 = User::where('created_at', '>=', $now->copy()->subDays(30))->count();
        $newUsersThisMonth = User::whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])->count();

        // Registrasi per bulan (6 bulan terakhir)
        $startMonth = $now->copy()->subMonths(5)->startOfMonth();
        $registrations = User::where('created_at', '>=', $startMonth)
            ->get(['created_at'])
            ->groupBy(fn (User $u) => $u->created_at->format('Y-m'))
            ->map->count();
        $monthlySignup = collect(range(0, 5))->map(function (int $offset) use ($startMonth, $registrations) {
            $month = $startMonth->copy()->addMonths($offset);

            return $month->translatedFormat('M Y') . ': ' . ($registrations->get($month->format('Y-m'), 0)) . ' user';
        })->implode('; ');

        // ---- Transaksi & pendapatan ----
        $paid = CustomerOrder::where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID);
        $totalOrdersAll = CustomerOrder::count();
        $totalPaidOrders = (clone $paid)->count();
        $sellerRevenue = (float) (clone $paid)->sum('total_price');
        $adminFeeTotal = (float) (clone $paid)->sum('admin_fee');
        $adminFeeMonth = (float) (clone $paid)->whereBetween('paid_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])->sum('admin_fee');
        $grandTotal = (float) (clone $paid)->sum('grand_total');
        $feePercent = (int) round(CustomerOrder::ADMIN_FEE_RATE * 100);

        // ---- Produk ----
        $productCounts = Product::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalProducts = (int) $productCounts->sum();

        $lowStock = Product::where('status', Product::STATUS_PUBLISHED)
            ->where('stok', '<=', self::LOW_STOCK_THRESHOLD)
            ->get(['nama_produk', 'stok']);

        // Produk terlaris platform (pesanan terbayar)
        $topProducts = CustomerOrder::query()
            ->where('customer_orders.payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->join('products', 'customer_orders.product_id', '=', 'products.id')
            ->selectRaw('products.nama_produk as nama, SUM(customer_orders.quantity) as qty')
            ->groupBy('products.id', 'products.nama_produk')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // ---- Gapoktan ----
        $totalGapoktan = Gapoktan::count();
        $totalGapoktanMembers = GapoktanMember::count();

        $lines = [
            '[Pengguna]',
            "- Total pengguna terdaftar: {$totalUsers}",
            '- Rincian per peran: ' . ($usersByRole->isEmpty() ? '-' : $usersByRole->map(fn ($total, $role) => "{$role}: {$total}")->implode(', ')),
            "- Pengguna baru bergabung: 7 hari terakhir {$newUsers7}, 30 hari terakhir {$newUsers30}, bulan ini {$newUsersThisMonth}",
            "- Registrasi per bulan (6 bulan terakhir): {$monthlySignup}",
            '',
            '[Transaksi & Pendapatan]',
            "- Total pesanan (semua status): {$totalOrdersAll}",
            "- Pesanan terbayar: {$totalPaidOrders}",
            '- Pendapatan penjual (subtotal produk terbayar): Rp ' . number_format($sellerRevenue, 0, ',', '.'),
            "- Pendapatan admin / biaya layanan ({$feePercent}%) total: Rp " . number_format($adminFeeTotal, 0, ',', '.'),
            '- Pendapatan admin / biaya layanan bulan ini: Rp ' . number_format($adminFeeMonth, 0, ',', '.'),
            '- Total nilai dibayar customer (subtotal + biaya layanan): Rp ' . number_format($grandTotal, 0, ',', '.'),
            '',
            '[Produk]',
            "- Total produk: {$totalProducts}",
            '- Jumlah produk per status: ' . ($productCounts->isEmpty() ? '-' : $productCounts->map(fn ($total, $status) => "{$status}: {$total}")->implode(', ')),
            $lowStock->isEmpty()
                ? '- Tidak ada produk published dengan stok rendah (<= ' . self::LOW_STOCK_THRESHOLD . ').'
                : '- Produk published stok rendah: ' . $lowStock->map(fn ($p) => "{$p->nama_produk} (stok {$p->stok})")->implode(', '),
            $topProducts->isEmpty()
                ? '- Belum ada produk terjual.'
                : '- Produk terlaris (qty terjual): ' . $topProducts->map(fn ($p) => "{$p->nama} ({$p->qty})")->implode(', '),
            '',
            '[Gapoktan]',
            "- Total gapoktan: {$totalGapoktan}",
            "- Total keanggotaan gapoktan: {$totalGapoktanMembers}",
        ];

        return implode("\n", $lines);
    }
}
