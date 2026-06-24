<?php

namespace App\Models;

use App\Models\CustomerOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    public const SALES_CHANNEL_MANDIRI = 'mandiri';
    public const SALES_CHANNEL_GAPOKTAN = 'gapoktan';

    public const STATUS_PENDING_GAPOKTAN = 'menunggu_gapoktan';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_REJECTED = 'ditolak';

    /**
     * Daftar kategori produk: key disimpan di database, value untuk ditampilkan.
     */
    public const CATEGORIES = [
        'sayuran' => 'Sayuran',
        'buah_buahan' => 'Buah-buahan',
        'biji_serealia' => 'Biji-bijian & serealia',
        'rempah' => 'Rempah-rempah',
        'peternakan' => 'Produk peternakan',
        'perikanan' => 'Produk perikanan',
        'olahan' => 'Produk olahan pertanian',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'gapoktan_id',
        'nama_produk',
        'harga',
        'stok',
        'berat_gram',
        'kategori',
        'deskripsi',
        'gambar',
        'sales_channel',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'berat_gram' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * URL gambar produk dari MinIO berupa presigned URL yang berlaku sementara.
     * Logika penampilan gambar dipusatkan di sini (DRY) — semua view cukup
     * memanggil $product->gambar_url. Mengembalikan null bila belum ada gambar,
     * sehingga view bisa menampilkan placeholder.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        return Storage::disk('s3')->temporaryUrl($this->gambar, now()->addMinutes(30));
    }

    /**
     * Produk untuk landing page (hybrid): produk yang di-pin admin lebih dulu,
     * sisa slot diisi otomatis oleh produk terlaris berdasarkan data penjualan.
     */
    public static function landingFeatured(int $limit = 3): \Illuminate\Support\Collection
    {
        $base = fn () => static::query()
            ->where('status', self::STATUS_PUBLISHED)
            ->where('stok', '>', 0)
            ->with('user:id,name');

        // 1) Produk yang di-pin admin.
        $result = $base()
            ->where('is_featured', true)
            ->latest('updated_at')
            ->take($limit)
            ->get();

        // 2) Isi sisa slot dengan produk terlaris (qty pesanan terbayar).
        $remaining = $limit - $result->count();
        if ($remaining > 0) {
            $bestSellerIds = CustomerOrder::query()
                ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
                ->whereNotIn('product_id', $result->pluck('id'))
                ->selectRaw('product_id, SUM(quantity) as sold')
                ->groupBy('product_id')
                ->orderByDesc('sold')
                ->pluck('product_id');

            if ($bestSellerIds->isNotEmpty()) {
                $sellers = $base()
                    ->whereIn('id', $bestSellerIds)
                    ->get()
                    ->sortBy(fn ($product) => $bestSellerIds->search($product->id))
                    ->take($remaining);

                $result = $result->concat($sellers);
            }
        }

        // 3) Jika belum cukup (belum ada penjualan), lengkapi dengan produk terbaru.
        $remaining = $limit - $result->count();
        if ($remaining > 0) {
            $fillers = $base()
                ->whereNotIn('id', $result->pluck('id'))
                ->latest()
                ->take($remaining)
                ->get();

            $result = $result->concat($fillers);
        }

        return $result->values();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function kategoriLabel(): string
    {
        return self::CATEGORIES[$this->kategori ?? ''] ?? 'Lainnya';
    }

    public function salesChannelLabel(): string
    {
        return match ($this->sales_channel) {
            self::SALES_CHANNEL_GAPOKTAN => 'Melalui Gapoktan',
            default => 'Jual Mandiri',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_GAPOKTAN => 'Menunggu Gapoktan',
            self::STATUS_REJECTED => 'Ditolak',
            default => 'Tampil di Marketplace',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_GAPOKTAN => 'bg-amber-50 text-amber-700',
            self::STATUS_REJECTED => 'bg-red-50 text-red-700',
            default => 'bg-emerald-50 text-emerald-700',
        };
    }
}
