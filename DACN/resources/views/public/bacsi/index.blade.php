@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Danh sách bác sĩ</h2>
    
    <div class="row">
        @forelse($bacSis as $bacSi)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($bacSi->user && $bacSi->user->avatar)
                        <img src="{{ asset('storage/' . $bacSi->user->avatar) }}" class="card-img-top" alt="{{ $bacSi->ho_ten }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $bacSi->ho_ten }}</h5>
                        <p class="card-text">
                            <strong>Chuyên khoa:</strong> {{ $bacSi->chuyen_khoa ?? 'Chưa cập nhật' }}<br>
                            
                            @if(isset($bacSi->kinh_nghiem) && $bacSi->kinh_nghiem > 0)
                                <strong>Kinh nghiệm:</strong> {{ $bacSi->kinh_nghiem }} năm<br>
                            @endif
                            
                            @if($bacSi->so_dien_thoai)
                                <strong>SĐT:</strong> {{ $bacSi->so_dien_thoai }}<br>
                            @endif
                            
                            @if($bacSi->mo_ta)
                                <small class="text-muted">{{ Str::limit($bacSi->mo_ta, 100) }}</small>
                            @endif
                        </p>
                        @auth
                            <a href="{{ route('lichhen.create', $bacSi->id) }}" class="btn btn-primary w-100">
                                <i class="fas fa-calendar-plus"></i> Đặt lịch khám
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập để đặt lịch
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <p class="mb-0">Hiện chưa có bác sĩ nào trong hệ thống.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection