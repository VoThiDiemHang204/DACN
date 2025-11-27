@extends('layouts.admin')

@section('content')
<h1>Thêm Thẻ</h1>
<form action="{{ route('admin.tag.store') }}" method="POST">
    @csrf
    <div>
        <label>Tên</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')<div style="color:red">{{ $message }}</div>@enderror
    </div>
    <button type="submit">Lưu</button>
    <a href="{{ route('admin.tag.index') }}">Hủy</a>
</form>
@endsection
