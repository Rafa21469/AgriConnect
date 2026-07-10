<?php

use App\Models\AppNotification;
use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\CustomerOrder;
use App\Models\Product;
use App\Models\User;

it('publishes self-managed farmer products directly', function () {
    $petani = User::factory()->create(['role' => 'petani']);

    $this->actingAs($petani)
        ->post(route('petani.products.store'), [
            'nama_produk' => 'Cabai Merah Segar',
            'harga' => 25000,
            'stok' => 20,
            'deskripsi' => 'Panen pagi.',
            'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        ])
        ->assertRedirect(route('petani.products.index'));

    $product = Product::firstWhere('nama_produk', 'Cabai Merah Segar');

    expect($product)
        ->sales_channel->toBe(Product::SALES_CHANNEL_MANDIRI)
        ->status->toBe(Product::STATUS_PUBLISHED)
        ->gapoktan_id->toBeNull();
});

it('keeps a member product pending until the ketua publishes it', function () {
    $ketua = User::factory()->create(['role' => 'petani']);
    $petani = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Maju',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $petani->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
    ]);

    $this->actingAs($petani)
        ->post(route('petani.products.store'), [
            'nama_produk' => 'Beras Gapoktan',
            'harga' => 14000,
            'stok' => 100,
            'berat_gram' => 1000,
            'kategori' => 'biji_serealia',
            'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
            'gapoktan_id' => $gapoktan->id,
        ])
        ->assertRedirect(route('petani.products.index'));

    $product = Product::firstWhere('nama_produk', 'Beras Gapoktan');

    expect($product)
        ->sales_channel->toBe(Product::SALES_CHANNEL_GAPOKTAN)
        ->status->toBe(Product::STATUS_PENDING_GAPOKTAN)
        ->gapoktan_id->toBe($gapoktan->id);

    $this->assertDatabaseHas('app_notifications', [
        'user_id' => $ketua->id,
        'type' => AppNotification::TYPE_GAPOKTAN_PRODUCT_SUBMITTED,
    ]);
});

it('does not notify the ketua when they publish their own product', function () {
    $ketua = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Maju',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);
    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $this->actingAs($ketua)
        ->post(route('petani.products.store'), [
            'nama_produk' => 'Beras Ketua',
            'harga' => 14000,
            'stok' => 100,
            'berat_gram' => 1000,
            'kategori' => 'biji_serealia',
            'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
            'gapoktan_id' => $gapoktan->id,
        ]);

    $this->assertDatabaseMissing('app_notifications', [
        'type' => AppNotification::TYPE_GAPOKTAN_PRODUCT_SUBMITTED,
    ]);
});

it('auto-publishes a gapoktan product created by the ketua themselves', function () {
    $ketua = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Maju',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $this->actingAs($ketua)
        ->post(route('petani.products.store'), [
            'nama_produk' => 'Beras Ketua',
            'harga' => 14000,
            'stok' => 100,
            'berat_gram' => 1000,
            'kategori' => 'biji_serealia',
            'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
            'gapoktan_id' => $gapoktan->id,
        ])
        ->assertRedirect(route('petani.products.index'));

    $product = Product::firstWhere('nama_produk', 'Beras Ketua');

    expect($product)
        ->sales_channel->toBe(Product::SALES_CHANNEL_GAPOKTAN)
        ->status->toBe(Product::STATUS_PUBLISHED)
        ->gapoktan_id->toBe($gapoktan->id);
});

it('shows published group products read-only to a gapoktan member', function () {
    $this->withoutVite();

    $ketua = User::factory()->create(['role' => 'petani']);
    $anggota = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Maju',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);
    GapoktanMember::create(['gapoktan_id' => $gapoktan->id, 'user_id' => $ketua->id, 'role' => GapoktanMember::ROLE_KETUA]);
    GapoktanMember::create(['gapoktan_id' => $gapoktan->id, 'user_id' => $anggota->id, 'role' => GapoktanMember::ROLE_ANGGOTA]);

    Product::create([
        'user_id' => $ketua->id,
        'gapoktan_id' => $gapoktan->id,
        'nama_produk' => 'Beras Terbit',
        'harga' => 14000,
        'stok' => 100,
        'berat_gram' => 1000,
        'kategori' => 'biji_serealia',
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PUBLISHED,
    ]);
    Product::create([
        'user_id' => $anggota->id,
        'gapoktan_id' => $gapoktan->id,
        'nama_produk' => 'Cabai Menunggu',
        'harga' => 25000,
        'stok' => 30,
        'berat_gram' => 500,
        'kategori' => 'sayuran',
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PENDING_GAPOKTAN,
    ]);

    // Anggota melihat produk terbit, tidak melihat produk pending, dan tanpa tombol kelola.
    $this->actingAs($anggota)
        ->get(route('petani.gapoktan-products.index'))
        ->assertOk()
        ->assertSee('Beras Terbit')
        ->assertDontSee('Cabai Menunggu')
        ->assertDontSee('Terbitkan');

    // Ketua melihat keduanya beserta tombol Terbitkan untuk produk pending.
    $this->actingAs($ketua)
        ->get(route('petani.gapoktan-products.index'))
        ->assertOk()
        ->assertSee('Beras Terbit')
        ->assertSee('Cabai Menunggu')
        ->assertSee('Terbitkan');
});

it('marks the ketua gapoktan option as auto-publish on the create form', function () {
    $this->withoutVite();

    $ketua = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Maju',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);
    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $this->actingAs($ketua)
        ->get(route('petani.products.create'))
        ->assertOk()
        ->assertSee('Melalui Gapoktan - dikelola bersama kelompok')
        ->assertDontSee('menunggu pengelolaan Gapoktan')
        ->assertSee('data-ketua="1"', false)
        ->assertSee('langsung tampil di marketplace');
});

it('shows only published products to customers', function () {
    $this->withoutVite();

    $customer = User::factory()->create(['role' => 'customer']);
    $petani = User::factory()->create(['role' => 'petani']);

    Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Tomat Marketplace',
        'harga' => 12000,
        'stok' => 15,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Produk Menunggu Gapoktan',
        'harga' => 18000,
        'stok' => 30,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PENDING_GAPOKTAN,
    ]);

    $this->actingAs($customer)
        ->get(route('customer.products.index'))
        ->assertOk()
        ->assertSee('Tomat Marketplace')
        ->assertDontSee('Produk Menunggu Gapoktan');
});

it('allows gapoktan leaders to publish submitted products to customers', function () {
    $this->withoutVite();

    $ketua = User::factory()->create(['role' => 'petani']);
    $customer = User::factory()->create(['role' => 'customer']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Sejahtera',
        'provinsi' => 'Jawa Tengah',
        'kabupaten_kota' => 'Sleman',
        'kecamatan' => 'Moyudan',
        'desa' => 'Sumberarum',
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $product = Product::create([
        'user_id' => $ketua->id,
        'gapoktan_id' => $gapoktan->id,
        'nama_produk' => 'Jagung Gapoktan',
        'harga' => 9000,
        'stok' => 80,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PENDING_GAPOKTAN,
    ]);

    $this->actingAs($ketua)
        ->patch(route('petani.gapoktan-products.publish', $product))
        ->assertRedirect();

    expect($product->fresh()->status)->toBe(Product::STATUS_PUBLISHED);

    $this->actingAs($customer)
        ->get(route('customer.products.index'))
        ->assertOk()
        ->assertSee('Jagung Gapoktan');
});

it('lets customers open checkout for published available products', function () {
    $this->withoutVite();

    $customer = User::factory()->create(['role' => 'customer']);
    $petani = User::factory()->create(['role' => 'petani']);

    $product = Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Kangkung Segar',
        'harga' => 7000,
        'stok' => 12,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    $this->actingAs($customer)
        ->get(route('customer.products.index'))
        ->assertOk()
        ->assertSee(route('customer.products.checkout', $product));

    $this->actingAs($customer)
        ->get(route('customer.products.checkout', ['product' => $product, 'jumlah' => 3]))
        ->assertOk()
        ->assertSee('Checkout')
        ->assertSee('Kangkung Segar')
        ->assertSee('Rp 21.000')
        ->assertSee('Data Penerima');

    $this->actingAs($customer)
        ->post(route('customer.products.checkout.confirm', $product), [
            'jumlah' => 3,
            'nama_penerima' => 'Customer Agri',
            'no_hp' => '08123456789',
            'alamat_pengiriman' => 'Jalan Panen No. 1',
            'metode_pengiriman' => 'Diantar penjual',
            'metode_pembayaran' => 'Bayar di tempat',
        ])
        ->assertRedirect(route('customer.products.checkout', ['product' => $product, 'jumlah' => 3]))
        ->assertSessionHas('checkout.last_order.product_name', 'Kangkung Segar')
        ->assertSessionHas('status', 'Pesanan berhasil dikonfirmasi.');

    $order = CustomerOrder::firstWhere('product_id', $product->id);

    expect($order)
        ->not->toBeNull()
        ->quantity->toBe(3)
        ->sales_channel->toBe(Product::SALES_CHANNEL_MANDIRI)
        ->and((float) $order->total_price)->toBe(21000.0)
        ->and($product->fresh()->stok)->toBe(9);
});

it('prevents customers from checking out unpublished or unavailable products', function () {
    $this->withoutVite();

    $customer = User::factory()->create(['role' => 'customer']);
    $petani = User::factory()->create(['role' => 'petani']);

    $pendingProduct = Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Beras Belum Publish',
        'harga' => 15000,
        'stok' => 20,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PENDING_GAPOKTAN,
    ]);

    $emptyStockProduct = Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Bayam Habis',
        'harga' => 5000,
        'stok' => 0,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    $this->actingAs($customer)
        ->get(route('customer.products.checkout', $pendingProduct))
        ->assertNotFound();

    $this->actingAs($customer)
        ->get(route('customer.products.checkout', $emptyStockProduct))
        ->assertNotFound();
});

it('shows farmer revenue chart totals by self-managed and gapoktan sales', function () {
    $this->withoutVite();

    $petani = User::factory()->create(['role' => 'petani']);
    $customer = User::factory()->create(['role' => 'customer']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $petani->id,
        'nama_gapoktan' => 'Gapoktan Pendapatan',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);

    $mandiriProduct = Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Sawi Mandiri',
        'harga' => 10000,
        'stok' => 10,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    $gapoktanProduct = Product::create([
        'user_id' => $petani->id,
        'gapoktan_id' => $gapoktan->id,
        'nama_produk' => 'Sawi Gapoktan',
        'harga' => 15000,
        'stok' => 10,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    CustomerOrder::create([
        'customer_id' => $customer->id,
        'product_id' => $mandiriProduct->id,
        'seller_id' => $petani->id,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'quantity' => 2,
        'unit_price' => 10000,
        'total_price' => 20000,
        'recipient_name' => 'Customer Agri',
        'shipping_address' => 'Jalan Panen No. 1',
        'shipping_method' => 'Diantar penjual',
        'payment_method' => 'Bayar di tempat',
        'status' => CustomerOrder::STATUS_CONFIRMED,
    ]);

    CustomerOrder::create([
        'customer_id' => $customer->id,
        'product_id' => $gapoktanProduct->id,
        'seller_id' => $petani->id,
        'gapoktan_id' => $gapoktan->id,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'quantity' => 3,
        'unit_price' => 15000,
        'total_price' => 45000,
        'recipient_name' => 'Customer Agri',
        'shipping_address' => 'Jalan Panen No. 1',
        'shipping_method' => 'Diantar penjual',
        'payment_method' => 'Bayar di tempat',
        'status' => CustomerOrder::STATUS_CONFIRMED,
    ]);

    $this->actingAs($petani)
        ->get(route('petani.dashboard'))
        ->assertOk()
        ->assertSee('Pendapatan Berdasarkan Jalur Penjualan')
        ->assertSee('Jual Mandiri')
        ->assertSee('Melalui Gapoktan')
        ->assertSee('Rp 20.000')
        ->assertSee('Rp 45.000')
        ->assertSee('Rp 65.000');
});
