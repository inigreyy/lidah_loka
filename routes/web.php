<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

// HOME PAGE
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/kemitraan', [HomeController::class, 'kemitraan'])->name('kemitraan');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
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
Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Kasir
Route::prefix('admin')->middleware('auth')->group(function() {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/add', [KasirController::class, 'addToCart'])->name('kasir.add');
    Route::delete('/kasir/remove/{id}', [KasirController::class, 'removeItem'])->name('kasir.remove');
    Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');
});


require __DIR__ . '/auth.php';

