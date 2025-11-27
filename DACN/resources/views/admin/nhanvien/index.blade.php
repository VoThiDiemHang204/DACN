@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Nhân viên</h4>
        <div>
            <a class="btn btn-success btn-sm" href="{{ route('admin.nhanvien.shifts.export') }}">
                📊 Xuất ca làm việc
            </a>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.nhanvien.create') }}">
                + Thêm nhân viên
            </a>
        </div>
    </div>
    <table class="table table-sm table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Chức vụ</th>
                <th>Email</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $nv)
            <tr>
                <td>{{ $nv->id }}</td>
                <td>{{ $nv->ho_ten }}</td>
                <td>{{ $nv->chuc_vu }}</td>
                <td>{{ $nv->email_cong_viec }}</td>
                <td>{{ $nv->trang_thai }}</td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.nhanvien.show',$nv) }}">Xem</a>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.nhanvien.edit',$nv) }}">Sửa</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $items->links() }}
</div>
@endsection