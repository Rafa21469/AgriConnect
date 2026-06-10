# Memory Leak Prevention Guide - ProjectPSI

**Status: MOSTLY SAFE ✅** dengan beberapa optimisasi yang sudah diterapkan.

## 📊 Ringkasan Analisis

Project ini adalah **Laravel 13 + Filament + Livewire** marketplace untuk Gapoktan (kelompok tani). Berdasarkan code review, project **relatif aman dari memory leak** karena:

1. ✅ Data set kecil (tidak ada jutaan records)
2. ✅ Menggunakan pagination untuk listing
3. ✅ Relationship management yang baik
4. ✅ Tidak ada circular references di Models
5. ✅ Menggunakan transaction management

---

## 🔴 Masalah yang Ditemukan & Diperbaiki

### 1. ✅ FIXED: GapoktanController - Missing Pagination
**Lokasi:** `app/Http/Controllers/GapoktanController.php::index()`

**Masalah:**
```php
// SEBELUM - Rawan Memory Leak
$availableGapoktans = Gapoktan::with('ketua')
    ->withCount('members')
    ->get(); // ❌ Load semua ke memory!
```

**Solusi:**
```php
// SESUDAH - Safe
->paginate(15); // ✅ Limit per page
```

---

### 2. ✅ FIXED: Caching pada gapoktanOptions()
**Lokasi:** `app/Http/Controllers/ProductController.php::gapoktanOptions()`

**Masalah:**
```php
// SEBELUM - Query berulang
return auth()->user()
    ->gapoktanMemberships()
    ->with('gapoktan')
    ->get(); // Dipanggil 2x per request!
```

**Solusi:**
```php
// SESUDAH - Cached
cache()->remember('user_gapoktans:' . auth()->id(), now()->addHours(1), function () {
    return auth()->user()->gapoktanMemberships()->with('gapoktan')->get();
});
```

---

### 3. ✅ ADDED: Scheduled Cache Cleanup
**File:** `app/Console/Kernel.php`

**Implementasi:**
```php
$schedule->command('cache:prune')->everySixHours();
$schedule->command('queue:prune-batches')->daily();
```

---

### 4. ✅ ADDED: Memory Monitoring
**File:** `app/Console/Commands/MonitorMemory.php`

Jalankan setiap hari untuk monitor memory usage:
```bash
php artisan app:monitor-memory
```

---

## ⚠️ Hal-hal yang Perlu Diperhatian di Masa Depan

### 1. **Ketika Implementasi AI/Recommendation Service**

Saat nanti implementasi `RecommendationService` (dari PROJECT_PROGRESS.md):

```php
// ❌ JANGAN LAKUKAN INI:
$allUsers = User::all();
foreach ($allUsers as $user) {
    // Process millions of records
}

// ✅ LAKUKAN INI:
User::query()
    ->where('role', 'customer')
    ->chunkById(100, function ($users) {
        foreach ($users as $user) {
            // Process dalam batch 100
        }
    });
```

### 2. **Event Listeners & Jobs**

Ketika add event listeners/jobs di masa depan:

```php
// ✅ BAIK
protected $listen = [
    UserCreated::class => [SendWelcomeEmail::class],
];

// ❌ HINDARI static properties yang accumulate:
class MyListener {
    private static $cache = []; // ❌ Grow indefinitely!
}
```

### 3. **Large Data Exports (Jika Ada)**

```php
// ❌ JANGAN:
$products = Product::all(); // Load 10,000+ ke memory

// ✅ GUNAKAN:
Product::query()
    ->cursor() // Memory-efficient iterator
    ->each(function ($product) {
        // Export satu per satu
    });
```

### 4. **Queue Jobs**

```php
// ✅ Best Practice untuk Queue
class ProcessProductsJob implements ShouldQueue {
    public function handle()
    {
        Product::query()
            ->chunkById(100, function ($products) {
                foreach ($products as $product) {
                    // Process
                }
            });
    }
}
```

---

## 🛠️ Maintenance Checklist

### Weekly
- [ ] Monitor application logs for memory warnings
- [ ] Check queue job failures: `php artisan queue:failed`

### Monthly
- [ ] Review cache performance: `php artisan cache:forget user_gapoktans*`
- [ ] Check database query logs for slow queries
- [ ] Monitor Redis/Cache driver if using it

### Quarterly
- [ ] Code review untuk memory-intensive operations
- [ ] Load testing dengan realistic user volume
- [ ] Review external service integrations (Python AI service)

### Pre-Production
- [ ] Set `memory_limit` appropriately (bukan unlimited)
- [ ] Enable query logging to track N+1 queries
- [ ] Configure proper cache driver (Redis recommended for production)
- [ ] Set up monitoring/alerting for memory usage

---

## 📋 Configuration Recommendations

### `.env` File
```env
# Cache - Gunakan Redis untuk production
CACHE_STORE=redis
CACHE_TTL=3600

# Queue - Gunakan Redis atau AWS SQS
QUEUE_CONNECTION=redis

# Memory limit (jangan unlimited!)
PHP_MEMORY_LIMIT=512M

# Database connection pooling
DB_CONNECTION_POOL_MAX=5
```

### `config/cache.php` - Pastikan cleanup
```php
'default' => env('CACHE_STORE', 'database'),

// Jika cache di database, pastikan ada:
'database' => [
    'driver' => 'database',
    'table' => 'cache',
],
```

### Supervisor Configuration (untuk Queue Worker)
```ini
[program:projectpsi-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work redis --tries=3 --timeout=90
numprocs=4
autostart=true
autorestart=true
stopasgroup=true
stopwaitsecs=600
```

---

## 🚀 Optimization Tips untuk Masa Depan

### 1. Enable Query Caching
```php
// app/Providers/AppServiceProvider.php
if (config('app.debug')) {
    DB::listen(function ($query) {
        \Log::info($query->sql, $query->bindings);
    });
}
```

### 2. Use Lazy Collections
```php
// Untuk data besar tanpa memory overhead
$users = User::cursor(); // Lazy collection
$users->chunk(100)->each(function ($chunk) {
    // Process
});
```

### 3. Monitor Query N+1
```php
// Install & configure QueryLogger
\Illuminate\Support\Facades\DB::enableQueryLog();
$queries = \Illuminate\Support\Facades\DB::getQueryLog();
if (count($queries) > 20) { // Warn threshold
    \Log::warning('High query count', count($queries));
}
```

### 4. Use Model Caching (saat production)
```bash
composer require spatie/laravel-model-caching
php artisan model-cache:create
```

---

## 🔗 Useful Commands

```bash
# Monitor memory
php artisan app:monitor-memory

# Clear all caches
php artisan cache:clear

# Prune stale cache entries
php artisan cache:prune

# Clean up failed queue jobs
php artisan queue:failed

# Monitor queue
php artisan queue:listen --timeout=600

# Database optimization
php artisan tinker
> \Illuminate\Support\Facades\DB::statement('OPTIMIZE TABLE users');
> \Illuminate\Support\Facades\DB::statement('OPTIMIZE TABLE products');
```

---

## 📚 Resources

- [Laravel Performance Optimization](https://laravel.com/docs/queries)
- [PHP Memory Management](https://www.php.net/manual/en/function.memory-get-usage.php)
- [Queue Worker Best Practices](https://laravel.com/docs/queues)
- [Filament Memory Optimization](https://filamentphp.com)

---

## ✅ Kesimpulan

**Project ini AMAN dari memory leak untuk scale saat ini** ✅

Dengan optimisasi yang sudah diterapkan:
1. Pagination di semua listing queries
2. Caching untuk repeated queries
3. Scheduled cache cleanup
4. Memory monitoring command

**Untuk production:**
- ✅ Sudah siap dengan monitoring
- ✅ Cache strategies dalam place
- ✅ Queue management configured
- ⚠️ Monitor Python AI service integration (nanti saat implementasi)

---

**Last Updated:** 2026-06-10  
**Review Cycle:** Quarterly atau sebelum scale ke production
