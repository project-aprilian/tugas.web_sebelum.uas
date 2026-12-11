@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<h2 class="fw-bold mb-4">Dashboard Administrator</h2>
<div class="row g-3 mb-4">
 <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Total Proyek</div><div class="display-5 fw-bold" style="color:#173b57">{{ $totalProjects }}</div></div></div></div>
 <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Proyek Berjalan</div><div class="display-5 fw-bold text-primary">{{ $ongoingProjects }}</div></div></div></div>
 <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Proyek Selesai</div><div class="display-5 fw-bold text-success">{{ $completedProjects }}</div></div></div></div>
</div>
<div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Data Proyek Terbaru</div><div class="card-body">
@if($latestProjects->isEmpty())<p class="text-muted mb-0">Belum ada data proyek. Tambahkan proyek pertama.</p>@else
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama Proyek</th><th>Klien</th><th>Lokasi</th><th>Status</th></tr></thead><tbody>
@foreach($latestProjects as $project)<tr><td>{{ $project->name }}</td><td>{{ $project->client }}</td><td>{{ $project->location }}</td><td>{{ $project->status }}</td></tr>@endforeach
</tbody></table></div>@endif
<a href="{{ route('admin.projects.create') }}" class="btn text-white mt-3" style="background:#173b57">+ Tambah Proyek</a>
</div></div>
@endsection
