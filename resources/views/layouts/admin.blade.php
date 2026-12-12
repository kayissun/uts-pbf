<!doctype html>
<html lang="id" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
  data-theme="theme-default" data-assets-path="/assets/" data-template="vertical-menu-template" data-style="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
  <title>@yield('title', 'Admin') - Surat Desa</title>
  <link rel="icon" type="image/x-icon" href="/assets/img/favicon/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/vendor/fonts/remixicon/remixicon.css">
  <link rel="stylesheet" href="/assets/vendor/fonts/flag-icons.css">
  <link rel="stylesheet" href="/assets/vendor/libs/node-waves/node-waves.css">
  <link rel="stylesheet" href="/assets/vendor/css/core.css">
  <link rel="stylesheet" href="/assets/vendor/css/theme-default.css">
  <link rel="stylesheet" href="/assets/css/demo.css">
  <link rel="stylesheet" href="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="/assets/vendor/libs/typeahead-js/typeahead.css">
  <script src="/assets/vendor/js/helpers.js"></script>
  <script src="/assets/vendor/js/template-customizer.js"></script>
  <script src="/assets/js/config.js"></script>
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
      <div class="app-brand demo px-4 py-3">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
          <span class="app-brand-text demo menu-text fw-semibold">Surat Desa</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
          <i class="ri-arrow-left-s-line ri-22px"></i>
        </a>
      </div>
      <div class="menu-inner-shadow"></div>
      <ul class="menu-inner py-1">
        <li class="menu-item"><a class="menu-link" href="{{ route('admin.dashboard') }}"><i class="menu-icon tf-icons ri-dashboard-line"></i><div>Dashboard</div></a></li>
        @if(auth()->user()->hasRole('Administrator'))
        <li class="menu-item"><a class="menu-link" href="{{ route('permissions.index') }}"><i class="menu-icon tf-icons ri-lock-line"></i><div>Permissions</div></a></li>
        <li class="menu-item"><a class="menu-link" href="{{ route('roles.index') }}"><i class="menu-icon tf-icons ri-shield-user-line"></i><div>Roles</div></a></li>
        @endif
        @can('kelola pengguna')
        <li class="menu-item"><a class="menu-link" href="{{ route('users.index') }}"><i class="menu-icon tf-icons ri-user-settings-line"></i><div>Users</div></a></li>
        @endcan
        @can('kelola penduduk')
        <li class="menu-item"><a class="menu-link" href="{{ route('penduduk.index') }}"><i class="menu-icon tf-icons ri-group-line"></i><div>Penduduk</div></a></li>
        @endcan
        @can('kelola surat')
        <li class="menu-item"><a class="menu-link" href="{{ route('template-surat.index') }}"><i class="menu-icon tf-icons ri-file-list-3-line"></i><div>Master Surat</div></a></li>
        <li class="menu-item"><a class="menu-link" href="{{ route('letters.incoming') }}"><i class="menu-icon tf-icons ri-inbox-line"></i><div>Surat Masuk</div></a></li>
        <li class="menu-item"><a class="menu-link" href="{{ route('letters.completed') }}"><i class="menu-icon tf-icons ri-checkbox-circle-line"></i><div>Surat Selesai</div></a></li>
        @endcan
        @can('kelola pengaturan')
        <li class="menu-item"><a class="menu-link" href="{{ route('settings.edit') }}"><i class="menu-icon tf-icons ri-settings-3-line"></i><div>Pengaturan</div></a></li>
        @endcan
      </ul>
    </aside>
    <div class="layout-page">
      <nav id="layout-navbar" class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme px-4">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
          <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)"><i class="ri-menu-fill ri-22px"></i></a>
        </div>
        <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
          <span class="me-3">{{ auth()->user()->name }}</span>
          <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-sm btn-danger">Keluar</button></form>
        </div>
      </nav>
      <div class="content-wrapper"><div class="container-xxl flex-grow-1 container-p-y">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
      </div></div>
    </div>
  </div>
</div>
  <div class="layout-overlay layout-menu-toggle"></div>
  <div class="drag-target"></div>
  <script src="/assets/vendor/libs/jquery/jquery.js"></script>
  <script src="/assets/vendor/libs/popper/popper.js"></script>
  <script src="/assets/vendor/js/bootstrap.js"></script>
  <script src="/assets/vendor/libs/node-waves/node-waves.js"></script>
  <script src="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="/assets/vendor/libs/hammer/hammer.js"></script>
  <script src="/assets/vendor/libs/i18n/i18n.js"></script>
  <script src="/assets/vendor/libs/typeahead-js/typeahead.js"></script>
  <script src="/assets/vendor/js/menu.js"></script>
  <script src="/assets/js/main.js"></script>
</body>
</html>
