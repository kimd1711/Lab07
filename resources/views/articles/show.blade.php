@extends('layouts.app')
@section('title','Chi tiết bài viết')

@section('content')
<h2>Chi tiết bài viết #{{ $a['id'] }}</h2>
<p><strong>Tiêu đề:</strong> {{ $a['title'] }}</p>
<p><strong>Nội dung:</strong> {{ $a['body'] }}</p>

<x-button type="primary" onclick="window.location.href='{{ route('articles.index') }}'">
  Quay lại danh sách
</x-button>
@endsection
