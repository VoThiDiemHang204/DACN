@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Kho thuốc - Tồn kho</h3>

    <div class="mb-3">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.kho.nhap.form') }}">Nhập kho</a>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.kho.xuat.form') }}">Xuất kho</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên thuốc</th>
                    <th>Đơn vị</th>
                    <th>Tồn kho</th>
                </tr>
            </thead>
            <tbody>
                @foreach($thuocs as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->ten }}</td>
                    <td>{{ $t->don_vi }}</td>
                    <td>{{ (int) ($t->ton_kho ?? 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection