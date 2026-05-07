<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\VaiTroEnum;
use App\Models\NguoiDung;
use App\Models\ToBoMon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;

class NguoiDungController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $locVaiTro = $request->input('vai_tro');
        
        $nguoiDungs = NguoiDung::with('toBoMon')
            ->when($search, function ($query, $search) {
                $query->where('ten', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('so_dien_thoai', 'like', "%{$search}%");
            })
            ->when($locVaiTro, function ($query, $locVaiTro) {
                $query->where('vai_tro', $locVaiTro);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.nguoi_dung.index', compact('nguoiDungs', 'search', 'locVaiTro'));
    }

    public function create()
    {
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        return view('admin.nguoi_dung.create', compact('toBoMons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:nguoi_dung,email',
            'so_dien_thoai' => 'nullable|string|max:15',
            'password' => 'required|string|min:6',
            'vai_tro' => ['required', new Enum(VaiTroEnum::class)],
            'to_bo_mon_id' => 'nullable|exists:to_bo_mon,id',
        ]);

        // LOGIC PHÂN QUYỀN: Admin là quyền toàn hệ thống nên không gán Tổ bộ môn. 
        // Ngược lại, Cán bộ & Giáo viên bắt buộc phải có Tổ bộ môn.
        if ($validated['vai_tro'] === VaiTroEnum::ADMIN->value) {
            $validated['to_bo_mon_id'] = null;
        } elseif (empty($validated['to_bo_mon_id'])) {
            return back()->withInput()->with('error', 'Cán bộ hoặc Giáo viên bắt buộc phải thuộc một Tổ bộ môn.');
        }

        // BẢO MẬT: Băm mật khẩu (Hash Password) trước khi lưu vào Database
        $validated['password'] = Hash::make($validated['password']);

        NguoiDung::create($validated);

        return redirect()->route('admin.nguoi_dung.index')->with('success', 'Tạo tài khoản người dùng thành công!');
    }

    public function show(string $id)
    {
        $nguoiDung = NguoiDung::with('toBoMon')->findOrFail($id);
        return view('admin.nguoi_dung.show', compact('nguoiDung'));
    }

    public function edit(string $id)
    {
        $nguoiDung = NguoiDung::findOrFail($id);
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        return view('admin.nguoi_dung.edit', compact('nguoiDung', 'toBoMons'));
    }

    public function update(Request $request, string $id)
    {
        $nguoiDung = NguoiDung::findOrFail($id);

        $validated = $request->validate([
            'ten' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:nguoi_dung,email,' . $id,
            'so_dien_thoai' => 'nullable|string|max:15',
            'password' => 'nullable|string|min:6',
            'vai_tro' => ['required', new Enum(VaiTroEnum::class)],
            'to_bo_mon_id' => 'nullable|exists:to_bo_mon,id',
        ]);

        if ($validated['vai_tro'] === VaiTroEnum::ADMIN->value) {
            $validated['to_bo_mon_id'] = null;
        } elseif (empty($validated['to_bo_mon_id'])) {
            return back()->withInput()->with('error', 'Cán bộ hoặc Giáo viên bắt buộc phải thuộc một Tổ bộ môn.');
        }

        // CHỈNH SỬA MẬT KHẨU: Chỉ Hash và cập nhật nếu người dùng nhập mật khẩu mới. Nếu bỏ trống thì giữ nguyên mk cũ.
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $nguoiDung->update($validated);

        return redirect()->route('admin.nguoi_dung.index')->with('success', 'Cập nhật tài khoản thành công!');
    }

    public function destroy(string $id)
    {
        $nguoiDung = NguoiDung::findOrFail($id);
        
        // RÀNG BUỘC: Không cho phép Admin tự xóa tài khoản đang đăng nhập của chính mình
        if ($nguoiDung->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình!');
        }

        // RÀNG BUỘC TOÀN VẸN: Khóa chức năng xóa nếu người dùng này đã từng mượn thiết bị hoặc đã từng duyệt phiếu
        if ($nguoiDung->phieuMuonsCuaToi()->count() > 0 || $nguoiDung->phieuDuyets()->count() > 0) {
            return back()->with('error', 'Không thể xóa vì người dùng này đã có lịch sử mượn/duyệt thiết bị!');
        }

        $nguoiDung->delete();

        return redirect()->route('admin.nguoi_dung.index')->with('success', 'Đã xóa tài khoản người dùng!');
    }
    public function resetPassword(string $id)
    {
        // BẢO MẬT: Chỉ Admin tối cao mới được quyền reset mật khẩu của người khác
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền reset mật khẩu.');

        $nguoiDung = NguoiDung::findOrFail($id);
        
        // NGHIỆP VỤ: Đặt lại mật khẩu mặc định là 123456
        $nguoiDung->update([
            'password' => Hash::make('123456')
        ]);

        return back()->with('success', 'Đã khôi phục mật khẩu tài khoản của ' . $nguoiDung->ten . ' về mặc định: 123456');
    }
}