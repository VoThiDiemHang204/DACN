@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Nhân viên #{{ $nhanvien->id }}</h4>
        <div>
            <a href="{{ route('admin.nhanvien.history', $nhanvien) }}" class="btn btn-sm btn-info">
                📜 Lịch sử thay đổi
            </a>
            <a href="{{ route('admin.nhanvien.index') }}" class="btn btn-sm btn-secondary">
                ← Quay lại
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Họ tên:</strong> {{ $nhanvien->ho_ten }}</li>
                <li class="list-group-item"><strong>Chức vụ:</strong> {{ $nhanvien->chuc_vu }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ $nhanvien->email_cong_viec }}</li>
                <li class="list-group-item"><strong>Điện thoại:</strong> {{ $nhanvien->so_dien_thoai }}</li>
                <li class="list-group-item"><strong>Trạng thái:</strong> {{ $nhanvien->trang_thai }}</li>
            </ul>
        </div>
        <div class="col-md-6">
            <h5>Thêm ca làm việc</h5>
            @if($errors->has('shift_conflict'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>⚠️ Xung đột ca làm việc!</strong><br>
                    {{ $errors->first('shift_conflict') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.nhanvien.shift.add',$nhanvien) }}" class="row g-2">
                @csrf
                <div class="col-md-4"><input type="date" name="ngay" class="form-control" value="{{ old('ngay') }}" required></div>
                <div class="col-md-3"><input type="time" name="bat_dau" class="form-control" value="{{ old('bat_dau') }}" required></div>
                <div class="col-md-3"><input type="time" name="ket_thuc" class="form-control" value="{{ old('ket_thuc') }}" required></div>
                <div class="col-md-12"><input name="ghi_chu" class="form-control" value="{{ old('ghi_chu') }}" placeholder="Ghi chú"></div>
                <div class="col-md-12"><button class="btn btn-primary btn-sm">Thêm</button></div>
            </form>
        </div>
    </div>

    <h5 class="mt-4">Lịch làm việc</h5>
    <table class="table table-sm">
        <thead>
            <tr>
                <th>Ngày</th>
                <th>Bắt đầu</th>
                <th>Kết thúc</th>
                <th>Ghi chú</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nhanvien->caLamViecs as $ca)
            <tr>
                <td>{{ $ca->ngay }}</td>
                <td>{{ $ca->bat_dau }}</td>
                <td>{{ $ca->ket_thuc }}</td>
                <td>{{ $ca->ghi_chu }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-muted">Chưa có ca làm việc.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection