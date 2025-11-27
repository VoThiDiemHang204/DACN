<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
    protected $fillable = [
        'lich_hen_id',
        'user_id',
        'tong_tien',
        'trang_thai',
        'phuong_thuc',
        'ghi_chu',
    ];

    protected $casts = [
        'tong_tien' => 'decimal:2',
    ];

    public function lichHen()
    {
        return $this->belongsTo(LichHen::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function thanhToans()
    {
        return $this->hasMany(ThanhToan::class);
    }

    public function paymentLogs()
    {
        return $this->hasMany(\App\Models\PaymentLog::class);
    }

    public function hoanTiens()
    {
        return $this->hasMany(\App\Models\HoanTien::class);
    }
}
