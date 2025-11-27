@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Quản lý Thuốc</h3>
    <div class="mb-3">
        <a href="{{ route('admin.thuoc.create') }}" class="btn btn-sm btn-primary">Thêm thuốc</a>
        <a href="{{ route('admin.kho.index') }}" class="btn btn-sm btn-secondary">&laquo; Kho</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Tên</th>
                    <th>Hoạt chất</th>
                    <th>Hàm lượng</th>
                    <th>Đơn vị</th>
                    <th>Giá tham khảo</th>
                    <th>Tồn kho</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($thuocs as $t)
                <tr>
                    <td>{{ $t->ten }}</td>
                    <td>{{ $t->hoat_chat }}</td>
                    <td>{{ $t->ham_luong }}</td>
                    <td>{{ $t->don_vi }}</td>
                    <td>{{ number_format((float)($t->gia_tham_khao ?? 0),0,',','.') }} đ</td>
                    <td>{{ number_format((int)($t->ton_kho ?? 0)) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.kho.lots', $t) }}" class="btn btn-sm btn-outline-info">Lô</a>
                        <a href="{{ route('admin.thuoc.edit',$t) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                        <form action="{{ route('admin.thuoc.destroy',$t) }}" method="post" class="d-inline" onsubmit="return confirm('Xóa thuốc này?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Chưa có thuốc</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $thuocs->links() }}</div>
</div>
@endsection