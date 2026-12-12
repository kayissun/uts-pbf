<!doctype html>
<html lang="id" class="light-style layout-wide" dir="ltr"
  data-theme="theme-default" data-assets-path="/assets/" data-template="vertical-menu-template" data-style="light">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Penduduk') - Surat Desa</title>
  <link rel="icon" type="image/x-icon" href="/assets/img/favicon/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/vendor/fonts/remixicon/remixicon.css">
  <link rel="stylesheet" href="/assets/vendor/libs/node-waves/node-waves.css">
  <link rel="stylesheet" href="/assets/vendor/css/core.css">
  <link rel="stylesheet" href="/assets/vendor/css/theme-default.css">
  <link rel="stylesheet" href="/assets/css/demo.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('resident.home') }}">Surat Desa</a>
    <div class="navbar-nav">
      <a class="nav-link" href="{{ route('resident.home') }}">Home</a>
      <a class="nav-link" href="{{ route('resident.dashboard') }}">Dashboard</a>
      <a class="nav-link" href="{{ route('resident.letters') }}">Surat Saya</a>
      <a class="nav-link" href="{{ route('resident.letters.create') }}">Pengajuan Surat</a>
    </div>
    <form method="POST" action="{{ route('resident.logout') }}">@csrf<button class="btn btn-light btn-sm">Keluar</button></form>
  </div>
</nav>
<main class="container py-4">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
</body>
</html>
