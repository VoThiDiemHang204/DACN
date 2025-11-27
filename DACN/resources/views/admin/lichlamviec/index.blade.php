@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Lịch làm việc - Bác sĩ: {{ $bacSi->ho_ten }}</h5>
                        <small class="text-muted">{{ $bacSi->chuyen_khoa }}</small>
                    </div>
                    <a href="{{ route('admin.bac-si.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form thêm lịch làm việc -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Thêm lịch làm việc</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.lichlamviec.store', $bacSi) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Ngày trong tuần <span class="text-danger">*</span></label>
                                            <select name="ngay_trong_tuan" class="form-select" required>
                                                <option value="">-- Chọn --</option>
                                                <option value="0">Chủ nhật</option>
                                                <option value="1">Thứ hai</option>
                                                <option value="2">Thứ ba</option>
                                                <option value="3">Thứ tư</option>
                                                <option value="4">Thứ năm</option>
                                                <option value="5">Thứ sáu</option>
                                                <option value="6">Thứ bảy</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Giờ bắt đầu <span class="text-danger">*</span></label>
                                            <input type="time" name="thoi_gian_bat_dau" class="form-control" required value="08:00">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Giờ kết thúc <span class="text-danger">*</span></label>
                                            <input type="time" name="thoi_gian_ket_thuc" class="form-control" required value="17:00">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Phòng</label>
                                            <select name="phong_id" class="form-select">
                                                <option value="">-- Không chỉ định --</option>
                                                @foreach(($phongs ?? []) as $p)
                                                    <option value="{{ $p->id }}">{{ $p->ten }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="d-block">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-plus"></i> Thêm
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Danh sách lịch làm việc -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Ngày trong tuần</th>
                                    <th>Giờ bắt đầu</th>
                                    <th>Giờ kết thúc</th>
                                    <th>Phòng</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $daysMap = [
                                        0 => 'Chủ nhật',
                                        1 => 'Thứ hai',
                                        2 => 'Thứ ba',
                                        3 => 'Thứ tư',
                                        4 => 'Thứ năm',
                                        5 => 'Thứ sáu',
                                        6 => 'Thứ bảy',
                                    ];
                                @endphp
                                
                                @forelse($bacSi->lichLamViecs()->with('phong')->orderBy('ngay_trong_tuan')->get() as $lich)
                                <tr>
                                    <td>{{ $daysMap[$lich->ngay_trong_tuan] ?? $lich->ngay_trong_tuan }}</td>
                                    <td>{{ $lich->thoi_gian_bat_dau }}</td>
                                    <td>{{ $lich->thoi_gian_ket_thuc }}</td>
                                    <td>{{ $lich->phong->ten ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('admin.lichlamviec.destroy', [$bacSi, $lich]) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                                        <p class="mb-0">Chưa có lịch làm việc nào.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection