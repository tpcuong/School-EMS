<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PhieuMuon;
use App\Models\ThietBi;
use Illuminate\Http\Request;

class PhieuMuonController extends Controller
{
    public function index(Request $request)
    {
        // My history
        $phieuMuons = PhieuMuon::where('nguoi_dung_id', auth()->id())
            ->with(['thietBis', 'trang_thai'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('portal.phieu-muon.history', compact('phieuMuons'));
    }

    public function create()
    {
        // Cart from session/local, pass mock/empty cart
        $cart = session('cart', []);
        $thietBis = ThietBi::whereIn('id', array_keys($cart))->get();

        return view('portal.phieu-muon.create', compact('cart', 'thietBis'));
    }

    public function store(Request $request)
    {
        // TODO: Real store logic
        $request->validate([
            'ngay_muon' => 'required|date',
            'ngay_tra' => 'required|date|after:ngay_muon',
            'ly_do' => 'required|string|max:500',
        ]);

        // Mock store
        session()->flash('message', 'Phiếu mượn đã được gửi thành công!');

        return redirect()->route('portal.phieu-muon.history')->with('success', 'Gửi phiếu thành công');
    }

    public function edit($id)
    {
        // Return form for specific slip
        $phieuMuon = PhieuMuon::findOrFail($id);
        // Check belongs to user

        return view('portal.phieu-muon.edit', compact('phieuMuon')); // Reuse create or new
    }
}

