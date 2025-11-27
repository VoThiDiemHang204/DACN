@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Sửa nhân viên #{{ $nhanvien->id }}</h4>
    <form method="POST" action="{{ route('admin.nhanvien.update',$nhanvien) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                <input name="ho_ten" class="form-control" value="{{ old('ho_ten', $nhanvien->ho_ten) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Chức vụ</label>
                <input name="chuc_vu" class="form-control" value="{{ old('chuc_vu', $nhanvien->chuc_vu) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Số điện thoại</label>
                <input name="so_dien_thoai" class="form-control" value="{{ old('so_dien_thoai', $nhanvien->so_dien_thoai) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email công việc (đăng nhập)</label>
                <input type="email" class="form-control" value="{{ $nhanvien->email_cong_viec }}" disabled>
                <small class="text-muted">⚠️ Email không thể thay đổi (dùng để đăng nhập)</small>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control" value="{{ old('ngay_sinh', $nhanvien->ngay_sinh) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Giới tính</label>
                <select name="gioi_tinh" class="form-select">
                    @foreach([''=>'-- Giới tính --','nam'=>'Nam','nu'=>'Nữ','khac'=>'Khác'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('gioi_tinh', $nhanvien->gioi_tinh)===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Trạng thái</label>
                <select name="trang_thai" class="form-select">
                    @foreach(['active'=>'Hoạt động','inactive'=>'Ngưng hoạt động'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('trang_thai', $nhanvien->trang_thai)===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            
            @if($nhanvien->user)
            <div class="col-12">
                <div class="alert alert-info">
                    <strong>🔐 Tài khoản liên kết:</strong> {{ $nhanvien->user->email }} ({{ $nhanvien->user->name }})
                </div>
            </div>
            @endif

            <div class="col-md-6">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="avatar" class="form-control" accept="image/*">
                @if($nhanvien->avatar_path)
                    <small class="text-muted">Hiện tại: {{ basename($nhanvien->avatar_path) }}</small>
                @endif
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary">💾 Cập nhật</button>
                <a class="btn btn-secondary" href="{{ route('admin.nhanvien.index') }}">Hủy</a>
            </div>
        </div>
    </form>
</div>
@endsection