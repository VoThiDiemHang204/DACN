@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm">Bệnh nhân</label>
        <select name="user_id" class="w-full border rounded px-3 py-2" required>
            @foreach($patients as $p)
            <option value="{{ $p->id }}" @selected(old('user_id', $record->user_id ?? '') == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm">Bác sĩ</label>
        <input type="number" name="bac_si_id" class="w-full border rounded px-3 py-2"
            value="{{ old('bac_si_id', $doctorId ?? ($record->bac_si_id ?? '')) }}" required>
        <small class="text-gray-500">Nhập ID bác sĩ (mặc định: của bạn nếu là bác sĩ)</small>
    </div>
    <div>
        <label class="block text-sm">Lịch hẹn (tuỳ chọn)</label>
        <select name="lich_hen_id" class="w-full border rounded px-3 py-2">
            <option value="">-- Không chọn --</option>
            @foreach($appointments as $a)
            <option value="{{ $a->id }}" @selected(old('lich_hen_id', $record->lich_hen_id ?? '') == $a->id)>
                #{{ $a->id }} - {{ $a->ngay_hen }} {{ $a->thoi_gian_hen }}
            </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm">Ngày khám</label>
        <input type="date" name="ngay_kham" class="w-full border rounded px-3 py-2"
            value="{{ old('ngay_kham', optional($record->ngay_kham ?? now())->format('Y-m-d')) }}" required>
    </div>
</div>

<div class="mt-4">
    <label class="block text-sm">Tiêu đề</label>
    <input type="text" name="tieu_de" class="w-full border rounded px-3 py-2"
        value="{{ old('tieu_de', $record->tieu_de ?? '') }}" required>
</div>

<div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm">Triệu chứng</label>
        <textarea name="trieu_chung" class="w-full border rounded px-3 py-2" rows="4">{{ old('trieu_chung', $record->trieu_chung ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm">Chẩn đoán</label>
        <textarea name="chuan_doan" class="w-full border rounded px-3 py-2" rows="4">{{ old('chuan_doan', $record->chuan_doan ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm">Điều trị</label>
        <textarea name="dieu_tri" class="w-full border rounded px-3 py-2" rows="4">{{ old('dieu_tri', $record->dieu_tri ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <label class="block text-sm">Ghi chú</label>
    <textarea name="ghi_chu" class="w-full border rounded px-3 py-2" rows="3">{{ old('ghi_chu', $record->ghi_chu ?? '') }}</textarea>
</div>

<div class="mt-4">
    <label class="block text-sm">Tệp đính kèm (nhiều tệp)</label>
    <input type="file" name="files[]" multiple class="w-full">
</div>

<div class="mt-6">
    <button class="px-4 py-2 bg-blue-600 text-black rounded">Lưu</button>
</div>