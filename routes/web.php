<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\{AdminController, ToBoMonController, ThietBiController, PhieuNhapController, NguoiDungController, PhieuMuonController, PhieuDeXuatController, ReportController};
use App\Http\Controllers\Portal\{PortalController, ThietBiController as PortalThietBiController, PhieuMuonController as PortalPhieuMuonController, PhieuDeXuatController as PortalPhieuDeXuatController};

// --- HỆ THỐNG ĐĂNG NHẬP ---
Route::get('/', function () {
    if (auth()->check()) {
        $vaiTro = auth()->user()->vai_tro->value ?? auth()->user()->vai_tro;
        if (in_array($vaiTro, ['admin', 'can_bo_thiet_bi'])) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('portal.dashboard');
    }
    return redirect()->route('login');
});

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'create')->middleware('guest')->name('login');
    Route::post('/login', 'store')->middleware('guest')->name('login.store');
    Route::post('/logout', 'destroy')->middleware('auth')->name('logout');
});

// --- QUẢN LÝ HỒ SƠ CÁ NHÂN ---
Route::middleware('auth')->prefix('ho-so')->name('profile.')->controller(ProfileController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::put('/cap-nhat', 'update')->name('update');
    Route::put('/doi-mat-khau', 'password')->name('password');
});


Route::middleware(['auth', 'role:admin,can_bo_thiet_bi'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // --- 1. Quyền RIÊNG cho Admin ---
    Route::middleware('role:admin')->group(function () {
        Route::resource('to_bo_mon', ToBoMonController::class);
        Route::resource('nguoi_dung', NguoiDungController::class);
        Route::resource('phieu_nhap', PhieuNhapController::class)->except(['index', 'show']);
        Route::post('/nguoi-dung/{id}/reset-password', [App\Http\Controllers\Admin\NguoiDungController::class, 'resetPassword'])
        ->name('nguoi_dung.reset_password');
        Route::prefix('phieu-de-xuat')->name('phieu_de_xuat.')->controller(PhieuDeXuatController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show'); 
        });


        Route::prefix('bao-cao')->name('bao_cao.')->controller(ReportController::class)->group(function () {
            Route::get('/', 'index')->name('index'); 
            Route::get('/in', 'show')->name('show');
        });
    });

    Route::resource('thiet_bi', ThietBiController::class);
    Route::resource('phieu_nhap', PhieuNhapController::class)->only(['index', 'show']);
    Route::resource('phieu_muon', PhieuMuonController::class)->except(['create', 'store']);
    Route::patch('phieu_muon/{phieu_muon}/duyet', [PhieuMuonController::class, 'duyet'])->name('phieu_muon.duyet');
});

Route::middleware(['auth', 'role:giao_vien'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/dashboard', [PortalController::class, 'index'])->name('dashboard');
    Route::get('/thiet-bi', [PortalThietBiController::class, 'index'])->name('thiet_bi.index');

    Route::prefix('phieu-muon')->name('phieu_muon.')->controller(PortalPhieuMuonController::class)->group(function () {
        Route::get('/lich-su', 'index')->name('history');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::post('/add-to-cart/{id}', 'addToCart')->name('add-to-cart');
        Route::get('/{id}', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    Route::prefix('de-xuat')->name('phieu_de_xuat.')->controller(PortalPhieuDeXuatController::class)->group(function () {
        Route::get('/lich-su', 'index')->name('history');
        Route::get('/tao-moi', 'create')->name('create');
        Route::post('/luu', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });
});