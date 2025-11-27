@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Quản lý Phòng</h3>
    <div class="mb-3">
        <a href="{{ route('admin.phong.create') }}" class="btn btn-sm btn-primary">Thêm phòng</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Tên</th>
                    <th>Loại</th>
                    <th>Số bác sĩ</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($phongs as $p)
                <tr>
                    <td>{{ $p->ten }}</td>
                    <td>{{ $p->loai }}</td>
                    <td>{{ $p->bac_sis_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.phong.edit',$p) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                        <form action="{{ route('admin.phong.destroy',$p) }}" method="post" class="d-inline" onsubmit="return confirm('Xóa phòng?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Chưa có phòng</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $phongs->links() }}</div>
</div>
@endsection