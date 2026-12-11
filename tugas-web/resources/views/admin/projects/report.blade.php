<!doctype html><html lang="id"><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#222}h2{text-align:center;color:#173b57;margin-bottom:4px}.sub{text-align:center;margin-bottom:20px;color:#555}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:6px;text-align:left}th{background:#e7eef3}.small{font-size:9px}
</style></head><body>
<h2>LAPORAN DATA PEMBANGUNAN PROYEK</h2><div class="sub">Company Profile Kontraktor / Pembangunan Proyek</div>
<p>Total data proyek: {{ $projects->count() }}</p>
<table><thead><tr><th>No</th><th>Nama Proyek</th><th>Klien</th><th>Lokasi</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Anggaran (Rp)</th><th>Status</th></tr></thead><tbody>
@foreach($projects as $i => $project)<tr><td>{{ $i+1 }}</td><td>{{ $project->name }}</td><td>{{ $project->client }}</td><td>{{ $project->location }}</td><td>{{ $project->start_date?->format('d-m-Y') }}</td><td>{{ $project->end_date?->format('d-m-Y') ?? '-' }}</td><td>{{ number_format((float)$project->budget,0,',','.') }}</td><td>{{ $project->status }}</td></tr>@endforeach
</tbody></table><p class="small">Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>
</body></html>
