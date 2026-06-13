<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Piutang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h3 class="fw-bold mb-4" style="color:#0f3d3e;">Tambah Piutang</h3>
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <form action="{{ route('receivables.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" value="{{ old('nama_pelanggan') }}">
                    @error('nama_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Total Hutang (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="total_hutang" class="form-control @error('total_hutang') is-invalid @enderror" value="{{ old('total_hutang') }}">
                        @error('total_hutang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tgl Hutang <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_hutang" class="form-control @error('tgl_hutang') is-invalid @enderror" value="{{ old('tgl_hutang') }}">
                        @error('tgl_hutang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Nota (opsional)</label>
                    <input type="file" name="foto_nota" class="form-control">
                </div>
                <button type="submit" class="btn text-white fw-semibold" style="background-color:#0f3d3e;">Simpan</button>
                <a href="{{ route('receivables.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div></div>
    </div>
</body>
</html>