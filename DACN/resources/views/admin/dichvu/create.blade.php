@extends('layouts.admin')

@section('content')
<h1>Thêm Dịch Vụ Mới</h1>
<form action="{{ route('admin.dich-vu.store') }}" method="POST">
    @csrf
    <div>
        <label>Tên Dịch Vụ:</label>
        <input type="text" name="ten_dich_vu" required>
    </div>
    <div>
        <label>Mô Tả:</label>
        <textarea name="mo_ta"></textarea>
    </div>
    <div>
        <label>Giá (VND):</label>
        <input type="number" name="gia" required>
    </div>
    <div>
        <label>Thời Gian Ước Tính (phút):</label>
        <input type="number" name="thoi_gian_uoc_tinh" required>
    </div>
    <button type="submit">Lưu</button>
</form>
@endsection