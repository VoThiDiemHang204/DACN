@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Xuất ca làm việc nhân viên</h4>
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.nhanvien.shifts.export') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Từ ngày <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control" required value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Đến ngày <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control" required value="{{ request('end_date', now()->endOfMonth()->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nhân viên (tùy chọn)</label>
                        <select name="nhan_vien_id" class="form-select">
                            <option value="">-- Tất cả nhân viên --</option>
                            @foreach($nhanViens as $nv)
                                <option value="{{ $nv->id }}" {{ request('nhan_vien_id') == $nv->id ? 'selected' : '' }}>
                                    {{ $nv->ho_ten }} ({{ $nv->chuc_vu }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-download"></i> Tải xuống CSV
                    </button>
                    <a href="{{ route('admin.nhanvien.index') }}" class="btn btn-secondary">
                        ← Quay lại danh sách
                    </a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </form>

            <div class="alert alert-info mt-4">
                <strong>📝 Hướng dẫn:</strong>
                <ul class="mb-0 mt-2">
                    <li>Chọn khoảng thời gian cần xuất báo cáo</li>
                    <li>Có thể chọn một nhân viên cụ thể hoặc xuất tất cả</li>
                    <li>File CSV sẽ tự động tải xuống với encoding UTF-8</li>
                    <li>Có thể mở bằng Excel, Google Sheets hoặc phần mềm tương tự</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
