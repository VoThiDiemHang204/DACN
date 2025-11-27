@extends('layouts.admin')

@section('content')
<h1>Danh sách Bài viết</h1>
<a href="{{ route('admin.baiviet.create') }}">+ Thêm bài viết</a>

@if(session('success'))
    <div style="color: green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Danh mục</th>
            <th>Trạng thái</th>
            <th>Ngày xuất bản</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>{{ $post->title }}</td>
            <td>{{ optional($post->danhMuc)->name }}</td>
            <td>{{ $post->status }}</td>
            <td>{{ optional($post->published_at)->format('d/m/Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.baiviet.edit', $post) }}">Sửa</a>
                <form action="{{ route('admin.baiviet.destroy', $post) }}" method="POST" style="display:inline" onsubmit="return confirm('Xóa bài viết?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $posts->links() }}
@endsection
