@extends('layouts.app')
@section('title','Detail Laporan')
@section('content')
<div class="mb-3"><a href="{{ route('reports.index') }}" class="muted">← Kembali ke laporan</a></div>
<div class="row g-4">
 <div class="col-lg-7"><img src="{{ asset('storage/'.$report->photo_path) }}" class="w-100 rounded-4" style="max-height:540px;object-fit:contain;background:var(--soft)" alt="Foto barang"></div>
 <div class="col-lg-5">
  <span class="status-pill {{ $report->status==='OPENED'?'status-opened':'status-resolved' }}">{{ $report->status }}</span>
  <div class="eyebrow mt-4 mb-2">{{ $report->type_label }}</div>
  <h1 class="h2 fw-bold">{{ $report->description }}</h1>
  <div class="muted mb-4">⌖ {{ $report->location }}</div>
  <div class="surface p-3 mb-3"><div class="small muted">Tanggal kejadian</div><div class="fw-semibold">{{ $report->occurred_at?->format('d M Y') ?? 'Tidak disebutkan' }}</div><hr><div class="small muted">Tanggal laporan</div><div class="fw-semibold">{{ $report->created_at->format('d M Y, H:i') }}</div></div>
  @if($report->status==='OPENED')
   <div class="alert alert-primary border-0 rounded-3">Merasa barang ini milikmu atau punya informasi terkait? Hubungi pengelola Lost and Found melalui bagian kemahasiswaan/kontak resmi kampus untuk proses verifikasi.</div>
  @else
   <div class="alert alert-light border rounded-3">Laporan ini telah ditandai selesai.</div>
  @endif
  <p class="small muted">Demi privasi, identitas dan nomor kontak pelapor hanya dapat diakses admin.</p>
 </div>
</div>
@endsection
