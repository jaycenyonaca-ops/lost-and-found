@extends('admin.layout')
@section('title','Detail Laporan')
@section('content')
<div class="mb-3"><a href="{{ route('admin.reports.index') }}">← Kembali ke daftar</a></div>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="small-muted">LF-{{ str_pad((string)$report->id,6,'0',STR_PAD_LEFT) }}</div><h1 class="h3 fw-bold admin-page-heading">Detail Laporan</h1></div><span class="badge text-bg-{{ $report->status==='OPENED'?'success':'primary' }}">{{ $report->status }}</span></div>
<div class="row g-3 g-lg-4">
 <div class="col-12 col-lg-6"><div class="panel p-3"><img src="{{ asset('storage/'.$report->photo_path) }}" class="w-100 rounded-3 mb-3" style="max-height:420px;object-fit:contain;background:#f4f7fc" alt="Foto barang"><h2 class="h5 fw-bold">{{ $report->type_label }}</h2><p>{{ $report->description }}</p><div class="small-muted">Lokasi</div><div class="mb-3">{{ $report->location }}</div><div class="small-muted">Tanggal kejadian</div>{{ $report->occurred_at?->format('d M Y') ?? 'Tidak disebutkan' }}</div></div>
 <div class="col-12 col-lg-6">
  <div class="panel p-3 p-lg-4 mb-3"><h2 class="h5 fw-bold mb-3">Data pelapor (privat)</h2><div class="small-muted">Nama</div><div class="fw-semibold mb-3">{{ $report->reporter_name }}</div><div class="small-muted">NPM</div><div class="fw-semibold mb-3">{{ $report->npm }}</div><div class="small-muted">WhatsApp</div><div class="fw-semibold mb-3">{{ $report->whatsapp }}</div><a class="btn btn-success w-100" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/','',preg_replace('/^0/','62',$report->whatsapp)) }}">Hubungi via WhatsApp</a></div>
  <div class="panel p-3 p-lg-4"><h2 class="h5 fw-bold">Perbarui status</h2><form method="POST" action="{{ route('admin.reports.status',$report) }}">@csrf @method('PATCH')<select class="form-select mb-3" name="status"><option value="OPENED" @selected($report->status==='OPENED')>OPENED</option><option value="RESOLVED" @selected($report->status==='RESOLVED')>RESOLVED</option></select><button class="btn btn-primary w-100">Simpan Status</button></form><hr><form method="POST" action="{{ route('admin.reports.destroy',$report) }}" onsubmit="return confirm('Hapus laporan ini secara permanen?')">@csrf @method('DELETE')<button class="btn btn-outline-danger w-100">Hapus Laporan</button></form><div class="small-muted mt-3">Akan dihapus otomatis: {{ $report->expires_at->format('d M Y, H:i') }}</div></div>
 </div>
</div>
@endsection
