<?php

use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\BumdesProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AgendaController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\UmkmController;
use App\Models\BumdesProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(UmkmController::class)->group(function () {
    Route::get('/umkm', 'index')->name('umkm.index');
    Route::get('/umkm/{umkm}', 'show')->name('umkm.show');
    Route::get('/umkm/{umkm}/produk/{product}', 'product')->name('products.show');
});

Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/produk-bumdes', function (Request $request) {
    $search = $request->get('search', '');

    $products = BumdesProduct::where('status', 'Tampil')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($productQuery) use ($search) {
                $productQuery->where('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        })
        ->orderBy('urutan')
        ->paginate(9)
        ->withQueryString();

    return view('bumdes-products', [
        'setting' => \App\Models\setting::first(),
        'products' => $products,
        'search' => $search,
    ]);
})->name('bumdes-products.index');

Route::get('/produk-bumdes/{product}', function (BumdesProduct $product) {
    abort_unless($product->status === 'Tampil', 404);
    return view('bumdes-product-detail', ['setting' => \App\Models\setting::first(), 'product' => $product]);
})->name('bumdes-products.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('admin')->as('admin.')->group(function () {
    // Default entry point for /admin
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // Shared Admin & Superadmin Routes (Dashboard & Profile)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [AdminProfileController::class, 'show'])->name('profile');
    Route::put('/profil', [AdminProfileController::class, 'update'])->name('profile.update');

    // Admin-Only Routes (Role: Admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::controller(AdminUmkmController::class)->group(function () {
            Route::get('/umkm', 'index')->name('umkm.index');
            Route::get('/umkm/tambah', 'create')->name('umkm.create');
            Route::post('/umkm', 'store')->name('umkm.store');
            Route::get('/umkm/{umkm}', 'show')->name('umkm.show');
            Route::get('/umkm/{umkm}/edit', 'edit')->name('umkm.edit');
            Route::put('/umkm/{umkm}', 'update')->name('umkm.update');
            Route::delete('/umkm/{umkm}', 'destroy')->name('umkm.destroy');
        });

        Route::controller(AdminProductController::class)->group(function () {
            Route::get('/umkm/{umkm}/produk/tambah', 'create')->name('products.create');
            Route::post('/umkm/{umkm}/produk', 'store')->name('products.store');
            Route::get('/umkm/{umkm}/produk/{product}/edit', 'edit')->name('products.edit');
            Route::put('/umkm/{umkm}/produk/{product}', 'update')->name('products.update');
            Route::delete('/umkm/{umkm}/produk/{product}', 'destroy')->name('products.destroy');
        });

        Route::controller(BumdesProductController::class)->prefix('produk-bumdes')->as('bumdes-products.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tambah', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{product}/edit', 'edit')->name('edit');
            Route::put('/{product}', 'update')->name('update');
            Route::delete('/{product}', 'destroy')->name('destroy');
        });

        Route::controller(AdminAgendaController::class)->group(function () {
            Route::get('/agenda', 'index')->name('agenda.index');
            Route::get('/agenda/tambah', 'create')->name('agenda.create');
            Route::post('/agenda', 'store')->name('agenda.store');
            Route::get('/agenda/{agenda}/edit', 'edit')->name('agenda.edit');
            Route::put('/agenda/{agenda}', 'update')->name('agenda.update');
            Route::delete('/agenda/{agenda}', 'destroy')->name('agenda.destroy');
        });
    });

    // Superadmin-Only Routes (Role: Superadmin)
    Route::middleware(['role:superadmin'])->group(function () {
        Route::controller(AdminUserController::class)->group(function () {
            Route::get('/users', 'index')->name('users.index');
            Route::get('/users/tambah', 'create')->name('users.create');
            Route::post('/users', 'store')->name('users.store');
            Route::get('/users/{user}/edit', 'edit')->name('users.edit');
            Route::put('/users/{user}', 'update')->name('users.update');
            Route::delete('/users/{user}', 'destroy')->name('users.destroy');
        });

        Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('settings');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');

    });
});

require __DIR__.'/auth.php';
