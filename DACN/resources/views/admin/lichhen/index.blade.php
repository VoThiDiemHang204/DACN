@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Quản lý Lịch hẹn</h1>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tên Bệnh nhân</th>
                            <th>Bác sĩ</th>
                            <th>Dịch vụ</th>
                            <th>Ngày hẹn</th>
                            <th>Giờ hẹn</th>
                            <th>Trạng thái</th>
                            <th>Hóa đơn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhSachLichHen as $lichHen)
                        <tr>
                            <td>{{ $lichHen->id }}</td>
                            <td>
                                <strong>{{ $lichHen->user->name ?? 'N/A' }}</strong><br>
                                <small class="text-muted">{{ $lichHen->user->email ?? '' }}</small>
                            </td>
                            <td>{{ $lichHen->bacSi->ho_ten ?? 'N/A' }}</td>
                            <td>
                                {{ $lichHen->dichVu->ten_dich_vu ?? 'N/A' }}<br>
                                <small class="text-muted">
                                    {{ number_format($lichHen->dichVu->gia ?? 0) }} VNĐ
                                </small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($lichHen->ngay_hen)->format('d/m/Y') }}</td>
                            <td>{{ $lichHen->thoi_gian_hen }}</td>
                            <td>
                                <form action="{{ route('admin.lichhen.updateStatus', $lichHen) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="trang_thai" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="Chờ xác nhận" @selected($lichHen->trang_thai == 'Chờ xác nhận')>Chờ xác nhận</option>
                                        <option value="Đã xác nhận" @selected($lichHen->trang_thai == 'Đã xác nhận')>Đã xác nhận</option>
                                        <option value="Đã hủy" @selected($lichHen->trang_thai == 'Đã hủy')>Đã hủy</option>
                                        <option value="Hoàn thành" @selected($lichHen->trang_thai == 'Hoàn thành')>Hoàn thành</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                @if($lichHen->is_paid)
                                <span class="badge bg-success mb-2">Đã thanh toán</span><br>
                                @if($lichHen->hoaDon)
                                <a href="{{ route('admin.hoadon.show', $lichHen->hoaDon->id) }}"
                                    class="btn btn-sm btn-info">
                                    Xem hóa đơn
                                </a>
                                @endif
                                @else
                                <span class="badge bg-warning mb-2">Chưa thanh toán</span><br>
                                <form method="POST" action="{{ route('admin.hoadon.create_from_appointment', $lichHen->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        Tạo hóa đơn
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p>Chưa có lịch hẹn nào.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($danhSachLichHen->hasPages())
            <div class="mt-4">
                {{ $danhSachLichHen->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection