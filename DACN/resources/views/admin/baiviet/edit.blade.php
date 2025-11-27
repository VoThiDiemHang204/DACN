@extends('layouts.admin')

@section('content')
<h1>Sửa Bài viết</h1>

<form action="{{ route('admin.baiviet.update', $baiviet) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Tiêu đề</label>
        <input type="text" name="title" value="{{ old('title', $baiviet->title) }}">
        @error('title')<div style="color:red">{{ $message }}</div>@enderror
    </div>
    <div>
        <label>Danh mục</label>
        <select name="danh_muc_id">
            <option value="">-- Không --</option>
            @foreach($danhMucs as $dm)
                <option value="{{ $dm->id }}" @selected(old('danh_muc_id', $baiviet->danh_muc_id)==$dm->id)>{{ $dm->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Tóm tắt</label>
        <input type="text" name="excerpt" value="{{ old('excerpt', $baiviet->excerpt) }}">
    </div>
    <div>
        <label>Nội dung</label>
        <textarea name="content" rows="10">{{ old('content', $baiviet->content) }}</textarea>
        @error('content')<div style="color:red">{{ $message }}</div>@enderror
    </div>
    <div>
        <label>Trạng thái</label>
        <select name="status">
            <option value="draft" @selected(old('status', $baiviet->status)=='draft')>Nháp</option>
            <option value="published" @selected(old('status', $baiviet->status)=='published')>Xuất bản</option>
        </select>
    </div>
    <div>
        <label>Ngày xuất bản</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($baiviet->published_at)->format('Y-m-d\TH:i')) }}">
    </div>
    <div>
        <label>Meta title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $baiviet->meta_title) }}">
    </div>
    <div>
        <label>Meta description</label>
        <textarea name="meta_description" rows="3">{{ old('meta_description', $baiviet->meta_description) }}</textarea>
    </div>
    <div>
        <label>Thumbnail (URL)</label>
        <input type="text" name="thumbnail" value="{{ old('thumbnail', $baiviet->thumbnail) }}">
    </div>
    <div>
        <label>Thẻ</label>
        <select name="tags[]" multiple size="6">
            @php($selected = $baiviet->tags->pluck('id')->all())
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}" @selected(in_array($tag->id, old('tags', $selected)))>{{ $tag->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit">Cập nhật</button>
    <a href="{{ route('admin.baiviet.index') }}">Hủy</a>
</form>
@endsection
