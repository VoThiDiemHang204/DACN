<?php

namespace App\Services;

use App\Models\CaLamViecNhanVien;
use Carbon\Carbon;

class ShiftService
{
    /**
     * Kiểm tra xung đột ca làm việc
     *
     * @param int $nhanVienId
     * @param string $ngay (Y-m-d)
     * @param string $batDau (H:i)
     * @param string $ketThuc (H:i)
     * @param int|null $excludeId - ID ca cần loại trừ khi update
     * @return array ['conflict' => bool, 'message' => string]
     */
    public function checkConflict(int $nhanVienId, string $ngay, string $batDau, string $ketThuc, ?int $excludeId = null): array
    {
        $query = CaLamViecNhanVien::where('nhan_vien_id', $nhanVienId)
            ->where('ngay', $ngay);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $existingShifts = $query->get();

        foreach ($existingShifts as $shift) {
            // Kiểm tra overlap: (batDau < shift.ket_thuc) AND (ketThuc > shift.bat_dau)
            $newStart = Carbon::createFromFormat('H:i', $batDau);
            $newEnd = Carbon::createFromFormat('H:i', $ketThuc);
            $existingStart = Carbon::createFromFormat('H:i:s', $shift->bat_dau);
            $existingEnd = Carbon::createFromFormat('H:i:s', $shift->ket_thuc);

            if ($newStart->lt($existingEnd) && $newEnd->gt($existingStart)) {
                return [
                    'conflict' => true,
                    'message' => "Ca làm việc trùng với ca đã có: {$shift->bat_dau} - {$shift->ket_thuc}"
                ];
            }
        }

        return [
            'conflict' => false,
            'message' => ''
        ];
    }
}
