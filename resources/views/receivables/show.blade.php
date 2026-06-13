@extends('layouts.app')
@section('title', 'Riwayat Cicilan')
@section('page_title', 'Riwayat Cicilan')
@section('breadcrumb', 'Riwayat pembayaran cicilan pelanggan')

@section('content')
@php $sisa = $receivable->total_hutang - $receivable->sudah_dibayar; @endphp

<div style="max-width: 720px;">

    {{-- Info pelanggan --}}
    <div style="background:var(--primary-light);border-radius:10px;padding:16px;margin-bottom:20px;">
        <div style="font-weight:700;font-size:15px;color:var(--primary-dark);">
            {{ $receivable->nama_pelanggan }}
        </div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">
            {{ $receivable->no_hp }}
        </div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:6px;">
            Total hutang: <strong>Rp {{ number_format($receivable->total_hutang,0,',','.') }}</strong> ·
            Sudah dibayar: <strong style="color:var(--success)">Rp {{ number_format($receivable->sudah_dibayar,0,',','.') }}</strong>
        </div>
        <div style="font-size:16px;font-weight:700;color:var(--danger);margin-top:6px;">
            Sisa: Rp {{ number_format($sisa,0,',','.') }}
        </div>
    </div>

    {{-- Riwayat --}}
    <div class="table-card">
        <div class="table-toolbar" style="padding:14px 20px;">
            <span style="font-weight:700;font-size:14px;color:var(--text-main);">
                <i class="bi bi-clock-history"></i> Riwayat Pembayaran
            </span>
            <a href="{{ route('receivables.index') }}" class="btn-add" style="background:var(--text-muted);">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($receivable->payments as $p)
                    <tr>
                        <td style="color:var(--text-muted);">Cicilan {{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_bayar)->translatedFormat('d M Y') }}</td>
                        <td style="color:var(--success);font-weight:600;">
                            Rp {{ number_format($p->nominal,0,',','.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada pembayaran tercatat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($receivable->payments->count() > 0)
            <tfoot>
                <tr style="background:var(--body-bg);font-weight:700;">
                    <td colspan="2" style="text-align:right;padding:12px 16px;">Total Dibayar</td>
                    <td style="padding:12px 16px;color:var(--success);">
                        Rp {{ number_format($receivable->payments->sum('nominal'),0,',','.') }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection