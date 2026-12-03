@extends('admin.layout')
@section('title','Kelola Laporan')
@section('content')
<div class="mb-4"><div class="small-muted">Manajemen data</div><h1 class="h3 fw-bold admin-page-heading">Kelola Laporan</h1></div>
<form class="panel p-3 mb-3" method="GET">
 <div class="row g-2">
  <div class="col-12 col-md-5"><select class="form-select" name="status"><option value="">Semua status</option><option value="OPENED" @selected(request('status')==='OPENED')>OPENED</option><option value="RESOLVED" @selected(request('status')==='RESOLVED')>RESOLVED</option></select></div>
  <div class="col-12 col-md-5"><select class="form-select" name="type"><option value="">Semua jenis</option><option value="LOST" @selected(request('type')==='LOST')>Barang hilang</option><option value="FOUND" @selected(request('type')==='FOUND')>Barang ditemukan</option></select></div>
  <div class="col-12 col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
 </div>
</form>
<div class="panel p-3">
 <div class="d-none d-md-block table-responsive">
  <table class="table mb-0"><thead><tr><th>ID</th><th>Jenis</th><th>Pelapor</th><th>Barang</th><th>Lokasi</th><th>Status</th><th>Kedaluwarsa</th><th></th></tr></thead><tbody>
  @forelse($reports as $report)<tr><td>LF-{{ str_pad((string)$report->id,6,'0',STR_PAD_LEFT) }}</td><td>{{ $report->type_label }}</td><td>{{ $report->reporter_name }}<div class="small-muted">{{ $report->npm }}</div></td><td>{{ \Illuminate\Support\Str::limit($report->description,35) }}</td><td>{{ $report->location }}</td><td>{{ $report->status }}</td><td>{{ $report->expires_at->format('d/m/Y H:i') }}</td><td><a href="{{ route('admin.reports.show',$report) }}">Buka</a></td></tr>@empty<tr><td colspan="8" class="text-center text-secondary">Tidak ada laporan.</td></tr>@endforelse
  </tbody></table>
 </div>
 <div class="d-md-none d-grid gap-3">
  @forelse($reports as $report)
   <article class="mobile-report-card">
    <div class="d-flex justify-content-between gap-2 align-items-start"><div class="small-muted">LF-{{ str_pad((string)$report->id,6,'0',STR_PAD_LEFT) }}</div><span class="badge {{ $report->status==='OPENED'?'text-bg-success':'text-bg-primary' }}">{{ $report->status }}</span></div>
    <div class="fw-bold mt-2">{{ $report->type_label }}</div>
    <div class="mt-1">{{ \Illuminate\Support\Str::limit($report->description,90) }}</div>
    <div class="small-muted mt-2">{{ $report->reporter_name }} · NPM {{ $report->npm }}</div>
    <div class="small-muted">⌖ {{ $report->location }}</div>
    <div class="small-muted mt-1">Kedaluwarsa {{ $report->expires_at->format('d/m/Y H:i') }}</div>
    <a href="{{ route('admin.reports.show',$report) }}" class="btn btn-outline-primary btn-sm w-100 mt-3">Buka detail laporan</a>
   </article>
  @empty
   <div class="text-center text-secondary py-3">Tidak ada laporan.</div>
  @endforelse
 </div>
 <div class="mt-3">{{ $reports->links() }}</div>
</div>
@endsection
