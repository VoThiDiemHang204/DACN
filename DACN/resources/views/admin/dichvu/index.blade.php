@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Quản lý Dịch vụ</h1>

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

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Danh sách Dịch vụ</h5>
            <a href="{{ route('admin.dich-vu.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Dịch vụ mới
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="25%">Tên dịch vụ</th>
                            <th width="35%">Mô tả</th>
                            <th width="10%">Thời gian (phút)</th>
                            <th width="15%">Giá (VNĐ)</th>
                            <th width="10%">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dsDichVu as $dichVu)
                        <tr>
                            <td>{{ $dichVu->id }}</td>
                            <td><strong>{{ $dichVu->ten_dich_vu }}</strong></td>
                            <td>{{ Str::limit($dichVu->mo_ta, 100) }}</td>
                            <td>{{ $dichVu->thoi_gian_uoc_tinh }}</td>
                            <td>{{ number_format($dichVu->gia, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('admin.dich-vu.edit', $dichVu) }}"
                                    class="btn btn-sm btn-warning mb-1">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <form action="{{ route('admin.dich-vu.destroy', $dichVu) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa dịch vụ này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                <p class="mb-0">Chưa có dịch vụ nào.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($dsDichVu->hasPages())
            <div class="mt-4">
                {{ $dsDichVu->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection