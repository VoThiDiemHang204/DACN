@extends('layouts.admin')

@section('content')
<h1>Sửa Danh mục</h1>
<form action="{{ route('admin.danhmuc.update', $danhmuc) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Tên</label>
        <input type="text" name="name" value="{{ old('name', $danhmuc->name) }}">
        @error('name')<div style="color:red">{{ $message }}</div>@enderror
    </div>
    <div>
        <label>Meta title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $danhmuc->meta_title) }}">
    </div>
    <div>
        <label>Meta description</label>
        <textarea name="meta_description" rows="3">{{ old('meta_description', $danhmuc->meta_description) }}</textarea>
    </div>
    <div>
        <label>Mô tả</label>
        <textarea name="description" rows="5">{{ old('description', $danhmuc->description) }}</textarea>
    </div>
    <button type="submit">Cập nhật</button>
    <a href="{{ route('admin.danhmuc.index') }}">Hủy</a>
</form>
@endsection
