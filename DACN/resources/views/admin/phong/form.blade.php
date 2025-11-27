@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">{{ $phong->exists ? 'Sửa' : 'Thêm' }} phòng</h3>
    <form method="post" action="{{ $phong->exists ? route('admin.phong.update',$phong) : route('admin.phong.store') }}">
        @csrf
        @if($phong->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên *</label>
                <input type="text" name="ten" class="form-control" value="{{ old('ten',$phong->ten) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Loại</label>
                <input type="text" name="loai" class="form-control" value="{{ old('loai',$phong->loai) }}" placeholder="phong_kham / phong_xet_nghiem ...">
            </div>
            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="mo_ta" rows="3" class="form-control">{{ old('mo_ta',$phong->mo_ta) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Gán bác sĩ</label>
                <select name="bac_si_ids[]" class="form-select" multiple size="8">
                    @foreach($bacSis as $bs)
                        <option value="{{ $bs->id }}" {{ in_array($bs->id, old('bac_si_ids', $phong->exists ? $phong->bacSis->pluck('id')->all() : [])) ? 'selected' : '' }}>
                            {{ $bs->ho_ten }} ({{ $bs->email }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Giữ Ctrl/Cmd để chọn nhiều</small>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.phong.index') }}" class="btn btn-link">Hủy</a>
        </div>
    </form>
</div>
@endsection