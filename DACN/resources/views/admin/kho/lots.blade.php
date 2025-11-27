@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Các lô của thuốc: {{ $thuoc->ten }}</h3>
    <div class="mb-3">
        <a href="{{ route('admin.kho.index') }}" class="btn btn-sm btn-secondary">&laquo; Quay lại kho</a>
        <a href="{{ route('admin.kho.nhap.form') }}" class="btn btn-sm btn-outline-primary">Nhập thêm</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded shadow-sm">
                <div class="text-muted small">Tổng số lượng</div>
                <div class="fs-4 fw-bold">{{ number_format($tong_sl) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded shadow-sm">
                <div class="text-muted small">Tổng giá trị nhập</div>
                <div class="fs-5 fw-bold">{{ number_format($tong_val,0,',','.') }} đ</div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Mã lô</th>
                    <th>HSD</th>
                    <th>Số lượng</th>
                    <th>Giá nhập</th>
                    <th>Giá xuất</th>
                    <th>Giá trị tồn (nhập)</th>
                </tr>
            </thead>
            <tbody>
            @forelse($lots as $l)
                <tr>
                    <td>{{ $l->ma_lo }}</td>
                    <td>{{ $l->han_su_dung }}</td>
                    <td>{{ number_format($l->so_luong) }}</td>
                    <td>{{ number_format($l->gia_nhap,0,',','.') }} đ</td>
                    <td>{{ number_format($l->gia_xuat,0,',','.') }} đ</td>
                    <td>{{ number_format($l->so_luong * $l->gia_nhap,0,',','.') }} đ</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Chưa có lô nào</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection