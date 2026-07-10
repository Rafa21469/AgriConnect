<?php

use App\Models\CustomerOrder;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;

function makeReview(User $petani, User $customer, string $comment, int $rating): ProductReview
{
    $product = Product::create([
        'user_id' => $petani->id,
        'nama_produk' => 'Produk ' . $comment,
        'harga' => 10000,
        'stok' => 10,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    $order = CustomerOrder::create([
        'customer_id' => $customer->id,
        'product_id' => $product->id,
        'seller_id' => $petani->id,
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'quantity' => 1,
        'unit_price' => 10000,
        'total_price' => 10000,
        'recipient_name' => 'Customer Agri',
        'shipping_address' => 'Jalan Panen No. 1',
        'shipping_method' => 'Diantar penjual',
        'payment_method' => 'Bayar di tempat',
        'status' => CustomerOrder::STATUS_CONFIRMED,
    ]);

    return ProductReview::create([
        'product_id' => $product->id,
        'customer_id' => $customer->id,
        'customer_order_id' => $order->id,
        'rating' => $rating,
        'comment' => $comment,
    ]);
}

it('shows a petani only the reviews of their own products with the correct summary', function () {
    $this->withoutVite();

    $petani = User::factory()->create(['role' => 'petani']);
    $otherPetani = User::factory()->create(['role' => 'petani']);
    $customer = User::factory()->create(['role' => 'customer']);

    makeReview($petani, $customer, 'Mantap sekali', 5);
    makeReview($petani, $customer, 'Lumayan', 3);
    makeReview($otherPetani, $customer, 'Punya tetangga', 4);

    $this->actingAs($petani)
        ->get(route('petani.reviews.index'))
        ->assertOk()
        ->assertSee('Mantap sekali')
        ->assertSee('Lumayan')
        ->assertDontSee('Punya tetangga')
        // Rata-rata (5 + 3) / 2 = 4.0 dari 2 ulasan.
        ->assertSee('4.0')
        ->assertSee('2 ulasan pembeli');
});

it('shows an empty state when the petani has no reviews', function () {
    $this->withoutVite();

    $petani = User::factory()->create(['role' => 'petani']);

    $this->actingAs($petani)
        ->get(route('petani.reviews.index'))
        ->assertOk()
        ->assertSee('Belum ada ulasan');
});
