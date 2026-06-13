@extends('layouts.app')
@section('title', 'Hutang Supplier')
@section('page_title', 'Hutang Supplier')
@section('breadcrumb', 'Daftar hutang toko ke supplier')

@section('content')
<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama supplier...">
        </div>
        <select class="filter-select" id="filterStatus">
            <option value="semua">Semua Status</option>
            <option value="belum">Belum Lunas</option>
            <option value="lunas">Lunas</option>
        </select>
        <select class="filter-select" id="filterTempo">
            <option value="semua">Semua Jatuh Tempo</option>
            <option value="dekat">7 Hari ke Depan</option>
            <option value="lewat">Sudah Lewat</option>
        </select>
        <a href="{{ route('debts.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Hutang
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Keterangan</th>
                <th>Nota</th>
                <th>Jumlah</th>
                <th>Tgl Ambil</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabelHutang">
            @forelse ($debts as $debt)
                @php
                    $tglTempo    = \Carbon\Carbon::parse($debt->tgl_jatuh_tempo);
                    $today       = \Carbon\Carbon::today();
                    $sisaHari    = $today->diffInDays($tglTempo, false);
                    $lewatTempo  = $debt->status == 'belum' && $tglTempo->isBefore($today);

                    if ($sisaHari < 0)      { $kategoriTempo = 'lewat'; $kelasSisa = 'danger';  $teksSisa = 'Lewat ' . abs((int)$sisaHari) . ' hari'; }
                    elseif ($sisaHari <= 7) { $kategoriTempo = 'dekat'; $kelasSisa = 'warning'; $teksSisa = (int)$sisaHari . ' hari lagi'; }
                    else                    { $kategoriTempo = 'normal'; $kelasSisa = '';        $teksSisa = (int)$sisaHari . ' hari lagi'; }

                    if ($debt->status == 'lunas') { $kelasSisa = ''; $teksSisa = 'Sudah dibayar'; }
                @endphp
                <tr data-nama="{{ strtolower($debt->supplier->nama) }}"
                    data-status="{{ $debt->status }}"
                    data-tempo="{{ $kategoriTempo }}"
                    id="baris-{{ $debt->id }}">
                    <td>
                        <div class="supplier-cell">
                            <div class="supplier-avatar">
                                {{ strtoupper(substr($debt->supplier->nama, 0, 2)) }}
                            </div>
                            <div class="supplier-name">{{ $debt->supplier->nama }}</div>
                        </div>
                    </td>
                    <td style="color: var(--text-muted); max-width: 180px;">{{ $debt->keterangan }}</td>
                    <td>
                        @if (!empty($debt->foto_nota))
                            <a href="{{ asset('uploads/' . $debt->foto_nota) }}" target="_blank"
                               class="action-btn edit" title="Lihat Nota">
                                <i class="bi bi-image"></i>
                            </a>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="rupiah-value {{ $debt->status == 'belum' && $sisaHari < 0 ? 'big' : '' }}">
                            Rp {{ number_format($debt->jumlah, 0, ',', '.') }}
                        </span>
                    </td>
                    <td style="color: var(--text-muted);">
                        {{ \Carbon\Carbon::parse($debt->tgl_ambil)->translatedFormat('d M Y') }}
                    </td>
                    <td>
                        <div class="jatuh-tempo-cell">
                            <div class="jatuh-tempo-date">
                                {{ $tglTempo->translatedFormat('d M Y') }}
                            </div>
                            <div class="jatuh-tempo-sisa {{ $kelasSisa }}">{{ $teksSisa }}</div>
                        </div>
                    </td>
                    <td id="status-{{ $debt->id }}">
                        @if ($debt->status == 'lunas')
                            <span class="status-badge lunas"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                        @elseif ($sisaHari <= 7 && $sisaHari >= 0)
                            <span class="status-badge mau-jatuh"><i class="bi bi-clock-fill"></i> Segera Bayar</span>
                        @else
                            <span class="status-badge belum"><i class="bi bi-circle-fill"></i> Belum Lunas</span>
                        @endif
                    </td>
                    <td style="white-space: nowrap;">
                        @if ($debt->status == 'belum')
                            <button class="action-btn pay" title="Tandai Lunas"
                                    onclick="tandaiLunas({{ $debt->id }})">
                                <i class="bi bi-check-circle"></i>
                            </button>
                        @endif
                        <a href="{{ route('debts.edit', $debt->id) }}" class="action-btn edit" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('debts.destroy', $debt->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus hutang ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn delete" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada data hutang supplier.</p>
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
    const filterTempo  = document.getElementById('filterTempo');
    const tabel        = document.getElementById('tabelHutang');

    function jalankanFilter() {
        const kataKunci = inputCari.value.toLowerCase();
        const status    = filterStatus.value;
        const tempo     = filterTempo.value;
        tabel.querySelectorAll('tr').forEach(function (baris) {
            const nama        = baris.getAttribute('data-nama') || '';
            const barisStatus = baris.getAttribute('data-status');
            const barisTempo  = baris.getAttribute('data-tempo');
            const cocokNama   = nama.includes(kataKunci);
            const cocokStatus = status === 'semua' || barisStatus === status;
            const cocokTempo  = tempo === 'semua' || barisTempo === tempo;
            baris.style.display = (cocokNama && cocokStatus && cocokTempo) ? '' : 'none';
        });
    }

    inputCari.addEventListener('input', jalankanFilter);
    filterStatus.addEventListener('change', jalankanFilter);
    filterTempo.addEventListener('change', jalankanFilter);

    function tandaiLunas(id) {
    if (!confirm('Tandai hutang ini sebagai LUNAS?')) return;

    // Kirim POST ke route debts.pay dengan CSRF token
    // (fetch di Laravel harus POST + sertakan X-CSRF-TOKEN)
    fetch('{{ url("debts") }}/' + id + '/pay', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(function(response) { return response.text(); })
    .then(function(hasil) {
        if (hasil.trim() === 'sukses') {
            // Update badge status langsung di DOM tanpa reload
            document.getElementById('status-' + id).innerHTML =
                '<span class="status-badge lunas"><i class="bi bi-check-circle-fill"></i> Lunas</span>';

            // Update data-status agar filter tetap akurat
            document.getElementById('baris-' + id).setAttribute('data-status', 'lunas');

            // Sembunyikan tombol tandai lunas
            const tombolPay = document.getElementById('baris-' + id).querySelector('.action-btn.pay');
            if (tombolPay) tombolPay.style.display = 'none';
        } else {
            alert('Gagal memperbarui status. Coba lagi.');
        }
    })
    .catch(function() { alert('Terjadi kesalahan koneksi.'); });
}
</script>
@endpush
@endsection