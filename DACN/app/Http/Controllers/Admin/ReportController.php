<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use App\Models\LichHen;

class ReportController extends Controller
{
    public function __construct(private ReportService $report) {}

    // Trang dashboard
    public function dashboard(Request $request)
    {
        $summary = $this->report->summary($request->from, $request->to);
        return view('admin.dashboard.index', compact('summary'));
    }

    // API JSON cho biểu đồ
    public function status(Request $request)
    {
        return response()->json($this->report->appointmentStatusCounts($request->from, $request->to));
    }

    public function daily(Request $request)
    {
        return response()->json($this->report->appointmentDaily($request->from, $request->to));
    }

    public function revenueByService(Request $request)
    {
        return response()->json($this->report->revenueByService($request->from, $request->to));
    }

    public function revenueByDoctor(Request $request)
    {
        return response()->json($this->report->revenueByDoctor($request->from, $request->to));
    }

    public function revenueByGateway(Request $request)
    {
        return response()->json($this->report->revenueByGateway($request->from, $request->to));
    }

    public function appointmentsStatus(Request $request)
    {
        $from = $request->get('from', now()->subDays(30)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));

        $data = LichHen::whereBetween('ngay_hen', [$from, $to])
            ->selectRaw('trang_thai, COUNT(*) as total')
            ->groupBy('trang_thai')
            ->pluck('total', 'trang_thai')
            ->toArray();

        return response()->json($data);
    }

    public function appointmentsDaily(Request $request)
    {
        $from = $request->get('from', now()->subDays(30)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));

        $data = LichHen::whereBetween('ngay_hen', [$from, $to])
            ->selectRaw('DATE(ngay_hen) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        return response()->json($data);
    }
}
