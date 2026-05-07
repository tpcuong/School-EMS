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
        // Hiển thị form đăng nhập (đã được bảo vệ bởi middleware 'guest' tại routes để chặn người đã đăng nhập)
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

        // NGHIỆP VỤ XÁC THỰC: Kiểm tra email và mật khẩu với Database
        if (Auth::attempt($credentials, $remember)) {
            
            // BẢO MẬT QUAN TRỌNG: Tạo lại Session ID mới ngay sau khi đăng nhập thành công.
            // Việc này giúp ngăn chặn các cuộc tấn công chiếm quyền phiên (Session Fixation).
            $request->session()->regenerate();

            $user = Auth::user();
            $vaiTro = $user?->vai_tro->value ?? $user?->vai_tro;
            // ĐIỀU HƯỚNG THEO VAI TRÒ (ROLE-BASED REDIRECTION):
            // Cán bộ và Admin vào Dashboard quản trị, Giáo viên vào Portal dành riêng cho giáo viên.
            return match ($user?->vai_tro) {
                VaiTroEnum::ADMIN, VaiTroEnum::CAN_BO_THIET_BI => redirect()->route('admin.dashboard'),
                VaiTroEnum::GIAO_VIEN => redirect()->route('portal.dashboard'),
                default => redirect()->route('login'),
            };
        }

        // BẢO MẬT UX: Trả về thông báo lỗi chung chung (không chỉ rõ là sai email hay sai mật khẩu) 
        // để tránh việc hacker dùng tool dò quét xem email nào có tồn tại trong hệ thống.
        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        // BẢO MẬT ĐĂNG XUẤT: Hủy toàn bộ dữ liệu session hiện tại và tạo lại mã CSRF token mới.
        // Đảm bảo an toàn tuyệt đối, không để sót dữ liệu phiên làm việc nếu người dùng sử dụng chung máy tính.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}