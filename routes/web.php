<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;


use App\Http\Controllers\Admin\ToBoMonController;
use App\Http\Controllers\Admin\ThietBiController;
use App\Http\Controllers\Admin\PhieuNhapController;
use App\Http\Controllers\Admin\NguoiDungController;


use App\Http\Controllers\Portal\ThietBiController as PortalThietBiController;
use App\Http\Controllers\Portal\PhieuMuonController as PortalPhieuMuonController;



Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});



Route::middleware(['auth', 'role:admin,can_bo_thiet_bi'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
    
    // Dashboard Quản trị
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); 
    })->name('dashboard');

    // 1. KHU VỰC CHỈ DÀNH CHO ADMIN (Phải đặt ở trên)
    Route::middleware('role:admin')->group(function () {
        
        // Quản lý hệ thống cơ bản
    Route::resource('to-bo-mon', ToBoMonController::class);
    Route::resource('nguoi-dung', NguoiDungController::class);

    // Quản lý Kho & Thiết bị
    Route::resource('thiet-bi', ThietBiController::class);
    Route::resource('phieu-nhap', PhieuNhapController::class);
    });

    // 2. KHU VỰC DÙNG CHUNG - ADMIN + CÁN BỘ (Phải đặt ở dưới cùng)
    // Chứa tham số động {thiet_bi} nên phải nằm dưới để không nuốt mất chữ 'create'
    Route::get('phieu-nhap', [PhieuNhapController::class, 'index'])->name('phieu-nhap.index');
    Route::get('phieu-nhap/{phieu_nhap}', [PhieuNhapController::class, 'show'])->name('phieu-nhap.show');
    
    Route::get('thiet-bi', [ThietBiController::class, 'index'])->name('thiet-bi.index');
    Route::get('thiet-bi/{thiet_bi}', [ThietBiController::class, 'show'])->name('thiet-bi.show');
});


Route::middleware(['auth', 'role:giao_vien'])
    ->prefix('portal')
    ->name('portal.')
    ->group(function () {
    
    // Dashboard Giáo viên
    Route::get('/dashboard', function () {
        return view('portal.dashboard');
    })->name('dashboard');
    
    // Kho Thiết bị (Chỉ xem)
    Route::get('/thiet_bi', [PortalThietBiController::class, 'index'])->name('thiet_bi.index');
    
    // Phiếu Mượn (Gom nhóm controller cho code sạch sẽ)
    Route::prefix('phieu-muon')->name('phieu-muon.')->controller(PortalPhieuMuonController::class)->group(function () {
        Route::get('/lich-su', 'index')->name('history');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{phieu_muon}/edit', 'edit')->name('edit');
    });
});