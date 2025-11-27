@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Kê đơn cho bệnh án #{{ $benhAn->id }}</h4>

    <form method="POST" action="{{ route('benhan.donthuoc.store', $benhAn) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Ghi chú đơn</label>
            <input name="ghi_chu" class="form-control" placeholder="Ghi chú (tuỳ chọn)">
        </div>

        <div id="items">
            <div class="card mb-2 item-row">
                <div class="card-body row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Thuốc</label>
                        <select class="form-select" name="items[0][thuoc_id]" required>
                            <option value="">-- Chọn thuốc --</option>
                            @foreach($thuocs as $t)
                            <option value="{{ $t->id }}">{{ $t->ten }} {{ $t->ham_luong ? '(' . $t->ham_luong . ')' : '' }} - {{ $t->don_vi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Số lượng</label>
                        <input type="number" class="form-control" name="items[0][so_luong]" value="1" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Liều dùng</label>
                        <input class="form-control" name="items[0][lieu_dung]" placeholder="1 viên x 2 lần/ngày">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Cách dùng</label>
                        <input class="form-control" name="items[0][cach_dung]" placeholder="Sau ăn">
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <button type="button" id="btn-add-row" class="btn btn-outline-secondary">+ Thêm thuốc</button>
        </div>

        <button class="btn btn-primary">Lưu đơn thuốc</button>
        <a class="btn btn-secondary" href="{{ route($role . '.benhan.show', $benhAn) }}">Hủy</a>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const items = document.getElementById('items');
        const btn = document.getElementById('btn-add-row');
        let idx = 1;

        btn.addEventListener('click', function() {
            const tpl = document.querySelector('.item-row').cloneNode(true);
            tpl.querySelectorAll('select, input').forEach(el => {
                el.name = el.name.replace('[0]', '[' + idx + ']');
                if (el.tagName === 'INPUT') el.value = el.type === 'number' ? 1 : '';
                if (el.tagName === 'SELECT') el.selectedIndex = 0;
            });
            items.appendChild(tpl);
            idx++;
        });
    });
</script>
@endpush

@php($role = $role ?? (request()->routeIs('admin.*') ? 'admin' : (request()->routeIs('doctor.*') ? 'doctor' : 'patient')))