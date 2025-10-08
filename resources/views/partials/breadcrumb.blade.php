@if(isset($breadcrumbs) && count($breadcrumbs))
  <nav style="margin-bottom:10px">
    @foreach($breadcrumbs as $label => $url)
      @if($loop->last || $url == '')
        <span>{{ $label }}</span>
      @else
        <a href="{{ $url }}">{{ $label }}</a> &raquo;
      @endif
    @endforeach
  </nav>
@endif
