<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thuoc extends Model
{
    protected $fillable = ['ten','hoat_chat','ham_luong','don_vi','gia_tham_khao'];

    // Bổ sung: quan hệ kho để thống kê tồn
    public function kho()
    {
        return $this->hasMany(\App\Models\ThuocKho::class, 'thuoc_id');
    }
}