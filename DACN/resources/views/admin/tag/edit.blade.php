@extends('layouts.admin')

@section('content')
<h1>Sửa Thẻ</h1>
<form action="{{ route('admin.tag.update', $tag) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Tên</label>
        <input type="text" name="name" value="{{ old('name', $tag->name) }}">
        @error('name')<div style="color:red">{{ $message }}</div>@enderror
    </div>
    <button type="submit">Cập nhật</button>
    <a href="{{ route('admin.tag.index') }}">Hủy</a>
</form>
@endsection
