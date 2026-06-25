# 🌾 Progres Pengerjaan Project — AgriConnect (Gapoktan Marketplace)

**Status Project: ± 80% Selesai (termasuk MIS & LLM)**
**Tanggal Pembaruan: 25 Juni 2026**
**Tim: Kelompok PSI**

**Tech Stack:**
- Backend: **Laravel 12** (PHP 8.2)
- Admin / MIS: **Filament v4** (Panel `Agriconnect Admin`)
- Frontend: **Blade + Vite + Tailwind CSS**
- Payment Gateway: **Midtrans** (Snap)
- LLM / AI: **OpenRouter API** (model `meta-llama/llama-3.3-70b-instruct`) — asisten *Agrivo AI*
- Auth tambahan: **Google OAuth (Socialite)**
- Data wilayah: API provinsi/kabupaten/kecamatan/desa Indonesia

> Catatan: dokumen ini disusun dari hasil audit kode aktual (routes, controllers, models, migrations, Filament resources/widgets, dan services), bukan estimasi perencanaan.

---

## 1. Daftar Total Fitur Project

### A. Fitur Inti (Core)
| No | Fitur | Deskripsi |
|----|-------|-----------|
| 1 | **Authentication & Authorization** | Login, register, reset password, verifikasi email, Google OAuth, role-based middleware (Admin/Petani/Customer) |
| 2 | **Role-Based Dashboard** | Dashboard berbeda: Admin (Filament), Petani, Customer |
| 3 | **Product Management (CRUD)** | Petani kelola produk: nama, harga, stok, kategori, berat, gambar, channel penjualan, soft delete |
| 4 | **Gapoktan Management** | Buat/gabung kelompok tani, approval anggota, keluar, daftar anggota |
| 5 | **Dual Sales Channel** | Produk dijual *mandiri* atau lewat *gapoktan* |
| 6 | **Product Approval (Gapoktan)** | Ketua gapoktan publish/reject produk anggota |
| 7 | **Marketplace Browsing** | Customer cari/filter produk (kata kunci, kategori, harga, channel, sorting) + rating |
| 8 | **Shopping Cart** | Keranjang belanja (add/remove) |
| 9 | **Checkout & Order** | Checkout langsung per produk + riwayat pesanan |
| 10 | **Payment Gateway (Midtrans)** | Pembayaran, cek status, callback/webhook, admin fee |
| 11 | **Order Fulfillment** | Petani proses & kirim pesanan; customer selesaikan pesanan |
| 12 | **Shipping Calculation** | Estimasi ongkir via `ShippingCalculator` (berat produk) |
| 13 | **Review & Rating** | Customer review produk setelah pesanan selesai |
| 14 | **Favorites / Wishlist** | Customer simpan produk favorit |
| 15 | **Profile Management** | Edit profil, alamat & lokasi wilayah, ganti password |

### B. Fitur Lanjutan / Komunikasi
| No | Fitur | Deskripsi |
|----|-------|-----------|
| 16 | **Chat / Messaging** | Chat 1-on-1 & grup gapoktan, lampiran, edit/hapus pesan, polling realtime |
| 17 | **Notification System** | Notifikasi in-app (`app_notifications`) + lonceng notifikasi |
| 18 | **Customer Support (CS) Ticket** | Tiket dukungan petani/customer ke admin |
| 19 | **Harvest Planning** | Petani buat rencana panen + estimasi + tandai panen |

### C. Fitur AI / LLM
| No | Fitur | Deskripsi |
|----|-------|-----------|
| 20 | **Agrivo AI Assistant (LLM)** | Asisten cerdas berbasis LLM (OpenRouter). Hybrid: jawab pertanyaan data platform (stok, penjualan, pendapatan, user) **dan** pengetahuan umum, dengan konteks otomatis sesuai role |

### D. Management Information System (MIS / Admin Panel)
| No | Fitur | Deskripsi |
|----|-------|-----------|
| 21 | **Filament Admin Resources** | CRUD User, Product, Gapoktan, GapoktanMember, SupportTicket |
| 22 | **MIS Dashboard Analytics** | 9+ widget grafik: registrasi user, pendapatan admin fee, panen per komoditas, transaksi penjualan bulanan, sebaran petani per provinsi, admin fee bulanan, stok produk per kategori, dsb. |
| 23 | **Laporan & Export** | Export laporan pendapatan admin (CSV & PDF) + export penjualan petani (CSV & PDF) |

**Total: 23 area fitur**

---

## 2. Status Penyelesaian per Fitur

| # | Fitur | % | Keterangan |
|---|-------|---|------------|
| 1 | Authentication & Authorization | **100%** | Login, register, reset, verifikasi email, Google OAuth, middleware `role.admin/petani/customer` |
| 2 | Role-Based Dashboard | **95%** | Routing role lengkap; dashboard petani/customer terisi |
| 3 | Product Management (CRUD) | **95%** | CRUD penuh + kategori, berat, soft delete, featured |
| 4 | Gapoktan Management | **90%** | Buat/gabung/approve/keluar; manajemen detail minor tersisa |
| 5 | Dual Sales Channel | **100%** | `sales_channel` mandiri/gapoktan diterapkan end-to-end |
| 6 | Product Approval (Gapoktan) | **90%** | Publish/reject + notifikasi |
| 7 | Marketplace Browsing | **95%** | Search, filter kategori/harga/channel, sorting, rating, pagination |
| 8 | Shopping Cart | **80%** | Add/remove berfungsi; multi-item checkout belum |
| 9 | Checkout & Order | **90%** | Checkout per produk + riwayat |
| 10 | Payment Gateway (Midtrans) | **85%** | Pay, status, callback, admin fee; perlu hardening produksi |
| 11 | Order Fulfillment | **85%** | Alur proses → kirim → selesai berjalan |
| 12 | Shipping Calculation | **70%** | Estimasi ongkir by berat; integrasi kurir riil belum |
| 13 | Review & Rating | **85%** | Review pasca-pesanan + avg rating di listing |
| 14 | Favorites / Wishlist | **90%** | Toggle favorit + halaman favorit |
| 15 | Profile Management | **85%** | Edit profil, wilayah, password; avatar belum |
| 16 | Chat / Messaging | **85%** | 1-1 + grup, lampiran, edit/hapus, polling |
| 17 | Notification System | **85%** | Notifikasi in-app + lonceng |
| 18 | Customer Support Ticket | **80%** | Tiket + thread di admin |
| 19 | Harvest Planning | **80%** | CRUD + estimasi + tandai panen |
| 20 | **Agrivo AI Assistant (LLM)** | **90%** | Terintegrasi penuh OpenRouter, konteks per role, throttling |
| 21 | Filament Admin Resources | **90%** | 5 resource CRUD aktif |
| 22 | **MIS Dashboard Analytics** | **90%** | 9+ widget grafik aktif |
| 23 | Laporan & Export | **90%** | Export CSV & PDF (admin + petani) |

---

## 3. Detail per Fitur — Database, Interface & Capture Coding

### 🔐 Fitur 1 — Authentication & Authorization

**Database (tabel terkait):**
- `users` — `name, email, password, role, no_hp`, kolom alamat/lokasi (provinsi, kab/kota, kecamatan, desa), `google_id` (Google OAuth)
- Migrations: `0001_01_01_000000_create_users_table.php`, `2026_05_21_000000_add_role_to_users_table.php`, `2026_05_31_000000_add_admin_role_to_users_table.php`, `2026_05_31_000100_add_address_columns_to_users_table.php`, `2026_06_20_205215_add_google_auth_to_users_table.php`

**Interface:**
- [auth/login.blade.php](resources/views/auth/login.blade.php), [auth/register.blade.php](resources/views/auth/register.blade.php), [auth/forgot-password.blade.php](resources/views/auth/forgot-password.blade.php), [auth/verify-email.blade.php](resources/views/auth/verify-email.blade.php)

**Capture Coding** — guard role di routing ([routes/web.php](routes/web.php#L31)):
```php
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin())    return redirect('/admin');
    if (auth()->user()->isPetani())   return redirect()->route('petani.dashboard');
    if (auth()->user()->isCustomer()) return redirect()->route('customer.dashboard');
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
```

---

### 📦 Fitur 3 — Product Management (CRUD)

**Database:**
- `products` — `user_id, nama_produk, harga, stok, deskripsi, gambar, kategori, berat, sales_channel, status, is_featured, deleted_at (soft delete)`
- Migrations: `2026_05_21_010000_create_products_table.php`, `..._add_sales_channel...`, `..._add_kategori...`, `..._add_berat...`, `..._add_is_featured...`, `..._add_soft_deletes...`

**Interface:** [petani/products/index.blade.php](resources/views/petani/products/index.blade.php), [create.blade.php](resources/views/petani/products/create.blade.php), [edit.blade.php](resources/views/petani/products/edit.blade.php), [show.blade.php](resources/views/petani/products/show.blade.php)
**Controller:** [ProductController.php](app/Http/Controllers/ProductController.php) (resource controller)

**Capture Coding** — skema produk awal ([migration](database/migrations/2026_05_21_010000_create_products_table.php#L18)):
```php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('nama_produk');
    $table->decimal('harga', 15, 2);
    $table->unsignedInteger('stok');
    $table->text('deskripsi')->nullable();
    $table->string('gambar')->nullable();
    $table->timestamps();
    $table->index(['user_id', 'nama_produk']);
});
```

---

### 🛒 Fitur 7 — Marketplace Browsing (Search & Filter)

**Database:** `products` (join `users`, `gapoktans`, agregasi `product_reviews`)
**Interface:** [customer/products.blade.php](resources/views/customer/products.blade.php) + [customer/_sidebar.blade.php](resources/views/customer/_sidebar.blade.php)

**Capture Coding** — query filter + rating ([CustomerProductController.php](app/Http/Controllers/CustomerProductController.php#L29)):
```php
$products = Product::query()
    ->with(['user', 'gapoktan'])
    ->withAvg('reviews', 'rating')
    ->withCount('reviews')
    ->where('status', Product::STATUS_PUBLISHED)
    ->where('stok', '>', 0)
    ->when($filters['q'] !== '', fn ($q) => $q->where(fn ($w) =>
        $w->where('nama_produk', 'like', "%{$filters['q']}%")
          ->orWhere('deskripsi', 'like', "%{$filters['q']}%")))
    ->when(is_numeric($filters['min_price']), fn ($q) => $q->where('harga', '>=', (float) $filters['min_price']))
    ->when($filters['sort'] === 'price_asc', fn ($q) => $q->orderBy('harga'))
    ->paginate(12)
    ->withQueryString();
```

---

### 💳 Fitur 9–11 — Order, Payment (Midtrans) & Fulfillment

**Database:**
- `customer_orders` — `customer_id, product_id, seller_id, gapoktan_id, sales_channel, quantity, unit_price, total_price, recipient_name/phone, shipping_address, shipping_method, payment_method, status` + kolom payment (`payment_status, paid_at`), `admin_fee, grand_total`, fulfillment, dan shipping fields
- Migrations: `2026_06_15_000000_create_customer_orders_table.php`, `..._add_payment_fields...`, `..._add_fulfillment_fields...`, `..._add_admin_fee...`, `..._add_shipping_fields...`

**Interface:** [customer/checkout.blade.php](resources/views/customer/checkout.blade.php), [customer/pay.blade.php](resources/views/customer/pay.blade.php), [customer/order-status.blade.php](resources/views/customer/order-status.blade.php), [petani/orders/index.blade.php](resources/views/petani/orders/index.blade.php)
**Service:** [MidtransService.php](app/Services/MidtransService.php), Controller: [MidtransController.php](app/Http/Controllers/MidtransController.php)

**Capture Coding** — skema order ([migration](database/migrations/2026_06_15_000000_create_customer_orders_table.php#L17)):
```php
Schema::create('customer_orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('gapoktan_id')->nullable()->constrained('gapoktans')->nullOnDelete();
    $table->string('sales_channel')->default(Product::SALES_CHANNEL_MANDIRI);
    $table->unsignedInteger('quantity');
    $table->decimal('unit_price', 15, 2);
    $table->decimal('total_price', 15, 2);
    $table->string('status')->default(CustomerOrder::STATUS_CONFIRMED);
    $table->timestamps();
});
```
Rute pembayaran ([routes/web.php](routes/web.php#L116)):
```php
Route::get('/orders/{order}/pay', [MidtransController::class, 'pay'])->name('orders.pay');
Route::post('/orders/{order}/check-status', [MidtransController::class, 'checkStatus'])->name('orders.check-status');
// webhook
Route::post('/midtrans/callback', [MidtransController::class, 'callback'])->name('midtrans.callback');
```

---

### 👥 Fitur 4 & 6 — Gapoktan Management & Product Approval

**Database:** `gapoktans`, `gapoktan_members` (kolom `status` untuk approval), `conversations`/`conversation_participants` (chat grup gapoktan)
**Interface:** [petani/gapoktan/index.blade.php](resources/views/petani/gapoktan/index.blade.php), [show.blade.php](resources/views/petani/gapoktan/show.blade.php), [gapoktan/products/index.blade.php](resources/views/petani/gapoktan/products/index.blade.php)
**Controller:** [GapoktanController.php](app/Http/Controllers/GapoktanController.php), [GapoktanProductController.php](app/Http/Controllers/GapoktanProductController.php)

**Capture Coding** — approval anggota & produk ([routes/web.php](routes/web.php#L79)):
```php
Route::patch('/gapoktan/{gapoktan}/members/{member}/approve', [GapoktanController::class, 'approveMember'])->name('gapoktan.members.approve');
Route::patch('/gapoktan-products/{product}/publish', [GapoktanProductController::class, 'publish'])->name('gapoktan-products.publish');
Route::patch('/gapoktan-products/{product}/reject', [GapoktanProductController::class, 'reject'])->name('gapoktan-products.reject');
```

---

### 💬 Fitur 16–19 — Chat, Notifikasi, Support & Harvest Planning

**Database:** `conversations`, `conversation_participants`, `messages` (+ attachment, edit/delete), `app_notifications`, `notifications`, `support_tickets`, `support_messages`, `harvest_plans`, `favorites`, `product_reviews`
**Interface:** [chat/index.blade.php](resources/views/chat/index.blade.php), [chat/show.blade.php](resources/views/chat/show.blade.php), [notifications/index.blade.php](resources/views/notifications/index.blade.php), [support/index.blade.php](resources/views/support/index.blade.php), [petani/harvest-plans/index.blade.php](resources/views/petani/harvest-plans/index.blade.php)

---

### 🤖 Fitur 20 — Agrivo AI Assistant (LLM) ⭐

**Database:** Tidak ada tabel khusus — AI membaca data live dari `products`, `customer_orders`, `users`, `gapoktans`, `gapoktan_members` melalui *context builder*.
**Config:** [config/services.php](config/services.php#L25) — `OPENROUTER_API_KEY`, model `meta-llama/llama-3.3-70b-instruct`
**Interface:** [customer/agrivo-ai.blade.php](resources/views/customer/agrivo-ai.blade.php), [petani/agrivo-ai.blade.php](resources/views/petani/agrivo-ai.blade.php), [filament/pages/agrivo-ai.blade.php](resources/views/filament/pages/agrivo-ai.blade.php) (admin)
**Service:** [OpenRouterService.php](app/Services/OpenRouterService.php), [AgrivoContextBuilder.php](app/Services/AgrivoContextBuilder.php), Controller: [ChatController.php](app/Http/Controllers/ChatController.php)

**Capture Coding** — pemanggilan LLM ([OpenRouterService.php](app/Services/OpenRouterService.php#L22)):
```php
public function ask(string $prompt, int $maxTokens = 1000, ?string $systemContext = null): string
{
    $messages = [];
    if (filled($systemContext)) {
        $messages[] = ['role' => 'system', 'content' => $systemContext];
    }
    $messages[] = ['role' => 'user', 'content' => $prompt];

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $this->apiKey,
        'HTTP-Referer'  => config('app.url'),
        'X-Title'       => config('app.name'),
    ])->timeout(60)->post($this->baseUrl, [
        'model'      => $this->model,
        'max_tokens' => $maxTokens,
        'messages'   => $messages,
    ]);

    return $response->json('choices.0.message.content') ?? '';
}
```

**Capture Coding** — konteks hybrid per role ([AgrivoContextBuilder.php](app/Services/AgrivoContextBuilder.php#L16)):
```php
public function build(User $user): string
{
    $context = match (true) {
        $user->isPetani() => $this->buildForPetani($user),
        $user->isAdmin()  => $this->buildForAdmin(),
        default           => $this->buildForCustomer($user),
    };

    return <<<TEXT
    Kamu adalah Agrivo AI, asisten cerdas untuk platform marketplace pertanian AgriConnect.
    ... (data stok rendah, produk terlaris, pendapatan, registrasi user, dll. disuntik ke sini)
    === DATA PLATFORM (terkini) ===
    {$context}
    TEXT;
}
```

**Capture Coding** — endpoint chat (dengan throttle) ([routes/web.php](routes/web.php#L47)):
```php
Route::post('/agrivo-ai/chat', [ChatController::class, 'ask'])
    ->middleware(['auth', 'verified', 'throttle:20,1'])
    ->name('agrivo-ai.chat');
```

---

### 📊 Fitur 21–23 — MIS / Admin Panel (Filament) ⭐

**Database:** Agregasi seluruh tabel (`users`, `products`, `customer_orders`, `gapoktans`, `gapoktan_members`, `harvest_plans`, `support_tickets`).
**Resources (CRUD admin):** `UserResource`, `ProductResource`, `GapoktanResource`, `GapoktanMemberResource`, `SupportTicketResource`
**Widget Analytics (di [AdminPanelProvider.php](app/Providers/Filament/AdminPanelProvider.php)):**
- `UserRegistrationsChart` — tren registrasi user
- `AdminFeeRevenueOverview` & `MonthlyAdminFeeChart` — pendapatan biaya layanan
- `MonthlySalesTransactionsChart` — transaksi penjualan bulanan
- `HarvestByCommodityChart` — panen per komoditas
- `FarmerDistributionByProvinceChart` & `FarmerProductRegionDistributionChart` — sebaran geografis petani
- `ProductStockByCategoryChart` & `SoldProductsByCategoryChart` — stok & penjualan per kategori
- `AdminReportExportWidget` — panel export laporan

**Interface:** Panel `/admin` (Filament) + [admin/revenue-pdf.blade.php](resources/views/admin/revenue-pdf.blade.php), [filament/widgets/admin-report-export-widget.blade.php](resources/views/filament/widgets/admin-report-export-widget.blade.php)

**Capture Coding** — export laporan pendapatan ([routes/web.php](routes/web.php#L52)):
```php
Route::middleware(['auth', 'verified', 'role.admin'])
    ->prefix('admin/laporan')->name('admin.revenue.')
    ->group(function () {
        Route::get('/export/csv', [AdminRevenueExportController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [AdminRevenueExportController::class, 'exportPdf'])->name('export.pdf');
    });
```

**Capture Coding** — agregasi MIS (dipakai admin & dashboard) ([AgrivoContextBuilder.php](app/Services/AgrivoContextBuilder.php#L143)):
```php
$paid           = CustomerOrder::where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID);
$totalPaidOrders = (clone $paid)->count();
$sellerRevenue   = (float) (clone $paid)->sum('total_price');
$adminFeeTotal   = (float) (clone $paid)->sum('admin_fee');
$grandTotal      = (float) (clone $paid)->sum('grand_total');
```

---

## 4. Estimasi Total Penyelesaian Project

Perhitungan rata-rata berbobot dari 23 area fitur (Core + Komunikasi + LLM + MIS):

| Kelompok | Bobot Fitur | Rata-rata % |
|----------|-------------|-------------|
| Core (Auth, Produk, Gapoktan, Marketplace, Order, Payment, Fulfillment, Review, Favorit, Profil) | 15 fitur | ± 88% |
| Komunikasi (Chat, Notifikasi, Support, Harvest) | 4 fitur | ± 82% |
| **LLM — Agrivo AI** | 1 fitur | ± 90% |
| **MIS — Filament Admin + Analytics + Export** | 3 fitur | ± 90% |

### ✅ **Total Project Selesai: ± 80–82% dari keseluruhan scope (termasuk MIS & LLM)**

**Sudah terbangun penuh:**
- Seluruh alur marketplace end-to-end (browse → cart → checkout → bayar Midtrans → fulfillment → review)
- Sistem gapoktan + approval anggota & produk
- Komunikasi: chat 1-1/grup, notifikasi, customer support
- **LLM Agrivo AI** terintegrasi penuh (hybrid context, per role, throttling)
- **MIS** Filament dengan 9+ widget analitik + export CSV/PDF

**Sisa pekerjaan (± 18–20%):**
- Hardening pembayaran Midtrans untuk produksi (signature/idempotency callback)
- Multi-item checkout dari cart (saat ini checkout per produk)
- Integrasi kurir/ongkir riil (saat ini estimasi berbasis berat)
- Upload avatar profil
- Polishing UI/UX, testing menyeluruh, optimasi gambar, dan deployment

---

**Dibuat oleh: Tim Kelompok PSI — AgriConnect**
**Terakhir diupdate: 25 Juni 2026**
