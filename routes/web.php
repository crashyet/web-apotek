<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\TransaksiController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\KategoriSupplierController;
use App\Http\Controllers\Admin\LaporanController;

Route::get('/', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/transaksi', [TransaksiController::class, 'transaksi'])->name('user.transaksi');
Route::get('/admin/log-aktivitas', [ActivityController::class, 'index'])->name('admin.log-aktivitas');

Route::get('/admin/kelola-user', [UserController::class, 'index'])->name('admin.kelola-user');
Route::get('/admin/kelola-user/create', [UserController::class, 'create'])->name('admin.kelola-user.create');
Route::get('/admin/kelola-user/edit/{id}', [UserController::class, 'edit'])->name('admin.kelola-user.edit');
Route::get('/admin/kelola-user/delete/{id}', [UserController::class, 'delete'])->name('admin.kelola-user.delete');

Route::get('/admin/kelola-obat', [ObatController::class, 'index'])->name('admin.kelola-obat');
Route::get('/admin/kelola-obat/create', [ObatController::class, 'create'])->name('admin.kelola-obat.create');
Route::get('/admin/kelola-obat/edit/{id}', [ObatController::class, 'edit'])->name('admin.kelola-obat.edit');
Route::get('/admin/kelola-obat/delete/{id}', [ObatController::class, 'delete'])->name('admin.kelola-obat.delete');

Route::get('/admin/kelola-kategori-supplier', [KategoriSupplierController::class, 'index'])->name('admin.kelola-kategori-supplier');
Route::get('/admin/kelola-kategori-supplier/create', [KategoriSupplierController::class, 'create'])->name('admin.kelola-kategori-supplier.create');
Route::get('/admin/kelola-kategori-supplier/edit/{id}', [KategoriSupplierController::class, 'edit'])->name('admin.kelola-kategori-supplier.edit');
Route::get('/admin/kelola-kategori-supplier/delete/{id}', [KategoriSupplierController::class, 'delete'])->name('admin.kelola-kategori-supplier.delete');

Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
