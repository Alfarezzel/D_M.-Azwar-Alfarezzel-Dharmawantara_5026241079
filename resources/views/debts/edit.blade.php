<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hutang - Toko Sembako</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h3 class="fw-bold mb-4" style="color: #0f3d3e;">Edit Hutang</h3>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('debts.update', $debt->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select">
                            @foreach ($suppliers as $s)
                                <option value="{{ $s->id }}" {{ old('supplier_id', $debt->supplier_id) == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $debt->jumlah) }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tgl Ambil <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_ambil" class="form-control" value="{{ old('tgl_ambil', \Carbon\Carbon::parse($debt->tgl_ambil)->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tgl Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_jatuh_tempo" class="form-control" value="{{ old('tgl_jatuh_tempo', \Carbon\Carbon::parse($debt->tgl_jatuh_tempo)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select">
                            <option value="belum" {{ old('status', $debt->status) == 'belum' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="lunas" {{ old('status', $debt->status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $debt->keterangan) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Nota (kosongkan jika tidak diubah)</label>
                        <input type="file" name="foto_nota" class="form-control">
                        @if ($debt->foto_nota)
                            <div class="mt-2">
                                <small class="text-muted">Foto saat ini:</small><br>
                                <img src="{{ asset('storage/debts/'.$debt->foto_nota) }}" style="width:120px;" class="rounded mt-1">
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #0f3d3e;">Update</button>
                    <a href="{{ route('debts.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>