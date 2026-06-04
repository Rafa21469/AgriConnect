<?php

use App\Models\Gapoktan;
use App\Models\GapoktanMember;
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

it('keeps gapoktan-managed products pending until published', function () {
    $petani = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $petani->id,
        'nama_gapoktan' => 'Gapoktan Maju',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $petani->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $this->actingAs($petani)
        ->post(route('petani.products.store'), [
            'nama_produk' => 'Beras Gapoktan',
            'harga' => 14000,
            'stok' => 100,
            'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
            'gapoktan_id' => $gapoktan->id,
        ])
        ->assertRedirect(route('petani.products.index'));

    $product = Product::firstWhere('nama_produk', 'Beras Gapoktan');

    expect($product)
        ->sales_channel->toBe(Product::SALES_CHANNEL_GAPOKTAN)
        ->status->toBe(Product::STATUS_PENDING_GAPOKTAN)
        ->gapoktan_id->toBe($gapoktan->id);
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
