<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Enums\VaiTroEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // attempt() vừa kiểm tra credentials, vừa đăng nhập user vào guard nếu thành công
        if (Auth::attempt($credentials, $remember)) {
            // Regenerate session id sau khi login để tránh session fixation
            $request->session()->regenerate();

            $user = Auth::user();

            $vaiTro = $user?->vai_tro->value ?? $user?->vai_tro;

            // Điều hướng theo role sau khi auth thành công
            return match ($user?->vai_tro) {
                VaiTroEnum::ADMIN, VaiTroEnum::CAN_BO_THIET_BI => redirect()->route('admin.dashboard'),
                VaiTroEnum::GIAO_VIEN => redirect()->route('portal.dashboard'),
                default => redirect()->route('login'),
            };
        }

        // Trả message lỗi chung để không lộ email nào đang tồn tại trong hệ thống
        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        // invalidate() xóa session hiện tại; regenerateToken() tạo CSRF token mới cho phiên sau logout
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}