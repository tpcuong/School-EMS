@extends('layouts.portal')

@section('title', 'Đăng ký mượn thiết bị')

@section('content')
<div class="max-w-7xl mx-auto pb-12">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Tạo phiếu mượn thiết bị</h1>
            <p class="text-sm text-slate-500 mt-1">Tìm kiếm thiết bị và điền thông tin phiếu mượn để gửi phê duyệt.</p>
        </div>
        <a href="{{ route('portal.phieu_muon.history') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm hover:bg-slate-50 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Lịch sử phiếu
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-xl mb-6 shadow-sm flex gap-3 items-start animate-fade-in">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-lg"></i>
            <ul class="list-disc list-inside text-sm font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('portal.phieu_muon.store') }}" method="POST" x-data="equipmentManager()" class="flex flex-col lg:flex-row gap-6 relative">
        @csrf

        <div x-show="toast.visible" 
             style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-10 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-10 scale-95"
             class="fixed bottom-6 right-6 z-50 flex items-center w-full max-w-sm p-4 space-x-4 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.2)] border-l-4"
             :class="toast.type === 'error' ? 'border-red-500' : 'border-amber-500'">
            
            <div class="inline-flex items-center justify-center shrink-0 w-10 h-10 rounded-xl"
                 :class="toast.type === 'error' ? 'text-red-600 bg-red-50' : 'text-amber-600 bg-amber-50'">
                 <i class="fa-solid text-xl" :class="toast.type === 'error' ? 'fa-circle-xmark' : 'fa-triangle-exclamation'"></i>
            </div>
            
            <div class="flex-1">
                <h4 class="text-sm font-bold text-slate-800" x-text="toast.title"></h4>
                <p class="text-xs font-medium text-slate-500 mt-0.5" x-text="toast.message"></p>
            </div>

            <button type="button" @click="toast.visible = false" class="text-slate-400 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-lg p-2 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="flex-1 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        Tìm và thêm thiết bị
                    </h3>
                    <span class="text-xs font-bold px-3 py-1 bg-slate-100 text-slate-500 rounded-full" x-show="!loaiKho">Vui lòng chọn bên phải trước &rarr;</span>
                    <span class="text-xs font-bold px-3 py-1 bg-blue-100 text-blue-700 rounded-full" x-show="loaiKho" style="display: none;" x-text="loaiKho === 'to_chuyen_mon' ? 'Kho Tổ chuyên môn' : 'Kho Dùng chung'"></span>
                </div>
                
                <div class="flex flex-col md:flex-row items-start gap-4">
                    <div class="relative flex-1 w-full">
                        <div class="relative">
                            <i class="fa-solid fa-cube absolute left-4 top-3.5 text-slate-400"></i>
                            <input type="text" x-model="deviceName" x-ref="nameInput" @input="updateSuggestions" @click.away="showSuggestions = false" 
                                :disabled="!loaiKho" 
                                :placeholder="loaiKho ? 'Gõ tên thiết bị cần tìm...' : 'Vui lòng chọn tổ muốn mượn trước'" 
                                autocomplete="off" 
                                :class="!loaiKho ? 'bg-slate-50 border-slate-200 cursor-not-allowed' : 'bg-white border-blue-300 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 shadow-inner'"
                                class="w-full pl-11 pr-4 py-3 border rounded-xl outline-none text-sm font-medium transition-all">
                        </div>
                        
                        <ul x-show="showSuggestions" style="display: none;" class="absolute z-20 w-full bg-white border border-slate-200 rounded-xl shadow-2xl mt-2 max-h-60 overflow-y-auto py-2">
                            <template x-for="sugg in suggestions" :key="sugg">
                                <li @click="selectSuggestion(sugg)" class="px-5 py-3 hover:bg-blue-50 hover:text-blue-700 cursor-pointer text-sm font-semibold text-slate-700 border-b border-slate-50 last:border-0 transition-colors flex justify-between items-center group">
                                    <span x-text="sugg"></span>
                                    <span class="text-[10px] text-slate-400 group-hover:text-blue-400 uppercase tracking-wider">Chọn <i class="fa-solid fa-arrow-right ml-1"></i></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div class="w-full md:w-32 relative">
                        <span class="absolute -top-2.5 left-3 bg-white px-1 text-[10px] font-bold uppercase text-slate-400">Số lượng</span>
                        <input type="number" x-model="quantity" x-ref="qtyInput" min="1" 
                            :disabled="!loaiKho"
                            :class="!loaiKho ? 'bg-slate-50 border-slate-200 cursor-not-allowed' : 'bg-white border-blue-300 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 shadow-inner'"
                            class="w-full px-4 py-3 border rounded-xl outline-none text-sm text-slate-800 transition-all text-center font-bold">
                    </div>

                    <button type="button" @click="addEquipment()" :disabled="!loaiKho"
                        :class="!loaiKho ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-slate-800 hover:bg-slate-900 text-white shadow-md hover:shadow-lg hover:-translate-y-0.5'"
                        class="w-full md:w-auto px-6 py-3 font-bold rounded-xl text-sm transition-all whitespace-nowrap flex items-center justify-center gap-2">
                        <i class="fa-solid fa-plus"></i> Thêm vào
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-h-[400px]">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-box-open text-amber-500"></i> Thiết bị đã chọn
                    </h3>
                    <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-md border border-amber-200" x-show="items.length > 0" style="display: none;">
                        <span x-text="items.length"></span> món
                    </span>
                </div>
                
                <div class="flex-1 overflow-x-auto relative">
                    <table class="w-full text-left text-sm whitespace-nowrap" x-show="items.length > 0" style="display: none;">
                        <thead class="bg-white text-slate-400 text-[11px] uppercase tracking-wider font-bold border-b border-slate-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 w-12 text-center">STT</th>
                                <th class="px-6 py-4 w-32">Mã thiết bị</th>
                                <th class="px-6 py-4">Tên thiết bị</th>
                                <th class="px-6 py-4 text-center">ĐVT</th>
                                <th class="px-6 py-4 text-center">Tình trạng</th>
                                <th class="px-6 py-4 text-center w-16">Gỡ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-slate-700">
                            <template x-for="(item, index) in items" :key="index">
                                <tr class="hover:bg-slate-50 transition-colors group">
                                    <td class="px-6 py-4 text-center font-medium text-slate-400" x-text="index + 1"></td>
                                    <td class="px-6 py-4">
                                        <span class="font-mono text-xs font-bold text-slate-500 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-sm" x-text="item.code"></span>
                                        <input type="hidden" name="thiet_bi_ids[]" :value="item.id">
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-800" x-text="item.name"></td>
                                    <td class="px-6 py-4 text-center font-medium text-slate-600" x-text="item.dvt"></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100" x-text="item.trang_thai"></span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button type="button" @click="removeEquipment(index)" class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-300 hover:bg-red-50 hover:text-red-500 transition-colors" title="Gỡ thiết bị này">
                                            <i class="fa-solid fa-xmark text-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    <div x-show="items.length === 0" class="absolute inset-0 flex flex-col items-center justify-center text-center p-8">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-6 shadow-inner border border-slate-100">
                            <i class="fa-solid fa-cart-arrow-down text-4xl text-slate-300"></i>
                        </div>
                        <h4 class="text-lg font-bold text-slate-800 mb-2">Giỏ hàng đang trống</h4>
                        <p class="text-sm text-slate-500 max-w-sm leading-relaxed">Hãy chọn nguồn kho ở thanh bên phải, sau đó sử dụng thanh tìm kiếm phía trên để thêm dụng cụ vào phiếu mượn của bạn.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[400px]">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl lg:sticky lg:top-24 overflow-hidden flex flex-col">
                
                <div class="bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-5 text-white">
                    <h2 class="text-lg font-bold flex items-center gap-2">
                        <i class="fa-regular fa-clipboard"></i> Thông tin phiếu mượn
                    </h2>
                    <p class="text-blue-100 text-xs mt-1 opacity-80">Hoàn thiện thông tin để trình duyệt</p>
                </div>

                <div class="p-6 space-y-5 flex-1">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg border border-white shadow-sm">
                            {{ mb_substr(Auth::user()->ten ?? 'G', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase text-slate-400 mb-0.5">Người đăng ký</p>
                            <p class="text-sm font-bold text-slate-800">{{ Auth::user()->ten ?? 'Không xác định' }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Tổ: {{ Auth::user()->toBoMon->ten_to ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Nguồn kho mượn <span class="text-red-500">*</span></label>
                        <select name="loai_thiet_bi" x-model="loaiKho" @change="resetKho()" required 
                                :class="loaiKho ? 'border-blue-500 ring-2 ring-blue-500/20 bg-blue-50/30 text-blue-800' : 'border-slate-300 hover:border-slate-400 bg-white'"
                                class="w-full px-4 py-3 border rounded-xl outline-none text-sm font-bold transition-all cursor-pointer shadow-sm">
                            <option value="">-- Chọn tổ bộ môn --</option>
                            <option value="to_chuyen_mon">{{ Auth::user()->toBoMon->ten_to ?? 'chuyên môn' }}</option>
                            <option value="dung_chung">Dùng chung</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-2 font-medium"><i class="fa-solid fa-circle-info text-blue-400"></i> Đổi kho sẽ làm mới lại Giỏ hàng bên trái.</p>
                    </div>

                    <div>
                        <label for="ngay_muon" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Ngày mượn <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="date" id="ngay_muon" name="ngay_muon" required 
                               class="w-full px-4 py-3 bg-white border border-slate-300 hover:border-slate-400 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 font-medium transition-all shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label for="ly_do" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Tên bài dạy<span class="text-red-500">*</span></label>
                        <textarea id="ly_do" name="ly_do" required rows="3" placeholder="Ví dụ: Bài 5 - Thực hành quan sát..." 
                               class="w-full px-4 py-3 bg-white border border-slate-300 hover:border-slate-400 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-all shadow-sm resize-none"></textarea>
                    </div>
                </div>

                <div class="bg-slate-50 border-t border-slate-200 p-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-bold text-slate-500 uppercase tracking-wider">Tổng số lượng</span>
                        <span class="text-xl font-black text-slate-800">
                            <span x-text="items.length"></span> <span class="text-sm font-medium text-slate-500">món</span>
                        </span>
                    </div>

                    <button type="submit" 
                        :disabled="items.length === 0"
                        :class="items.length === 0 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white shadow-lg hover:shadow-blue-500/30 hover:-translate-y-0.5'"
                        class="w-full py-3.5 font-bold rounded-xl text-sm transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> 
                        <span x-text="items.length === 0 ? 'Chưa có thiết bị nào' : 'Gửi yêu cầu mượn'"></span>
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('equipmentManager', () => ({
            loaiKho: '', 
            deviceName: '',
            quantity: 1,
            suggestions: [],
            showSuggestions: false,
            items: [],
            
            toast: { visible: false, title: '', message: '', type: 'error' },
            
            khoToChuyenMon: @json($khoToChuyenMon ?? []),
            khoDungChung: @json($khoDungChung ?? []),
            // Khi component khởi tạo, nếu có session 'auto_add_device' từ backend, tự động thêm thiết bị đó vào giỏ và cập nhật kho tương ứng để tránh chọn trùng trên UI
            init() {
                @if(session('auto_add_device'))
                    const autoDevice = @json(session('auto_add_device'));
                    this.loaiKho = autoDevice.loai_kho;
                    this.items.push({
                        id: autoDevice.id,       
                        code: autoDevice.code,
                        name: autoDevice.name,
                        dvt: autoDevice.dvt || '---', 
                        trang_thai: autoDevice.trang_thai || 'Sẵn sàng' 
                    });

                    // Khi auto-add từ backend, xóa luôn item tương ứng khỏi kho hiện tại để không bị chọn trùng trên UI
                    const targetKho = this.loaiKho === 'to_chuyen_mon' ? this.khoToChuyenMon : this.khoDungChung;
                    if (targetKho[autoDevice.name]) {
                        const idx = targetKho[autoDevice.name].findIndex(i => i.id === autoDevice.id);
                        if (idx > -1) {
                            targetKho[autoDevice.name].splice(idx, 1);
                        }
                    }
                @endif
            },
            // Hàm tiện ích để hiển thị toast thông báo với tiêu đề, nội dung và loại (màu sắc) khác nhau tùy theo tình huống như lỗi nhập liệu, không đủ số lượng, hay cảnh báo khi chưa chọn kho
            showToast(title, message, type = 'error') {
                this.toast.title = title;
                this.toast.message = message;
                this.toast.type = type;
                this.toast.visible = true;
                
                // Tự ẩn toast sau một khoảng thời gian thay vì cần thao tác đóng thủ công
                setTimeout(() => { this.toast.visible = false; }, 3500);
            },

            get currentKho() {
                // Getter này gom logic chọn kho hiện tại vào một chỗ để các hàm khác không phải lặp if/else
                if (this.loaiKho === 'to_chuyen_mon') return this.khoToChuyenMon;
                if (this.loaiKho === 'dung_chung') return this.khoDungChung;
                return {};
            },
            // Khi người dùng đổi nguồn kho, hàm này sẽ chạy để reset lại các trường liên quan và xóa giỏ hàng để tránh nhầm lẫn giữa các kho khác nhau
            resetKho() {
                this.items = [];
                this.deviceName = '';
                this.quantity = 1;
                this.showSuggestions = false;
            },
            // Hàm này chạy mỗi khi người dùng gõ vào ô tìm kiếm để lọc danh sách gợi ý dựa trên tên thiết bị và kho đang chọn
            updateSuggestions() {
                const query = this.deviceName.toLowerCase().trim();
                if (query === '' || !this.loaiKho) {
                    this.showSuggestions = false;
                    return;
                }
                
                // currentKho là object dạng { ten_thiet_bi: [danh_sach_item] }, nên cần lấy key ra để filter tên
                const allNames = Object.keys(this.currentKho);
                this.suggestions = allNames.filter(name => name.toLowerCase().includes(query));
                this.showSuggestions = this.suggestions.length > 0;
            },
            // Khi người dùng chọn một gợi ý, điền tên thiết bị vào ô input và focus vào ô số lượng để họ dễ dàng nhập tiếp
            selectSuggestion(sugg) {
                this.deviceName = sugg;
                this.showSuggestions = false;
                this.$refs.qtyInput.focus();
            },
            // Hàm này xử lý logic khi người dùng nhấn nút "Thêm vào" để thêm thiết bị vào giỏ hàng. Nó sẽ kiểm tra tính hợp lệ của thông tin, kiểm tra kho hiện tại có đủ thiết bị hay không, và cập nhật cả giỏ hàng lẫn kho tương ứng để phản ánh số lượng còn lại.
            addEquipment() {
                if (!this.loaiKho) {
                    this.showToast('Chưa chọn Nguồn kho', 'Vui lòng chọn Nguồn kho mượn ở mục bên phải trước!', 'warning');
                    return;
                }

                const name = this.deviceName.trim();
                const qty = parseInt(this.quantity);

                if (!name || isNaN(qty) || qty < 1) {
                    this.showToast('Thông tin không hợp lệ', 'Vui lòng nhập tên thiết bị và số lượng để thêm!', 'warning');
                    return;
                }

                const khoThucTe = this.currentKho;

                if (!khoThucTe[name] || khoThucTe[name].length === 0) {
                    this.showToast('Không khả dụng', 'Thiết bị này hiện không có trong kho hoặc đã được mượn hết!', 'error');
                    return;
                }

                if (qty > khoThucTe[name].length) {
                    this.showToast('Không đủ số lượng', `Trong kho hiện chỉ còn ${khoThucTe[name].length} món. Bạn vui lòng giảm số lượng.`, 'error');
                    return;
                }

                // Trộn ngẫu nhiên mảng rồi lấy qty phần tử đầu tiên để chọn ngẫu nhiên các thiết bị vật lý cùng tên
                let availableItems = khoThucTe[name].sort(() => 0.5 - Math.random());

                // splice vừa lấy ra qty item được chọn, vừa loại chúng khỏi danh sách còn lại trong kho
                let selectedItems = availableItems.splice(0, qty);

                selectedItems.forEach(item => {
                    this.items.push({
                        id: item.id,       
                        code: item.ma_thiet_bi,
                        name: name,
                        dvt: item.don_vi_tinh || '---',
                        trang_thai: 'Sẵn sàng'
                    });
                });

                // Ghi lại phần còn lại vào đúng kho nguồn để state UI phản ánh số lượng còn khả dụng
                if (this.loaiKho === 'to_chuyen_mon') this.khoToChuyenMon[name] = availableItems;
                if (this.loaiKho === 'dung_chung') this.khoDungChung[name] = availableItems;

                this.deviceName = '';
                this.quantity = 1;
                this.showSuggestions = false;
                this.$refs.nameInput.focus();
            },
            // Hàm này xử lý khi người dùng muốn gỡ một thiết bị đã chọn khỏi giỏ hàng. Nó sẽ xóa thiết bị đó khỏi items và trả lại vào kho tương ứng để có thể chọn lại nếu muốn.
            removeEquipment(index) {
                // splice(index, 1)[0] vừa xóa item khỏi giỏ, vừa lấy lại đúng object vừa bị xóa
                const removedItem = this.items.splice(index, 1)[0];

                // Thiết bị được trả lại vào kho đang chọn hiện tại trên UI
                const targetKho = this.loaiKho === 'to_chuyen_mon' ? this.khoToChuyenMon : this.khoDungChung;

                if (!targetKho[removedItem.name]) {
                    targetKho[removedItem.name] = [];
                }

                // Đưa item vừa gỡ khỏi giỏ trở lại danh sách khả dụng của kho
                targetKho[removedItem.name].push({
                    id: removedItem.id,
                    ma_thiet_bi: removedItem.code,
                    don_vi_tinh: removedItem.dvt
                });
            }
        }))
    })
</script>
@endsection