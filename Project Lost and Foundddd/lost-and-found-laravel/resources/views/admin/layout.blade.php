<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>@yield('title','Admin') · Lost and Found</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--admin-ink:#17243a;--admin-muted:#718096;--admin-line:#e8edf5;--admin-blue:#315efb}
*{box-sizing:border-box}
body{background:#f5f7fb;color:var(--admin-ink);margin:0;overflow-x:hidden}
.admin-shell{display:flex;min-height:100vh}
.sidebar{background:#17243a;color:#fff;width:252px;flex:0 0 252px;min-height:100vh;position:sticky;top:0;height:100vh}
.sidebar a,.admin-offcanvas a{color:#cbd5e1;text-decoration:none;display:block;padding:11px 14px;border-radius:9px;transition:background .18s ease,color .18s ease}
.sidebar a:hover,.admin-offcanvas a:hover{background:#ffffff16;color:#fff}
.sidebar .nav-active,.admin-offcanvas .nav-active{background:#ffffff18;color:#fff}
.admin-main{min-width:0;flex:1}
.admin-topbar{height:72px;background:#fff;border-bottom:1px solid var(--admin-line);position:sticky;top:0;z-index:1020}
.panel{background:#fff;border:1px solid var(--admin-line);border-radius:16px}
.btn-primary{background:var(--admin-blue);border-color:var(--admin-blue);border-radius:10px}
.table td,.table th{vertical-align:middle}
.small-muted{color:var(--admin-muted);font-size:.85rem}
.admin-menu-btn{width:42px;height:42px;border:1px solid var(--admin-line);border-radius:11px;background:#fff;display:inline-flex;align-items:center;justify-content:center}
.hamburger-lines,.hamburger-lines:before,.hamburger-lines:after{display:block;width:18px;height:2px;background:#17243a;border-radius:2px;position:relative}
.hamburger-lines:before,.hamburger-lines:after{content:"";position:absolute;left:0}
.hamburger-lines:before{top:-6px}.hamburger-lines:after{top:6px}
.admin-offcanvas{background:#17243a;color:#fff;width:min(82vw,300px)!important}
.admin-offcanvas .btn-close{filter:invert(1);opacity:.8}
.admin-content{padding:32px}
.mobile-report-card{border:1px solid var(--admin-line);border-radius:14px;background:#fff;padding:14px}
@media(max-width:767.98px){
 .admin-shell{display:block}
 .sidebar{display:none!important}
 .admin-topbar{height:62px;padding-left:14px!important;padding-right:14px!important}
 .admin-content{padding:20px 14px 32px}
 .panel{border-radius:14px}
 .admin-page-heading{font-size:1.45rem}
 .table-responsive{font-size:.88rem}
 .mobile-report-card{padding:14px}
}
</style>
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar d-none d-md-flex flex-column p-3">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white fw-bold fs-5 mb-4 px-1">
      <span class="d-inline-grid rounded-3 bg-white text-dark fw-bold" style="width:38px;height:38px;place-items:center">LF</span>
      <span>Lost & Found</span>
    </a>
    <div class="small text-uppercase text-secondary mb-2 px-2" style="letter-spacing:.1em">Menu utama</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard')?'nav-active':'' }}">▦ &nbsp; Dashboard</a>
    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*')?'nav-active':'' }}">▤ &nbsp; Kelola Laporan</a>
    <div class="mt-auto pt-3">
      <div class="border-top border-secondary pt-3 mb-3 px-2 small text-white-50">Universitas Internasional Batam</div>
      <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-outline-light btn-sm w-100">Keluar</button></form>
    </div>
  </aside>

  <div class="offcanvas offcanvas-start admin-offcanvas d-md-none" tabindex="-1" id="adminMobileMenu" aria-labelledby="adminMobileMenuLabel">
    <div class="offcanvas-header border-bottom border-secondary">
      <div class="d-flex align-items-center gap-2" id="adminMobileMenuLabel">
        <span class="d-inline-grid rounded-3 bg-white text-dark fw-bold" style="width:36px;height:36px;place-items:center">LF</span>
        <span class="fw-bold">Lost & Found</span>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-3">
      <div class="small text-uppercase text-secondary mb-2 px-2" style="letter-spacing:.1em">Menu utama</div>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard')?'nav-active':'' }}">▦ &nbsp; Dashboard</a>
      <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*')?'nav-active':'' }}">▤ &nbsp; Kelola Laporan</a>
      <div class="mt-auto pt-3">
        <div class="border-top border-secondary pt-3 mb-3 px-2 small text-white-50">Universitas Internasional Batam</div>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-outline-light btn-sm w-100">Keluar</button></form>
      </div>
    </div>
  </div>

  <div class="admin-main">
    <header class="admin-topbar d-flex align-items-center justify-content-between px-4 px-lg-5">
      <div class="d-flex align-items-center gap-3">
        <button class="admin-menu-btn d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileMenu" aria-controls="adminMobileMenu" aria-label="Buka menu dashboard">
          <span class="hamburger-lines"></span>
        </button>
        <div>
          <div class="small-muted d-none d-sm-block">Universitas Internasional Batam</div>
          <div class="fw-bold">Admin Dashboard</div>
        </div>
      </div>
      <div class="small-muted d-none d-sm-block">{{ session('admin_name') }}</div>
    </header>
    <main class="admin-content">
      @if(session('success'))<div class="alert alert-success border-0 rounded-3">{{ session('success') }}</div>@endif
      @if(session('error'))<div class="alert alert-danger border-0 rounded-3">{{ session('error') }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
