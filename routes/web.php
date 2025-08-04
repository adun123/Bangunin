<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\penyedia\HomePenyediaController;
use App\Http\Controllers\penyedia\PerusahaanPenyediaController;
use App\Http\Controllers\penyedia\PortofolioPenyediaController;
use App\Http\Controllers\penyedia\ProfilePenyediaController;
use App\Http\Controllers\customer\HomeCustomerController;
use App\Http\Controllers\customer\PortofolioCustomerController;
use App\Http\Controllers\customer\ProfilePenyediaCustomerController;
use App\Http\Controllers\customer\ProyekPenyediaCustomerController;
use App\Http\Controllers\customer\ChatCustomerController;

use App\Http\Controllers\penyedia\ChatPenyediaController;
use App\Http\Controllers\penyedia\ProyekPenyediaController;
use App\Http\Controllers\customer\ProyekCustomerController;
use App\Http\Controllers\penyedia\ProyekProgressController;
use App\Http\Controllers\customer\ShopCustomerController;
use App\Http\Controllers\customer\ProfileCustomerController;



Route::get('/', function () {
    return view('auth.login');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
   
});

Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');



    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.manajemen-pengguna');
    Route::post('/admin/users/update', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/delete/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    //halaman
    Route::get('/admin/portfolio', [PortfolioController::class, 'index'])->name('admin.verifikasi-portofolio');
    Route::post('/admin/portofolio/{id}/update-status', [PortfolioController::class, 'updateStatus'])
    ->name('admin.portofolio.updateStatus');



   Route::prefix('admin/comments')->name('admin.comments.')->group(function () {
        Route::get('/', [CommentController::class, 'index'])->name('index');
     Route::delete('/{id}', [CommentController::class, 'destroy'])->name('destroy');
    });

    

});


Route::middleware('auth', 'role:customer')->group(function () {
    Route::get('/customer/home', [HomeCustomerController::class, 'index'])->name('customer.home');
    
    // Portofolio
    Route::get('/customer/portofolio', [PortofolioCustomerController::class, 'index'])->name('customer.portofolio.index'); // LIHAT PORTOFOLIO
   
    // Profile Penyedia
    Route::prefix('customer/penyedia')->group(function () {
        Route::get('/{id}', [ProfilePenyediaCustomerController::class, 'show'])
            ->name('customer.penyedia.profile.index');
    });
    // Proyek Penyedia
    Route::get('/customer/tambah-proyek', [ProyekPenyediaCustomerController::class, 'index'])->name('customer.proyek.index'); // LIHAT PROYEK PENY

    Route::post('/customer/proyek/cari', [ProyekPenyediaCustomerController::class, 'store'])->name('customer.proyek.cari');

   Route::prefix('customer/chat')->group(function() {
        Route::get('/{id?}', [ChatCustomerController::class, 'index'])->name('customer.chat.index');
        Route::post('/', [ChatCustomerController::class, 'store'])->name('customer.chat.store');
    });

    Route::prefix('customer/proyek')->name('customer.ajukan.')->group(function () {
        Route::get('/', [ProyekCustomerController::class, 'index'])->name('proyek.index');
        Route::get('/ajukan/{penyedia_id}', [ProyekCustomerController::class, 'create'])->name('proyek.create');
        Route::post('/store', [ProyekCustomerController::class, 'store'])->name('proyek.store');
    });

    Route::prefix('customer/proyek-penyedia')->name('customer.proyek.')->group(function () {
        Route::get('/detail/{id}', [ProyekPenyediaCustomerController::class, 'show'])->name('penyedia.show');
    });

    Route::post('/customer/proyek/{id}/review', [ProyekPenyediaCustomerController::class, 'giveReview'])
    ->name('customer.proyek.giveReview');

Route::prefix('customer/shop')->name('customer.shop.')->group(function () {
    Route::get('/', [ShopCustomerController::class, 'index'])->name('index');

    // Tambah ke keranjang & lihat keranjang
    Route::post('/cart/{id}', [ShopCustomerController::class, 'addToCart'])->name('cart.store');
    Route::get('/cart', [ShopCustomerController::class, 'cart'])->name('cart');

    // Checkout
   Route::post('/checkout', [ShopCustomerController::class, 'processCheckout'])->name('checkout.store');
    Route::get('/checkout', [ShopCustomerController::class, 'checkout'])->name('checkout');

    Route::post('/cart/update/{itemId}', [ShopCustomerController::class, 'updateQuantity'])->name('cart.update');

    //hapus produk dari keranjang
    Route::delete('/cart/delete/{itemId}', [ShopCustomerController::class, 'removeItem'])->name('cart.delete');

    //  Terakhir, baru detail produk berdasarkan ID
    Route::get('/{id}', [ShopCustomerController::class, 'show'])->name('show');
});

    Route::get('/customer/profile', [ProfileCustomerController::class, 'index'])->name('customer.profile.index'); // LIHAT PROFILE
    Route::get('/customer/profile/edit', [ProfileCustomerController::class, 'edit'])->name('customer.profile.edit'); // FORM EDIT PROFILE
    Route::post('/customer/profile/update', [ProfileCustomerController::class, 'update'])->name('customer.profile.update'); // SIMPAN PERUBAHAN PROFILE


    
 
});

Route::middleware('auth', 'role:provider')->group(function () {
    Route::get('/penyedia/home', [HomePenyediaController::class, 'index'])->name('penyedia.home');
    
    
  // Perusahaan
// Perusahaan
Route::get('/penyedia/perusahaan/create', [PerusahaanPenyediaController::class, 'create'])->name('penyedia.perusahaan.create'); // FORM INPUT
Route::post('/penyedia/perusahaan/store', [PerusahaanPenyediaController::class, 'store'])->name('penyedia.perusahaan.store'); // SIMPAN DATA
Route::get('/penyedia/perusahaan', [PerusahaanPenyediaController::class, 'index'])->name('penyedia.perusahaan.index'); // LIHAT DETAIL

// Portofolio
Route::get('/penyedia/portofolio/create', [PortofolioPenyediaController::class, 'create'])->name('penyedia.portofolio.create');
Route::post('/penyedia/portofolio/store', [PortofolioPenyediaController::class, 'store'])->name('penyedia.portofolio.store');
Route::get('/penyedia/portofolio', [PortofolioPenyediaController::class, 'index'])->name('penyedia.portofolio.index'); // LIHAT PORTOFOLIO

//PRofile Penyedia
Route::get('/penyedia/profile', [ProfilePenyediaController::class, 'index'])->name('penyedia.profile.index'); // LIHAT PORTOFOLIO

Route::prefix('penyedia/chat')->group(function () {
    Route::get('/{id?}', [ChatPenyediaController::class, 'index'])->name('penyedia.chat.index');
    Route::post('/', [ChatPenyediaController::class, 'store'])->name('penyedia.chat.store');
});

Route::prefix('penyedia/proyek')->name('penyedia.proyek.')->group(function () {
    Route::get('/', [ProyekPenyediaController::class, 'index'])->name('index');
    Route::get('/detail/{id}', [ProyekPenyediaController::class, 'show'])->name('show');
    Route::post('/{id}/status', [ProyekPenyediaController::class, 'updateStatus'])->name('update-status');
});

Route::prefix('penyedia/proyek-progress')->name('penyedia.proyek.progress.')->group(function () {
    Route::get('/{id}', [ProyekProgressController::class, 'index'])->name('index'); // form update progress
    Route::post('/store/{id}', [ProyekProgressController::class, 'store'])->name('store'); // simpan progress
});







//chat
});

require __DIR__.'/auth.php';
