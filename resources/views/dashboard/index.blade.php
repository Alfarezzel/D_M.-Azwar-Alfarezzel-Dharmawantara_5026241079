@extends('layouts.app')

@section('title', 'Dashboard — SiHutang Sembako')
@section('page_title', 'Dashboard')
@section('breadcrumb', 'Ringkasan keuangan toko')

@section('content')

{{-- ALERT JATUH TEMPO --}}
@if ($jmlJatuhTempo > 0)
    <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:12px;
                padding:16px 20px;margin-bottom:24px;display:flex;gap:14px;align-items:flex-start;">
        <i class="bi bi-exclamation-triangle-fill" style="color:#d97706;font-size:20px;margin-top:2px;flex-shrink:0;"></i>
        <div>
            <div style="font-weight:700;font-size:14px;color:#92400e;">
                Perhatian — Hutang Mendekati Jatuh Tempo
            </div>
            <div style="font-size:13px;color:#b45309;margin-top:4px;">
                <strong>{{ $jmlJatuhTempo }} hutang supplier</strong>
                akan/sudah jatuh tempo dalam 7 hari. Total nominal:
                <strong>Rp {{ number_format($totalJatuhTempo, 0, ',', '.') }}</strong>.
                Segera rencanakan pembayaran agar kepercayaan supplier tetap terjaga.
            </div>
        </div>
    </div>
@endif

{{-- 4 STAT CARDS --}}
<div class="row g-3" style="margin-bottom:24px;">

    {{-- Total Hutang Supplier --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card danger">
            <div class="card-accent-line"></div>
            <div class="card-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
            <div class="card-label">Total Hutang Supplier</div>
            <div class="card-value">Rp {{ number_format($totalHutang, 0, ',', '.') }}</div>
            <div class="card-sub">dari {{ $jmlSupplierHutang }} supplier aktif</div>
        </div>
    </div>

    {{-- Jatuh Tempo 7 Hari --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card warning">
            <div class="card-accent-line"></div>
            <div class="card-icon"><i class="bi bi-clock-history"></i></div>
            <div class="card-label">Jatuh Tempo 7 Hari</div>
            <div class="card-value">Rp {{ number_format($totalJatuhTempo, 0, ',', '.') }}</div>
            <div class="card-sub">{{ $jmlJatuhTempo }} transaksi perlu dibayar</div>
        </div>
    </div>

    {{-- Piutang Pelanggan --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card success">
            <div class="card-accent-line"></div>
            <div class="card-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
            <div class="card-label">Piutang Pelanggan</div>
            <div class="card-value">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
            <div class="card-sub">dari {{ $jmlPelangganHutang }} pelanggan</div>
        </div>
    </div>

    {{-- Selisih Bersih --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card primary">
            <div class="card-accent-line"></div>
            <div class="card-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="card-label">Selisih Bersih</div>
            <div class="card-value">Rp {{ number_format($selisihBersih, 0, ',', '.') }}</div>
            <div class="card-sub">hutang − piutang</div>
        </div>
    </div>

</div>

{{-- TABEL HUTANG TERDEKAT JATUH TEMPO --}}
<div class="table-card">
    <div class="table-toolbar">
        <div>
            <div style="font-weight:700;font-size:15px;color:var(--text-main);">
                Hutang Supplier Terdekat Jatuh Tempo
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                Diurutkan dari yang paling mendesak
            </div>
        </div>
        <a href="{{ route('debts.index') }}" class="btn-add">
            <i class="bi bi-arrow-right"></i> Lihat Semua
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Jumlah</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($hutangTerdekat as $d)
                @php
                    $sisa = \Carbon\Carbon::now()->startOfDay()
                            ->diffInDays(\Carbon\Carbon::parse($d->tgl_jatuh_tempo)->startOfDay(), false);
                    $inisial = strtoupper(substr($d->supplier->nama ?? 'S', 0, 2));
                @endphp
                <tr>
                    <td>
                        <div class="supplier-cell">
                            <div class="supplier-avatar">{{ $inisial }}</div>
                            <div class="supplier-name">{{ $d->supplier->nama ?? '-' }}</div>
                        </div>
                    </td>
                    <td>
                        <span class="rupiah-value"
                              style="{{ ($sisa < 0) ? 'color:var(--danger);font-weight:700;' : '' }}">
                            Rp {{ number_format($d->jumlah, 0, ',', '.') }}
                        </span>
                    </td>
                    <td>
                        <div class="jatuh-tempo-cell">
                            <div class="jatuh-tempo-date">
                                {{ \Carbon\Carbon::parse($d->tgl_jatuh_tempo)->translatedFormat('d M Y') }}
                            </div>
                            <div class="jatuh-tempo-sisa {{ $sisa < 0 ? 'danger' : ($sisa <= 7 ? 'warning' : '') }}">
                                @if ($sisa < 0)
                                    Lewat {{ abs((int)$sisa) }} hari
                                @elseif ($sisa == 0)
                                    Hari ini!
                                @else
                                    {{ (int)$sisa }} hari lagi
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if ($sisa < 0)
                            <span class="status-badge belum">
                                <i class="bi bi-circle-fill"></i> Belum Lunas
                            </span>
                        @elseif ($sisa <= 7)
                            <span class="status-badge mau-jatuh">
                                <i class="bi bi-clock-fill"></i> Segera Bayar
                            </span>
                        @else
                            <span class="status-badge belum">
                                <i class="bi bi-circle-fill"></i> Belum Lunas
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-check-circle text-success"></i>
                            <p>Tidak ada hutang yang belum lunas. Bagus!</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection