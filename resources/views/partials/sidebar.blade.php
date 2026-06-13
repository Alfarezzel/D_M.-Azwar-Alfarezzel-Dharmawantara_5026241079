{{-- =====================================================================
     FILE: resources/views/partials/sidebar.blade.php
     KONVERSI dari: includes/sidebar.php
     Perubahan: $_SESSION → Auth::user(), mysqli_query → Eloquent,
                echo $path_prefix → route(), PHP if → @if
===================================================================== --}}

@php
  use App\Models\Debt;
  use Carbon\Carbon;

  // Hitung hutang yang jatuh tempo <= 7 hari (badge merah)
  $jumlahJatuhTempo = Debt::where('status', 'belum')
      ->get()
      ->filter(fn($d) => Carbon::parse($d->tgl_jatuh_tempo)->diffInDays(now(), false) >= -7
                      && Carbon::parse($d->tgl_jatuh_tempo)->isFuture() === false
                         || Carbon::parse($d->tgl_jatuh_tempo)->diffInDays(now(), false) <= 0
                            && Carbon::parse($d->tgl_jatuh_tempo)->diffInDays(now(), false) >= -7)
      ->count();

  // Lebih simpel: ambil yang jatuh tempo dalam 7 hari ke depan atau sudah lewat
  $jumlahJatuhTempo = Debt::where('status', 'belum')
      ->whereDate('tgl_jatuh_tempo', '<=', Carbon::now()->addDays(7))
      ->count();

  // Data user login
  $namaUser = Auth::check() ? Auth::user()->name : 'Pengguna';
  $inisial   = strtoupper(substr($namaUser, 0, 2));

  // Tentukan halaman aktif dari route sekarang
  $routeAktif = request()->route()->getName() ?? '';
@endphp

<div class="sidebar" id="sidebar">

  {{-- Brand --}}
  <div class="sidebar-brand">
    <span class="brand-icon"><i class="bi bi-shop"></i></span>
    <span class="brand-name">SiHutang</span>
    <div class="brand-sub">Toko Sembako Makmur</div>
  </div>

  {{-- Menu Utama --}}
  <div class="sidebar-section-label">Menu Utama</div>
  <nav class="sidebar-nav">
    <a href="{{ route('dashboard') }}"
       class="{{ Str::startsWith($routeAktif, 'dashboard') ? 'active' : '' }}">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('suppliers.index') }}"
       class="{{ Str::startsWith($routeAktif, 'suppliers') ? 'active' : '' }}">
      <i class="bi bi-truck"></i> Data Supplier
    </a>
    <a href="{{ route('debts.index') }}"
       class="{{ Str::startsWith($routeAktif, 'debts') ? 'active' : '' }}">
      <i class="bi bi-cash-stack"></i> Hutang Supplier
      @if ($jumlahJatuhTempo > 0)
        <span class="badge-nav">{{ $jumlahJatuhTempo }}</span>
      @endif
    </a>
  </nav>

  {{-- Menu Pelanggan --}}
  <div class="sidebar-section-label">Pelanggan</div>
  <nav class="sidebar-nav">
    <a href="{{ route('receivables.index') }}"
       class="{{ Str::startsWith($routeAktif, 'receivables') ? 'active' : '' }}">
      <i class="bi bi-person-lines-fill"></i> Piutang Pelanggan
    </a>
  </nav>

  {{-- Lainnya --}}
  <div class="sidebar-section-label">Lainnya</div>
  <nav class="sidebar-nav">
    <a href="{{ route('about') }}"
       class="{{ $routeAktif === 'about' ? 'active' : '' }}">
      <i class="bi bi-book"></i> Tentang Aplikasi
    </a>
  </nav>

  {{-- User info + logout --}}
  <div class="sidebar-user">
    <div class="avatar">{{ $inisial }}</div>
    <div>
      <div class="user-name">{{ $namaUser }}</div>
      <div class="user-role">Pemilik Toko</div>
    </div>
    {{-- <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="logout-btn" title="Keluar">
      <i class="bi bi-box-arrow-right"></i>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form> --}}
  </div>

</div>