@extends('layouts.app')
@section('title','Sửa bài viết')

@section('content')
<h2>Sửa bài viết #{{ $article['id'] }}</h2>

{{-- Hiển thị thông báo nếu có --}}
@if(session('success'))
  <div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:10px;border-radius:4px;">
      {{ session('success') }}
  </div>
@endif

<form action="{{ route('articles.update',$article['id']) }}" method="POST">
  @csrf
  @method('PUT')

  {{-- Tiêu đề --}}
  <x-input name="title" label="Tiêu đề" :value="old('title', $article['title'])" />

  {{-- Nội dung --}}
  <label style="display:block;margin:8px 0 4px">Nội dung</label>
  <textarea name="body" rows="6"
    style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body',$article['body']) }}</textarea>
  @error('body')
    <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
  @enderror

  {{-- Nút cập nhật --}}
  <x-button type="success" style="margin-top:10px">Cập nhật</x-button>
</form>
@endsection
