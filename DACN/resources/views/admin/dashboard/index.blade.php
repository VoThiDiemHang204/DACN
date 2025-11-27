@extends('layouts.app')

@section('content')
{{-- Bỏ <x-app-layout> --}}

<div class="min-h-screen bg-gray-100">
    {{-- Header --}}
    <header class="bg-white shadow">
        <div class="container-fluid py-3 px-4">
            <h2 class="text-xl font-semibold text-gray-800">
                <i class="bi bi-graph-up-arrow me-2"></i>Báo cáo & Thống kê
            </h2>
            @if(session('status'))
                <div class="alert alert-success mt-3" role="alert">
                    {{ session('status') }}
                </div>
            @endif
        </div>
    </header>

    {{-- Main Content --}}
    <main class="py-4">
        <div class="container-fluid px-4">
            {{-- Quick Date Filters --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <form id="rangeForm" class="row g-3 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small">Từ ngày</label>
                                    <input type="date" name="from" class="form-control" value="{{ $summary['from'] }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small">Đến ngày</label>
                                    <input type="date" name="to" class="form-control" value="{{ $summary['to'] }}">
                                </div>
                                <div class="col-md-6 d-flex align-items-end justify-content-between flex-wrap gap-2">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-range="7">7 ngày
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-range="30">30
                                            ngày</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-range="90">3
                                            tháng</button>
                                    </div>
                                    <button class="btn btn-primary ms-2" type="submit">
                                        <i class="bi bi-funnel me-1"></i>Lọc
                                    </button>

                                    <!-- Nút thủ công: Gửi nhắc lịch ngày mai -->
                                    <form action="{{ route('admin.tools.reminders.tomorrow') }}" method="POST" class="ms-auto">
                                        @csrf
                                        <input type="hidden" name="force" value="1">
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <i class="bi bi-bell me-1"></i>Gửi nhắc lịch ngày mai
                                        </button>
                                    </form>

                                    <!-- Nút thủ công: Gửi nhắc lịch 3 giờ tới -->
                                    <form action="{{ route('admin.tools.reminders.next3h') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="force" value="1">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-bell-fill me-1"></i>Gửi nhắc lịch 3 giờ tới
                                        </button>
                                    </form>
                                    
                                    <!-- Link đến trang test mail -->
                                    <a href="{{ route('admin.tools.test-mail') }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-envelope-check me-1"></i>Test gửi Mail
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KPI Cards --}}
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-lg bg-primary bg-opacity-10 text-primary rounded-3">
                                        <i class="bi bi-calendar-check fs-3"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1 small">Tổng lịch hẹn</h6>
                                    <h3 class="mb-0 fw-bold">{{ number_format($summary['appointments']) }}</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up"></i> +12% so với tháng trước</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-lg bg-success bg-opacity-10 text-success rounded-3">
                                        <i class="bi bi-currency-dollar fs-3"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1 small">Doanh thu</h6>
                                    <h3 class="mb-0 fw-bold">{{ number_format($summary['revenue'], 0, ',', '.') }}đ</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up"></i> +8% so với tháng trước</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-lg bg-info bg-opacity-10 text-info rounded-3">
                                        <i class="bi bi-receipt fs-3"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1 small">Hóa đơn đã thanh toán</h6>
                                    <h3 class="mb-0 fw-bold">{{ number_format($summary['paid_invoices']) }}</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up"></i> +5% so với tháng trước</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Row 1 --}}
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0 fw-semibold">
                                    <i class="bi bi-pie-chart text-primary me-2"></i>Lịch hẹn theo trạng thái
                                </h5>
                                <div class="spinner-border spinner-border-sm text-primary d-none" id="statusLoader"></div>
                            </div>
                            <canvas id="statusChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0 fw-semibold">
                                    <i class="bi bi-graph-up text-primary me-2"></i>Lịch hẹn theo ngày
                                </h5>
                                <div class="spinner-border spinner-border-sm text-primary d-none" id="dailyLoader"></div>
                            </div>
                            <canvas id="dailyChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Row 2 --}}
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0 fw-semibold">
                                    <i class="bi bi-bar-chart text-success me-2"></i>Doanh thu theo dịch vụ
                                </h5>
                                <div class="spinner-border spinner-border-sm text-primary d-none" id="serviceLoader"></div>
                            </div>
                            <canvas id="serviceChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0 fw-semibold">
                                    <i class="bi bi-person-badge text-info me-2"></i>Doanh thu theo bác sĩ
                                </h5>
                                <div class="spinner-border spinner-border-sm text-primary d-none" id="doctorLoader"></div>
                            </div>
                            <canvas id="doctorChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Chart Row 3 --}}
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0 fw-semibold">
                                    <i class="bi bi-credit-card text-warning me-2"></i>Doanh thu theo cổng thanh toán
                                </h5>
                                <div class="spinner-border spinner-border-sm text-primary d-none" id="gatewayLoader"></div>
                            </div>
                            <canvas id="gatewayChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .avatar {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border-radius: 12px;
    }

    .form-control,
    .btn {
        border-radius: 8px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    (function() {
        const form = document.getElementById('rangeForm');
        const fromInput = form.querySelector('[name="from"]');
        const toInput = form.querySelector('[name="to"]');

        // Quick date range buttons
        document.querySelectorAll('[data-range]').forEach(btn => {
            btn.addEventListener('click', function() {
                const days = parseInt(this.dataset.range);
                const to = new Date();
                const from = new Date();
                from.setDate(from.getDate() - days);

                toInput.value = to.toISOString().split('T')[0];
                fromInput.value = from.toISOString().split('T')[0];
                form.dispatchEvent(new Event('submit'));
            });
        });

        const qs = () => {
            const fd = new FormData(form);
            return '?' + new URLSearchParams(fd).toString();
        };

        const showLoader = (id) => document.getElementById(id).classList.remove('d-none');
        const hideLoader = (id) => document.getElementById(id).classList.add('d-none');

        const colors = {
            primary: '#0d6efd',
            success: '#198754',
            info: '#0dcaf0',
            warning: '#ffc107',
            danger: '#dc3545',
            purple: '#6f42c1',
            pink: '#d63384',
            orange: '#fd7e14'
        };

        const chartColors = [colors.primary, colors.success, colors.info, colors.warning, colors.danger, colors.purple, colors.pink, colors.orange];

        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        }
                    }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeInOutQuart'
            }
        };

        const ctxStatus = new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: chartColors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                ...defaultOptions,
                cutout: '60%'
            }
        });

        const ctxDaily = new Chart(document.getElementById('dailyChart'), {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Lịch hẹn',
                    data: [],
                    borderColor: colors.primary,
                    backgroundColor: colors.primary + '20',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: defaultOptions
        });

        const ctxService = new Chart(document.getElementById('serviceChart'), {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Doanh thu (đ)',
                    data: [],
                    backgroundColor: colors.success,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                ...defaultOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => v.toLocaleString('vi-VN') + 'đ'
                        }
                    }
                }
            }
        });

        const ctxDoctor = new Chart(document.getElementById('doctorChart'), {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Doanh thu (đ)',
                    data: [],
                    backgroundColor: colors.info,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                ...defaultOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => v.toLocaleString('vi-VN') + 'đ'
                        }
                    }
                }
            }
        });

        const ctxGateway = new Chart(document.getElementById('gatewayChart'), {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Doanh thu (đ)',
                    data: [],
                    backgroundColor: colors.warning,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                ...defaultOptions,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => v.toLocaleString('vi-VN') + 'đ'
                        }
                    }
                }
            }
        });

        async function loadAll() {
            const loaders = ['statusLoader', 'dailyLoader', 'serviceLoader', 'doctorLoader', 'gatewayLoader'];
            loaders.forEach(showLoader);

            try {
                const [statusData, dailyData, serviceData, doctorData, gatewayData] = await Promise.all([
                    fetch('{{ route("admin.reports.appointments.status") }}' + qs()).then(r => r.json()),
                    fetch('{{ route("admin.reports.appointments.daily") }}' + qs()).then(r => r.json()),
                    fetch('{{ route("admin.reports.revenue.service") }}' + qs()).then(r => r.json()),
                    fetch('{{ route("admin.reports.revenue.doctor") }}' + qs()).then(r => r.json()),
                    fetch('{{ route("admin.reports.revenue.gateway") }}' + qs()).then(r => r.json()),
                ]);

                // Update status chart
                ctxStatus.data.labels = Object.keys(statusData);
                ctxStatus.data.datasets[0].data = Object.values(statusData);
                ctxStatus.update();
                hideLoader('statusLoader');

                // Update daily chart
                ctxDaily.data.labels = Object.keys(dailyData);
                ctxDaily.data.datasets[0].data = Object.values(dailyData);
                ctxDaily.update();
                hideLoader('dailyLoader');

                // Update service chart
                ctxService.data.labels = serviceData.map(r => r.label);
                ctxService.data.datasets[0].data = serviceData.map(r => r.total);
                ctxService.update();
                hideLoader('serviceLoader');

                // Update doctor chart
                ctxDoctor.data.labels = doctorData.map(r => r.label);
                ctxDoctor.data.datasets[0].data = doctorData.map(r => r.total);
                ctxDoctor.update();
                hideLoader('doctorLoader');

                // Update gateway chart
                ctxGateway.data.labels = gatewayData.map(r => r.label);
                ctxGateway.data.datasets[0].data = gatewayData.map(r => r.total);
                ctxGateway.update();
                hideLoader('gatewayLoader');

            } catch (error) {
                console.error('Error loading charts:', error);
                loaders.forEach(hideLoader);
                alert('Không thể tải dữ liệu biểu đồ. Vui lòng thử lại!');
            }
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            loadAll();
        });

        loadAll();
    })();
</script>
@endpush
@endsection