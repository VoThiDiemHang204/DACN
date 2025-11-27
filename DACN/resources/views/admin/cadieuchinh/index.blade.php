@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Ca điều chỉnh - Bác sĩ: {{ $bacSi->ho_ten }}</h5>
                        <small class="text-muted">{{ $bacSi->chuyen_khoa }}</small>
                    </div>
                    <a href="{{ route('admin.bac-si.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Thông tin hướng dẫn -->
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading"><i class="fas fa-info-circle"></i> Hướng dẫn sử dụng</h6>
                        <ul class="mb-0 small">
                            <li><strong>add:</strong> Thêm ca làm việc đột xuất (ngoài lịch cố định)</li>
                            <li><strong>modify:</strong> Thay đổi giờ làm của ca cố định trong ngày cụ thể</li>
                            <li><strong>cancel:</strong> Hủy ca làm việc trong ngày cụ thể</li>
                        </ul>
                    </div>

                    <!-- Form thêm ca điều chỉnh -->
                    <div class="card mb-4 border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-plus-circle"></i> Thêm ca điều chỉnh</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.cadieuchinh.store', $bacSi) }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Ngày <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               name="ngay" 
                                               class="form-control" 
                                               required 
                                               min="{{ date('Y-m-d') }}"
                                               value="{{ old('ngay') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Giờ bắt đầu <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="gio_bat_dau" 
                                               class="form-control" 
                                               required
                                               value="{{ old('gio_bat_dau', '08:00') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Giờ kết thúc <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="gio_ket_thuc" 
                                               class="form-control" 
                                               required
                                               value="{{ old('gio_ket_thuc', '17:00') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Hành động <span class="text-danger">*</span></label>
                                        <select name="hanh_dong" class="form-select" required>
                                            <option value="add" {{ old('hanh_dong') == 'add' ? 'selected' : '' }}>Thêm ca</option>
                                            <option value="modify" {{ old('hanh_dong') == 'modify' ? 'selected' : '' }}>Điều chỉnh</option>
                                            <option value="cancel" {{ old('hanh_dong') == 'cancel' ? 'selected' : '' }}>Hủy ca</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Lý do</label>
                                        <input type="text" 
                                               name="ly_do" 
                                               class="form-control" 
                                               placeholder="VD: Tăng ca, đi công tác..."
                                               value="{{ old('ly_do') }}">
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Thêm ca điều chỉnh
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Danh sách ca điều chỉnh -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-list"></i> Danh sách ca điều chỉnh</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="15%">Ngày</th>
                                            <th width="12%">Giờ bắt đầu</th>
                                            <th width="12%">Giờ kết thúc</th>
                                            <th width="15%">Hành động</th>
                                            <th width="30%">Lý do</th>
                                            <th width="16%" class="text-center">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($caDieuChinhs as $ca)
                                        <tr>
                                            <td>
                                                <strong>{{ \Carbon\Carbon::parse($ca->ngay)->format('d/m/Y') }}</strong>
                                                <br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($ca->ngay)->locale('vi')->isoFormat('dddd') }}</small>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($ca->gio_bat_dau)->format('H:i') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($ca->gio_ket_thuc)->format('H:i') }}</td>
                                            <td>
                                                @if($ca->hanh_dong === 'add')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-plus"></i> Thêm ca
                                                    </span>
                                                @elseif($ca->hanh_dong === 'modify')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-edit"></i> Điều chỉnh
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times"></i> Hủy ca
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $ca->ly_do ?? '-' }}</td>
                                            <td class="text-center">
                                                <form action="{{ route('admin.cadieuchinh.destroy', $ca) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Bạn có chắc muốn xóa ca điều chỉnh này?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
                                                <p class="text-muted mb-0">Chưa có ca điều chỉnh nào.</p>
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
    </div>
</div>
@endsection
