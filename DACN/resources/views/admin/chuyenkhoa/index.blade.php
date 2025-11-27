@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Quản lý Chuyên khoa</h3>
    <div class="mb-3">
        <a href="{{ route('admin.chuyenkhoa.create') }}" class="btn btn-sm btn-primary">Thêm chuyên khoa</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Tên</th>
                    <th>Slug</th>
                    <th>Số bác sĩ</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($khoas as $k)
                <tr>
                    <td>{{ $k->ten }}</td>
                    <td>{{ $k->slug }}</td>
                    <td>{{ $k->bac_sis_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.chuyenkhoa.edit',$k) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                        <form action="{{ route('admin.chuyenkhoa.destroy',$k) }}" method="post" class="d-inline" onsubmit="return confirm('Xóa chuyên khoa?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Chưa có chuyên khoa</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $khoas->links() }}</div>
</div>
@endsection