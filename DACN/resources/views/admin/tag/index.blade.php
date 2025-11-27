@extends('layouts.admin')

@section('content')
<h1>Thẻ</h1>
<a href="{{ route('admin.tag.create') }}">+ Thêm thẻ</a>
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
                <a href="{{ route('admin.tag.edit', $item) }}">Sửa</a>
                <form action="{{ route('admin.tag.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Xóa thẻ?')">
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
