<?php

use App\Http\Controllers\AdminRevenueExportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\PetaniDashboardController;
use App\Http\Controllers\PetaniGapoktanSalesController;
use App\Http\Controllers\PetaniOrderController;
use App\Http\Controllers\PetaniReviewController;
use App\Http\Controllers\PetaniSalesController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GapoktanController;
use App\Http\Controllers\GapoktanOrderController;
use App\Http\Controllers\GapoktanProductController;
use App\Http\Controllers\HarvestPlanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDescriptionController;
use App\Http\Controllers\PricePredictionController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WilayahController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featuredProducts = Product::landingFeatured(3);

    return view('welcome', compact('featuredProducts'));
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect('/admin');
    }

    if (auth()->user()->isPetani()) {
        return redirect()->route('petani.dashboard');
    }

    if (auth()->user()->isCustomer()) {
        return redirect()->route('customer.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/agrivo-ai/chat', [ChatController::class, 'ask'])
    ->middleware(['auth', 'verified', 'throttle:20,1'])
    ->name('agrivo-ai.chat');

// Export laporan pendapatan admin (CSV & PDF)
Route::middleware(['auth', 'verified', 'role.admin'])
    ->prefix('admin/laporan')
    ->name('admin.revenue.')
    ->group(function () {
        Route::get('/export/csv', [AdminRevenueExportController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [AdminRevenueExportController::class, 'exportPdf'])->name('export.pdf');
    });

// Dashboard Petani
Route::get('/petani/dashboard', [PetaniDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role.petani'])
    ->name('petani.dashboard');

Route::middleware(['auth', 'verified', 'role.petani'])
    ->prefix('petani')
    ->name('petani.')
    ->group(function () {
        Route::post('/products/generate-description', [ProductDescriptionController::class, 'generate'])
            ->middleware('throttle:20,1')
            ->name('products.generate-description');
        Route::post('/products/predict-price', [PricePredictionController::class, 'predict'])
            ->middleware('throttle:30,1')
            ->name('products.predict-price');
        Route::resource('products', ProductController::class);
        Route::get('/harvest-plans/estimate', [HarvestPlanController::class, 'estimate'])->name('harvest-plans.estimate');
        Route::post('/harvest-plans/estimate-income', [HarvestPlanController::class, 'estimateIncome'])
            ->middleware('throttle:30,1')
            ->name('harvest-plans.estimate-income');
        Route::resource('harvest-plans', HarvestPlanController::class);
        Route::patch('/harvest-plans/{harvestPlan}/mark-harvested', [HarvestPlanController::class, 'markHarvested'])->name('harvest-plans.mark-harvested');
        Route::get('/gapoktan', [GapoktanController::class, 'index'])->name('gapoktan.index');
        Route::get('/gapoktan/create', [GapoktanController::class, 'create'])->name('gapoktan.create');
        Route::post('/gapoktan', [GapoktanController::class, 'store'])->name('gapoktan.store');
        Route::post('/gapoktan/{gapoktan}/join', [GapoktanController::class, 'join'])->name('gapoktan.join');
        Route::get('/gapoktan/{gapoktan}/chat', [ConversationController::class, 'openGapoktanGroup'])->name('gapoktan.chat');
        Route::get('/gapoktan/{gapoktan}', [GapoktanController::class, 'show'])->name('gapoktan.show');
        Route::get('/gapoktan/{gapoktan}/keuangan', [GapoktanController::class, 'finance'])->name('gapoktan.finance');
        Route::post('/gapoktan/{gapoktan}/members', [GapoktanController::class, 'addMember'])->name('gapoktan.members.store');
        Route::patch('/gapoktan/{gapoktan}/members/{member}/approve', [GapoktanController::class, 'approveMember'])->name('gapoktan.members.approve');
        Route::delete('/gapoktan/{gapoktan}/members/{member}/reject', [GapoktanController::class, 'rejectMember'])->name('gapoktan.members.reject');
        Route::patch('/gapoktan/{gapoktan}/members/{member}/role', [GapoktanController::class, 'assignRole'])->name('gapoktan.members.role');
        Route::patch('/gapoktan/{gapoktan}/transfer-leadership', [GapoktanController::class, 'transferLeadership'])->name('gapoktan.transfer');
        Route::delete('/gapoktan/{gapoktan}/leave', [GapoktanController::class, 'leave'])->name('gapoktan.leave');
        Route::get('/sales/export/csv', [PetaniSalesController::class, 'exportCsv'])->name('sales.export.csv');
        Route::get('/sales/export/pdf', [PetaniSalesController::class, 'exportPdf'])->name('sales.export.pdf');
        Route::get('/orders', [PetaniOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [PetaniOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/process', [PetaniOrderController::class, 'process'])->name('orders.process');
        Route::patch('/orders/{order}/ship', [PetaniOrderController::class, 'ship'])->name('orders.ship');
        Route::get('/ulasan', [PetaniReviewController::class, 'index'])->name('reviews.index');
        Route::get('/penjualan-gapoktan', [PetaniGapoktanSalesController::class, 'index'])->name('gapoktan-sales.index');
        Route::get('/gapoktan-orders', [GapoktanOrderController::class, 'index'])->name('gapoktan-orders.index');
        Route::patch('/gapoktan-orders/{order}/assign-courier', [GapoktanOrderController::class, 'assignCourier'])->name('gapoktan-orders.assign');
        Route::get('/gapoktan-products', [GapoktanProductController::class, 'index'])->name('gapoktan-products.index');
        Route::patch('/gapoktan-products/{product}/publish', [GapoktanProductController::class, 'publish'])->name('gapoktan-products.publish');
        Route::patch('/gapoktan-products/{product}/reject', [GapoktanProductController::class, 'reject'])->name('gapoktan-products.reject');
        Route::view('/agrivo-ai', 'petani.agrivo-ai')->name('agrivo-ai');
    });

// Dashboard Customer
Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role.customer'])
    ->name('customer.dashboard');

Route::middleware(['auth', 'verified', 'role.customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/products', [CustomerProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}/checkout', [CustomerProductController::class, 'checkout'])->name('products.checkout');
        Route::post('/products/{product}/checkout', [CustomerProductController::class, 'confirmCheckout'])->name('products.checkout.confirm');
        Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/products/{product}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');
        Route::view('/agrivo-ai', 'customer.agrivo-ai')->name('agrivo-ai');
        Route::get('/orders', [CustomerProductController::class, 'orders'])->name('orders.index');
        Route::patch('/orders/{order}/complete', [CustomerProductController::class, 'completeOrder'])->name('orders.complete');
        Route::post('/orders/{order}/review', [CustomerProductController::class, 'storeReview'])->name('orders.review');
        Route::get('/orders/{order}/pay', [MidtransController::class, 'pay'])->name('orders.pay');
        Route::get('/orders/{order}/status', [MidtransController::class, 'status'])->name('orders.status');
        Route::get('/orders/{order}/status-json', [MidtransController::class, 'statusJson'])->name('orders.status-json');
        Route::post('/orders/{order}/check-status', [MidtransController::class, 'checkStatus'])->name('orders.check-status');
        Route::post('/orders/{order}/cancel', [MidtransController::class, 'cancel'])->name('orders.cancel');
    });

Route::post('/midtrans/callback', [MidtransController::class, 'callback'])->name('midtrans.callback');

Route::middleware(['auth', 'verified'])
    ->prefix('chat')
    ->name('chat.')
    ->group(function () {
        Route::get('/', [ConversationController::class, 'index'])->name('index');
        Route::post('/start', [ConversationController::class, 'store'])->name('start');
        Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
        Route::get('/{conversation}/messages', [ConversationController::class, 'poll'])->name('poll');
        Route::get('/{conversation}/messages/{message}/attachment', [ConversationController::class, 'attachment'])->name('messages.attachment');
        Route::post('/{conversation}/messages', [ConversationController::class, 'sendMessage'])->name('messages.store');
        Route::patch('/{conversation}/messages/{message}', [ConversationController::class, 'updateMessage'])->name('messages.update');
        Route::delete('/{conversation}/messages/{message}', [ConversationController::class, 'destroyMessage'])->name('messages.destroy');
        Route::patch('/{conversation}/pin/{message}', [ConversationController::class, 'pin'])->name('pin');
        Route::delete('/{conversation}/pin', [ConversationController::class, 'unpin'])->name('unpin');
        Route::get('/{conversation}/settings', [ConversationController::class, 'settings'])->name('settings');
        Route::post('/{conversation}/photo', [ConversationController::class, 'updatePhoto'])->name('photo.update');
        Route::post('/{conversation}/members/add/{user}', [ConversationController::class, 'addParticipant'])->name('members.add');
        Route::patch('/{conversation}/members/{user}/admin', [ConversationController::class, 'toggleAdmin'])->name('members.admin');
        Route::delete('/{conversation}/members/{user}', [ConversationController::class, 'blockMember'])->name('members.block');
        Route::delete('/{conversation}/blocks/{user}', [ConversationController::class, 'unblockMember'])->name('blocks.remove');
        Route::post('/{conversation}/members/{user}/report', [ConversationController::class, 'reportMember'])->name('members.report');
    });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
});

// Customer Service (petani & customer chat ke admin)
Route::middleware(['auth', 'verified'])
    ->prefix('support')
    ->name('support.')
    ->group(function () {
        Route::get('/', [SupportController::class, 'index'])->name('index');
        Route::post('/messages', [SupportController::class, 'send'])->name('messages.store');
        Route::get('/messages', [SupportController::class, 'poll'])->name('poll');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Data wilayah Indonesia (provinsi/kab-kota/kecamatan/desa) untuk form register & profil.
// Diakses tanpa login karena dipakai di halaman register.
Route::prefix('wilayah')->name('wilayah.')->group(function () {
    Route::get('/provinces', [WilayahController::class, 'provinces'])->name('provinces');
    Route::get('/regencies/{provinceId}', [WilayahController::class, 'regencies'])->name('regencies');
    Route::get('/districts/{regencyId}', [WilayahController::class, 'districts'])->name('districts');
    Route::get('/villages/{districtId}', [WilayahController::class, 'villages'])->name('villages');
});

require __DIR__.'/auth.php';
