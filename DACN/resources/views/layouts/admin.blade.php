<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản trị Phòng khám</title>

    {{-- ============================
         🔥 BỔ SUNG: Bootstrap 5 + Icons + CSS
    ============================= --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: "Segoe UI", sans-serif;
        }

        nav {
            width: 250px;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #ddd;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        nav ul {
            list-style: none;
            padding: 0;
        }

        nav li {
            margin-bottom: 10px;
        }

        nav a {
            display: block;
            padding: 10px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        nav a:hover {
            background: #e9ecef;
        }

        main {
            margin-left: 270px;
            padding: 20px;
        }
    </style>

    @stack('meta')
</head>

<body>

    {{-- =============================
         🔥 Sidebar Admin cải tiến
    ============================== --}}
    <nav>
        <h5 class="fw-bold mb-3"><i class="fas fa-clinic-medical me-2"></i>Quản trị</h5>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line me-2"></i>Dashboard</a></li>

            <hr>

            <li><strong>Quản lý cơ bản</strong></li>
            <li><a href="{{ route('admin.bac-si.index') }}">👨‍⚕️ Quản lý Bác sĩ</a></li>
            <li><a href="{{ route('admin.nhanvien.index') }}">👥 Nhân viên</a></li>
            <li><a href="{{ route('admin.dich-vu.index') }}">🏥 Dịch vụ</a></li>
            <li><a href="{{ route('admin.chuyenkhoa.index') }}">🔬 Chuyên khoa</a></li>
            <li><a href="{{ route('admin.phong.index') }}">🚪 Phòng khám</a></li>

            <hr>

            <li><strong>Lịch & Hẹn</strong></li>
            <li><a href="{{ route('admin.lichhen.index') }}">📅 Lịch hẹn</a></li>
            <li><a href="{{ route('admin.calendar.index') }}">📆 Calendar</a></li>

            <hr>

            <li><strong>Bệnh án & Hóa đơn</strong></li>
            <li><a href="{{ route('admin.benhan.index') }}">📋 Bệnh án</a></li>
            <li><a href="{{ route('admin.hoadon.index') }}">💰 Hóa đơn</a></li>

            <hr>

            <li><strong>Quản lý kho</strong></li>
            <li><a href="{{ route('admin.thuoc.index') }}">💊 Thuốc</a></li>
            <li><a href="{{ route('admin.kho.index') }}">📦 Kho</a></li>
            <li><a href="{{ route('admin.kho.nhap.form') }}">📥 Nhập kho</a></li>
            <li><a href="{{ route('admin.kho.xuat.form') }}">📤 Xuất kho</a></li>
            <li><a href="{{ route('admin.kho.bao_cao') }}">📊 Báo cáo</a></li>
            <li><a href="{{ route('admin.ncc.index') }}">🏢 Nhà cung cấp</a></li>

            <hr>

            <li><strong>CMS</strong></li>
            <li><a href="{{ route('admin.baiviet.index') }}">📝 Bài viết</a></li>
            <li><a href="{{ route('admin.danhmuc.index') }}">📂 Danh mục</a></li>
            <li><a href="{{ route('admin.tag.index') }}">🏷️ Thẻ</a></li>

            <hr>

            <li><strong>Phân quyền</strong></li>
            <li><a href="{{ route('admin.users.index') }}">👤 Users</a></li>
            <li><a href="{{ route('admin.roles.index') }}">🎭 Vai trò</a></li>
            <li><a href="{{ route('admin.permissions.index') }}">🔐 Quyền</a></li>

            <hr>

            <li><strong>Tools</strong></li>
            <li><a href="{{ route('admin.tools.test-mail') }}">✉️ Test gởi mail</a></li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- ============================
         🔥 BỔ SUNG: JS Bootstrap 5
    ============================= --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
