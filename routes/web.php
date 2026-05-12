<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori', [HomeController::class, 'index'])->name('categories.index');
Route::get('/sepatu/{shoe}', [HomeController::class, 'show'])->name('shoes.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout.get');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/alamat', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::delete('/profile/alamat/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.address.destroy');
    Route::post('/profile/alamat/{address}/default', [ProfileController::class, 'setDefaultAddress'])->name('profile.address.default');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{shoe}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/keranjang/hapus', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/keranjang/update', [CartController::class, 'update'])->name('cart.update');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
Route::get('/pesanan/proses', [OrderController::class, 'process'])->name('orders.process');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/buat', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/pesanan/{order}/struk', [OrderController::class, 'printReceipt'])->name('orders.receipt');
});

Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:admin,karyawan'])->group(function () {
    Route::get('/admin/sepatu', [ShoeController::class, 'index'])->name('shoes.admin.index');
    Route::get('/admin/sepatu/buat', [ShoeController::class, 'create'])->name('shoes.create');
    Route::post('/admin/sepatu', [ShoeController::class, 'store'])->name('shoes.store');
    Route::get('/admin/sepatu/{shoe}/edit', [ShoeController::class, 'edit'])->name('shoes.edit');
    Route::put('/admin/sepatu/{shoe}', [ShoeController::class, 'update'])->name('shoes.update');
    Route::delete('/admin/sepatu/{shoe}', [ShoeController::class, 'destroy'])->name('shoes.destroy');

    Route::get('/admin/brands', [App\Http\Controllers\BrandController::class, 'index'])->name('brands.index');
    Route::post('/admin/brands', [App\Http\Controllers\BrandController::class, 'store'])->name('brands.store');
    Route::delete('/admin/brands/{brand}', [App\Http\Controllers\BrandController::class, 'destroy'])->name('brands.destroy');

    Route::get('/admin/types', [App\Http\Controllers\ShoeTypeController::class, 'index'])->name('types.index');
    Route::post('/admin/types', [App\Http\Controllers\ShoeTypeController::class, 'store'])->name('types.store');
    Route::delete('/admin/types/{type}', [App\Http\Controllers\ShoeTypeController::class, 'destroy'])->name('types.destroy');

    Route::get('/admin/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
    Route::get('/admin/users/buat', [App\Http\Controllers\Admin\UserManagementController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('users.store');
    Route::post('/admin/users/{user}/toggle', [App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('/admin/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/laporan', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
});
