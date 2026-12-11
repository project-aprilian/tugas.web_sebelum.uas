@extends('layouts.admin')
@section('title','Data Proyek')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2"><h2 class="fw-bold">Data Proyek</h2><a href="{{ route('admin.projects.create') }}" class="btn text-white" style="background:#173b57">+ Tambah Data Proyek</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead style="background:#e7eef3"><tr><th>Foto</th><th>Nama Proyek</th><th>Klien</th><th>Lokasi</th><th>Status</th><th width="170">Aksi</th></tr></thead><tbody>
@forelse($projects as $project)<tr><td>@if($project->image)<img src="{{ asset('storage/'.$project->image) }}" width="65" height="50" style="object-fit:cover" class="rounded">@else - @endif</td><td>{{ $project->name }}</td><td>{{ $project->client }}</td><td>{{ $project->location }}</td><td><span class="badge bg-secondary">{{ $project->status }}</span></td><td>
<a href="{{ route('admin.projects.edit',$project) }}" class="btn btn-sm btn-warning">Ubah</a>
<form method="POST" action="{{ route('admin.projects.destroy',$project) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
</td></tr>@empty<tr><td colspan="6" class="text-center py-4">Belum ada data proyek.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $projects->links() }}</div>
@endsection
