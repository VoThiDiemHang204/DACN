<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HoaDon;
use App\Models\LichHen;
use App\Models\ThanhToan;
use App\Models\PaymentLog;
use Illuminate\Http\Request;

class HoaDonController extends Controller
{
    public function index()
    {
        $items = HoaDon::with(['lichHen', 'user'])->orderByDesc('id')->paginate(20);
        return view('admin.hoadon.index', compact('items'));
    }

    public function show(HoaDon $hoaDon)
    {
        $hoaDon->load(['lichHen', 'user', 'thanhToans', 'paymentLogs']);
        return view('admin.hoadon.show', compact('hoaDon'));
    }

    // Tạo hóa đơn từ lịch hẹn nếu chưa có
    public function createFromAppointment(LichHen $lichHen)
    {
        // SỬA: Lấy giá từ lich_hen.tong_tien (đã lưu từ lúc đặt)
        $tongTien = $lichHen->tong_tien ?? 0;

        $hoaDon = HoaDon::firstOrCreate(
            ['lich_hen_id' => $lichHen->id],
            [
                'user_id'    => $lichHen->user_id ?? ($lichHen->benh_nhan_id ?? auth()->id()),
                'tong_tien'  => $tongTien, // SỬA: Dùng giá từ lịch hẹn
                'trang_thai' => 'Chưa thanh toán',
                'phuong_thuc' => null,
                'ghi_chu'    => null,
            ]
        );

        return redirect()->route('admin.hoadon.show', $hoaDon)->with('success', 'Đã tạo/Xem hóa đơn');
    }

    // Thu tiền mặt nhanh: tạo bản ghi thanh toán + cập nhật trạng thái
    public function cashCollect(Request $request, HoaDon $hoaDon)
    {
        $data = $request->validate([
            'so_tien'  => 'required|numeric|min:0',
            'ghi_chu'  => 'nullable|string|max:255',
        ]);

        $payment = ThanhToan::create([
            'hoa_don_id'     => $hoaDon->id,
            'provider'       => 'cash',
            'so_tien'        => $data['so_tien'],
            'tien_te'        => 'VND',
            'trang_thai'     => 'succeeded',
            'transaction_ref' => 'CASH-' . now()->format('YmdHis'),
            'paid_at'        => now(),
            'payload'        => ['note' => $data['ghi_chu'] ?? null],
        ]);

        // Cập nhật trạng thái hóa đơn
        $hoaDon->update([
            'trang_thai' => 'Đã thanh toán',
            'phuong_thuc' => 'Tiền mặt',
            'ghi_chu'    => trim(($hoaDon->ghi_chu ? $hoaDon->ghi_chu . ' | ' : '') . ($data['ghi_chu'] ?? '')),
        ]);

        return back()->with('success', 'Đã ghi nhận thanh toán tiền mặt (#' . $payment->id . ')');
    }

    // THÊM: Xem payment logs (audit trail)
    public function paymentLogs(HoaDon $hoaDon)
    {
        $logs = $hoaDon->paymentLogs()->orderByDesc('created_at')->paginate(20);
        return view('admin.hoadon.payment_logs', compact('hoaDon', 'logs'));
    }
}
