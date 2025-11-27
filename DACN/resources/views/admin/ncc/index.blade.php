@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Nhà cung cấp</h3>
    <div class="mb-3">
        <a href="{{ route('admin.ncc.create') }}" class="btn btn-sm btn-primary">Thêm nhà cung cấp</a>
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
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Địa chỉ</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($nccs as $n)
                <tr>
                    <td>{{ $n->ten }}</td>
                    <td>{{ $n->email }}</td>
                    <td>{{ $n->dien_thoai }}</td>
                    <td>{{ $n->dia_chi }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.ncc.edit',$n) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                        <form action="{{ route('admin.ncc.destroy',$n) }}" method="post" class="d-inline" onsubmit="return confirm('Xóa nhà cung cấp này?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Chưa có nhà cung cấp</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $nccs->links() }}</div>
</div>
@endsection