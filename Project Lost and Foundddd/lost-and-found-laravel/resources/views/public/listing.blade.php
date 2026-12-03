@extends('layouts.app')
@section('title','Jelajahi Laporan')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
 <div><div class="eyebrow mb-2">Papan informasi kampus</div><h1 class="h2 fw-bold mb-1">Jelajahi laporan</h1><p class="muted mb-0">Cari barang hilang atau temuan di Universitas Internasional Batam.</p></div>
 <a class="btn btn-primary align-self-md-center" href="{{ route('reports.create') }}">＋ Buat Laporan</a>
</div>
<form class="surface p-3 mb-4" method="GET">
 <div class="row g-2">
  <div class="col-md-6"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari deskripsi atau lokasi..."></div>
  <div class="col-md-3"><select class="form-select" name="type"><option value="">Semua jenis</option><option value="LOST" @selected(request('type')==='LOST')>Barang hilang</option><option value="FOUND" @selected(request('type')==='FOUND')>Barang ditemukan</option></select></div>
  <div class="col-md-3 d-grid"><button class="btn btn-outline-dark">Terapkan filter</button></div>
 </div>
</form>
<div class="row g-4">
@forelse($reports as $report)
 <div class="col-sm-6 col-lg-4"><a href="{{ route('reports.show',$report) }}" class="text-reset"><article class="surface report-card p-3 h-100">
  <img class="report-img mb-3" src="{{ asset('storage/'.$report->photo_path) }}" alt="Foto barang">
  <div class="d-flex justify-content-between mb-2"><span class="small fw-bold">{{ $report->type_label }}</span><span class="status-pill {{ $report->status==='OPENED'?'status-opened':'status-resolved' }}">{{ $report->status }}</span></div>
  <div class="fw-bold">{{ \Illuminate\Support\Str::limit($report->description,65) }}</div><div class="small muted mt-1">⌖ {{ $report->location }}</div>
 </article></a></div>
@empty
 <div class="col-12"><div class="surface p-5 text-center muted">Tidak ada laporan yang cocok dengan pencarian.</div></div>
@endforelse
</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
