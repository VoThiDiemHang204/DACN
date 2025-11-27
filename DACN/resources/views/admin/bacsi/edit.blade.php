@extends('layouts.admin')

@section('content')
    <div class="container-fluid py-4">

        <!-- ========================================
             🔥 BỔ SUNG: Header giao diện hiện đại
        ========================================= -->
        <div class="bg-white shadow-sm p-3 rounded mb-4 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold">
                <i class="fas fa-user-edit text-primary me-2"></i>
                Sửa thông tin Bác sĩ: {{ $bacSi->ho_ten }}
            </h4>

            <a href="{{ route('admin.bac-si.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
        <!-- ======================================== -->

        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg border-0">

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('admin.bac-si.update', $bacSi) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">

                                <!-- Họ tên -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Họ tên <span class="text-danger">*</span></label>
                                    <input type="text" name="ho_ten"
                                           class="form-control form-control-lg @error('ho_ten') is-invalid @enderror"
                                           value="{{ old('ho_ten', $bacSi->ho_ten) }}" required>
                                    @error('ho_ten')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email"
                                           class="form-control form-control-lg @error('email') is-invalid @enderror"
                                           value="{{ old('email', $bacSi->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Số điện thoại -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="text" name="so_dien_thoai"
                                           class="form-control form-control-lg @error('so_dien_thoai') is-invalid @enderror"
                                           value="{{ old('so_dien_thoai', $bacSi->so_dien_thoai) }}" required>
                                    @error('so_dien_thoai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Chuyên khoa -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Chuyên khoa <span class="text-danger">*</span></label>
                                    <input type="text" name="chuyen_khoa"
                                           class="form-control form-control-lg @error('chuyen_khoa') is-invalid @enderror"
                                           value="{{ old('chuyen_khoa', $bacSi->chuyen_khoa) }}" required>
                                    @error('chuyen_khoa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Số năm kinh nghiệm -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Số năm kinh nghiệm</label>
                                    <input type="number" name="kinh_nghiem"
                                           class="form-control form-control-lg @error('kinh_nghiem') is-invalid @enderror"
                                           value="{{ old('kinh_nghiem', $bacSi->kinh_nghiem ?? 0) }}"
                                           min="0" max="50">
                                    @error('kinh_nghiem')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Trạng thái -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Trạng thái <span class="text-danger">*</span></label>
                                    <select name="trang_thai"
                                            class="form-control form-control-lg @error('trang_thai') is-invalid @enderror"
                                            required>
                                        <option value="Đang hoạt động"
                                            @selected(old('trang_thai', $bacSi->trang_thai) == 'Đang hoạt động')>
                                            Đang hoạt động
                                        </option>
                                        <option value="Ngừng hoạt động"
                                            @selected(old('trang_thai', $bacSi->trang_thai) == 'Ngừng hoạt động')>
                                            Ngừng hoạt động
                                        </option>
                                    </select>
                                    @error('trang_thai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Địa chỉ -->
                                <div class="col-12">
                                    <label class="form-label fw-bold">Địa chỉ</label>
                                    <input type="text" name="dia_chi"
                                           class="form-control form-control-lg @error('dia_chi') is-invalid @enderror"
                                           value="{{ old('dia_chi', $bacSi->dia_chi) }}">
                                    @error('dia_chi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Mô tả -->
                                <div class="col-12">
                                    <label class="form-label fw-bold">Mô tả / Giới thiệu</label>
                                    <textarea name="mo_ta"
                                              class="form-control form-control-lg @error('mo_ta') is-invalid @enderror"
                                              rows="4">{{ old('mo_ta', $bacSi->mo_ta) }}</textarea>
                                    @error('mo_ta')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('admin.bac-si.index') }}" class="btn btn-light me-2">
                                    <i class="fas fa-times"></i> Hủy
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save"></i>
                                    Cập nhật
                                </button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ============================================
         🔥 BỔ SUNG: CSS đẹp + đồng nhất UI
    ============================================= -->
    <style>
        .form-label {
            font-size: 15px;
        }

        .form-control-lg {
            padding: 10px 14px;
            border-radius: 10px;
        }

        .card {
            border-radius: 14px;
        }

        textarea {
            resize: none;
        }
    </style>
@endsection
