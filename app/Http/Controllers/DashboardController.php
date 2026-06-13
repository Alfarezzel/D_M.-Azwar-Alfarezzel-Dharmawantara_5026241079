<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Receivable;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ── STATISTIK 1: Total hutang supplier belum lunas ──────────────
        $totalHutang      = Debt::where('status', 'belum')->sum('jumlah');
        $jmlSupplierHutang = Debt::where('status', 'belum')
                                ->distinct('supplier_id')
                                ->count('supplier_id');

        // ── STATISTIK 2: Jatuh tempo dalam 7 hari ───────────────────────
        $debtBelum = Debt::where('status', 'belum')->get();
        $totalJatuhTempo = 0;
        $jmlJatuhTempo   = 0;

        foreach ($debtBelum as $d) {
            $sisa = Carbon::now()->startOfDay()
                          ->diffInDays(Carbon::parse($d->tgl_jatuh_tempo)->startOfDay(), false);
            if ($sisa <= 7) {
                $totalJatuhTempo += $d->jumlah;
                $jmlJatuhTempo++;
            }
        }

        // ── STATISTIK 3: Piutang pelanggan belum lunas ──────────────────
        $receivables = Receivable::all();
        $totalPiutang      = 0;
        $jmlPelangganHutang = 0;
        foreach ($receivables as $r) {
            $sisa = $r->total_hutang - $r->sudah_dibayar;
            if ($sisa > 0) {
                $totalPiutang += $sisa;
                $jmlPelangganHutang++;
            }
        }

        // ── STATISTIK 4: Selisih bersih ─────────────────────────────────
        $selisihBersih = $totalHutang - $totalPiutang;

        // ── TABEL: 5 hutang terdekat jatuh tempo ────────────────────────
        $hutangTerdekat = Debt::with('supplier')
            ->where('status', 'belum')
            ->orderBy('tgl_jatuh_tempo', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalHutang',
            'jmlSupplierHutang',
            'totalJatuhTempo',
            'jmlJatuhTempo',
            'totalPiutang',
            'jmlPelangganHutang',
            'selisihBersih',
            'hutangTerdekat'
        ));
    }
}