<?php

namespace App\Services;

use App\Models\LichHen;
use App\Models\HoaDon;
use Carbon\Carbon;

class ReportService
{
    public function summary($from = null, $to = null)
    {
        $from = $from ?: now()->subDays(30)->toDateString();
        $to = $to ?: now()->toDateString();

        return [
            'from' => $from,
            'to' => $to,
            'appointments' => LichHen::whereBetween('ngay_hen', [$from, $to])->count(),
            // SỮA: Dùng updated_at thay vì created_at để bắt được thanh toán
            'revenue' => HoaDon::whereBetween('updated_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                ->where('trang_thai', 'Đã thanh toán')
                ->sum('tong_tien'),
            'paid_invoices' => HoaDon::whereBetween('updated_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                ->where('trang_thai', 'Đã thanh toán')
                ->count(),
        ];
    }

    public function appointmentStatusCounts($from = null, $to = null)
    {
        $from = $from ?: now()->subDays(30)->toDateString();
        $to = $to ?: now()->toDateString();

        return LichHen::whereBetween('ngay_hen', [$from, $to])
            ->selectRaw('trang_thai, COUNT(*) as count')
            ->groupBy('trang_thai')
            ->pluck('count', 'trang_thai')
            ->toArray();
    }

    public function appointmentDaily($from = null, $to = null)
    {
        $from = $from ?: now()->subDays(30)->toDateString();
        $to = $to ?: now()->toDateString();

        return LichHen::whereBetween('ngay_hen', [$from, $to])
            ->selectRaw('DATE(ngay_hen) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();
    }

    public function revenueByService($from = null, $to = null)
    {
        $from = $from ?: now()->subDays(30)->toDateString();
        $to = $to ?: now()->toDateString();

        return HoaDon::join('lich_hens', 'hoa_dons.lich_hen_id', '=', 'lich_hens.id')
            ->join('dich_vus', 'lich_hens.dich_vu_id', '=', 'dich_vus.id')
            // SỮA: Dùng updated_at thay vì created_at
            ->whereBetween('hoa_dons.updated_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('hoa_dons.trang_thai', 'Đã thanh toán')
            ->selectRaw('dich_vus.ten_dich_vu as label, SUM(hoa_dons.tong_tien) as total')
            ->groupBy('dich_vus.id', 'dich_vus.ten_dich_vu')
            ->get()
            ->toArray();
    }

    public function revenueByDoctor($from = null, $to = null)
    {
        $from = $from ?: now()->subDays(30)->toDateString();
        $to = $to ?: now()->toDateString();

        return HoaDon::join('lich_hens', 'hoa_dons.lich_hen_id', '=', 'lich_hens.id')
            ->join('bac_sis', 'lich_hens.bac_si_id', '=', 'bac_sis.id')
            // SỮA: Dùng updated_at thay vì created_at
            ->whereBetween('hoa_dons.updated_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('hoa_dons.trang_thai', 'Đã thanh toán')
            ->selectRaw('bac_sis.ho_ten as label, SUM(hoa_dons.tong_tien) as total')
            ->groupBy('bac_sis.id', 'bac_sis.ho_ten')
            ->get()
            ->toArray();
    }

    public function revenueByGateway($from = null, $to = null)
    {
        $from = $from ?: now()->subDays(30)->toDateString();
        $to = $to ?: now()->toDateString();

        // SỮA: Dùng updated_at thay vì created_at
        return HoaDon::whereBetween('updated_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('trang_thai', 'Đã thanh toán')
            ->selectRaw('phuong_thuc as label, SUM(tong_tien) as total')
            ->groupBy('phuong_thuc')
            ->get()
            ->toArray();
    }
}
