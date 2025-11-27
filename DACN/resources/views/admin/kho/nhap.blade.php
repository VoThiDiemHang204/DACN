@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Phiếu nhập kho</h3>
    <form method="post" action="{{ route('admin.kho.nhap.store') }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-sm-3">
                <label class="form-label">Ngày nhập</label>
                <input type="date" name="ngay_nhap" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-sm-5">
                <label class="form-label">Nhà cung cấp</label>
                <select name="nha_cung_cap_id" class="form-select">
                    <option value="">-- Chọn --</option>
                    @foreach($nccs as $n)
                    <option value="{{ $n->id }}">{{ $n->ten }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered" id="items">
                <thead class="table-light">
                    <tr>
                        <th style="width:30%">Thuốc</th>
                        <th>Lô</th>
                        <th>HSD</th>
                        <th>SL</th>
                        <th>Đơn giá</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button type="button" class="btn btn-sm btn-secondary" id="add-row">Thêm dòng</button>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary">Lưu phiếu nhập</button>
            <a href="{{ route('admin.kho.index') }}" class="btn btn-link">Hủy</a>
        </div>
    </form>
</div>

@php
$drugOptions = $thuocs->map(function($t){
return ['id' => $t->id, 'ten' => $t->ten];
})->values()->toArray();
@endphp

<script type="application/json" id="drugs-data">
    @json($drugOptions)
</script>

<script>
    const drugs = JSON.parse(document.getElementById('drugs-data').textContent);

    function row(idx) {
        const options = drugs.map(d => `<option value="${d.id}">${d.ten}</option>`).join('');
        return `<tr>
      <td><select name="items[${idx}][thuoc_id]" class="form-select">${options}</select></td>
      <td><input class="form-control" name="items[${idx}][ma_lo]"></td>
      <td><input type="date" class="form-control" name="items[${idx}][han_su_dung]"></td>
      <td><input type="number" min="1" class="form-control" name="items[${idx}][so_luong]" value="1"></td>
      <td><input type="number" step="0.01" min="0" class="form-control" name="items[${idx}][don_gia]" value="0"></td>
      <td><button type="button" class="btn btn-sm btn-outline-danger del">X</button></td>
    </tr>`;
    }
    let i = 0;
    const tbody = document.querySelector('#items tbody');
    document.getElementById('add-row').addEventListener('click', () => {
        tbody.insertAdjacentHTML('beforeend', row(i++));
    });
    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('del')) e.target.closest('tr').remove()
    });
    // Khởi tạo 1 dòng
    tbody.insertAdjacentHTML('beforeend', row(i++));
</script>
@endsection