@extends('layouts.app')
@section('title','Danh sách bài viết')

@section('content')
<h2>Danh sách bài viết</h2>
<table border="1" cellpadding="5" cellspacing="0">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tiêu đề</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    @forelse($articles as $a)
      <tr>
        <td>{{ $a['id'] }}</td>
        <td>{{ $a['title'] }}</td>
        <td>
          <x-button type="primary" onclick="window.location.href='{{ route('articles.show',$a['id']) }}'">
            Xem
          </x-button>

          <x-button type="success" onclick="window.location.href='{{ route('articles.edit',$a['id']) }}'">
            Sửa
          </x-button>

          <form action="{{ route('articles.destroy',$a['id']) }}" 
                method="POST" 
                style="display:inline"
                onsubmit="return confirm('Bạn có chắc chắn muốn xoá bài viết này?');">
              @csrf
              @method('DELETE')
              <x-button type="danger">Xoá</x-button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="3">Chưa có bài viết.</td>
      </tr>
    @endforelse
  </tbody>
</table>

@push('scripts')
<script>
  console.log('Articles index loaded');
</script>
@endpush
@endsection
