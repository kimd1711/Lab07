<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Articles')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin:0; padding:0; background:#f9fafb; }
    .container { max-width: 960px; margin: 24px auto; padding: 0 16px; }
    .flash { padding: 10px; margin-bottom: 12px; border-radius: 6px; }
    .flash-success { background: #ECFDF5; color:#065F46; border:1px solid #A7F3D0; }
    .flash-error { background: #FEF2F2; color:#991B1B; border:1px solid #FECACA; }
    nav a { margin-right: 8px; text-decoration: none; color: #2563eb; }
    nav a:hover { text-decoration: underline; }
    table { border-collapse: collapse; width: 100%; margin-top: 12px; }
    th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
    th { background: #f3f4f6; }
    footer { margin-top: 20px; padding: 12px 0; text-align:center; font-size: 14px; color:#6b7280; }
  </style>
  @stack('styles')
</head>
<body>
  @include('partials.nav')

  <div class="container">

    {{-- Flash messages --}}
    @if(session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    {{-- Breadcrumb --}}
    @include('partials.breadcrumb')

    {{-- Nội dung trang --}}
    @yield('content')
  </div>

  @include('partials.footer')

  @stack('scripts')
</body>
</html>
