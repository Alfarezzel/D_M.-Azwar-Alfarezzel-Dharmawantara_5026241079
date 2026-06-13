<?php
namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // READ — tampilkan semua supplier
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    // CREATE (1/2) — form tambah
    public function create()
    {
        return view('suppliers.create');
    }

    // CREATE (2/2) — simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|min:3',
            'no_hp'      => 'nullable',
            'alamat'     => 'nullable',
            'keterangan' => 'nullable',
        ]);

        Supplier::create([
            'nama'       => $request->nama,
            'no_hp'      => $request->no_hp,
            'alamat'     => $request->alamat,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan!');
    }

    // UPDATE (1/2) — tampilkan form edit (data lama sudah terisi)
    public function edit(string $id)
    {
        // Cari supplier berdasarkan id; kalau tidak ada → error 404
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    // UPDATE (2/2) — simpan perubahan
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama'       => 'required|min:3',
            'no_hp'      => 'nullable',
            'alamat'     => 'nullable',
            'keterangan' => 'nullable',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'nama'       => $request->nama,
            'no_hp'      => $request->no_hp,
            'alamat'     => $request->alamat,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui!');
    }

    // DELETE — hapus data
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus!');
    }

    public function show(string $id) {}
}