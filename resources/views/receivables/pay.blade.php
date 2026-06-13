@extends('layouts.app')
@section('title', 'Catat Pembayaran')
@section('page_title', 'Catat Pembayaran')
@section('breadcrumb', 'Pembayaran cicilan dari pelanggan')

@section('content')
@php $sisa = $receivable->total_hutang - $receivable->sudah_dibayar; @endphp

<div class="form-card" style="max-width: 640px;">

    {{-- Info pelanggan & sisa hutang --}}
    <div style="background:var(--primary-light);border-radius:10px;padding:16px;margin-bottom:20px;">
        <div style="font-weight:700;font-size:15px;color:var(--primary-dark);">
            {{ $receivable->nama_pelanggan }}
        </div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:6px;">
            Total hutang: <strong>Rp {{ number_format($receivable->total_hutang,0,',','.') }}</strong> ·
            Sudah dibayar: <strong style="color:var(--success)">Rp {{ number_format($receivable->sudah_dibayar,0,',','.') }}</strong>
        </div>
        <div style="font-size:16px;font-weight:700;color:var(--danger);margin-top:6px;">
            Sisa: Rp {{ number_format($sisa,0,',','.') }}
        </div>
    </div>

    @if($sisa <= 0)
        <div class="alert alert-success" style="font-size:13px;">
            <i class="bi bi-check-circle-fill"></i>
            Piutang ini sudah <strong>LUNAS</strong>. Tidak ada sisa pembayaran.
        </div>
    @else
        <form action="{{ route('receivables.pay', $receivable->id) }}" method="POST" id="formBayar">
            @csrf
            <div class="mb-3">
                <label class="form-label">
                    Nominal Pembayaran (Rp) <span style="color:var(--danger)">*</span>
                </label>
                <div class="d-flex gap-2">
                    <input type="number" name="nominal" id="nominal" class="form-control"
                           placeholder="Masukkan jumlah dibayar"
                           max="{{ $sisa }}"
                           value="{{ old('nominal') }}">
                    <button type="button" class="btn-cancel" style="white-space:nowrap;"
                            onclick="document.getElementById('nominal').value = {{ $sisa }}">
                        <i class="bi bi-cash"></i> Bayar Semua
                    </button>
                </div>
                @error('nominal')
                    <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                @enderror
                <small style="color:var(--text-muted);font-size:12px;">
                    Maksimal: Rp {{ number_format($sisa,0,',','.') }}
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Tanggal Pembayaran <span style="color:var(--danger)">*</span>
                </label>
                <input type="date" name="tgl_bayar" class="form-control"
                       value="{{ old('tgl_bayar', date('Y-m-d')) }}">
                @error('tgl_bayar')
                    <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-cash-coin"></i> Catat Pembayaran
                </button>
                <a href="{{ route('receivables.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    @endif

    {{-- Riwayat cicilan --}}
    <div style="margin-top:28px;">
        <div style="font-weight:700;font-size:14px;margin-bottom:12px;color:var(--text-main);">
            <i class="bi bi-clock-history"></i> Riwayat Pembayaran
        </div>

        @if($receivable->payments->count() == 0)
            <div style="font-size:13px;color:var(--text-muted);padding:12px;background:var(--body-bg);border-radius:10px;">
                Belum ada pembayaran tercatat.
            </div>
        @else
            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:80px;">No</th>
                            <th>Tanggal Bayar</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($receivable->payments as $p)
                            <tr>
                                <td style="color:var(--text-muted);">Cicilan {{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tgl_bayar)->translatedFormat('d M Y') }}</td>
                                <td style="color:var(--success);font-weight:600;">
                                    Rp {{ number_format($p->nominal,0,',','.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--body-bg);font-weight:700;">
                            <td colspan="2" style="text-align:right;padding:12px 16px;">Total Dibayar</td>
                            <td style="padding:12px 16px;color:var(--success);">
                                Rp {{ number_format($receivable->payments->sum('nominal'),0,',','.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection