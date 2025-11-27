<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Phong;
use App\Models\BacSi;
use Illuminate\Http\Request;

class PhongController extends Controller
{
    public function index()
    {
        $phongs = Phong::withCount('bacSis')->orderBy('ten')->paginate(20);
        return view('admin.phong.index', compact('phongs'));
    }

    public function create()
    {
        $phong = new Phong();
        $bacSis = BacSi::orderBy('ho_ten')->get();
        return view('admin.phong.form', compact('phong','bacSis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ten' => 'required|string|max:255',
            'loai' => 'nullable|string|max:100',
            'mo_ta' => 'nullable|string',
            'bac_si_ids' => 'array',
            'bac_si_ids.*' => 'integer|exists:bac_sis,id',
        ]);
        $phong = Phong::create($data);
        if (!empty($data['bac_si_ids'])) {
            $phong->bacSis()->sync($data['bac_si_ids']);
        }
        return redirect()->route('admin.phong.index')->with('success','Đã tạo phòng');
    }

    public function edit(Phong $phong)
    {
        $bacSis = BacSi::orderBy('ho_ten')->get();
        return view('admin.phong.form', compact('phong','bacSis'));
    }

    public function update(Request $request, Phong $phong)
    {
        $data = $request->validate([
            'ten' => 'required|string|max:255',
            'loai' => 'nullable|string|max:100',
            'mo_ta' => 'nullable|string',
            'bac_si_ids' => 'array',
            'bac_si_ids.*' => 'integer|exists:bac_sis,id',
        ]);
        $phong->update($data);
        $phong->bacSis()->sync($data['bac_si_ids'] ?? []);
        return redirect()->route('admin.phong.index')->with('success','Đã cập nhật phòng');
    }

    public function destroy(Phong $phong)
    {
        $phong->delete();
        return redirect()->route('admin.phong.index')->with('success','Đã xóa phòng');
    }
}
