<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PhieuMuon;
use App\Models\ThietBi;
use App\Enums\TrangThaiThietBiEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PhieuMuonController extends Controller
{
    public function index(Request $request)
    {
        $locTrangThai = $request->input('trang_thai');
        $search = $request->input('search');

        $phieuMuons = PhieuMuon::where('nguoi_muon_id', Auth::id())
            ->with(['thietBis', 'nguoiMuon', 'toBoMon'])
            ->when($search, function ($query, $search) {
                // whereHas để filter ngược qua quan hệ thietBis; ly_do được lấy từ bảng pivot chi_tiet_muon
                $query->whereHas('thietBis', function ($qTb) use ($search) {
                    $qTb->where('ten_thiet_bi', 'like', "%{$search}%")
                        ->orWhere('chi_tiet_muon.ly_do', 'like', "%{$search}%");
                });
            })
            ->when($locTrangThai, function ($query, $locTrangThai) {
                $query->where('trang_thai', $locTrangThai);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('portal.phieu_muon.history', compact('phieuMuons', 'locTrangThai', 'search'));
    }

    public function create()
    {
        $userTbmId = Auth::user()->to_bo_mon_id;

        $thietBis = ThietBi::where('trang_thai', TrangThaiThietBiEnum::SAN_SANG->value)
            ->whereIn('to_bo_mon_id', [$userTbmId, 1])
            ->get()
            ->map(function ($tb) {
                // Map về mảng phẳng để frontend (Alpine.js) dùng trực tiếp, tránh phụ thuộc structure của Eloquent model
                return [
                    'id' => $tb->id,
                    'ma_thiet_bi' => $tb->ma_thiet_bi,
                    'ten_thiet_bi' => $tb->ten_thiet_bi,
                    'to_bo_mon_id' => $tb->to_bo_mon_id,
                    'don_vi_tinh' => $tb->don_vi_tinh?->label() ?? '---',
                ];
            });

        // groupBy theo tên để frontend chọn theo "loại/tên", nhưng khi submit vẫn giữ id từng thiết bị vật lý
        $thietBiTo = $thietBis->where('to_bo_mon_id', $userTbmId)->groupBy('ten_thiet_bi');
        $thietBiChung = $thietBis->where('to_bo_mon_id', 1)->groupBy('ten_thiet_bi');

        return view('portal.phieu_muon.create', [
            'khoToChuyenMon' => $thietBiTo,
            'khoDungChung' => $thietBiChung
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'loai_thiet_bi' => 'required|in:to_chuyen_mon,dung_chung',
            'ngay_muon' => 'required|date',
            'ly_do' => 'required|string|max:255',
            'thiet_bi_ids' => 'required|array',
            'thiet_bi_ids.*' => 'exists:thiet_bi,id'
        ]);

        // Gom create phiếu + attach pivot + update trạng thái vào một transaction để tránh lệch dữ liệu
        DB::beginTransaction();

        try {
            $toBoMonId = $request->loai_thiet_bi === 'to_chuyen_mon'
                ? Auth::user()->to_bo_mon_id
                : 1;

            $phieu = PhieuMuon::create([
                'nguoi_muon_id' => Auth::id(),
                'to_bo_mon_id' => $toBoMonId,
                'ngay_muon' => $request->ngay_muon,
                'trang_thai' => 'cho_duyet',
            ]);

            $chiTietMuon = [];

            foreach ($request->thiet_bi_ids as $thietBiId) {
                // Key là id thiết bị, value là dữ liệu pivot để attach vào quan hệ many-to-many
                $chiTietMuon[$thietBiId] = ['ly_do' => $request->ly_do];
            }

            if (count($chiTietMuon) > 0) {
                $phieu->thietBis()->attach($chiTietMuon);

                // Khóa các thiết bị vừa chọn bằng cách chuyển trạng thái sang DANG_MUON
                ThietBi::whereIn('id', $request->thiet_bi_ids)
                    ->update(['trang_thai' => TrangThaiThietBiEnum::DANG_MUON->value]);
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('portal.phieu_muon.history')->with('success', 'Phiếu mượn đã được gửi thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $phieuMuon = PhieuMuon::with('thietBis')->findOrFail($id);

        // Check ownership để chặn truy cập bằng cách đổi id trên URL
        if ($phieuMuon->nguoi_muon_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem phiếu này.');
        }

        return view('portal.phieu_muon.show', compact('phieuMuon'));
    }

    public function destroy(string $id)
    {
        $phieu = PhieuMuon::where('nguoi_muon_id', Auth::id())->findOrFail($id);

        if ($phieu->trang_thai->value !== 'cho_duyet') {
            return back()->with('error', 'Không thể hủy phiếu đã được xử lý hoặc đã duyệt.');
        }

        DB::beginTransaction();

        try {
            // pluck trực tiếp id thiết bị từ quan hệ để trả trạng thái về SAN_SANG trước khi xóa phiếu
            $thietBiIds = $phieu->thietBis()->pluck('thiet_bi.id');

            ThietBi::whereIn('id', $thietBiIds)->update(['trang_thai' => TrangThaiThietBiEnum::SAN_SANG->value]);

            $phieu->thietBis()->detach();
            $phieu->delete();

            DB::commit();

            return back()->with('success', 'Đã hủy phiếu mượn thành công.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Lỗi khi hủy phiếu: ' . $e->getMessage());
        }
    }

    public function edit(string $id)
    {
        $phieu = PhieuMuon::with('thietBis')->where('nguoi_muon_id', Auth::id())->findOrFail($id);
        $userTbmId = Auth::user()->to_bo_mon_id;

        $thietBis = ThietBi::where('trang_thai', TrangThaiThietBiEnum::SAN_SANG->value)
            ->whereIn('to_bo_mon_id', [$userTbmId, 1])
            ->get()
            ->map(function ($tb) {
                return [
                    'id' => $tb->id,
                    'ma_thiet_bi' => $tb->ma_thiet_bi,
                    'ten_thiet_bi' => $tb->ten_thiet_bi,
                    'to_bo_mon_id' => $tb->to_bo_mon_id,
                    'don_vi_tinh' => $tb->don_vi_tinh?->label() ?? '---',
                ];
            });

        $khoToChuyenMon = $thietBis->where('to_bo_mon_id', $userTbmId)->groupBy('ten_thiet_bi');
        $khoDungChung = $thietBis->where('to_bo_mon_id', 1)->groupBy('ten_thiet_bi');

        $loaiKho = $phieu->to_bo_mon_id == 1 ? 'dung_chung' : 'to_chuyen_mon';

        $oldItems = $phieu->thietBis->map(function ($item) {
            // Map về đúng shape mà Alpine.js đang render cho "giỏ" thiết bị ở màn edit
            return [
                'id' => $item->id,
                'name' => $item->ten_thiet_bi,
                'qty' => 1,
                'code' => $item->ma_thiet_bi,
                'dvt' => $item->don_vi_tinh?->label() ?? '---',
                'trang_thai' => 'Đang mượn'
            ];
        });

        return view('portal.phieu_muon.edit', compact(
            'phieu',
            'khoToChuyenMon',
            'khoDungChung',
            'loaiKho',
            'oldItems'
        ));
    }

    public function update(Request $request, string $id)
    {
        $phieu = PhieuMuon::with('thietBis')->findOrFail($id);

        // Chặn sửa nếu không phải chủ phiếu hoặc phiếu đã qua trạng thái chờ duyệt
        if ($phieu->nguoi_muon_id !== Auth::id() ||
            $phieu->trang_thai->value !== 'cho_duyet') {
            return redirect()->route('portal.phieu_muon.history')->with('error', 'Lỗi quyền truy cập.');
        }

        $request->validate([
            'loai_thiet_bi' => 'required|in:to_chuyen_mon,dung_chung',
            'ngay_muon' => 'required|date',
            'ly_do' => 'required|string|max:255',
            'thiet_bi_ids' => 'required|array',
            'thiet_bi_ids.*' => 'exists:thiet_bi,id'
        ]);

        DB::beginTransaction();

        try {
            $toBoMonId = $request->loai_thiet_bi === 'to_chuyen_mon' ? Auth::user()->to_bo_mon_id : 1;

            $oldThietBiIds = $phieu->thietBis->pluck('id')->toArray();

            // Trả toàn bộ thiết bị cũ về SAN_SANG trước, rồi mới attach lại danh sách mới
            ThietBi::whereIn('id', $oldThietBiIds)->update(['trang_thai' => TrangThaiThietBiEnum::SAN_SANG->value]);
            $phieu->thietBis()->detach();

            $phieu->update([
                'to_bo_mon_id' => $toBoMonId,
                'ngay_muon' => $request->ngay_muon,
            ]);

            $chiTietMuon = [];

            foreach ($request->thiet_bi_ids as $tbId) {
                $chiTietMuon[$tbId] = ['ly_do' => $request->ly_do];
            }

            $phieu->thietBis()->attach($chiTietMuon);

            ThietBi::whereIn('id', $request->thiet_bi_ids)->update(['trang_thai' => TrangThaiThietBiEnum::DANG_MUON->value]);

            DB::commit();

            return redirect()->route('portal.phieu_muon.history')->with('success', 'Đã cập nhật phiếu mượn thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function addToCart(string $id)
    {
        $thietBi = ThietBi::findOrFail($id);

        if ($thietBi->trang_thai->value !== TrangThaiThietBiEnum::SAN_SANG->value) {
            return back()->with('error', 'Thiết bị này hiện đang bận hoặc hư hỏng, không thể mượn!');
        }

        $loaiKho = $thietBi->to_bo_mon_id == 1 ? 'dung_chung' : 'to_chuyen_mon';

        // Flash session data để frontend đọc ở create() và tự đẩy sẵn thiết bị vào form
        return redirect()->route('portal.phieu_muon.create')->with([
            'auto_add_device' => [
                'id' => $thietBi->id,
                'name' => $thietBi->ten_thiet_bi,
                'code' => $thietBi->ma_thiet_bi,
                'loai_kho' => $loaiKho,
                'dvt' => $thietBi->don_vi_tinh?->label() ?? '---'
            ],
            'info' => 'Đã tự động tải thiết bị "' . $thietBi->ten_thiet_bi . '" vào phiếu. Vui lòng điền thông tin bài dạy!'
        ]);
    }
}