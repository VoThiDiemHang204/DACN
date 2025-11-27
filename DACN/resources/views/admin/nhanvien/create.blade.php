@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Thêm nhân viên</h4>
    <div class="alert alert-info">
        <strong>📌 Lưu ý:</strong> Hệ thống sẽ <strong>tự động tạo tài khoản đăng nhập</strong> cho nhân viên và gửi email đặt mật khẩu đến địa chỉ <strong>Email công việc</strong>.
    </div>
    <form method="POST" action="{{ route('admin.nhanvien.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                <input name="ho_ten" class="form-control" placeholder="Nguyễn Văn A" required value="{{ old('ho_ten') }}">
                @error('ho_ten')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Chức vụ</label>
                <input name="chuc_vu" class="form-control" placeholder="Lễ tân, Điều dưỡng..." value="{{ old('chuc_vu') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Số điện thoại</label>
                <input name="so_dien_thoai" class="form-control" placeholder="0987654321" value="{{ old('so_dien_thoai') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email công việc (đăng nhập) <span class="text-danger">*</span></label>
                <input type="email" name="email_cong_viec" class="form-control" placeholder="nhanvien@phongkham.com" required value="{{ old('email_cong_viec') }}">
                @error('email_cong_viec')<small class="text-danger">{{ $message }}</small>@enderror
                <small class="text-muted">Email này sẽ dùng để đăng nhập hệ thống</small>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control" value="{{ old('ngay_sinh') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Giới tính</label>
                <select name="gioi_tinh" class="form-select">
                    <option value="">-- Chọn --</option>
                    <option value="nam" {{ old('gioi_tinh') == 'nam' ? 'selected' : '' }}>Nam</option>
                    <option value="nu" {{ old('gioi_tinh') == 'nu' ? 'selected' : '' }}>Nữ</option>
                    <option value="khac" {{ old('gioi_tinh') == 'khac' ? 'selected' : '' }}>Khác</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="avatar" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">💾 Lưu và tạo tài khoản</button>
                <a class="btn btn-secondary" href="{{ route('admin.nhanvien.index') }}">Hủy</a>
            </div>
        </div>
    </form>
</div>
@endsection