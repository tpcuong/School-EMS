<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'so_dien_thoai' => 'nullable|string|max:15',
        ]);

        // Lấy user từ Auth để đảm bảo chỉ update đúng tài khoản đang đăng nhập
        $user = Auth::user();

        $user->update([
            'so_dien_thoai' => $request->so_dien_thoai,
        ]);

        return back()->with('success', 'Đã cập nhật thông tin liên hệ thành công!');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'
        ]);

        $user = Auth::user();

        // Hash::check dùng để so sánh mật khẩu người dùng nhập với hash đang lưu, không so sánh chuỗi trực tiếp
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không chính xác.',
            ]);
        }

        // Bắt buộc hash mật khẩu mới trước khi lưu để không ghi plain-text vào database
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu thành công!');
    }
}