<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Hutang - Toko Sembako</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h3 class="fw-bold mb-4" style="color: #0f3d3e;">Tambah Hutang</h3>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('debts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $s)
                                <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah') }}" placeholder="3200000">
                        @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tgl Ambil <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_ambil" class="form-control @error('tgl_ambil') is-invalid @enderror" value="{{ old('tgl_ambil') }}">
                            @error('tgl_ambil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tgl Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_jatuh_tempo" class="form-control @error('tgl_jatuh_tempo') is-invalid @enderror" value="{{ old('tgl_jatuh_tempo') }}">
                            @error('tgl_jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select">
                            <option value="belum" {{ old('status') == 'belum' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Barang yang diambil">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Nota (opsional)</label>
                        <input type="file" name="foto_nota" class="form-control @error('foto_nota') is-invalid @enderror">
                        @error('foto_nota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #0f3d3e;">Simpan</button>
                    <a href="{{ route('debts.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>