<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lịch hẹn đã bị hủy</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f44336; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
        .info-row { margin: 10px 0; }
        .label { font-weight: bold; display: inline-block; width: 150px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✗ Lịch hẹn đã bị hủy</h2>
        </div>
        <div class="content">
            <p>Xin chào <strong>{{ $lichHen->user->name ?? 'Bệnh nhân' }}</strong>,</p>
            
            <p>Rất tiếc, lịch hẹn của bạn đã bị hủy.</p>

            <div class="info-row">
                <span class="label">Mã lịch hẹn:</span> #{{ $lichHen->id }}
            </div>
            <div class="info-row">
                <span class="label">Bác sĩ:</span> {{ $lichHen->bacSi->ho_ten ?? '-' }}
            </div>
            <div class="info-row">
                <span class="label">Dịch vụ:</span> {{ $lichHen->dichVu->ten_dich_vu ?? '-' }}
            </div>
            <div class="info-row">
                <span class="label">Ngày hẹn:</span> {{ \Carbon\Carbon::parse($lichHen->ngay_hen)->format('d/m/Y') }}
            </div>
            <div class="info-row">
                <span class="label">Giờ hẹn:</span> {{ $lichHen->thoi_gian_hen }}
            </div>
            
            @if($reason)
                <div class="info-row">
                    <span class="label">Lý do:</span> {{ $reason }}
                </div>
            @endif

            <p style="margin-top: 20px;">Nếu cần đặt lại lịch hẹn, vui lòng truy cập hệ thống để tạo lịch mới.</p>
        </div>
        <div class="footer">
            <p>Đây là email tự động, vui lòng không trả lời.</p>
        </div>
    </div>
</body>
</html>
