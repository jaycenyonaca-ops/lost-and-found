@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
 <div><div class="small-muted">Ringkasan aktivitas</div><h1 class="h3 fw-bold admin-page-heading mb-0">Dashboard</h1></div>
 <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-sm d-none d-sm-inline-flex">Kelola laporan</a>
</div>
<div class="row g-3 mb-4">
 @foreach([['Total laporan',$stats['all']],['OPENED',$stats['opened']],['RESOLVED',$stats['resolved']],['Barang hilang',$stats['lost']],['Barang ditemukan',$stats['found']]] as $item)
 <div class="col-6 col-xl"><div class="panel p-3 h-100"><div class="small-muted">{{ $item[0] }}</div><div class="fs-2 fw-bold">{{ $item[1] }}</div></div></div>
 @endforeach
</div>
<div class="panel p-3 p-lg-4">
 <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Laporan terbaru</h2><a href="{{ route('admin.reports.index') }}" class="small fw-semibold">Lihat semua →</a></div>
 <div class="d-none d-md-block table-responsive">
  <table class="table mb-0"><thead><tr><th>Jenis</th><th>Deskripsi</th><th>Lokasi</th><th>Status</th><th></th></tr></thead><tbody>
  @forelse($latestReports as $report)<tr><td>{{ $report->type_label }}</td><td>{{ \Illuminate\Support\Str::limit($report->description,45) }}</td><td>{{ $report->location }}</td><td>{{ $report->status }}</td><td><a href="{{ route('admin.reports.show',$report) }}">Detail</a></td></tr>@empty<tr><td colspan="5" class="text-center text-secondary">Belum ada laporan.</td></tr>@endforelse
  </tbody></table>
 </div>
 <div class="d-md-none d-grid gap-2">
  @forelse($latestReports as $report)
   <a href="{{ route('admin.reports.show',$report) }}" class="mobile-report-card text-reset">
    <div class="d-flex justify-content-between align-items-start gap-2"><span class="fw-bold">{{ $report->type_label }}</span><span class="badge {{ $report->status==='OPENED'?'text-bg-success':'text-bg-primary' }}">{{ $report->status }}</span></div>
    <div class="mt-2">{{ \Illuminate\Support\Str::limit($report->description,70) }}</div>
    <div class="small-muted mt-1">⌖ {{ $report->location }}</div>
    <div class="small text-primary fw-semibold mt-2">Lihat detail →</div>
   </a>
  @empty
   <div class="text-center text-secondary py-3">Belum ada laporan.</div>
  @endforelse
 </div>
</div>
@endsection
