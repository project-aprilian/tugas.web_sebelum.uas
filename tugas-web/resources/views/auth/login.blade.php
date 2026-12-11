<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - BuildPro</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container min-vh-100 d-flex align-items-center justify-content-center">
<div class="card shadow-sm border-0 p-4" style="max-width:430px;width:100%">
<h3 class="fw-bold" style="color:#173b57">BUILDPRO</h3><p class="text-muted">Login Administrator</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.process') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<button class="btn w-100 text-white" style="background:#173b57">Login</button></form>
<a href="{{ route('home') }}" class="d-block text-center mt-3 text-decoration-none">Kembali ke website</a>
</div></div></body></html>
