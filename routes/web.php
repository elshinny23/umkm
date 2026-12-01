<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (landing page & katalog)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/panduan-cetak', [PageController::class, 'guide'])->name('guide');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'contactStore'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/testimoni', [PageController::class, 'testimonialStore'])->middleware('throttle:5,1')->name('testimonials.store');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');
Route::get('/video', [VideoController::class, 'index'])->name('videos');

/*
|--------------------------------------------------------------------------
| Keranjang (boleh tanpa login; checkout wajib login)
|--------------------------------------------------------------------------
*/
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/item/{line}', [CartController::class, 'update'])->where('line', \App\Support\Cart::KEY_PATTERN)->name('cart.update');
Route::delete('/keranjang/item/{line}', [CartController::class, 'destroy'])->where('line', \App\Support\Cart::KEY_PATTERN)->name('cart.destroy');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:20,1');
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Area pelanggan (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/produk/{product}/ulasan', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

    Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::delete('/akun/foto', [AccountController::class, 'destroyAvatar'])->name('account.avatar.destroy');
    Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/bukti-bayar', [OrderController::class, 'uploadProof'])->name('orders.proof');
    Route::get('/pesanan/{order}/berkas/{type}', [OrderController::class, 'download'])
        ->whereIn('type', ['design', 'proof'])->name('orders.download');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN — dilindungi 2 lapis: 'auth' (harus login) + 'admin'
| (role harus admin). Akun user biasa yang membuka /admin/* mendapat 403.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('gallery', Admin\GalleryController::class)->except('show');
    Route::resource('videos', Admin\VideoController::class)->except('show');

    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::get('orders/{order}/invoice', [Admin\OrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('orders/{order}/berkas/{type}', [Admin\OrderController::class, 'download'])
        ->whereIn('type', ['design', 'proof'])->name('orders.download');

    Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}', [Admin\ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
});
