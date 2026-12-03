@extends('layouts.app')
@section('title','Buat Laporan')
@section('content')
<div class="row justify-content-center">
 <div class="col-lg-8">
  <div class="mb-4"><div class="eyebrow mb-2">Formulir laporan</div><h1 class="h2 fw-bold">Ceritakan barang yang kamu cari atau temukan.</h1><p class="muted">Semua kolom bertanda * wajib diisi. Tidak perlu membuat akun.</p></div>
  @if($errors->any())<div class="alert alert-danger rounded-3"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="surface p-4 p-lg-5">
   @csrf
   <h2 class="h5 fw-bold mb-3">01 · Data pelapor</h2>
   <div class="row g-3 mb-4">
    <div class="col-md-6"><label class="form-label fw-semibold">Nama lengkap *</label><input class="form-control" name="reporter_name" value="{{ old('reporter_name') }}" required maxlength="120" placeholder="Nama sesuai identitas"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">NPM *</label><input class="form-control" name="npm" value="{{ old('npm') }}" required maxlength="40" placeholder="Nomor Pokok Mahasiswa"></div>
    <div class="col-12"><label class="form-label fw-semibold">Nomor WhatsApp aktif *</label><input class="form-control" name="whatsapp" value="{{ old('whatsapp') }}" required maxlength="25" placeholder="Contoh: 08xxxxxxxxxx"><div class="form-text">Nomor ini hanya dapat dilihat oleh admin.</div></div>
   </div>
   <hr class="my-4">
   <h2 class="h5 fw-bold mb-3">02 · Informasi barang</h2>
   <div class="mb-3"><label class="form-label fw-semibold">Jenis laporan *</label>
    <div class="d-flex flex-wrap gap-3">
      <div class="form-check"><input class="form-check-input" type="radio" name="type" id="lost" value="LOST" {{ old('type')==='LOST'?'checked':'' }} required><label class="form-check-label" for="lost">Saya kehilangan barang</label></div>
      <div class="form-check"><input class="form-check-input" type="radio" name="type" id="found" value="FOUND" {{ old('type','FOUND')==='FOUND'?'checked':'' }}><label class="form-check-label" for="found">Saya menemukan barang</label></div>
    </div>
   </div>
   <div class="mb-3"><label class="form-label fw-semibold">Foto barang *</label><input class="form-control" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required><div class="form-text">JPG, PNG, atau WEBP. Maksimal 5 MB.</div></div>
   <div class="mb-3"><label class="form-label fw-semibold">Deskripsi barang *</label><textarea class="form-control" name="description" rows="4" required maxlength="3000" placeholder="Tuliskan ciri-ciri barang, warna, merek, atau detail yang membantu...">{{ old('description') }}</textarea></div>
   <div class="row g-3">
    <div class="col-md-7"><label class="form-label fw-semibold">Lokasi di area kampus *</label><input class="form-control" name="location" value="{{ old('location') }}" required maxlength="180" placeholder="Contoh: Perpustakaan lantai 2"></div>
    <div class="col-md-5"><label class="form-label fw-semibold">Tanggal kejadian</label><input class="form-control" type="date" name="occurred_at" value="{{ old('occurred_at') }}" max="{{ date('Y-m-d') }}"></div>
   </div>
   <div class="alert alert-light border mt-4 small mb-4">Dengan mengirim laporan, kamu menyetujui data kontak digunakan admin untuk keperluan verifikasi dan pengembalian barang. Data kontak tidak ditampilkan kepada publik.</div>
   <button class="btn btn-primary w-100 py-3" type="submit">Kirim Laporan <span aria-hidden="true">→</span></button>
  </form>
 </div>
</div>
@endsection
