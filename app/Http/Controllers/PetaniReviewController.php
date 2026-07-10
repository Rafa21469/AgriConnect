<?php

namespace App\Http\Controllers;

use App\Models\ProductReview;
use Illuminate\View\View;

class PetaniReviewController extends Controller
{
    /**
     * Semua ulasan pembeli untuk produk milik petani ini (paginated), beserta
     * ringkasan rating toko: rata-rata dan jumlah ulasan.
     */
    public function index(): View
    {
        $userId = auth()->id();

        $baseQuery = ProductReview::query()
            ->join('products', 'product_reviews.product_id', '=', 'products.id')
            ->where('products.user_id', $userId);

        $summary = (clone $baseQuery)
            ->selectRaw('coalesce(avg(product_reviews.rating), 0) as avg_rating')
            ->selectRaw('count(*) as cnt')
            ->first();

        $reviews = ProductReview::query()
            ->whereHas('product', fn ($query) => $query->where('user_id', $userId))
            ->with(['product', 'customer'])
            ->latest()
            ->paginate(15);

        return view('petani.reviews.index', [
            'reviews' => $reviews,
            'storeRatingAvg' => (float) ($summary->avg_rating ?? 0),
            'storeRatingCount' => (int) ($summary->cnt ?? 0),
        ]);
    }
}
