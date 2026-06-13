<?php
namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\ReceivablePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReceivableController extends Controller
{
    public function index()
    {
        $receivables = Receivable::latest()->get();
        return view('receivables.index', compact('receivables'));
    }

    public function create()
    {
        return view('receivables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|min:3',
            'total_hutang'   => 'required|numeric',
            'tgl_hutang'     => 'required|date',
            'no_hp'          => 'nullable',
            'keterangan'     => 'nullable',
            'foto_nota'      => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $data = $request->only(['nama_pelanggan','no_hp','total_hutang','tgl_hutang','keterangan']);
        $data['sudah_dibayar'] = 0;

        if ($request->hasFile('foto_nota')) {
            $foto = $request->file('foto_nota');
            $foto->storeAs('receivables', $foto->hashName(), 'public');
            $data['foto_nota'] = $foto->hashName();
        }

        Receivable::create($data);
        return redirect()->route('receivables.index')->with('success', 'Piutang berhasil ditambahkan!');
    }

    // Tampilkan halaman riwayat cicilan
    public function show(string $id)
    {
        $receivable = Receivable::with('payments')->findOrFail($id);
        return view('receivables.show', compact('receivable'));
    }

    public function edit(string $id)
    {
        $receivable = Receivable::findOrFail($id);
        return view('receivables.edit', compact('receivable'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|min:3',
            'total_hutang'   => 'required|numeric',
            'tgl_hutang'     => 'required|date',
            'no_hp'          => 'nullable',
            'keterangan'     => 'nullable',
            'foto_nota'      => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $receivable = Receivable::findOrFail($id);
        $data = $request->only(['nama_pelanggan','no_hp','total_hutang','tgl_hutang','keterangan']);

        if ($request->hasFile('foto_nota')) {
            if ($receivable->foto_nota) {
                Storage::disk('public')->delete('receivables/'.$receivable->foto_nota);
            }
            $foto = $request->file('foto_nota');
            $foto->storeAs('receivables', $foto->hashName(), 'public');
            $data['foto_nota'] = $foto->hashName();
        }

        $receivable->update($data);
        return redirect()->route('receivables.index')->with('success', 'Piutang berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $receivable = Receivable::findOrFail($id);
        if ($receivable->foto_nota) {
            Storage::disk('public')->delete('receivables/'.$receivable->foto_nota);
        }
        $receivable->delete();
        return redirect()->route('receivables.index')->with('success', 'Piutang berhasil dihapus!');
    }

    // Tampilkan halaman form catat pembayaran + riwayat
    public function showPay(string $id)
    {
        $receivable = Receivable::with('payments')->findOrFail($id);
        return view('receivables.pay', compact('receivable'));
    }

    // Proses catat 1 cicilan
    public function pay(Request $request, string $id)
    {
        $receivable = Receivable::findOrFail($id);
        $sisa = $receivable->total_hutang - $receivable->sudah_dibayar;

        $request->validate([
            'nominal'   => "required|numeric|min:1|max:$sisa",
            'tgl_bayar' => 'required|date',
        ]);

        $nominal = min($request->nominal, $sisa);

        ReceivablePayment::create([
            'receivable_id' => $receivable->id,
            'nominal'       => $nominal,
            'tgl_bayar'     => $request->tgl_bayar,
        ]);

        $receivable->sudah_dibayar += $nominal;
        $receivable->save();

        return redirect()->route('receivables.showPay', $receivable->id)
                         ->with('success', 'Pembayaran Rp '.number_format($nominal,0,',','.').' berhasil dicatat!');
    }

    // Proses lunasi sisa sekaligus
    public function payAll(string $id)
    {
        $receivable = Receivable::findOrFail($id);
        $sisa = $receivable->total_hutang - $receivable->sudah_dibayar;

        if ($sisa > 0) {
            ReceivablePayment::create([
                'receivable_id' => $receivable->id,
                'nominal'       => $sisa,
                'tgl_bayar'     => now()->format('Y-m-d'),
            ]);
            $receivable->sudah_dibayar = $receivable->total_hutang;
            $receivable->save();
        }

        return redirect()->route('receivables.showPay', $receivable->id)
                         ->with('success', 'Piutang berhasil dilunasi!');
    }
}