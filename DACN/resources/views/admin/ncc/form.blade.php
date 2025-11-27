@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">{{ $ncc->exists ? 'Sửa' : 'Thêm' }} nhà cung cấp</h3>
    <form method="post" action="{{ $ncc->exists ? route('admin.ncc.update',$ncc) : route('admin.ncc.store') }}">
        @csrf
        @if($ncc->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên *</label>
                <input type="text" name="ten" class="form-control" value="{{ old('ten',$ncc->ten) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email',$ncc->email) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Điện thoại</label>
                <input type="text" name="dien_thoai" class="form-control" value="{{ old('dien_thoai',$ncc->dien_thoai) }}">
            </div>
            <div class="col-md-8">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="dia_chi" class="form-control" value="{{ old('dia_chi',$ncc->dia_chi) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Ghi chú</label>
                <textarea name="ghi_chu" rows="3" class="form-control">{{ old('ghi_chu',$ncc->ghi_chu) }}</textarea>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.ncc.index') }}" class="btn btn-link">Hủy</a>
        </div>
    </form>
</div>
@endsection