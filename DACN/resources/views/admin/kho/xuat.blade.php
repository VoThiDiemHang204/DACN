@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-3">Phiếu xuất kho</h3>
    <form method="post" action="{{ route('admin.kho.xuat.store') }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-sm-3">
                <label class="form-label">Ngày xuất</label>
                <input type="date" name="ngay_xuat" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-sm-5">
                <label class="form-label">Đối tượng / Khách hàng</label>
                <input type="text" name="doi_tuong" class="form-control" placeholder="Tên khách hàng / ghi chú">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered" id="items">
                <thead class="table-light">
                    <tr>
                        <th style="width:30%">Thuốc</th>
                        <th>SL</th>
                        <th>Đơn giá xuất</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button type="button" class="btn btn-sm btn-secondary" id="add-row">Thêm dòng</button>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary">Lưu phiếu xuất</button>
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
        if (e.target.classList.contains('del')) e.target.closest('tr').remove();
    });
    // Khởi tạo 1 dòng mặc định
    tbody.insertAdjacentHTML('beforeend', row(i++));
</script>
@endsection