{{-- =====================================================================
     FILE: resources/views/about/index.blade.php
     KONVERSI dari: about.php
     FP Individual — tanpa data kelompok
===================================================================== --}}

@extends('layouts.app')

@section('title', 'Panduan — SiHutang Sembako')
@section('page_title', 'Panduan Penggunaan')
@section('breadcrumb', 'Cara menggunakan sistem')

@push('styles')
<style>
  .doc-card { background: var(--card-bg); border-radius: 14px; border: 1px solid var(--border); padding: 28px; margin-bottom: 20px; }
  .doc-card h2 { font-family: var(--font-main); font-size: 17px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
  .doc-card .sub { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }
  .step-item { display: flex; gap: 14px; margin-bottom: 16px; }
  .step-num { width: 30px; height: 30px; border-radius: 8px; background: var(--primary); color: white; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 14px; }
  .step-text strong { font-size: 14px; color: var(--text-main); }
  .step-text p { font-size: 13px; color: var(--text-muted); margin: 2px 0 0; }
  .legend-item { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
  .faq-item { border-bottom: 1px solid var(--border); padding: 14px 0; }
  .faq-item:last-child { border-bottom: none; }
  .faq-q { font-size: 14px; font-weight: 600; color: var(--text-main); margin-bottom: 4px; }
  .faq-a { font-size: 13px; color: var(--text-muted); }
</style>
@endpush

@section('content')

  {{-- TENTANG SISTEM --}}
  <div class="doc-card">
    <h2>Tentang SiHutang Sembako</h2>
    <p class="sub">Sistem manajemen hutang untuk toko sembako</p>
    <p style="font-size:14px; color:var(--text-main); line-height:1.7;">
      SiHutang Sembako membantu pemilik toko mencatat dan memantau dua jenis hutang:
      <strong>hutang ke supplier</strong> (barang diambil dulu, dibayar nanti) dan
      <strong>piutang dari pelanggan</strong> (pelanggan berbelanja secara hutang).
      Tujuan utamanya adalah menjaga arus kas tetap sehat dan memastikan pembayaran ke
      supplier tidak terlambat agar kepercayaan tetap terjaga.
    </p>
    <div style="margin-top:16px; display:flex; flex-wrap:wrap; gap:8px;">
      @foreach (['Laravel 11', 'PHP 8', 'MySQL', 'Bootstrap 5', 'Bootstrap Icons', 'XAMPP'] as $tech)
        <span style="background:var(--primary-light); color:var(--primary); font-size:12px; font-weight:600; padding:4px 12px; border-radius:99px;">
          {{ $tech }}
        </span>
      @endforeach
    </div>
  </div>

  {{-- LANGKAH PENGGUNAAN --}}
  <div class="doc-card">
    <h2>Langkah Penggunaan</h2>
    <p class="sub">Alur kerja sistem dari awal</p>

    @foreach ([
      ['Tambah Data Supplier',        'Buka menu Data Supplier, tambahkan supplier yang biasa memasok barang ke toko.'],
      ['Catat Hutang ke Supplier',    'Saat mengambil barang dengan sistem bayar nanti, catat di menu Hutang Supplier lengkap dengan tanggal jatuh tempo.'],
      ['Pantau Dashboard',            'Dashboard menampilkan total hutang, hutang yang akan jatuh tempo, dan piutang pelanggan dalam satu layar.'],
      ['Tandai Lunas Saat Membayar',  'Setelah membayar supplier, ubah status hutang menjadi lunas melalui halaman edit.'],
      ['Catat Piutang Pelanggan',     'Catat pelanggan yang berhutang dan rekam cicilan pembayarannya satu per satu.'],
    ] as $i => [$judul, $desc])
      <div class="step-item">
        <div class="step-num">{{ $i + 1 }}</div>
        <div class="step-text">
          <strong>{{ $judul }}</strong>
          <p>{{ $desc }}</p>
        </div>
      </div>
    @endforeach
  </div>

  {{-- ARTI WARNA STATUS --}}
  <div class="doc-card">
    <h2>Arti Warna Status</h2>
    <p class="sub">Panduan membaca warna pada tabel</p>
    <div class="legend-item">
      <span class="status-badge belum"><i class="bi bi-circle-fill"></i> Belum Lunas</span>
      <span style="font-size:13px; color:var(--text-muted);">Hutang masih harus dibayar</span>
    </div>
    <div class="legend-item">
      <span class="status-badge mau-jatuh" style="background:#fffbeb; color:#b45309;"><i class="bi bi-clock-fill"></i> Segera Bayar</span>
      <span style="font-size:13px; color:var(--text-muted);">Jatuh tempo dalam 7 hari ke depan</span>
    </div>
    <div class="legend-item">
      <span class="status-badge lunas"><i class="bi bi-check-circle-fill"></i> Lunas</span>
      <span style="font-size:13px; color:var(--text-muted);">Hutang sudah dibayar penuh</span>
    </div>
  </div>

  {{-- FAQ --}}
  <div class="doc-card">
    <h2>Pertanyaan Umum (FAQ)</h2>
    <p class="sub">Pertanyaan yang sering muncul</p>

    @foreach ([
      ['Apa beda hutang supplier dan piutang pelanggan?',
       'Hutang supplier = toko berhutang ke pemasok. Piutang pelanggan = pelanggan berhutang ke toko.'],
      ['Bagaimana cara mencatat pelanggan yang membayar sebagian?',
       'Klik tombol Bayar pada piutang pelanggan, lalu masukkan nominal yang dibayar. Sisa hutang akan otomatis dihitung.'],
      ['Kenapa ada angka merah di menu sidebar?',
       'Angka itu menunjukkan jumlah hutang supplier yang akan jatuh tempo dalam 7 hari, sebagai pengingat agar tidak terlambat membayar.'],
      ['Apakah data aman jika browser ditutup?',
       'Ya, semua data tersimpan di database MySQL. Data tidak akan hilang selama XAMPP berjalan dan database tidak dihapus.'],
    ] as [$q, $a])
      <div class="faq-item">
        <div class="faq-q">{{ $q }}</div>
        <div class="faq-a">{{ $a }}</div>
      </div>
    @endforeach
  </div>

  {{-- INFO PROJECT --}}
  <div class="doc-card" style="margin-bottom:0;">
    <h2>Informasi Project</h2>
    <p class="sub">Detail final project</p>
    <p style="font-size:13px; color:var(--text-muted); line-height:2; margin:0;">
      <i class="bi bi-shop me-2"></i> Toko Sembako Makmur<br>
      <i class="bi bi-code-slash me-2"></i> Final Project Pemrograman Web<br>
      <i class="bi bi-stack me-2"></i> Laravel 11, Bootstrap 5, PHP 8, MySQL<br>
      <i class="bi bi-calendar me-2"></i> {{ date('Y') }}
    </p>
  </div>

@endsection