@extends('layouts.admin')

@section('content')
<h1>Danh mục</h1>
<a href="{{ route('admin.danhmuc.create') }}">+ Thêm danh mục</a>
@if(session('success'))
    <div style="color: green">{{ session('success') }}</div>
@endif
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Slug</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->slug }}</td>
            <td>
                <a href="{{ route('admin.danhmuc.edit', $item) }}">Sửa</a>
                <form action="{{ route('admin.danhmuc.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Xóa danh mục?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $items->links() }}
@endsection
