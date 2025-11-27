{{-- 
    Parent: resources/views/admin/hoadon/
    Child: payment_logs.blade.php
    Purpose: Hiển thị audit trail (payment logs) cho hóa đơn
--}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                Payment Logs - Hóa đơn #{{ $hoaDon->id }}
            </h2>
            <a href="{{ route('admin.hoadon.show', $hoaDon) }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Lịch sử giao dịch thanh toán</h5>
                <small class="text-muted">Ghi lại tất cả request/response từ VNPay, MoMo</small>
            </div>

            <div class="card-body">
                @if($logs->isEmpty())
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Chưa có log thanh toán nào cho hóa đơn này.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px">ID</th>
                                    <th style="width: 100px">Provider</th>
                                    <th style="width: 100px">Event Type</th>
                                    <th style="width: 150px">Transaction Ref</th>
                                    <th style="width: 100px">Result Code</th>
                                    <th>Result Message</th>
                                    <th style="width: 120px">IP Address</th>
                                    <th style="width: 180px">Timestamp</th>
                                    <th style="width: 100px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                    <tr>
                                        <td>{{ $log->id }}</td>
                                        <td>
                                            <span class="badge bg-{{ $log->provider == 'VNPAY' ? 'primary' : 'success' }}">
                                                {{ $log->provider }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($log->event_type == 'request')
                                                <span class="badge bg-info">Request</span>
                                            @elseif($log->event_type == 'return')
                                                <span class="badge bg-warning">Return</span>
                                            @elseif($log->event_type == 'ipn')
                                                <span class="badge bg-dark">IPN</span>
                                            @endif
                                        </td>
                                        <td>
                                            <code class="small">{{ $log->transaction_ref ?? '-' }}</code>
                                        </td>
                                        <td>
                                            @if($log->result_code)
                                                <span class="badge bg-{{ $log->result_code == '00' || $log->result_code == '0' ? 'success' : 'danger' }}">
                                                    {{ $log->result_code }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $log->result_message ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <code class="small">{{ $log->ip_address ?? '-' }}</code>
                                        </td>
                                        <td>
                                            <small>{{ $log->created_at->format('d/m/Y H:i:s') }}</small>
                                        </td>
                                        <td>
                                            <button 
                                                type="button" 
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#payloadModal{{ $log->id }}"
                                            >
                                                <i class="bi bi-code-square"></i> Payload
                                            </button>
                                        </td>
                                    </tr>

                                    {{-- Modal hiển thị payload --}}
                                    <div class="modal fade" id="payloadModal{{ $log->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Payload - Log #{{ $log->id }} 
                                                        ({{ $log->event_type }})
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <pre class="bg-light p-3 rounded" style="max-height: 500px; overflow-y: auto;"><code>{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
