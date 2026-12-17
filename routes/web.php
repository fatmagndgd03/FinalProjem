<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CicekKontrolcu; // Henüz kullanmayacağız, ama şimdiden ekleyelim.
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// --- E-TİCARET ÖN YÜZ ROTASI ---
// Ana Sayfa Rotası
Route::get('/', [CicekKontrolcu::class, 'index'])->name('home');
Route::get('/urun/{slug}', [CicekKontrolcu::class, 'show'])->name('urun.detay');
Route::get('/kategori/{slug}', [CicekKontrolcu::class, 'category'])->name('kategori');
Route::view('/hakkimizda', 'hakkimizda')->name('hakkimizda');
Route::view('/iletisim', 'iletisim')->name('iletisim');
Route::post('/iletisim', [App\Http\Controllers\ContactController::class, 'store'])->name('iletisim.store');
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// --- SEPET ROTALARI ---
Route::get('sepet', [App\Http\Controllers\SepetController::class, 'index'])->name('sepet.index');
Route::post('sepet-ekle', [App\Http\Controllers\SepetController::class, 'add'])->name('sepet.add');
Route::post('sepet-guncelle', [App\Http\Controllers\SepetController::class, 'update'])->name('sepet.update');
Route::post('sepet-sil', [App\Http\Controllers\SepetController::class, 'remove'])->name('sepet.remove');
Route::post('favori-toggle', [App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favori.toggle');
Route::get('favoriler', [App\Http\Controllers\FavoriteController::class, 'index'])->name('favoriler');

// --- KİMLİK DOĞRULAMA (AUTH) ROTALARI ---

// Misafir (Giriş Yapmamış) Kullanıcılar İçin Grup
Route::middleware('guest')->group(function () {

    // Giriş (Login) Rotası
    Route::get('giris', [LoginController::class, 'create'])->name('login');
    Route::post('giris', [LoginController::class, 'store']);

    // Kayıt (Register) Rotası
    Route::get('kayit', [RegisterController::class, 'create'])->name('register');
    Route::post('kayit', [RegisterController::class, 'store']);

    // Şifremi Unuttum Rotaları
    Route::get('sifremi-unuttum', [App\Http\Controllers\Auth\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('sifremi-unuttum', [App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('sifre-sifirla/{token}', [App\Http\Controllers\Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('sifre-sifirla', [App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->name('password.update');
});

// Giriş Yapmış Kullanıcılar İçin Grup
Route::middleware('auth')->group(function () {

    // Çıkış (Logout) Rotası
    Route::post('cikis', [LoginController::class, 'destroy'])->name('logout');

    // Blog Yazısı Gönderme
    Route::post('/blog', [App\Http\Controllers\BlogController::class, 'store'])->name('blog.store');

    // Sipariş / Ödeme Rotaları
    Route::get('/odeme', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/odeme', [App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');

    // Profil Sayfası Rotaları
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profil/sifre', [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::post('/profil/adres', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::delete('/profil/adres/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.address.destroy');

    // Admin Rotaları
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.users.index');
        });
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
        Route::resource('users', \App\Http\Controllers\Admin\AdminUserController::class)->only(['index', 'store', 'destroy']);
        Route::get('blogs', [\App\Http\Controllers\Admin\AdminBlogController::class, 'index'])->name('blogs.index');
        Route::patch('blogs/{blog}/approve', [\App\Http\Controllers\Admin\AdminBlogController::class, 'approve'])->name('blogs.approve');
        Route::patch('blogs/{blog}/reject', [\App\Http\Controllers\Admin\AdminBlogController::class, 'reject'])->name('blogs.reject');
        Route::delete('blogs/{blog}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'destroy'])->name('blogs.destroy');
        Route::get('orders', [\App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::resource('categories', \App\Http\Controllers\Admin\AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('messages', [\App\Http\Controllers\Admin\AdminContactController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}/read', [\App\Http\Controllers\Admin\AdminContactController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [\App\Http\Controllers\Admin\AdminContactController::class, 'destroy'])->name('messages.destroy');
    });
});
