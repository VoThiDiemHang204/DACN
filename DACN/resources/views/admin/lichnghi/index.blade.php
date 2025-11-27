@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Lịch nghỉ - Bác sĩ: {{ $bacSi->ho_ten }}</h5>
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

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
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

                    <!-- Form thêm lịch nghỉ -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Thêm lịch nghỉ</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.lichnghi.store', $bacSi) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ngày nghỉ <span class="text-danger">*</span></label>
                                            <input type="date" 
                                                   name="ngay" 
                                                   class="form-control" 
                                                   required 
                                                   min="{{ date('Y-m-d') }}"
                                                   value="{{ old('ngay') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Từ giờ <span class="text-danger">*</span></label>
                                            <input type="time" 
                                                   name="bat_dau" 
                                                   class="form-control" 
                                                   required
                                                   value="{{ old('bat_dau', '08:00') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Đến giờ <span class="text-danger">*</span></label>
                                            <input type="time" 
                                                   name="ket_thuc" 
                                                   class="form-control" 
                                                   required
                                                   value="{{ old('ket_thuc', '17:00') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Lý do</label>
                                            <input type="text" 
                                                   name="ly_do" 
                                                   class="form-control" 
                                                   placeholder="VD: Nghỉ phép, đi công tác..."
                                                   value="{{ old('ly_do') }}">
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

                    <!-- Danh sách lịch nghỉ -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Ngày nghỉ</th>
                                    <th>Từ giờ</th>
                                    <th>Đến giờ</th>
                                    <th>Lý do</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lichNghis as $lich)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($lich->ngay)->format('d/m/Y') }}</td>
                                    <td>{{ $lich->bat_dau }}</td>
                                    <td>{{ $lich->ket_thuc }}</td>
                                    <td>{{ $lich->ly_do ?? 'Không có' }}</td>
                                    <td>
                                        <form action="{{ route('admin.lichnghi.destroy', $lich) }}" 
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
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                                        <p class="mb-0">Chưa có lịch nghỉ nào.</p>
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