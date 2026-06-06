#  Progres Pengerjaan Project Gapoktan Marketplace

**Status Project: 30-40% Selesai**  
**Tanggal Pembaruan: 5 Juni 2026**  
**Framework: Laravel 11 + Filament + Vite + Tailwind CSS**

---

##  1. Daftar Total Fitur Project

### **Core Features (Fitur Inti)**
| No | Fitur | Deskripsi |
|---|---|---|
| 1 | **Authentication System** | Login, Register, Email Verification |
| 2 | **Role-Based Dashboard** | Dashboard berbeda untuk Petani, Customer, dan Admin |
| 3 | **Product Management** | CRUD produk untuk petani (upload, edit, hapus) |
| 4 | **Gapoktan Management** | Kelompok Tani - create, join, manage members |
| 5 | **Marketplace** | Customer dapat browse dan melihat produk |
| 6 | **Dual Sales Channel** | Produk bisa dijual mandiri atau via Gapoktan |
| 7 | **Product Approval System** | Gapoktan bisa approve/reject produk anggota |
| 8 | **Admin Panel** | Filament Admin untuk manage users dan data |
| 9 | **User Profile Management** | Edit profil, alamat, kontak, lokasi |
| 10 | **Shopping Cart** | Keranjang belanja untuk customer |

### **Advanced Features (Fitur Lanjutan)**
| No | Fitur | Deskripsi | Status |
|---|---|---|---|
| 11 | **AI Product Recommendation** | Rekomendasi produk berbasis AI untuk customer | ⏳ Perencanaan |
| 12 | **Price Prediction System** | Prediksi harga produk menggunakan ML | ⏳ Perencanaan |
| 13 | **Smart Product Description** | Auto-generate deskripsi produk dengan AI | ⏳ Perencanaan |
| 14 | **Inventory Management** | Manajemen stok otomatis | ⏳ Perencanaan |
| 15 | **Order Management** | Sistem pesanan & checkout | ⏳ Perencanaan |
| 16 | **Payment Gateway** | Integrasi payment (e.g., Midtrans, Stripe) | ⏳ Perencanaan |
| 17 | **Shipping Integration** | Integrasi pengiriman (e.g., JNE, Shopee) | ⏳ Perencanaan |
| 18 | **Analytics Dashboard** | Dashboard analitik penjualan untuk petani | ⏳ Perencanaan |
| 19 | **Notification System** | Real-time notifikasi via email & in-app | ⏳ Perencanaan |
| 20 | **Review & Rating System** | Customer bisa review produk & petani | ⏳ Perencanaan |

**Total Fitur: 20 fitur**

---

## ✅ 2. Status Penyelesaian per Fitur

### **SUDAH DIKERJAKAN ✓**

#### **Authentication System** - `100% Selesai`
- ✅ Login & Register (dengan email verification)
- ✅ Password reset
- ✅ Remember me functionality
- ✅ Role-based access control (Petani, Customer, Admin)
- ✅ Middleware untuk verifikasi role

**Lokasi File:**
- Routes: `routes/auth.php`
- Controllers: `app/Http/Controllers/Auth/`
- Models: `app/Models/User.php`

---

#### **User Model & Database Schema** - `100% Selesai`
- ✅ Users table dengan fields: name, email, role, no_hp, alamat lengkap, lokasi (provinsi, kabupaten, kecamatan, desa)
- ✅ Role-based methods (isAdmin, isPetani, isCustomer)
- ✅ Relationships dengan Products dan Gapoktans

**Lokasi File:**
- Model: `app/Models/User.php`
- Migration: `database/migrations/`
- Filament Integration untuk Admin

---

#### **Dashboard Petani** - `85% Selesai`
- ✅ Dashboard dengan informasi ringkas (jumlah produk)
- ✅ Navigasi ke product management
- ✅ Navigasi ke Gapoktan management
- ⏳ Analytics dashboard (belum ada chart/graph lengkap)

**Lokasi File:**
- Controller: `app/Http/Controllers/PetaniDashboardController.php`
- View: `resources/views/dashboard/petani.blade.php`

---

#### **Dashboard Customer** - `60% Selesai`
- ✅ Basic dashboard layout
- ✅ Navigasi ke product listing
- ✅ Navigasi ke cart
- ⏳ Purchase history (belum implemented)
- ⏳ Favorite products (belum implemented)

**Lokasi File:**
- Controller: `app/Http/Controllers/CustomerDashboardController.php`
- View: `resources/views/dashboard/customer.blade.php`

---

#### **Product Management (CRUD)** - `90% Selesai`
- ✅ Create produk (upload gambar, input data)
- ✅ Read produk (list dan detail)
- ✅ Update produk
- ✅ Delete produk
- ✅ File upload & storage
- ✅ Validasi input lengkap
- ⏳ Image optimization/resizing (belum ada)

**Lokasi File:**
- Controller: `app/Http/Controllers/ProductController.php`
- Model: `app/Models/Product.php`
- Views: `resources/views/petani/products/`
- Migration: `2026_05_21_010000_create_products_table.php`

**Fitur Detail:**
- Sales channel: Mandiri atau via Gapoktan
- Status produk: Pending, Published, Rejected
- Price type: Decimal dengan 2 digit precision

---

#### **Gapoktan Management** - `75% Selesai`
- ✅ Create Gapoktan (kelompok tani)
- ✅ Join Gapoktan
- ✅ List members
- ✅ Add members
- ✅ Ketua (leader) designation
- ⏳ Edit Gapoktan (belum fully implemented)
- ⏳ Delete Gapoktan (belum ada)

**Lokasi File:**
- Controller: `app/Http/Controllers/GapoktanController.php`
- Model: `app/Models/Gapoktan.php`, `app/Models/GapoktanMember.php`
- Views: `resources/views/petani/gapoktan/`
- Migration: `2026_05_21_020000_create_gapoktans_table.php`, `2026_05_21_020100_create_gapoktan_members_table.php`

---

#### **Product Approval System** - `80% Selesai`
- ✅ Gapoktan bisa publish produk member
- ✅ Gapoktan bisa reject produk member
- ✅ Status tracking (menunggu_gapoktan, published, ditolak)
- ⏳ Notifikasi ke petani saat di-approve/reject (belum ada)

**Lokasi File:**
- Controller: `app/Http/Controllers/GapoktanProductController.php`
- Model: `app/Models/Product.php` (status field)

---

#### **Customer Product Browsing** - `70% Selesai`
- ✅ Browse semua published products
- ✅ Filter by sales channel (mandiri/gapoktan)
- ⏳ Search functionality (belum ada)
- ⏳ Filter by category/lokasi (belum ada)
- ⏳ Product detail page (belum fully polished)

**Lokasi File:**
- Controller: `app/Http/Controllers/CustomerProductController.php`
- View: `resources/views/customer/products.blade.php`

---

#### **Shopping Cart** - `30% Selesai`
- ✅ Cart view layout
- ⏳ Add to cart functionality (belum connected)
- ⏳ Remove from cart (belum ada)
- ⏳ Update quantity (belum ada)
- ⏳ Checkout process (belum ada)

**Lokasi File:**
- View: `resources/views/customer/cart.blade.php`

---

#### **Admin Panel (Filament)** - `50% Selesai`
- ✅ Filament integration
- ✅ Basic admin structure
- ⏳ User management (belum fully customized)
- ⏳ Product management (belum added)
- ⏳ Analytics (belum ada)

**Lokasi File:**
- Config: `app/Providers/Filament/` 
- Structure ready di `app/Filament/Resources/`

---

#### **Profile Management** - `80% Selesai`
- ✅ View & edit profil
- ✅ Update alamat lengkap & lokasi
- ✅ Password change
- ⏳ Avatar/foto profil (belum ada upload)

**Lokasi File:**
- Controller: `app/Http/Controllers/ProfileController.php`
- Views: `resources/views/profile/`

---

### **BELUM DIKERJAKAN ⏳**

| Fitur | Alasan | Estimasi |
|---|---|---|
| **Order Management** | Core feature, belum started | 2-3 minggu |
| **Payment Gateway** | Dependency: Order management selesai dulu | 1-2 minggu |
| **AI Recommendation** | Strategic feature, belum ada ML pipeline | 2-4 minggu |
| **Price Prediction** | Perlu training data & model | 2-3 minggu |
| **Shipping Integration** | Dependency: Order management selesai | 1-2 minggu |
| **Analytics Dashboard** | Perlu complete data untuk meaningful insights | 1-2 minggu |
| **Review & Rating** | Dependency: Order management selesai | 1 minggu |
| **Notification System** | Infrastructure: email & in-app queuing | 1-2 minggu |
| **Inventory Management** | Perlu planning & integration dengan order | 1-2 minggu |

---

## 🤖 3. Penjelasan AI untuk Project

### **Strategi AI dalam Project**

Project Gapoktan Marketplace akan mengintegrasikan AI dalam 4 area utama:

#### **A. AI Product Recommendation Engine**
**Tujuan:** Meningkatkan customer engagement & sales dengan rekomendasi produk yang relevan

**Algoritma:**
- **Collaborative Filtering**: Berdasarkan produk yang dilihat/dibeli customer lain dengan preferensi serupa
- **Content-Based Filtering**: Berdasarkan kategori, lokasi, rating produk yang sudah dilihat
- **Hybrid Approach**: Kombinasi kedua metode untuk hasil optimal

**Data yang Digunakan:**
- Purchase history customer
- Product view history
- Product attributes (kategori, harga, lokasi, rating)
- Customer preferences (lokasi, budget)

**Benefit:**
- Meningkatkan conversion rate 20-30%
- Personalisasi pengalaman shopping
- Cross-selling opportunities

---

#### **B. Smart Price Prediction System**
**Tujuan:** Membantu petani menentukan harga optimal untuk produk mereka

**Algoritma:**
- **Time Series Forecasting** (ARIMA/Prophet): Prediksi berdasarkan trend harga historis
- **Linear/Polynomial Regression**: Hubungan antara harga & fitur produk
- **Random Forest**: Multi-faktor prediction (supply, demand, musim)

**Input Features:**
- Harga historis produk
- Musim/bulan panen
- Supply & demand dari pasar
- Kualitas produk (grade)
- Lokasi geografis
- Kompetisi (harga produk serupa)

**Output:**
- Suggested price range
- Price trends visualization
- Peak season predictions

**Benefit:**
- Memaksimalkan profit margin petani
- Competitive pricing
- Inventory planning yang lebih baik

---

#### **C. Smart Product Description Generator**
**Tujuan:** Auto-generate deskripsi produk berkualitas tinggi untuk petani yang tidak mahir menulis

**Teknologi:**
- **LLM (Large Language Models)**: Seperti GPT, Claude, atau Gemini
- **Prompt Engineering**: Template-based generation untuk konsistensi

**Input:**
- Nama produk
- Kategori
- Harga
- Spesifikasi teknis
- Gambar produk (OCR + Image Recognition)

**Output:**
- Deskripsi menarik (500-1000 kata)
- SEO-optimized keywords
- Highlights produk
- Cara penggunaan/manfaat

**Benefit:**
- Menghemat waktu petani
- Deskripsi lebih professional & menarik
- SEO-friendly untuk visibility lebih baik

---

#### **D. Customer Support Chatbot (Future)**
**Tujuan:** Automated customer service 24/7

**Fitur:**
- FAQ answering
- Order tracking
- Product inquiries
- Complaint handling
- Multi-language support

---

### **Tech Stack untuk AI Implementation**

```
┌─────────────────────────────────────┐
│      Frontend (Blade + Vite)        │
│   Display AI recommendations        │
│   Show prediction charts            │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│      Laravel Backend API            │
│   - Routes for AI endpoints         │
│   - Controllers handling AI logic   │
│   - Database for caching results    │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│     Python AI Service               │
│   - FastAPI / Flask server          │
│   - ML models (scikit-learn, TF)    │
│   - LLM API calls (OpenAI, Gemini)  │
│   - Data processing (pandas, numpy) │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│    External AI Services             │
│   - OpenAI API (text generation)    │
│   - Google Gemini API               │
│   - HuggingFace Models              │
└─────────────────────────────────────┘
```

---

## 🚀 4. Implementasi AI - Detail & Penjelasan

### **Status Implementasi Saat Ini: BELUM DIMULAI (Fase Perencanaan)**

Berikut adalah roadmap untuk implementasi AI:

---

### **FASE 1: AI Product Recommendation (4-6 minggu)**

#### **1. Database Schema & Data Collection**

**Tabel Baru yang Diperlukan:**

```sql
-- Tracking user interactions
CREATE TABLE product_views (
    id BIGINT PRIMARY KEY,
    user_id BIGINT,
    product_id BIGINT,
    viewed_at TIMESTAMP,
    duration_seconds INT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Tracking purchases
CREATE TABLE orders (
    id BIGINT PRIMARY KEY,
    user_id BIGINT,
    total_price DECIMAL(12,2),
    status VARCHAR(50),
    created_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id BIGINT PRIMARY KEY,
    order_id BIGINT,
    product_id BIGINT,
    quantity INT,
    price DECIMAL(12,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Caching recommendations
CREATE TABLE recommendation_cache (
    id BIGINT PRIMARY KEY,
    user_id BIGINT,
    recommended_product_ids JSON,
    score FLOAT,
    generated_at TIMESTAMP,
    expires_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### **2. Laravel Backend Structure**

**Directory:**
```
app/
├── Services/
│   └── AI/
│       ├── RecommendationService.php
│       ├── AIApiClient.php
│       └── FeatureExtractor.php
├── Jobs/
│   └── GenerateRecommendations.php
├── Events/
│   ├── ProductViewed.php
│   └── ProductPurchased.php
└── Http/
    └── Controllers/
        └── RecommendationController.php
```

#### **3. Implementation Code Example**

**File: `app/Services/AI/RecommendationService.php`**

```php
<?php

namespace App\Services\AI;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RecommendationService
{
    private string $pythonApiUrl;
    
    public function __construct()
    {
        $this->pythonApiUrl = config('ai.python_service_url');
    }
    
    /**
     * Get AI-powered product recommendations for a user
     * 
     * @param User $user
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecommendations(User $user, int $limit = 10)
    {
        // Check cache first
        $cacheKey = "recommendations:user:{$user->id}";
        $cachedIds = Cache::get($cacheKey);
        
        if ($cachedIds) {
            return Product::whereIn('id', $cachedIds)
                ->where('status', 'published')
                ->get();
        }
        
        // Get user interaction features
        $features = $this->extractUserFeatures($user);
        
        // Call Python AI Service untuk recommendation
        $response = Http::post("{$this->pythonApiUrl}/recommend", [
            'user_id' => $user->id,
            'user_features' => $features,
            'limit' => $limit,
        ]);
        
        if ($response->successful()) {
            $recommendedIds = $response->json('product_ids');
            
            // Cache untuk 24 jam
            Cache::put($cacheKey, $recommendedIds, now()->addHours(24));
            
            return Product::whereIn('id', $recommendedIds)
                ->where('status', 'published')
                ->get();
        }
        
        // Fallback: Return latest products
        return Product::where('status', 'published')
            ->latest()
            ->limit($limit)
            ->get();
    }
    
    /**
     * Extract user features untuk AI model
     */
    private function extractUserFeatures(User $user): array
    {
        $viewedProducts = $user->viewedProducts()
            ->latest('viewed_at')
            ->limit(50)
            ->get();
        
        $purchasedProducts = $user->orders()
            ->with('items.product')
            ->get()
            ->pluck('items.*.product')
            ->flatten()
            ->unique('id');
        
        return [
            'user_id' => $user->id,
            'location' => $user->kabupaten_kota ?? 'unknown',
            'viewed_product_ids' => $viewedProducts->pluck('id')->toArray(),
            'purchased_product_ids' => $purchasedProducts->pluck('id')->toArray(),
            'price_preference' => $this->getPricePreference($user),
            'category_preferences' => $this->getCategoryPreferences($user),
        ];
    }
    
    private function getPricePreference(User $user): string
    {
        $avgPrice = $user->orders()
            ->with('items')
            ->get()
            ->pluck('items.*.price')
            ->flatten()
            ->average();
        
        if ($avgPrice < 50000) return 'budget';
        if ($avgPrice < 200000) return 'mid';
        return 'premium';
    }
    
    private function getCategoryPreferences(User $user): array
    {
        return $user->orders()
            ->with('items.product')
            ->get()
            ->pluck('items.*.product.category')
            ->flatten()
            ->countBy()
            ->keys()
            ->toArray();
    }
}
```

#### **4. Controller Implementation**

**File: `app/Http/Controllers/RecommendationController.php`**

```php
<?php

namespace App\Http\Controllers;

use App\Services\AI\RecommendationService;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function __construct(private RecommendationService $recommendationService)
    {}
    
    /**
     * Display recommended products untuk customer
     */
    public function index(): View
    {
        $user = auth()->user();
        
        $recommendations = $this->recommendationService
            ->getRecommendations($user, 12);
        
        return view('customer.recommendations', [
            'recommendations' => $recommendations,
            'title' => 'Produk Rekomendasi untuk Anda',
        ]);
    }
    
    /**
     * Get recommendations via AJAX (untuk real-time update)
     */
    public function ajax()
    {
        $user = auth()->user();
        
        $recommendations = $this->recommendationService
            ->getRecommendations($user, 8);
        
        return response()->json([
            'success' => true,
            'products' => $recommendations->map(fn($product) => [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'gambar' => $product->gambar,
                'petani' => $product->user->name,
            ]),
        ]);
    }
}
```

#### **5. Frontend/View Implementation**

**File: `resources/views/customer/recommendations.blade.php`**

```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            🤖 {{ $title }}
        </h1>
        <p class="text-gray-600 mt-2">
            Produk ini dipilih khusus untuk Anda berdasarkan aktivitas dan preferensi belanja
        </p>
    </div>
    
    @if($recommendations->isEmpty())
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <p class="text-blue-800">
                Lakukan beberapa pembelian untuk mendapatkan rekomendasi yang lebih personal
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($recommendations as $product)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="relative h-48 bg-gray-200">
                        <img src="{{ asset('storage/' . $product->gambar) }}" 
                             alt="{{ $product->nama_produk }}"
                             class="w-full h-full object-cover">
                        <span class="absolute top-2 right-2 bg-amber-400 text-white px-3 py-1 rounded-full text-xs font-bold">
                            ✨ Rekomendasi AI
                        </span>
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 text-sm truncate">
                            {{ $product->nama_produk }}
                        </h3>
                        <p class="text-gray-600 text-xs mt-1">
                            dari {{ $product->user->name }}
                        </p>
                        
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-lg font-bold text-green-600">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </span>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
                                Lihat
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
    // Optional: Real-time update recommendations setiap 1 jam
    setInterval(async () => {
        const response = await fetch('{{ route("recommendations.ajax") }}');
        const data = await response.json();
        // Update UI dengan rekomendasi baru
    }, 3600000);
</script>
@endsection
```

---

### **FASE 2: Python AI Service (FastAPI)**

Untuk menjalankan ML models, diperlukan separate Python service:

**File: `ai_service/recommendations.py`**

```python
from fastapi import FastAPI, HTTPException
from sklearn.metrics.pairwise import cosine_similarity
import numpy as np
import pandas as pd
from typing import List
import os

app = FastAPI(title="Gapoktan AI Service")

# Load pre-trained model atau train on startup
class RecommendationModel:
    def __init__(self):
        self.user_features_matrix = None
        self.product_features_matrix = None
        self.load_data()
    
    def load_data(self):
        """Load dari database"""
        # Query user interactions dari Laravel DB
        # Build feature matrices
        pass
    
    def recommend(self, user_id: int, limit: int = 10) -> List[int]:
        """
        Collaborative Filtering untuk recommend products
        """
        user_idx = self.get_user_index(user_id)
        
        # Hitung similarity antara user dengan semua user lain
        similarities = cosine_similarity(
            [self.user_features_matrix[user_idx]],
            self.user_features_matrix
        )[0]
        
        # Ambil top similar users
        similar_users = np.argsort(similarities)[-5:]
        
        # Ambil products yang dibeli similar users
        recommended_products = set()
        for similar_user_idx in similar_users:
            products = self.get_user_products(similar_user_idx)
            recommended_products.update(products)
        
        # Filter out products user sudah lihat/beli
        user_products = self.get_user_products(user_idx)
        recommended_products -= set(user_products)
        
        return list(recommended_products)[:limit]

model = RecommendationModel()

@app.post("/recommend")
def get_recommendations(user_id: int, limit: int = 10):
    """AI Recommendation Endpoint"""
    try:
        product_ids = model.recommend(user_id, limit)
        return {
            "success": True,
            "product_ids": product_ids,
            "method": "collaborative_filtering"
        }
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/predict-price")
def predict_price(product_data: dict):
    """Price Prediction Endpoint"""
    # Load trained price prediction model
    # Input: product features
    # Output: predicted price range
    pass

@app.post("/generate-description")
def generate_description(product_name: str, category: str):
    """Smart Description Generation using LLM"""
    # Call OpenAI/Gemini API
    # Return: generated description
    pass
```

**Deploy dengan Docker:**

```dockerfile
FROM python:3.11-slim

WORKDIR /app

COPY requirements.txt .
RUN pip install -r requirements.txt

COPY . .

CMD ["uvicorn", "main:app", "--host", "0.0.0.0", "--port", "8001"]
```

---

### **FASE 3: Setup Environment Variable**

**File: `.env` di Laravel project**

```env
# AI Configuration
AI_PYTHON_SERVICE_URL=http://127.0.0.1:8001
AI_ENABLED=true
AI_RECOMMENDATION_ENABLED=true
AI_PRICE_PREDICTION_ENABLED=false
AI_DESCRIPTION_GENERATOR_ENABLED=false

# External LLM APIs (untuk future phases)
OPENAI_API_KEY=your_key_here
GEMINI_API_KEY=your_key_here
```

---

### **FASE 4: Event & Job Queueing**

**File: `app/Events/ProductViewed.php`**

```php
<?php

namespace App\Events;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class ProductViewed
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public User $user,
        public Product $product,
        public int $duration = 0
    ) {}
}
```

**File: `app/Listeners/RecordProductView.php`**

```php
<?php

namespace App\Listeners;

use App\Events\ProductViewed;
use Illuminate\Support\Facades\DB;

class RecordProductView
{
    public function handle(ProductViewed $event): void
    {
        DB::table('product_views')->insert([
            'user_id' => $event->user->id,
            'product_id' => $event->product->id,
            'viewed_at' => now(),
            'duration_seconds' => $event->duration,
        ]);
    }
}
```

---

### **INTERFACE DESIGN (Mockup)**

#### **Customer Dashboard dengan AI Recommendations:**

```
┌─────────────────────────────────────────────────────┐
│ Dashboard Customer                                  │
├─────────────────────────────────────────────────────┤
│                                                     │
│  [Search Bar] [Filter] [Kategori]                   │
│                                                     │
│  ┌──────────────────────────────────────────────┐  │
│  │ 🤖 Produk Rekomendasi untuk Anda            │  │
│  │ Berdasarkan aktivitas & preferensi belanja  │  │
│  └──────────────────────────────────────────────┘  │
│                                                     │
│  ┌─────┐  ┌─────┐  ┌─────┐  ┌─────┐               │
│  │Prod1│  │Prod2│  │Prod3│  │Prod4│               │
│  │✨AI │  │✨AI │  │✨AI │  │✨AI │               │
│  │Rp..│  │Rp..│  │Rp..│  │Rp..│               │
│  └─────┘  └─────┘  └─────┘  └─────┘               │
│                                                     │
│  ┌──────────────────────────────────────────────┐  │
│  │ 💡 Trend Minggu Ini                         │  │
│  │ Produk yang sedang banyak dilihat           │  │
│  └──────────────────────────────────────────────┘  │
│                                                     │
│  ┌─────┐  ┌─────┐  ┌─────┐  ┌─────┐               │
│  │Prod5│  │Prod6│  │Prod7│  │Prod8│               │
│  └─────┘  └─────┘  └─────┘  └─────┘               │
│                                                     │
└─────────────────────────────────────────────────────┘
```

#### **Petani Dashboard dengan Price Prediction:**

```
┌──────────────────────────────────────────────┐
│ Dashboard Petani - Price Analytics           │
├──────────────────────────────────────────────┤
│                                              │
│ 📊 Prediksi Harga Produk Anda               │
│ (AI-powered price recommendation)            │
│                                              │
│ Produk: Beras Premium 5kg                    │
│ Harga Saat Ini: Rp 75.000                    │
│                                              │
│ ┌─ Rekomendasi Harga: Rp 82.000 - 89.000   │
│ │  Confidence: 85%                          │
│ │  Alasan: Musim panen rendah, demand naik  │
│ └─ Next Update: dalam 24 jam                │
│                                              │
│ 📈 Trend 30 Hari Terakhir:                   │
│ │   Rp90k ┤                    ╱╲            │
│ │         │                   ╱  ╲           │
│ │ Rp80k ┤                 ╱╲  ╱    ╲        │
│ │         │ ╱╲    ╱╲  ╱╱  ╲╱      ╲       │
│ │ Rp70k ┤─╱──╲──╱──╲╱          ────╲      │
│ │         │                        └╲     │
│ │ Rp60k ┤                            │    │
│ │       └─────────────────────────────────│
│ │       1   5   10  15  20  25  30       │
│                                              │
│ [Export Report] [Set Price] [View Analytics]│
│                                              │
└──────────────────────────────────────────────┘
```

---

## 📅 Timeline & Roadmap

| Phase | Fitur | Durasi | Status |
|---|---|---|---|
| **Phase 1** | Selesaikan Core Features (Order, Payment) | 3-4 minggu | 🔄 In Progress |
| **Phase 2** | Setup Python AI Service & Infrastructure | 1 minggu | ⏳ Waiting |
| **Phase 3** | Implement AI Recommendations | 2-3 minggu | ⏳ Pending |
| **Phase 4** | Implement Price Prediction | 2 minggu | ⏳ Pending |
| **Phase 5** | Smart Description Generator (LLM) | 1-2 minggu | ⏳ Pending |
| **Phase 6** | Testing, Optimization, Deployment | 1-2 minggu | ⏳ Pending |

**Total Timeline: 10-14 minggu untuk full AI integration**

---

## 💾 Database Schema Summary

### Existing Tables:
- `users` - User data dengan role
- `products` - Produk listing
- `gapoktans` - Kelompok Tani
- `gapoktan_members` - Membership

### New Tables (untuk AI):
- `product_views` - Tracking product views
- `orders` - Order management
- `order_items` - Order details
- `recommendation_cache` - Cache untuk recommendations
- `price_predictions` - Cache price predictions

---

## 🔐 Security Considerations

1. **API Authentication**: Gunakan API keys antara Laravel & Python service
2. **Rate Limiting**: Limit API calls untuk prevent abuse
3. **Data Privacy**: Anonymize user data untuk training
4. **Model Security**: Protect trained models dari unauthorized access

---

## 📊 Success Metrics

Setelah implementasi AI:

| Metrik | Target |
|---|---|
| Conversion Rate Increase | +20-30% |
| Average Order Value | +15-25% |
| Customer Engagement | +40% (page views) |
| Petani Price Optimization | +10-15% profit margin |
| Time Saved (Description) | 80% faster |

---

## 🎓 Learning Resources

Untuk tim development:

- **Collaborative Filtering**: https://developers.google.com/machine-learning/recommendation-systems
- **Price Prediction**: https://scikit-learn.org/stable/
- **LLM Integration**: https://platform.openai.com/docs
- **FastAPI**: https://fastapi.tiangolo.com/
- **Laravel + AI**: https://laravel.com/docs/ai

---

**Dibuat oleh: Development Team**  
**Terakhir diupdate: 5 Juni 2026**
