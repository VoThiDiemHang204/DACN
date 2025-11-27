@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Lịch sử thay đổi: {{ $nhanvien->ho_ten }}</h4>
        <a href="{{ route('admin.nhanvien.show', $nhanvien) }}" class="btn btn-sm btn-secondary">← Quay lại</a>
    </div>

    @if($audits->isEmpty())
        <div class="alert alert-info">Chưa có thay đổi nào được ghi nhận.</div>
    @else
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th style="width:15%">Thời gian</th>
                    <th style="width:15%">Người thực hiện</th>
                    <th style="width:10%">Hành động</th>
                    <th>Chi tiết thay đổi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($audits as $audit)
                <tr>
                    <td>{{ $audit->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $audit->user ? $audit->user->name : 'Hệ thống' }}</td>
                    <td>
                        @if($audit->action === 'created')
                            <span class="badge bg-success">Tạo mới</span>
                        @elseif($audit->action === 'updated')
                            <span class="badge bg-warning">Cập nhật</span>
                        @elseif($audit->action === 'deleted')
                            <span class="badge bg-danger">Xóa</span>
                        @endif
                    </td>
                    <td>
                        @if($audit->action === 'created')
                            <small class="text-muted">Tạo nhân viên mới</small>
                        @elseif($audit->action === 'deleted')
                            <small class="text-muted">Đã xóa nhân viên</small>
                        @elseif($audit->action === 'updated' && $audit->old_data && $audit->new_data)
                            <div class="small">
                                @foreach($audit->new_data as $key => $newValue)
                                    @php
                                        $oldValue = $audit->old_data[$key] ?? null;
                                        $displayKey = ucfirst(str_replace('_', ' ', $key));
                                    @endphp
                                    @if($oldValue !== $newValue)
                                        <div class="mb-1">
                                            <strong>{{ $displayKey }}:</strong>
                                            <span class="text-danger text-decoration-line-through">{{ $oldValue ?? '(trống)' }}</span>
                                            →
                                            <span class="text-success">{{ $newValue ?? '(trống)' }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $audits->links() }}
    @endif
</div>
@endsection
