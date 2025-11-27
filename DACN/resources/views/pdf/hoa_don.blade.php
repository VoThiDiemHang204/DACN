<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Biên lai #{{ $hoaDon->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
        }

        .text-right {
            text-align: right;
        }

        .mb-2 {
            margin-bottom: 10px;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            padding: 6px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <h2>Biên lai thanh toán #{{ $hoaDon->id }}</h2>
    <p class="mb-2">Bệnh nhân: {{ optional($hoaDon->user)->name ?? ('#'.$hoaDon->user_id) }}</p>
    <p class="mb-2">Lịch hẹn: #{{ $hoaDon->lich_hen_id }}</p>
    <p class="mb-4">Trạng thái: {{ $hoaDon->trang_thai }} | Phương thức: {{ $hoaDon->phuong_thuc ?? '-' }}</p>

    <table class="mb-4">
        <thead>
            <tr>
                <th>Nội dung</th>
                <th class="text-right">Số tiền (đ)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Dịch vụ: {{ optional(optional($hoaDon->lichHen)->dichVu)->ten ?? 'Khám chữa bệnh' }}</td>
                <td class="text-right">{{ number_format($hoaDon->tong_tien, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th>Tổng cộng</th>
                <th class="text-right">{{ number_format($hoaDon->tong_tien, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <p>Ngày lập: {{ now()->format('d/m/Y H:i') }}</p>
</body>

</html>