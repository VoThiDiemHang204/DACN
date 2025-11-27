<p>Chào {{ optional($hoaDon->user)->name ?? 'bạn' }},</p>
<p>Thanh toán cho hóa đơn #{{ $hoaDon->id }} đã được xác nhận.</p>
<ul>
    <li>Số tiền: {{ number_format($hoaDon->tong_tien, 0, ',', '.') }} đ</li>
    <li>Phương thức: {{ $hoaDon->phuong_thuc }}</li>
    <li>Thời gian: {{ now() }}</li>
</ul>
<p>Trân trọng,</p>
<p>{{ config('app.name') }}</p>