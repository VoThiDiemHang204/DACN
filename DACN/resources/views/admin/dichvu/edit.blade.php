@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6>Sửa Dịch vụ: {{ $dichVu->ten_dich_vu }}</h6>
            <a href="{{ route('admin.dich-vu.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
        <div class="card-body">
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.dich-vu.update', $dichVu) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label class="form-label">Tên dịch vụ <span class="text-danger">*</span></label>
                    <input type="text"
                        name="ten_dich_vu"
                        class="form-control @error('ten_dich_vu') is-invalid @enderror"
                        value="{{ old('ten_dich_vu', $dichVu->ten_dich_vu) }}"
                        required>
                    @error('ten_dich_vu')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Giá (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number"
                        name="gia"
                        class="form-control @error('gia') is-invalid @enderror"
                        value="{{ old('gia', $dichVu->gia) }}"
                        min="0"
                        required>
                    @error('gia')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Thời gian ước tính (phút) <span class="text-danger">*</span></label>
                    <input type="number"
                        name="thoi_gian_uoc_tinh"
                        class="form-control @error('thoi_gian_uoc_tinh') is-invalid @enderror"
                        value="{{ old('thoi_gian_uoc_tinh', $dichVu->thoi_gian_uoc_tinh) }}"
                        min="1"
                        required>
                    @error('thoi_gian_uoc_tinh')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="mo_ta"
                        class="form-control @error('mo_ta') is-invalid @enderror"
                        rows="4">{{ old('mo_ta', $dichVu->mo_ta) }}</textarea>
                    @error('mo_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('admin.dich-vu.index') }}" class="btn btn-light me-2">Hủy</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection