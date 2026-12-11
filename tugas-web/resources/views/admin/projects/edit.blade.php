@extends('layouts.admin')
@section('title','Ubah Proyek')
@section('content')
<h2 class="fw-bold mb-3">Ubah Data Proyek</h2>
<div class="card border-0 shadow-sm"><div class="card-body"><form method="POST" action="{{ route('admin.projects.update',$project) }}" enctype="multipart/form-data">@csrf @method('PUT')
@include('admin.projects._form')
<button class="btn text-white" style="background:#173b57">Simpan Perubahan</button> <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
