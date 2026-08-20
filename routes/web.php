<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/unit-desa', 'units')->name('units.index');
    Route::get('/unit-desa/{unit}', 'unit')->name('units.show');
    Route::get('/umkm', 'umkm')->name('umkm.index');
    Route::get('/umkm/{umkm}', 'umkmDetail')->name('umkm.show');
    Route::get('/umkm/{umkm}/produk/{product}', 'product')->name('products.show');
    Route::get('/agenda', 'agenda')->name('agenda.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->as('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/unit-desa', 'units')->name('units.index');
    Route::get('/unit-desa/tambah', 'createUnit')->name('units.create');
    Route::get('/unit-desa/{unit}/edit', 'editUnit')->name('units.edit');
    Route::get('/umkm', 'umkm')->name('umkm.index');
    Route::get('/umkm/tambah', 'createUmkm')->name('umkm.create');
    Route::get('/umkm/{umkm}/produk/tambah', 'createProduct')->name('products.create');
    Route::get('/users', 'users')->name('users.index');
    Route::get('/users/tambah', 'createUser')->name('users.create');
    Route::get('/agenda', 'agenda')->name('agenda.index');
    Route::get('/agenda/tambah', 'createAgenda')->name('agenda.create');
    Route::get('/pengaturan', 'settings')->name('settings');
});

require __DIR__.'/auth.php';
