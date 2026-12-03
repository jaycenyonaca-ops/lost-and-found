@extends('layouts.app')
@section('title','Beranda')
@section('content')
<section class="hero p-4 p-lg-5 fade-up">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <div class="eyebrow mb-3">Universitas Internasional Batam</div>
      <h1 class="display-5 fw-bold lh-sm mb-3">Barangmu mungkin sedang <span style="color:var(--blue)">menunggu ditemukan.</span></h1>
      <p class="muted fs-5 mb-4">Laporkan barang hilang atau temuan di sekitar kampus. Sederhana, cepat, dan membantu sesama mahasiswa.</p>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('reports.create') }}">＋ Buat Laporan</a>
        <a class="btn btn-outline-dark" href="{{ route('reports.index') }}">Lihat Semua Laporan</a>
      </div>
      <div class="d-flex gap-4 mt-4">
        <div><div class="h3 fw-bold mb-0">{{ $stats['opened'] }}</div><div class="small muted">Laporan aktif</div></div>
        <div><div class="h3 fw-bold mb-0">{{ $stats['resolved'] }}</div><div class="small muted">Terselesaikan</div></div>
      </div>
    </div>
    <div class="col-lg-5 d-none d-lg-block">
      <div class="surface p-4">
        <div class="d-flex align-items-center justify-content-between mb-3"><span class="fw-bold">Alur sederhana</span><span class="eyebrow">3 langkah</span></div>
        @foreach([['1','Laporkan','Isi data diri dan informasi barang.'],['2','Hubungi','Cocokkan informasi melalui admin.'],['3','Selesai','Admin memperbarui status laporan.']] as $step)
          <div class="d-flex gap-3 mb-3"><div class="brand-mark flex-shrink-0">{{ $step[0] }}</div><div><div class="fw-bold">{{ $step[1] }}</div><div class="small muted">{{ $step[2] }}</div></div></div>
        @endforeach
      </div>
    </div>
  </div>
</section>
<div class="d-flex justify-content-between align-items-end mt-5 mb-3">
  <div><div class="eyebrow mb-2">Update kampus</div><h2 class="h3 fw-bold mb-0">Laporan terbaru</h2></div>
  <a href="{{ route('reports.index') }}" class="fw-semibold">Lihat semua →</a>
</div>
<div class="row g-4">
@forelse($reports as $report)
  <div class="col-sm-6 col-lg-4">
    <a href="{{ route('reports.show',$report) }}" class="text-reset">
      <article class="surface report-card p-3 h-100">
        <img class="report-img mb-3" src="{{ asset('storage/'.$report->photo_path) }}" alt="Foto {{ $report->type_label }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="small fw-bold">{{ $report->type_label }}</span><span class="status-pill status-opened">OPENED</span>
        </div>
        <div class="fw-bold mb-1">{{ \Illuminate\Support\Str::limit($report->description,55) }}</div>
        <div class="small muted">⌖ {{ $report->location }}</div>
      </article>
    </a>
  </div>
@empty
  <div class="col-12"><div class="surface p-5 text-center muted">Belum ada laporan aktif. Jadilah yang pertama membuat laporan.</div></div>
@endforelse
</div>
@endsection
