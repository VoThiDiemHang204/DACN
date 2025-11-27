<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function download(HoaDon $hoaDon)
    {
        $this->authorizeAccess($hoaDon);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.hoa_don', ['hoaDon' => $hoaDon]);
            return $pdf->download('bien-lai-' . $hoaDon->id . '.pdf');
        }

        return response()->view('pdf.hoa_don', ['hoaDon' => $hoaDon])
            ->header('Content-Disposition', 'attachment; filename=bien-lai-' . $hoaDon->id . '.html');
    }

    private function authorizeAccess(HoaDon $hoaDon): void
    {
        $user = auth()->user();
        if (!$user) abort(401);

        if ($user instanceof \App\Models\User && $user->hasRole('admin')) return;

        if ($hoaDon->user_id !== $user->id) abort(403);
    }
}
