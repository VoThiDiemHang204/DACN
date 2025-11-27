@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4">Báo cáo tổng quan kho thuốc</h3>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded shadow-sm">
                <div class="text-muted small">Tổng số lượng tồn</div>
                <div class="fs-4 fw-bold">{{ number_format($val->tong_sl) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded shadow-sm">
                <div class="text-muted small">Giá trị theo giá nhập</div>
                <div class="fs-5 fw-bold">{{ number_format($val->gia_tri_nhap,0,',','.') }} đ</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded shadow-sm">
                <div class="text-muted small">Giá trị theo giá xuất</div>
                <div class="fs-5 fw-bold">{{ number_format($val->gia_tri_xuat,0,',','.') }} đ</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded shadow-sm">
                <div class="text-muted small">COGS 30 ngày gần nhất</div>
                <div class="fs-5 fw-bold">{{ number_format($recentCogs,0,',','.') }} đ</div>
            </div>
        </div>
    </div>

    <h5 class="mt-4 mb-2">Top 10 thuốc tồn nhiều nhất</h5>
    <div class="table-responsive">
        <table class="table table-sm table-striped">
            <thead class="table-light">
                <tr>
                    <th>Thuốc</th>
                    <th>Tồn</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($topThuocs as $t)
                <tr>
                    <td>{{ $t->thuoc->ten ?? ('#'.$t->thuoc_id) }}</td>
                    <td>{{ number_format($t->ton) }}</td>
                    <td><a href="{{ route('admin.kho.lots', $t->thuoc_id) }}" class="btn btn-sm btn-outline-secondary">Xem lô</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.kho.index') }}" class="btn btn-link">&laquo; Quay lại kho</a>
    </div>
</div>
@endsection