<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminStockController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/kenapa-kami', [HomeController::class, 'whyUs'])->name('why-us');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/ketentuan-layanan', [HomeController::class, 'terms'])->name('terms');

// Keranjang Belanja (session)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::get('/keranjang/data', [CartController::class, 'data'])->name('cart.data');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/pesan/{product}', [CartController::class, 'buy'])->name('cart.buy');
Route::put('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus', [CartController::class, 'remove'])->name('cart.remove');

// Checkout & Multi-Step Payment Flow
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/keranjang', [CheckoutController::class, 'storeCart'])->name('checkout.cart');
Route::get('/pembayaran/{order_number}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::put('/pembayaran/{order_number}', [CheckoutController::class, 'update'])->name('checkout.update');
Route::put('/pembayaran/{order_number}/item/{product}', [CheckoutController::class, 'updateItem'])->name('checkout.item.update');
Route::post('/pembayaran/{order_number}/konfirmasi', [CheckoutController::class, 'confirm'])->name('checkout.confirm');
Route::get('/pesanan-berhasil/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/pesanan-berhasil/{order_number}/selesai', [CheckoutController::class, 'complete'])->name('checkout.complete');

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes (Wajib Login Admin)
Route::prefix('admin')->middleware('admin.auth')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // 1. Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. Riwayat Pesanan
    Route::get('/riwayat-pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders', [AdminOrderController::class, 'index']); // Alias
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::delete('/orders/{id}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    // 3. Manage Produk
    Route::get('/manage-produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products', [AdminProductController::class, 'index']); // Alias
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // 4. Manage Kategori
    Route::get('/manage-kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories', [AdminCategoryController::class, 'index']); // Alias
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // 5. Manage Stock
    Route::get('/manage-stock', [AdminStockController::class, 'index'])->name('stock.index');
    Route::get('/stock', [AdminStockController::class, 'index']); // Alias
    Route::post('/stock/{id}/restock', [AdminStockController::class, 'restock'])->name('stock.restock');
    Route::put('/stock/{id}', [AdminStockController::class, 'update'])->name('stock.update');

    // 6. Pengaturan Toko & 7. Kelola Pengguna (khusus Super Admin)
    Route::middleware('superadmin')->group(function () {
        Route::get('/manage-pengaturan', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/manage-pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::get('/manage-pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/manage-pengguna/{id}', [AdminUserController::class, 'show'])->name('users.show');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
