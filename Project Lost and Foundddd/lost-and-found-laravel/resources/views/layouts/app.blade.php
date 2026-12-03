<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Lost and Found') · Universitas Internasional Batam</title>
    <meta name="description" content="Platform pelaporan barang hilang dan ditemukan di Universitas Internasional Batam.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#17243a;--muted:#718096;--blue:#315efb;--soft:#f4f7fc;--line:#e8edf5}
        *{font-family:'DM Sans',sans-serif}
        html{scroll-behavior:smooth}
        body{background:#fff;color:var(--ink);overflow-x:hidden}
        .navbar{border-bottom:1px solid var(--line);background:rgba(255,255,255,.96);backdrop-filter:blur(12px)}
        .navbar .container{min-height:66px}
        .navbar-toggler{border:1px solid var(--line);border-radius:10px;padding:.45rem .6rem;box-shadow:none!important}
        .brand-mark{width:38px;height:38px;border-radius:12px;background:var(--ink);color:#fff;display:grid;place-items:center;font-weight:800;flex:0 0 auto}
        .btn-primary{background:var(--blue);border-color:var(--blue);border-radius:10px;padding:.7rem 1.1rem;font-weight:700}
        .btn-primary:hover{background:#244ce0;border-color:#244ce0}
        .btn-outline-dark{border-radius:10px;font-weight:600}
        .hero{background:linear-gradient(135deg,#f3f6ff 0%,#fff 72%);border:1px solid #edf1fa;border-radius:26px}
        .eyebrow{font-size:.75rem;letter-spacing:.12em;font-weight:800;color:var(--blue);text-transform:uppercase}
        .muted{color:var(--muted)}
        .surface{border:1px solid var(--line);border-radius:18px;background:#fff}
        .report-img{width:100%;height:190px;object-fit:cover;background:var(--soft);border-radius:14px}
        .form-control,.form-select{border-color:#dfe6f0;border-radius:10px;padding:.75rem .9rem}
        .form-control:focus,.form-select:focus{border-color:#8da5ff;box-shadow:0 0 0 .2rem #315efb18}
        .form-label{font-size:.94rem}
        .status-pill{font-size:.72rem;font-weight:800;padding:.4rem .65rem;border-radius:99px}
        .status-opened{background:#e9f8ef;color:#167342}
        .status-resolved{background:#edf2ff;color:#3152b8}
        .footer{border-top:1px solid var(--line);color:var(--muted)}
        .fade-up{animation:fadeUp .55s ease both}
        @keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
        a{text-decoration:none}
        .report-card{transition:transform .2s ease,box-shadow .2s ease}
        .report-card:hover{transform:translateY(-3px);box-shadow:0 14px 34px #17243a10}
        @media(max-width:767.98px){
            .navbar .container{min-height:60px}
            .navbar-collapse{padding:12px 0 8px}
            .navbar-nav{align-items:stretch!important}
            .navbar-nav .nav-link{padding:.7rem .2rem}
            .navbar-nav .btn{margin:8px 0 2px!important;text-align:center}
            main.container{padding-left:16px;padding-right:16px}
            .hero{border-radius:20px;padding:24px!important}
            .hero h1{font-size:clamp(2rem,8vw,2.65rem);letter-spacing:-.035em}
            .hero p{font-size:1rem!important}
            .hero-actions{display:grid!important;grid-template-columns:1fr;gap:10px!important}
            .hero-actions .btn{width:100%;padding:.8rem 1rem}
            .report-img{height:175px}
            .surface{border-radius:16px}
            .form-control,.form-select{font-size:16px}
            .footer .container{padding-left:16px;padding-right:16px}
            .display-5{font-size:2.25rem}
        }
        @media(prefers-reduced-motion:reduce){
            *,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container py-1">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold me-2" href="{{ route('home') }}">
      <span class="brand-mark">LF</span><span>Lost <span class="muted fw-normal">&</span> Found</span>
    </a>
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Buka menu navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
        <a class="nav-link" href="{{ route('reports.index') }}">Jelajahi Laporan</a>
        <a class="btn btn-primary ms-lg-2" href="{{ route('reports.create') }}">Buat Laporan <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4 py-lg-5">
  @if(session('success'))<div class="alert alert-success border-0 rounded-3">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert alert-danger border-0 rounded-3">{{ session('error') }}</div>@endif
  @yield('content')
</main>
<footer class="footer mt-5 py-4">
  <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small">
    <span>© {{ date('Y') }} Lost and Found · Universitas Internasional Batam</span>
    <a class="muted" href="{{ route('admin.login') }}">Akses Admin</a>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
