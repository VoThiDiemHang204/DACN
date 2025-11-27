@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">{{ $thuoc->exists ? 'Sửa' : 'Thêm' }} thuốc</h3>
    <form method="post" action="{{ $thuoc->exists ? route('admin.thuoc.update',$thuoc) : route('admin.thuoc.store') }}">
        @csrf
        @if($thuoc->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên *</label>
                <input type="text" name="ten" class="form-control" value="{{ old('ten',$thuoc->ten) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hoạt chất</label>
                <input type="text" name="hoat_chat" class="form-control" value="{{ old('hoat_chat',$thuoc->hoat_chat) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hàm lượng</label>
                <input type="text" name="ham_luong" class="form-control" value="{{ old('ham_luong',$thuoc->ham_luong) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Đơn vị</label>
                <input type="text" name="don_vi" class="form-control" value="{{ old('don_vi',$thuoc->don_vi) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Giá tham khảo</label>
                <input type="number" step="0.01" min="0" name="gia_tham_khao" class="form-control" value="{{ old('gia_tham_khao',$thuoc->gia_tham_khao) }}">
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.thuoc.index') }}" class="btn btn-link">Hủy</a>
        </div>
    </form>
</div>
@endsection