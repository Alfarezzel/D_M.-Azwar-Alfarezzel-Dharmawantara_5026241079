<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Supplier - Toko Sembako</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">

        <h3 class="fw-bold mb-4" style="color: #0f3d3e;">Tambah Supplier</h3>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('suppliers.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" placeholder="Contoh: Indofood Distribusi">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"
                                  placeholder="Alamat supplier">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                                  placeholder="Contoh: jenis barang yang dipasok">{{ old('keterangan') }}</textarea>
                    </div>

                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #0f3d3e;">
                        Simpan
                    </button>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Batal</a>

                </form>

            </div>
        </div>

    </div>
</body>
</html>