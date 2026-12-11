@extends('layouts.admin')
@section('title','Tambah Proyek')
@section('content')
<h2 class="fw-bold mb-3">Tambah Data Proyek</h2>
<div class="card border-0 shadow-sm"><div class="card-body"><form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">@csrf
@include('admin.projects._form')
<button class="btn text-white" style="background:#173b57">Simpan Data</button> <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
