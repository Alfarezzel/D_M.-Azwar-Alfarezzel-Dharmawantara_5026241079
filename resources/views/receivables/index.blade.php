@extends('layouts.app')
@section('title', 'Piutang Pelanggan')
@section('page_title', 'Piutang Pelanggan')
@section('breadcrumb', 'Pelanggan yang masih punya hutang ke toko')

@section('content')
<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama pelanggan...">
        </div>
        <select class="filter-select" id="filterStatus">
            <option value="semua">Semua</option>
            <option value="belum">Masih Berhutang</option>
            <option value="lunas">Sudah Lunas</option>
        </select>
        <a href="{{ route('receivables.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Catat Piutang
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Keterangan</th>
                <th>Nota</th>
                <th>Total Hutang</th>
                <th>Sudah Bayar</th>
                <th>Sisa Hutang</th>
                <th>Tgl Hutang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabelPiutang">
            @forelse ($receivables as $r)
                @php
                    $sisa  = $r->total_hutang - $r->sudah_dibayar;
                    $lunas = $sisa <= 0;
                    $ini   = strtoupper(substr($r->nama_pelanggan, 0, 2));
                @endphp
                <tr data-nama="{{ strtolower($r->nama_pelanggan) }}"
                    data-status="{{ $lunas ? 'lunas' : 'belum' }}"
                    {{ $lunas ? 'style=opacity:0.6;' : '' }}>

                    {{-- Nama pelanggan + avatar --}}
                    <td>
                        <div class="supplier-cell">
                            <div class="supplier-avatar" style="background:#fce7f3;color:#be185d;">
                                {{ $ini }}
                            </div>
                            <div>
                                <div class="supplier-name">{{ $r->nama_pelanggan }}</div>
                                <div class="supplier-phone">{{ $r->no_hp }}</div>
                            </div>
                        </div>
                    </td>

                    {{-- Keterangan --}}
                    <td style="color: var(--text-muted); max-width: 160px;">
                        {{ $r->keterangan }}
                    </td>

                    {{-- Foto nota --}}
                    <td>
                        @if (!empty($r->foto_nota))
                            <a href="{{ asset('storage/receivables/' . $r->foto_nota) }}"
                               target="_blank" class="action-btn edit" title="Lihat Nota">
                                <i class="bi bi-image"></i>
                            </a>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">—</span>
                        @endif
                    </td>

                    {{-- Total hutang --}}
                    <td style="font-size:13px;">
                        Rp {{ number_format($r->total_hutang, 0, ',', '.') }}
                    </td>

                    {{-- Sudah dibayar --}}
                    <td style="color:var(--success);font-weight:600;font-size:13px;">
                        Rp {{ number_format($r->sudah_dibayar, 0, ',', '.') }}
                    </td>

                    {{-- Sisa hutang --}}
                    <td>
                        @if ($lunas)
                            <span class="status-badge lunas">
                                <i class="bi bi-check-circle-fill"></i> Lunas
                            </span>
                        @else
                            <span style="color:var(--danger);font-size:14px;font-weight:600;">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </span>
                        @endif
                    </td>

                    {{-- Tanggal hutang --}}
                    <td style="color: var(--text-muted);">
                        {{ \Carbon\Carbon::parse($r->tgl_hutang)->translatedFormat('d M Y') }}
                    </td>

                    {{-- Tombol aksi --}}
                    <td style="white-space: nowrap;">

                        {{-- TOMBOL BAYAR: link ke halaman pay, BUKAN modal --}}
                        @if (!$lunas)
                            <a href="{{ route('receivables.showPay', $r->id) }}"
                               class="action-btn pay" title="Catat Pembayaran">
                                <i class="bi bi-cash-coin"></i>
                            </a>
                        @endif

                        {{-- Edit --}}
                        <a href="{{ route('receivables.edit', $r->id) }}"
                           class="action-btn edit" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Hapus --}}
                        <form action="{{ route('receivables.destroy', $r->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data {{ $r->nama_pelanggan }}?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn delete" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                {{-- TIDAK ADA MODAL DI SINI -- semua sudah dipindah ke halaman pay --}}

            @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada data piutang pelanggan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    const inputCari    = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const tabel        = document.getElementById('tabelPiutang');

    function jalankanFilter() {
        const kataKunci = inputCari.value.toLowerCase();
        const status    = filterStatus.value;

        tabel.querySelectorAll('tr').forEach(function (baris) {
            // Ambil data dari attribute — lebih reliable daripada cari elemen
            const nama        = baris.getAttribute('data-nama') || '';
            const barisStatus = baris.getAttribute('data-status');

            const cocokNama   = nama.includes(kataKunci);
            const cocokStatus = status === 'semua' || barisStatus === status;

            baris.style.display = (cocokNama && cocokStatus) ? '' : 'none';
        });
    }

    inputCari.addEventListener('input', jalankanFilter);
    filterStatus.addEventListener('change', jalankanFilter);
</script>
@endpush
@endsection