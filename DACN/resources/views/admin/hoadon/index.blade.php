<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Hóa đơn</h2>
    </x-slot>

    <div class="container py-6">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <table class="table-bordered table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Lịch hẹn</th>
                            <th>Bệnh nhân</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Phương thức</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                            <tr>
                                <td>{{ $it->id }}</td>
                                <td>#{{ $it->lich_hen_id }}</td>
                                <td>{{ optional($it->user)->name ?? '#' . $it->user_id }}</td>
                                <td>{{ number_format($it->tong_tien, 0, ',', '.') }} đ</td>
                                <td>{{ $it->trang_thai }}</td>
                                <td>{{ $it->phuong_thuc ?? '-' }}</td>
                                <td><a class="btn btn-sm btn-primary"
                                       href="{{ route('admin.hoadon.show', $it) }}">Xem</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">Chưa có hóa đơn</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
