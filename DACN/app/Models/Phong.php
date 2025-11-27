<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phong extends Model
{
    protected $fillable = ['ten','loai','mo_ta'];

    public function bacSis()
    {
        return $this->belongsToMany(\App\Models\BacSi::class, 'bac_si_phong');
    }
}
