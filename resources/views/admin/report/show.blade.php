<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo tình hình thiết bị - {{ $toBoMon->ten_to }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 15mm 20mm 30mm;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14pt;
            line-height: 1.5;
            background-color: #525659;
            color: #000;
            margin: 0;
            padding: 20px 0;
        }

        .page-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
            box-sizing: border-box;
            padding: 20mm 15mm 20mm 30mm;
        }

        @media print {
            body { background: white; padding: 0; }
            .page-a4 { box-shadow: none; margin: 0; padding: 0; width: 100%; height: auto; }
            .no-print { display: none !important; }
        }

        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .header-table td { vertical-align: top; text-align: center; padding: 0; }
        .header-left { width: 40%; }
        .header-right { width: 60%; }
        .co-quan-chu-quan { font-size: 13pt; }
        .co-quan-ban-hanh { font-size: 13pt; font-weight: bold; }
        .line-short { width: 30%; border-top: 1px solid black; margin: 2px auto 5px auto; }
        .so-hieu { font-size: 13pt; }
        .quoc-hieu { font-size: 13pt; font-weight: bold; }
        .tieu-ngu { font-size: 14pt; font-weight: bold; }
        .line-long { width: 60%; border-top: 1px solid black; margin: 2px auto 0 auto; }
        .dia-danh-ngay-thang { font-size: 14pt; font-style: italic; text-align: right; padding-right: 15px; margin-top: 5px; }

        .ten-loai-van-ban { text-align: center; margin-bottom: 20px; }
        .ten-loai-van-ban h2 { font-size: 14pt; font-weight: bold; margin: 0 0 5px 0; }
        .trich-yeu { font-size: 14pt; font-weight: bold; text-align: center; }
        .ky-bao-cao { font-size: 13pt; font-style: italic; text-align: center; margin-top: 5px; }

        .noi-dung { text-align: justify; }
        .kinh-gui { font-size: 14pt; margin-bottom: 10px; }
        .kinh-gui-bold { font-weight: bold; }
        .doan-van { text-indent: 10mm; margin-bottom: 10px; margin-top: 0; }
        .tieu-muc { font-weight: bold; margin-top: 15px; margin-bottom: 10px; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 12pt; }
        .data-table th, .data-table td { border: 1px solid black; padding: 5px; vertical-align: middle; }
        .data-table th { font-weight: bold; text-align: center; }

        .footer-table { width: 100%; border-collapse: collapse; margin-top: 20px; page-break-inside: avoid; }
        .footer-table td { vertical-align: top; padding: 0; }
        .noi-nhan-col { width: 50%; }
        .chu-ky-col { width: 50%; text-align: center; }
        .noi-nhan-title { font-size: 12pt; font-weight: bold; font-style: italic; text-decoration: underline; margin-bottom: 5px; }
        .noi-nhan-list { font-size: 11pt; line-height: 1.2; margin: 0; padding-left: 0; list-style-type: none; }
        .quyen-han-chuc-vu { font-size: 14pt; font-weight: bold; }
        .ky-ghi-ro-ho-ten { font-size: 13pt; font-style: italic; }
        .ten-nguoi-ky { font-size: 14pt; font-weight: bold; margin-top: 80px; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <div class="no-print" style="position: fixed; top: 20px; right: 40px; display: flex; gap: 10px; z-index: 100;">
        <button onclick="window.close()" style="padding: 10px 15px; background: white; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Đóng</button>
        <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">🖨️ In báo cáo</button>
    </div>

    <div class="page-a4">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <div class="co-quan-chu-quan">SỞ GIÁO DỤC VÀ ĐÀO TẠO</div>
                    <div class="co-quan-ban-hanh">TRƯỜNG THPT .........................</div>
                    <div class="line-short"></div>
                    <div class="so-hieu">Số: ......../BC-THPT</div>
                </td>
                <td class="header-right">
                    <div class="quoc-hieu">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                    <div class="tieu-ngu">Độc lập - Tự do - Hạnh phúc</div>
                    <div class="line-long"></div>
                    <div class="dia-danh-ngay-thang">An Giang, ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</div>
                </td>
            </tr>
        </table>

        <div class="ten-loai-van-ban">
            <h2>BÁO CÁO</h2>
            <div class="trich-yeu">Về công tác quản lý và sử dụng thiết bị dạy học</div>
            <div class="ky-bao-cao">(Kỳ báo cáo: Từ ngày {{ \Carbon\Carbon::parse($tuNgayStr)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($denNgayStr)->format('d/m/Y') }})</div>
        </div>

        <div class="noi-dung">
            <div class="kinh-gui">Kính gửi: <span class="kinh-gui-bold">Ban Giám hiệu Trường THPT .........................</span></div>
            
            <p class="doan-van">Thực hiện kế hoạch quản lý tài sản và thiết bị giáo dục, {{ $toBoMon->ten_to }} báo cáo tình hình biến động thiết bị trong kỳ báo cáo như sau:</p>

            <div class="tieu-muc">1. Danh sách thiết bị cần xử lý (Hư hỏng, đang sửa chữa, thanh lý)</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">STT</th>
                        <th style="width: 100px;">Mã TB</th>
                        <th>Tên thiết bị / Tài sản</th>
                        <th style="width: 90px;">Ngày nhập</th>
                        <th style="width: 120px;">Tình trạng</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($thietBis as $index => $tb)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $tb->ma_thiet_bi }}</td>
                        <td>{{ $tb->ten_thiet_bi }}</td>
                        <td class="text-center">{{ $tb->created_at?->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $tb->trang_thai->label() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center" style="font-style: italic;">Không có dữ liệu thiết bị cần xử lý.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="tieu-muc">2. Thống kê thiết bị mới nhập kho trong kỳ</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">STT</th>
                        <th style="width: 100px;">Mã phiếu</th>
                        <th>Tên thiết bị nhập</th>
                        <th style="width: 80px;">Số lượng</th>
                        <th style="width: 100px;">Ngày nhập</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sttPn = 1; @endphp
                    @forelse($phieuNhaps as $pn)
                        @if($pn->thietBis && $pn->thietBis->count() > 0)
                            @foreach($pn->thietBis->groupBy('ten_thiet_bi') as $tenTb => $nhomTb)
                            <tr>
                                <td class="text-center">{{ $sttPn++ }}</td>
                                <td class="text-center">PN-{{ str_pad($pn->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $tenTb }}</td>
                                <td class="text-center">{{ $nhomTb->count() }}</td>
                                <td class="text-center">{{ $pn->created_at?->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="text-center">{{ $sttPn++ }}</td>
                                <td class="text-center">PN-{{ str_pad($pn->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td colspan="2" class="text-center" style="font-style: italic;">Chưa có thiết bị nào trong phiếu</td>
                                <td class="text-center">{{ $pn->created_at?->format('d/m/Y') }}</td>
                            </tr>
                        @endif
                    @empty
                    <tr><td colspan="5" class="text-center" style="font-style: italic;">Không có thiết bị nào được nhập kho trong kỳ.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="tieu-muc">3. Nhật ký giao dịch mượn trả thiết bị trong kỳ</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">STT</th>
                        <th style="width: 100px;">Mã phiếu</th>
                        <th>Giáo viên mượn</th>
                        <th style="width: 90px;">Ngày mượn</th>
                        <th style="width: 120px;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phieuMuons as $index => $pm)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">PM-{{ $pm->id }}</td>
                        <td>{{ $pm->nguoiMuon->ten ?? '---' }}</td>
                        <td class="text-center">{{ $pm->ngay_muon?->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $pm->trang_thai->label() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center" style="font-style: italic;">Không phát sinh giao dịch mượn trả.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <p class="doan-van">Trên đây là báo cáo chi tiết về tình hình thiết bị của {{ $toBoMon->ten_to }}. Kính mong Ban Giám hiệu xem xét và cho ý kiến chỉ đạo./.</p>
        </div>

        <table class="footer-table">
            <tr>
                <td class="noi-nhan-col">
                    <div class="noi-nhan-title">Nơi nhận:</div>
                    <ul class="noi-nhan-list">
                        <li>- Như trên;</li>
                        <li>- Lưu: VT, {{ $toBoMon->ten_to }}.</li>
                    </ul>
                </td>
                <td class="chu-ky-col">
                    <div class="quyen-han-chuc-vu">NGƯỜI LẬP BÁO CÁO</div>
                    <div class="ky-ghi-ro-ho-ten">(Ký, ghi rõ họ tên)</div>
                    <div class="ten-nguoi-ky">{{ Auth::user()->ten }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>