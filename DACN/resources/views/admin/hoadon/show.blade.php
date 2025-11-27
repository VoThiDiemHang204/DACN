@extends('layouts.app')

@section('content')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hóa đơn #{{ $hoaDon->id }}</h2>
    </x-slot>

    <div class="container py-6">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <strong>Lịch hẹn:</strong> #{{ $hoaDon->lich_hen_id }}<br>
            <strong>Bệnh nhân:</strong> {{ optional($hoaDon->user)->name ?? ('#'.$hoaDon->user_id) }}<br>
            <strong>Tổng tiền:</strong> {{ number_format($hoaDon->tong_tien, 0, ',', '.') }} đ<br>
            <strong>Trạng thái:</strong> {{ $hoaDon->trang_thai }}<br>
            <strong>Phương thức:</strong> {{ $hoaDon->phuong_thuc ?? '-' }}<br>
            <strong>Ghi chú:</strong> {{ $hoaDon->ghi_chu ?? '-' }}
        </div>

        <h4>Thanh toán</h4>
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Provider</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th>Mã giao dịch</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hoaDon->thanhToans as $tt)
                <tr>
                    <td>{{ $tt->id }}</td>
                    <td>{{ strtoupper($tt->provider) }}</td>
                    <td>{{ number_format($tt->so_tien, 0, ',', '.') }} đ</td>
                    <td>{{ $tt->trang_thai }}</td>
                    <td>{{ $tt->transaction_ref ?? '-' }}</td>
                    <td>{{ $tt->paid_at ?? $tt->created_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">Chưa có thanh toán</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-6">
                <h5>Thu tiền mặt nhanh</h5>
                <form method="POST" action="{{ route('admin.hoadon.cash_collect', $hoaDon) }}" class="row g-2">
                    @csrf
                    <div class="col-auto">
                        <input type="number" name="so_tien" class="form-control" placeholder="Số tiền (đ)" value="{{ (int) $hoaDon->tong_tien }}" min="0" required>
                    </div>
                    <div class="col-auto">
                        <input type="text" name="ghi_chu" class="form-control" placeholder="Ghi chú (tuỳ chọn)">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-success">Xác nhận thanh toán</button>
                    </div>
                </form>
            </div>
            <div class="col-md-6">
                <h5>Thanh toán Online</h5>
                <form method="POST" action="{{ route('vnpay.create') }}">
                    @csrf
                    <!-- Truyền mã hóa đơn và số tiền cần thanh toán -->
                    <input type="hidden" name="hoa_don_id" value="{{ $hoaDon->id }}">
                    <input type="hidden" name="amount" value="{{ $hoaDon->tong_tien }}">
                    <button type="submit" class="btn btn-primary" {{ $hoaDon->tong_tien == 0 ? 'disabled' : '' }}>
                        Thanh toán qua VNPay
                    </button>
                </form>

                <form method="POST" action="{{ route('momo.create') }}" class="mt-2">
                    @csrf
                    <input type="hidden" name="hoa_don_id" value="{{ $hoaDon->id }}">
                    <input type="hidden" name="amount" value="{{ $hoaDon->tong_tien }}">
                    <button type="submit" class="btn btn-danger" {{ $hoaDon->tong_tien == 0 ? 'disabled' : '' }}>
                        Thanh toán qua MoMo
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-3">
            <a class="btn btn-secondary" href="{{ route('admin.hoadon.index') }}">Quay lại danh sách</a>
            <a class="btn btn-outline-dark" href="{{ route('admin.hoadon.receipt', $hoaDon) }}">Tải biên lai (PDF)</a>
            <a class="btn btn-outline-info" href="{{ route('admin.hoadon.payment_logs', $hoaDon) }}">
                <i class="bi bi-clock-history"></i> Xem Payment Logs
            </a>
        </div>
    </div>
</x-app-layout>
@endsection