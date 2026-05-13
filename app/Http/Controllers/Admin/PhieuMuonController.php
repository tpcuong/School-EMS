<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhieuMuon;
use App\Models\ThietBi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Enums\TrangThaiPhieuMuonEnum;
use Carbon\Carbon;

class PhieuMuonController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $locTrangThai = $request->input('trang_thai');

        $phieuMuons = PhieuMuon::with(['nguoiMuon', 'toBoMon'])
            ->when($user->vai_tro->value !== 'admin', function ($query) use ($user) {
                if ($user->vai_tro->value === 'can_bo_thiet_bi') {
                    $query->where('to_bo_mon_id', $user->to_bo_mon_id);
                } else {
                    $query->where('nguoi_muon_id', $user->id);
                }
            })
            ->when($search, function ($query, $search) {
                // Gom search theo mã phiếu hoặc tên người mượn vào cùng một nhánh where
                $query->where(function ($q) use ($search) {
                    $q->where('ma_phieu', 'like', "%{$search}%")
                      ->orWhereHas('nguoiMuon', function ($qNd) use ($search) {
                          $qNd->where('ten', 'like', "%{$search}%");
                      });
                });
            })
            ->when($locTrangThai, function ($query, $locTrangThai) {
                $query->where('trang_thai', $locTrangThai);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.phieu_muon.index', compact('phieuMuons', 'search', 'locTrangThai'));
    }

    public function show(string $id)
    {
        $phieuMuon = PhieuMuon::with(['nguoiMuon', 'toBoMon', 'thietBis', 'nguoiDuyet'])->findOrFail($id);

        // Delegate quyền xem sang policy thay vì hard-code role check trong controller
        Gate::authorize('view', $phieuMuon);

        return view('admin.phieu_muon.show', compact('phieuMuon'));
    }

    public function edit(string $id)
    {
        $phieuMuon = PhieuMuon::with(['nguoiMuon', 'toBoMon', 'thietBis'])->findOrFail($id);

        Gate::authorize('update', $phieuMuon);

        return view('admin.phieu_muon.edit', compact('phieuMuon'));
    }

    public function update(Request $request, string $id)
    {
        $phieuMuon = PhieuMuon::findOrFail($id);

        Gate::authorize('update', $phieuMuon);

        $request->validate([
            'trang_thai' => 'required|string',
            'ngay_muon'  => 'required|date',
            'ngay_tra'   => 'nullable|date',
            'thiet_bi_ids' => 'nullable|array',
            'tinh_trang_tb' => 'nullable|array'
        ]);

        $oldDeviceIds = $phieuMuon->thietBis->pluck('id')->toArray();
        $newDeviceIds = $request->thiet_bi_ids ?? [];

        $ngayTra = $request->ngay_tra;
        if ($request->trang_thai === 'da_tra' && empty($ngayTra)) {
            // Tự chốt ngày trả nếu trạng thái đã trả nhưng form không gửi ngày_tra
            $ngayTra = Carbon::now()->format('Y-m-d');
        }

        $updateData = [
            'trang_thai' => $request->trang_thai,
            'ngay_muon'  => $request->ngay_muon,
            'ngay_tra'   => $ngayTra,
        ];

        if (in_array($request->trang_thai, ['da_duyet', 'tu_choi', 'da_tra']) && empty($phieuMuon->nguoi_duyet_id)) {
            // Chỉ set người duyệt ở lần đầu phiếu rời trạng thái chờ xử lý
            $updateData['nguoi_duyet_id'] = Auth::id();
        }

        $phieuMuon->update($updateData);

        // Fallback ly_do từ pivot cũ nếu form update không truyền lại
        $lyDo = $request->ly_do ?? ($phieuMuon->thietBis->first()->pivot->ly_do ?? '');

        if (!empty($newDeviceIds)) {
            $syncData = [];

            foreach ($newDeviceIds as $tbId) {
                $syncData[$tbId] = ['ly_do' => $lyDo];
            }

            // sync() sẽ tự thêm / cập nhật / gỡ liên kết thiết bị theo tập id mới
            $phieuMuon->thietBis()->sync($syncData);
        } else {
            $phieuMuon->thietBis()->detach();
        }

        $removedIds = array_diff($oldDeviceIds, $newDeviceIds);
        // Thiết bị nào bị gỡ khỏi phiếu sẽ được trả về trạng thái sẵn sàng
        if (!empty($removedIds)) {
            foreach ($removedIds as $rId) {
                // Thiết bị bị gỡ khỏi phiếu được trả trạng thái về san_sang
                ThietBi::where('id', $rId)->update(['trang_thai' => 'san_sang']);
            }
        }
        // Cập nhật trạng thái thiết bị dựa trên trạng thái phiếu và trạng thái riêng của từng thiết bị nếu có gửi lên từ form
        if ($request->has('tinh_trang_tb')) {
            foreach ($request->tinh_trang_tb as $tbId => $tinhTrangForm) {
                $tb = ThietBi::find($tbId);

                if ($tb) {
                    // Ưu tiên trạng thái cuối cùng của phiếu / thiết bị để đồng bộ về bảng thiet_bi
                    if ($request->trang_thai === 'da_tra' || $tinhTrangForm === 'da_tra') {
                        $tb->trang_thai = 'san_sang';
                    } else if ($request->trang_thai === 'da_duyet' || $tinhTrangForm === 'dang_muon') {
                        $tb->trang_thai = 'dang_muon';
                    }

                    $tb->save();
                }
            }
        } else if ($request->trang_thai === 'da_tra') {
            // Nếu không gửi trạng thái từng thiết bị thì cập nhật hàng loạt toàn bộ thiết bị còn trong phiếu
            ThietBi::whereIn('id', $newDeviceIds)->update(['trang_thai' => 'san_sang']);
        }

        return redirect()->route('admin.phieu_muon.index')->with('success', 'Đã cập nhật phiếu và giải phóng thiết bị thành công!');
    }

    public function destroy(string $id)
    {
        $phieuMuon = PhieuMuon::findOrFail($id);

        Gate::authorize('delete', $phieuMuon);

        if ($phieuMuon->thietBis()->count() > 0) {
            return back()->with('error', 'Không thể xóa! Phiếu mượn này đang chứa thiết bị. Hãy gỡ thiết bị ra trước.');
        }

        $phieuMuon->delete();

        return back()->with('success', 'Đã xóa phiếu mượn thành công.');
    }

    public function duyet(Request $request, string $id)
    {
        $phieuMuon = PhieuMuon::findOrFail($id);

        Gate::authorize('duyetPhieu', $phieuMuon);

        $action = $request->input('action');

        if ($action === 'approve') {
            $phieuMuon->update([
                'trang_thai' => TrangThaiPhieuMuonEnum::DA_DUYET,
                'nguoi_duyet_id' => Auth::id()
            ]);

            return back()->with('success', 'Đã DUYỆT phiếu, thiết bị đang được mượn!');
        }

        if ($action === 'reject') {
            $phieuMuon->update([
                'trang_thai' => TrangThaiPhieuMuonEnum::TU_CHOI,
                'nguoi_duyet_id' => Auth::id()
            ]);

            return back()->with('success', 'Đã TỪ CHỐI phiếu mượn.');
        }

        return back();
    }
}