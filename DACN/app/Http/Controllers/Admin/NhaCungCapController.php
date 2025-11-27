<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhaCungCap;

class NhaCungCapController extends Controller
{
    public function index()
    {
        $nccs = NhaCungCap::orderBy('ten')->paginate(20);
        return view('admin.ncc.index', compact('nccs'));
    }

    public function create()
    {
        $ncc = new NhaCungCap();
        return view('admin.ncc.form', compact('ncc'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ten' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'dien_thoai' => 'nullable|string|max:50',
            'dia_chi' => 'nullable|string|max:255',
            'ghi_chu' => 'nullable|string',
        ]);
        NhaCungCap::create($data);
        return redirect()->route('admin.ncc.index')->with('success','Đã thêm nhà cung cấp');
    }

    public function edit(NhaCungCap $ncc)
    {
        return view('admin.ncc.form', compact('ncc'));
    }

    public function update(Request $request, NhaCungCap $ncc)
    {
        $data = $request->validate([
            'ten' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'dien_thoai' => 'nullable|string|max:50',
            'dia_chi' => 'nullable|string|max:255',
            'ghi_chu' => 'nullable|string',
        ]);
        $ncc->update($data);
        return redirect()->route('admin.ncc.index')->with('success','Đã cập nhật nhà cung cấp');
    }

    public function destroy(NhaCungCap $ncc)
    {
        $ncc->delete();
        return redirect()->route('admin.ncc.index')->with('success','Đã xóa nhà cung cấp');
    }
}
