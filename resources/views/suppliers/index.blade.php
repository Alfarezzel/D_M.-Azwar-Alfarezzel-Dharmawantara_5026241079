@extends('layouts.app')
@section('title', 'Data Supplier')
@section('page_title', 'Data Supplier')
@section('breadcrumb', 'Daftar pemasok barang toko')

@section('content')
<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama supplier...">
        </div>
        <a href="{{ route('suppliers.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Supplier
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Supplier</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabelSupplier">
            @forelse ($suppliers as $supplier)
                <tr data-nama="{{ strtolower($supplier->nama) }}">
                    <td>
                        <div class="supplier-cell">
                            <div class="supplier-avatar">
                                {{ strtoupper(substr($supplier->nama, 0, 2)) }}
                            </div>
                            <div class="supplier-name">{{ $supplier->nama }}</div>
                        </div>
                    </td>
                    <td style="color: var(--text-muted);">{{ $supplier->no_hp }}</td>
                    <td style="color: var(--text-muted); max-width: 220px;">{{ $supplier->alamat }}</td>
                    <td style="color: var(--text-muted); max-width: 180px;">{{ $supplier->keterangan }}</td>
                    <td style="white-space: nowrap;">
                        <a href="{{ route('suppliers.edit', $supplier->id) }}"
                           class="action-btn edit" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus supplier ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn delete" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada data supplier.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    const inputCari = document.getElementById('searchInput');
    const tabel = document.getElementById('tabelSupplier');
    inputCari.addEventListener('input', function () {
        const kataKunci = this.value.toLowerCase();
        tabel.querySelectorAll('tr').forEach(function (baris) {
            const nama = baris.getAttribute('data-nama') || '';
            baris.style.display = nama.includes(kataKunci) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection