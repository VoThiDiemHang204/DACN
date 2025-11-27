@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">{{ $khoa->exists ? 'Sửa' : 'Thêm' }} chuyên khoa</h3>
    <form method="post" action="{{ $khoa->exists ? route('admin.chuyenkhoa.update',$khoa) : route('admin.chuyenkhoa.store') }}">
        @csrf
        @if($khoa->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên *</label>
                <input type="text" name="ten" class="form-control" value="{{ old('ten',$khoa->ten) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug',$khoa->slug) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="mo_ta" rows="3" class="form-control">{{ old('mo_ta',$khoa->mo_ta) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Gán bác sĩ</label>
                <select name="bac_si_ids[]" class="form-select" multiple size="8">
                    @foreach($bacSis as $bs)
                        <option value="{{ $bs->id }}" {{ in_array($bs->id, old('bac_si_ids', $khoa->exists ? $khoa->bacSis->pluck('id')->all() : [])) ? 'selected' : '' }}>
                            {{ $bs->ho_ten }} ({{ $bs->email }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Giữ Ctrl/Cmd để chọn nhiều</small>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.chuyenkhoa.index') }}" class="btn btn-link">Hủy</a>
        </div>
    </form>
</div>
@endsection