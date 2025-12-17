<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

// HOME PAGE
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/kemitraan', [HomeController::class, 'kemitraan'])->name('kemitraan');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/{blog}', [HomeController::class, 'showBlog'])->name('blog.show');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// Dashboard Laravel default
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // View admin layout utama
    Route::view('/admin', 'admin.layout.app')->name('admin.layout.app');

    // Redirect admin dashboard
    Route::redirect('/admin/dashboard', '/admin');

    /**
     * ADMIN CRUD ROUTES
     */

    // MENU CRUD
    Route::resource('admin/tables/menu', \App\Http\Controllers\Admin\MenuController::class)
        ->names('admin.tables.menu');

    // TESTIMONIAL CRUD
    Route::resource('admin/tables/testimonials', \App\Http\Controllers\Admin\TestimonialsController::class)
        ->names('admin.tables.testimonials');

    // GALLERY CRUD
    Route::resource('admin/tables/gallery', \App\Http\Controllers\Admin\GalleriesController::class)
        ->names('admin.tables.gallery');

    // BLOG CRUD
    Route::resource('admin/tables/blog', \App\Http\Controllers\Admin\BlogsController::class)
        ->names('admin.tables.blog');

    /**
     * LOGOUT MANUAL
     */
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

// Profile Page
Route::get('profile', [HomeController::class, 'profile'])
    ->middleware(['auth'])
    ->name('profile');

Route::get('/migrate', function () {
    Artisan::call('migrate', ['--force' => true]);
    return 'MIGRATION DONE';
});


// KASIR ROUTES
Route::middleware('auth')->group(function() {
    Route::get('admin/tables/kasir', [\App\Http\Controllers\Admin\KasirController::class, 'index'])->name('admin.tables.kasir.index');
    Route::post('admin/tables/kasir/add', [\App\Http\Controllers\Admin\KasirController::class, 'addToCart'])->name('admin.tables.kasir.addToCart');
    Route::put('admin/kasir/update/{id}/{type}', [\App\Http\Controllers\Admin\KasirController::class, 'updateQty'])->name('admin.tables.kasir.updateQty');
    Route::delete('admin/kasir/remove/{id}', [\App\Http\Controllers\Admin\KasirController::class, 'removeItem'])->name('admin.tables.kasir.removeItem');
    Route::post('admin/tables/kasir/clear', [\App\Http\Controllers\Admin\KasirController::class, 'clearCart'])->name('admin.tables.kasir.clear');
    Route::post('admin/tables/kasir/checkout', [\App\Http\Controllers\Admin\KasirController::class, 'checkout'])->name('admin.tables.kasir.checkout');
    Route::get('admin/tables/kasir/cart-data', [\App\Http\Controllers\Admin\KasirController::class, 'cartData'])->name('admin.tables.kasir.cartData');
    Route::get('admin/tables/kasir/report', [\App\Http\Controllers\Admin\KasirController::class, 'salesReport'])->name('admin.tables.kasir.report');
});


require __DIR__ . '/auth.php';

