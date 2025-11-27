<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Chi tiết bệnh án</h2>
            {{-- BỔ SUNG: Link xem audit log --}}
            @if(in_array($role, ['admin', 'doctor']))
            <a href="{{ route($role . '.benhan.audit', $record) }}" class="px-4 py-2 bg-gray-600 text-black rounded hover:bg-gray-700">
                <i class="bi bi-clock-history"></i> Lịch sử thay đổi
            </a>
            @endif
        </div>
    </x-slot>
    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        {{-- BỔ SUNG: Thông tin cơ bản với nút Sửa --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-lg">Thông tin cơ bản</h3>
                @if(in_array($role, ['admin', 'doctor']))
                    <a href="{{ route($role . '.benhan.edit', $record) }}" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        <i class="bi bi-pencil"></i> Sửa
                    </a>
                @endif
            </div>
            <div><strong>Tiêu đề:</strong> {{ $record->tieu_de }}</div>
            <div><strong>Ngày khám:</strong> {{ $record->ngay_kham->format('d/m/Y') }}</div>
            <div><strong>Bệnh nhân:</strong> {{ $record->benhNhan->name ?? $record->user_id }}</div>
            <div><strong>Bác sĩ:</strong> {{ $record->bacSi->ho_ten ?? $record->bac_si_id }}</div>
        </div>

        {{-- BỔ SUNG: Triệu chứng, Chẩn đoán, Điều trị với header và nút Sửa chung --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-lg">Thông tin lâm sàng</h3>
                @if(in_array($role, ['admin', 'doctor']))
                    <a href="{{ route($role . '.benhan.edit', $record) }}" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        <i class="bi bi-pencil"></i> Sửa
                    </a>
                @endif
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <h4 class="font-semibold mb-2 text-gray-700 dark:text-gray-300">Triệu chứng</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ $record->trieu_chung }}</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-2 text-gray-700 dark:text-gray-300">Chẩn đoán</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ $record->chuan_doan }}</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-2 text-gray-700 dark:text-gray-300">Điều trị</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ $record->dieu_tri }}</p>
                </div>
            </div>
        </div>

        {{-- CHỈ HIỂN thị form upload cho admin và doctor --}}
        @if(in_array($role, ['admin', 'doctor']))
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <h3 class="font-semibold mb-2">Tải lên tệp đính kèm</h3>

            <form action="{{ route($role . '.benhan.files.upload', $record) }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                <label class="block text-sm font-medium text-gray-700 mb-2">Tải lên tệp đính kèm</label>
                <input type="file" name="files[]" multiple class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg">
                <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700">
                    Tải lên
                </button>
            </form>
        </div>
        @endif

        {{-- Danh sách files - TẤT CẢ đều xem được --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <h3 class="font-semibold mb-2">Tệp đính kèm</h3>

            <ul class="list-disc ml-5">
                @forelse($record->files as $f)
                <li class="flex items-center gap-3">
                    {{-- BỔ SUNG: Dùng signed URL để download bảo mật --}}
                    @if($f->disk_name === 'benh_an_private')
                    <a class="text-blue-600 underline"
                        href="{{ URL::temporarySignedRoute($role . '.benhan.files.download', now()->addMinutes(10), ['file' => $f->id]) }}"
                        target="_blank">
                        {{ $f->ten_file ?? basename($f->path) }}
                    </a>
                    @else
                    {{-- GIỮ NGUYÊN: file cũ dùng public URL --}}
                    <a class="text-blue-600 underline" href="{{ url(Storage::url($f->path)) }}" target="_blank">
                        {{ $f->ten_file ?? basename($f->path) }}
                    </a>
                    @endif

                    {{-- CHỈ admin và doctor mới có nút xóa --}}
                    @if(in_array($role, ['admin', 'doctor']))
                    <form action="{{ route($role . '.benhan.files.destroy', [$record, $f]) }}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('Xác nhận xóa file này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                            Xóa
                        </button>
                    </form>
                    @endif
                </li>
                @empty
                <li class="text-gray-500">Chưa có tệp đính kèm nào.</li>
                @endforelse
            </ul>
        </div>

        @php($benhAn = $benhAn ?? ($record ?? null))

        {{-- BỔ SUNG: khối đơn thuốc (nằm trước khối xét nghiệm hoặc sau tùy bạn) --}}
        @if($benhAn && $benhAn->relationLoaded('donThuocs') || method_exists($benhAn,'donThuocs'))
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <h3 class="font-semibold mb-2">Đơn thuốc</h3>
            <ul class="list-disc ml-5">
                @forelse($benhAn->donThuocs as $dt)
                <li>
                    Đơn #{{ $dt->id }} {{ $dt->created_at->format('d/m/Y') }}
                    @if($dt->ghi_chu) — {{ $dt->ghi_chu }} @endif
                    <ul class="ml-5 text-sm mt-1">
                        @foreach($dt->items as $it)
                        <li>
                            {{ $it->thuoc->ten ?? 'Thuốc #'.$it->thuoc_id }}
                            (SL: {{ $it->so_luong }})
                            @if($it->lieu_dung) - Liều: {{ $it->lieu_dung }} @endif
                            @if($it->cach_dung) - Cách: {{ $it->cach_dung }} @endif
                        </li>
                        @endforeach
                    </ul>
                </li>
                @empty
                <li class="text-gray-500">Chưa có đơn thuốc nào.</li>
                @endforelse
            </ul>
            <div class="mt-2">
                @if(in_array($role,['admin','doctor']))
                <a class="btn btn-sm btn-outline-primary" href="{{ route('benhan.donthuoc.create', $benhAn) }}">+ Kê đơn thuốc</a>
                @endif
            </div>
        </div>
        @endif

        <div class="card mt-4">
            <div class="card-header">Kết quả xét nghiệm</div>
            <div class="card-body">
                @if(in_array($role,['admin','doctor']))
                <form action="{{ route('benhan.xetnghiem.upload', $benhAn) }}" method="POST" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <div class="col-md-3">
                        <input name="loai" class="form-control" placeholder="Loại xét nghiệm" required>
                    </div>
                    <div class="col-md-5">
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <input name="mo_ta" class="form-control" placeholder="Mô tả (tuỳ chọn)">
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-primary w-100">Tải</button>
                    </div>
                </form>
                @endif

                <ul class="mt-3">
                    @forelse($benhAn->xetNghiems as $xn)
                    <li>{{ $xn->loai }} -
                        {{-- BỔ SUNG: Dùng signed URL cho TẤT CẢ file xét nghiệm --}}
                        <a href="{{ URL::temporarySignedRoute($role . '.benhan.xetnghiem.download', now()->addMinutes(10), ['xetNghiem' => $xn->id]) }}" target="_blank">Xem file</a>
                        @if($xn->mo_ta) — {{ $xn->mo_ta }} @endif
                    </li>
                    @empty
                    <li>Chưa có kết quả xét nghiệm</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>