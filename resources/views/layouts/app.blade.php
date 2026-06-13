<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'SiHutang Sembako')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    .supplier-cell { display: flex; align-items: center; gap: 10px; }
    .supplier-avatar { width: 34px; height: 34px; border-radius: 9px; background: var(--primary-light); color: var(--primary); font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .supplier-name { font-weight: 600; font-size: 13.5px; color: var(--text-main); white-space: nowrap; }
    .supplier-phone { font-size: 12px; color: var(--text-muted); }

    :root {
      --primary:       #0a5c4a;
      --primary-dark:  #073d31;
      --primary-light: #e6f4f1;
      --accent:        #f59e0b;
      --danger:        #dc2626;
      --success:       #16a34a;
      --sidebar-bg:    #0a1628;
      --sidebar-text:  #94a3b8;
      --body-bg:       #f1f5f4;
      --card-bg:       #ffffff;
      --text-main:     #1e293b;
      --text-muted:    #64748b;
      --border:        #e2e8f0;
      --font-main:     'Plus Jakarta Sans', sans-serif;
      --font-body:     'DM Sans', sans-serif;
      --sidebar-width: 260px;
      --topbar-height: 64px;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body { font-family: var(--font-body); background: var(--body-bg); color: var(--text-main); font-size: 14px; line-height: 1.6; margin: 0; }

    /* SIDEBAR */
    .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh; background: var(--sidebar-bg); display: flex; flex-direction: column; z-index: 100; overflow-y: auto; }
    .sidebar-brand { padding: 20px 24px 16px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .sidebar-brand .brand-icon { width: 36px; height: 36px; background: var(--primary); border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; color: white; margin-right: 10px; vertical-align: middle; }
    .sidebar-brand .brand-name { font-family: var(--font-main); font-size: 16px; font-weight: 700; color: #fff; vertical-align: middle; }
    .sidebar-brand .brand-sub { font-size: 11px; color: var(--sidebar-text); margin-top: 2px; padding-left: 46px; }
    .sidebar-section-label { font-size: 10px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(148,163,184,0.5); padding: 20px 24px 6px; }
    .sidebar-nav { padding: 0 12px; }
    .sidebar-nav a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px; color: var(--sidebar-text); text-decoration: none; font-size: 13.5px; font-weight: 500; transition: all 0.15s; margin-bottom: 2px; }
    .sidebar-nav a i { font-size: 16px; width: 20px; text-align: center; }
    .sidebar-nav a:hover { background: rgba(255,255,255,0.06); color: #fff; }
    .sidebar-nav a.active { background: var(--primary); color: #fff; }
    .sidebar-nav a .badge-nav { margin-left: auto; background: var(--danger); color: white; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 99px; }
    .sidebar-user { margin-top: auto; padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.07); display: flex; align-items: center; gap: 10px; }
    .sidebar-user .avatar { width: 34px; height: 34px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; color: white; font-weight: 700; flex-shrink: 0; }
    .sidebar-user .user-name { font-size: 13px; font-weight: 600; color: #fff; }
    .sidebar-user .user-role { font-size: 11px; color: var(--sidebar-text); }
    .sidebar-user .logout-btn { margin-left: auto; color: var(--sidebar-text); font-size: 16px; transition: color 0.15s; }
    .sidebar-user .logout-btn:hover { color: var(--danger); }

    /* MAIN */
    .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }
    .topbar { height: var(--topbar-height); background: var(--card-bg); border-bottom: 1px solid var(--border); display: flex; align-items: center; padding: 0 28px; gap: 16px; position: sticky; top: 0; z-index: 50; }
    .topbar .page-title { font-family: var(--font-main); font-size: 17px; font-weight: 700; color: var(--text-main); }
    .topbar .breadcrumb-text { font-size: 12px; color: var(--text-muted); margin-top: 1px; }
    .topbar .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }
    .topbar .date-badge { font-size: 12px; color: var(--text-muted); background: var(--body-bg); padding: 5px 12px; border-radius: 6px; border: 1px solid var(--border); }
    .content-area { padding: 28px; flex: 1; }

    /* STAT CARDS */
    .stat-card { background: var(--card-bg); border-radius: 14px; padding: 22px 24px; border: 1px solid var(--border); height: 100%; position: relative; overflow: hidden; transition: box-shadow 0.2s; }
    .stat-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    .stat-card .card-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px; }
    .stat-card .card-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 6px; }
    .stat-card .card-value { font-family: var(--font-main); font-size: 22px; font-weight: 700; color: var(--text-main); line-height: 1.2; }
    .stat-card .card-sub { font-size: 12px; color: var(--text-muted); margin-top: 4px; }
    .stat-card .card-accent-line { position: absolute; top: 0; left: 0; width: 4px; height: 100%; border-radius: 14px 0 0 14px; }
    .stat-card.danger  .card-icon { background: #fef2f2; color: var(--danger); }
    .stat-card.danger  .card-accent-line { background: var(--danger); }
    .stat-card.danger  .card-value { color: var(--danger); }
    .stat-card.warning .card-icon { background: #fffbeb; color: #d97706; }
    .stat-card.warning .card-accent-line { background: #f59e0b; }
    .stat-card.warning .card-value { color: #b45309; }
    .stat-card.success .card-icon { background: #f0fdf4; color: var(--success); }
    .stat-card.success .card-accent-line { background: var(--success); }
    .stat-card.success .card-value { color: var(--success); }
    .stat-card.primary .card-icon { background: var(--primary-light); color: var(--primary); }
    .stat-card.primary .card-accent-line { background: var(--primary); }

    /* TABLE CARD */
    .table-card { background: var(--card-bg); border-radius: 14px; border: 1px solid var(--border); overflow: hidden; }
    .table-toolbar { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .btn-add { margin-left: auto; background: var(--primary); color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; white-space: nowrap; text-decoration: none; }
    .btn-add:hover { background: var(--primary-dark); color: white; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead tr { background: var(--body-bg); }
    .data-table thead th { padding: 10px 16px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); border-bottom: 1px solid var(--border); white-space: nowrap; }
    .data-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.12s; }
    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: #f8fffe; }
    .data-table tbody td { padding: 13px 16px; font-size: 13.5px; color: var(--text-main); vertical-align: middle; }
    .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 99px; font-size: 11.5px; font-weight: 600; }
    .status-badge.lunas     { background: #f0fdf4; color: var(--success); }
    .status-badge.belum     { background: #fef2f2; color: var(--danger); }
    .status-badge.mau-jatuh { background: #fffbeb; color: #b45309; }
    .action-btn { width: 30px; height: 30px; border-radius: 7px; border: 1px solid var(--border); background: transparent; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; transition: all 0.12s; color: var(--text-muted); margin-right: 3px; text-decoration: none; }
    .action-btn.edit:hover  { background: var(--primary-light); border-color: var(--primary); color: var(--primary); }
    .action-btn.delete:hover { background: #fef2f2; border-color: #fca5a5; color: var(--danger); }
    .action-btn.pay:hover   { background: #f0fdf4; border-color: #86efac; color: var(--success); }

    /* FORM CARD */
    .form-card { background: var(--card-bg); border-radius: 14px; border: 1px solid var(--border); padding: 28px; max-width: 640px; }
    .form-card .form-label { font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
    .form-card .form-control, .form-card .form-select { font-size: 14px; border: 1px solid var(--border); border-radius: 8px; padding: 9px 12px; background: var(--body-bg); }
    .form-card .form-control:focus, .form-card .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(10,92,74,0.1); background: white; }
    .btn-primary-custom { background: var(--primary); border: none; color: white; padding: 10px 22px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
    .btn-primary-custom:hover { background: var(--primary-dark); color: white; }
    .btn-cancel { background: transparent; border: 1px solid var(--border); color: var(--text-muted); padding: 10px 22px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block; cursor: pointer; }
    .btn-cancel:hover { background: var(--body-bg); color: var(--text-main); }
    .empty-state { text-align: center; padding: 48px 24px; color: var(--text-muted); }
    .empty-state i { font-size: 40px; margin-bottom: 12px; opacity: 0.4; display: block; }
    .error-text { display: none; color: var(--danger); font-size: 12px; margin-top: 4px; }

    /* SEARCH BOX & FILTER */
    .search-box { display: flex; align-items: center; gap: 8px; background: var(--body-bg); border: 1px solid var(--border); border-radius: 8px; padding: 7px 12px; font-size: 13px; color: var(--text-muted); min-width: 220px; }
    .search-box input { border: none; background: transparent; outline: none; font-size: 13px; color: var(--text-main); width: 100%; }
    .filter-select { border: 1px solid var(--border); border-radius: 8px; padding: 7px 12px; font-size: 13px; color: var(--text-main); background: var(--body-bg); outline: none; cursor: pointer; }

    /* DASHBOARD: jatuh tempo */
    .jatuh-tempo-cell { display: flex; flex-direction: column; gap: 2px; }
    .jatuh-tempo-date { font-size: 13px; color: var(--text-main); font-weight: 500; }
    .jatuh-tempo-sisa { font-size: 11.5px; font-weight: 600; color: var(--text-muted); }
    .jatuh-tempo-sisa.danger  { color: var(--danger); }
    .jatuh-tempo-sisa.warning { color: #d97706; }

    /* RUPIAH */
    .rupiah-value { font-weight: 600; font-size: 13.5px; color: var(--text-main); }
    .rupiah-value.big { font-size: 15px; color: var(--danger); }

    /* SECTION HEADER (dashboard) */
    .section-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
    .section-title { font-family: var(--font-main); font-size: 15px; font-weight: 700; color: var(--text-main); }
    .section-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
      .sidebar.show { transform: translateX(0); }
      .main-wrapper { margin-left: 0; }
      .menu-toggle { display: inline-flex !important; }
    }
    .menu-toggle { display: none; width: 36px; height: 36px; border-radius: 8px; border: 1px solid var(--border); background: transparent; align-items: center; justify-content: center; font-size: 18px; color: var(--text-main); cursor: pointer; }
  </style>
  @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
@include('partials.sidebar')

<div class="main-wrapper">
  {{-- TOPBAR --}}
  <div class="topbar">
    <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">
      <i class="bi bi-list"></i>
    </button>
    <div>
      <div class="page-title">@yield('page_title', 'Dashboard')</div>
      <div class="breadcrumb-text">@yield('breadcrumb', 'SiHutang Sembako')</div>
    </div>
    <div class="topbar-right">
      <div class="date-badge">
        <i class="bi bi-calendar3"></i>
        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
      </div>
    </div>
  </div>

  {{-- FLASH MESSAGE --}}
  <div style="padding: 0 28px;">
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show mt-3" role="alert" style="border-radius:10px; font-size:13px;">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert" style="border-radius:10px; font-size:13px;">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
  </div>

  {{-- KONTEN HALAMAN --}}
  <div class="content-area">
    @yield('content')
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>