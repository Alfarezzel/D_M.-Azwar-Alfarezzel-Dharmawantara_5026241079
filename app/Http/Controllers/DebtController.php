<?php
namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DebtController extends Controller
{
    public function index()
    {
        $debts = Debt::with('supplier')->latest()->get();
        return view('debts.index', compact('debts'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        return view('debts.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'     => 'required',
            'jumlah'          => 'required|numeric',
            'tgl_ambil'       => 'required|date',
            'tgl_jatuh_tempo' => 'required|date',
            'status'          => 'required',
            'keterangan'      => 'nullable',
            'foto_nota'       => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $data = $request->only(['supplier_id','jumlah','keterangan','tgl_ambil','tgl_jatuh_tempo','status']);

        if ($request->hasFile('foto_nota')) {
            $foto = $request->file('foto_nota');
            $foto->storeAs('debts', $foto->hashName(), 'public');
            $data['foto_nota'] = $foto->hashName();
        }

        Debt::create($data);
        return redirect()->route('debts.index')->with('success', 'Hutang berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $debt = Debt::findOrFail($id);
        $suppliers = Supplier::orderBy('nama')->get();
        return view('debts.edit', compact('debt', 'suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'supplier_id'     => 'required',
            'jumlah'          => 'required|numeric',
            'tgl_ambil'       => 'required|date',
            'tgl_jatuh_tempo' => 'required|date',
            'status'          => 'required',
            'keterangan'      => 'nullable',
            'foto_nota'       => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $debt = Debt::findOrFail($id);
        $data = $request->only(['supplier_id','jumlah','keterangan','tgl_ambil','tgl_jatuh_tempo','status']);

        if ($request->hasFile('foto_nota')) {
            if ($debt->foto_nota) {
                Storage::disk('public')->delete('debts/'.$debt->foto_nota);
            }
            $foto = $request->file('foto_nota');
            $foto->storeAs('debts', $foto->hashName(), 'public');
            $data['foto_nota'] = $foto->hashName();
        }

        $debt->update($data);
        return redirect()->route('debts.index')->with('success', 'Hutang berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $debt = Debt::findOrFail($id);
        if ($debt->foto_nota) {
            Storage::disk('public')->delete('debts/'.$debt->foto_nota);
        }
        $debt->delete();
        return redirect()->route('debts.index')->with('success', 'Hutang berhasil dihapus!');
    }

    public function show(string $id) {}

    // ----------------------------------------------------------------
    // TANDAI LUNAS — dipanggil via fetch() dari debts/index.blade.php
    // Tidak me-redirect, hanya return teks "sukses" yang dibaca JS
    // ----------------------------------------------------------------
    public function markLunas(string $id)
    {
        $debt = Debt::findOrFail($id);
        $debt->update(['status' => 'lunas']);

        // Return teks polos "sukses" — bukan JSON, bukan redirect
        // JavaScript di debts/index.blade.php cek: if (hasil.trim() === 'sukses')
        return response('sukses', 200);
    }
}