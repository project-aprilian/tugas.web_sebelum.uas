<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - BuildPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#173b57">
 <div class="container"><a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">BUILDPRO | ADMIN</a>
 <div class="d-flex align-items-center gap-3 text-white">
  <span>{{ session('admin_name') }}</span>
  <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>
 </div></div>
</nav>
<div class="container py-4">
 <div class="mb-4 d-flex gap-2 flex-wrap">
  <a class="btn btn-outline-primary" href="{{ route('admin.dashboard') }}">Dashboard</a>
  <a class="btn btn-outline-primary" href="{{ route('admin.projects.index') }}">Data Proyek</a>
  <a class="btn btn-outline-primary" href="{{ route('admin.projects.report') }}">Cetak Report PDF</a>
  <a class="btn btn-outline-secondary" href="{{ route('home') }}" target="_blank">Lihat Website</a>
 </div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
 @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali input:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @yield('content')
</div>
</body></html>
