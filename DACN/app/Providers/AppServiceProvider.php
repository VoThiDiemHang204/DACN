<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\LichHen;
use App\Models\HoaDon;
use App\Models\BenhAn;
use App\Models\NhanVien;
use App\Observers\LichHenObserver;
use App\Observers\HoaDonObserver;
use App\Observers\BenhAnObserver;
use App\Observers\NhanVienObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        LichHen::observe(LichHenObserver::class);
        HoaDon::observe(HoaDonObserver::class);
        BenhAn::observe(BenhAnObserver::class);
        NhanVien::observe(NhanVienObserver::class);
    }
}
