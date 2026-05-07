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
        // HIỂN THỊ: Gọi đến view cấu hình hồ sơ. 
        // File view này được dùng chung cho tất cả các vai trò (Admin, Cán bộ thiết bị, Giáo viên)
        return view('profile.index');
    }

    public function update(Request $request)
    {
        // VALIDATE: Kiểm tra dữ liệu đầu vào
        $request->validate([
            'so_dien_thoai' => 'nullable|string|max:15',
        ]);

        // BẢO MẬT DỮ LIỆU (IDOR Prevention): 
        // Lấy trực tiếp object User từ phiên đăng nhập (Auth::user()), tuyệt đối không nhận ID từ form HTML truyền lên.
        // Điều này giúp ngăn chặn hacker sửa mã HTML để đổi thông tin của người dùng khác.
        /** @var \App\Models\NguoiDung $user */
        $user = Auth::user();
        
        $user->update([
            'so_dien_thoai' => $request->so_dien_thoai,
        ]);

        return back()->with('success', 'Đã cập nhật thông tin liên hệ thành công!');
    }

    public function password(Request $request)
    {
        // VALIDATE MẬT KHẨU:
        // - 'current_password': Bắt buộc nhập để xác minh danh tính.
        // - 'confirmed': Tự động yêu cầu field 'password_confirmation' trên HTML phải gõ giống hệt 'password'.
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed', 
        ], [
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'
        ]);

        $user = Auth::user();

        // XÁC THỰC MẬT KHẨU CŨ: 
        // Dùng hàm Hash::check để giải mã và so sánh chuỗi người dùng nhập vào với chuỗi băm lưu trong Database.
        // Nếu sai, lập tức đẩy lỗi về kèm theo thông báo tại đúng ô nhập liệu.
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        // BĂM MẬT KHẨU MỚI (Hash Password): Mã hóa mật khẩu một chiều trước khi lưu xuống DB để bảo mật an toàn.
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu thành công!');
    }
}