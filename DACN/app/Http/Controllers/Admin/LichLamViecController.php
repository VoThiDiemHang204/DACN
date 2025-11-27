<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BacSi;
use App\Services\ShiftService;
use Illuminate\Http\Request;

class LichLamViecController extends Controller
{
    protected $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    public function index(BacSi $bacSi)
    {
        $phongs = \App\Models\Phong::orderBy('ten')->get();
        // Trả về view và truyền thông tin bác sĩ ra
        return view('admin.lichlamviec.index', compact('bacSi','phongs'));
    }

    public function store(Request $request, BacSi $bacSi)
    {
        // Validate dữ liệu
        $validated = $request->validate([
            'ngay_trong_tuan' => 'required|integer|between:0,6',
            'thoi_gian_bat_dau' => 'required|date_format:H:i',
            'thoi_gian_ket_thuc' => 'required|date_format:H:i|after:thoi_gian_bat_dau',
            'phong_id' => 'nullable|integer|exists:phongs,id',
        ]);

        // Kiểm tra xung đột
        $this->shiftService->checkConflictForRecurring(
            $bacSi->id,
            $validated['ngay_trong_tuan'],
            $validated['thoi_gian_bat_dau'],
            $validated['thoi_gian_ket_thuc']
        );

        // Dùng relationship để tạo lịch làm việc mới cho bác sĩ này
        $bacSi->lichLamViecs()->create($validated);

        return back()->with('success', 'Đã thêm lịch làm việc thành công!');
    }

    public function destroy(BacSi $bacSi, $lichLamViecId)
    {
        $lichLamViec = $bacSi->lichLamViecs()->findOrFail($lichLamViecId);
        $lichLamViec->delete();
        
        return back()->with('success', 'Xóa lịch làm việc thành công!');
    }
}
