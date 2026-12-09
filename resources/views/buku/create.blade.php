@extends('layouts.app')

@section('content')
<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header text-white fw-bold py-3 d-flex align-items-center gap-2"
                     style="background: linear-gradient(135deg, #111E36, #1F3E6E);">
                    <i class="bi bi-journal-plus fs-5"></i>
                    <span>Tambah Buku Baru</span>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('buku.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="kode_buku" class="form-label fw-bold" style="color: #111E36;">
                                    Kode Buku <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="kode_buku" type="text" name="kode_buku"
                                       class="form-control @error('kode_buku') is-invalid @enderror"
                                       value="{{ old('kode_buku') }}" placeholder="Contoh: 250001" maxlength="6" required>
                                @error('kode_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="harga" class="form-label fw-bold" style="color: #111E36;">
                                    Harga Buku (Rp) <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="harga" type="number" name="harga"
                                       class="form-control @error('harga') is-invalid @enderror"
                                       value="{{ old('harga', 0) }}" min="0" placeholder="Contoh: 150000" required>
                                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="judul" class="form-label fw-bold" style="color: #111E36;">
                                Judul Buku <span style="color: #9B1C1C;">*</span>
                            </label>
                            <input id="judul" type="text" name="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul') }}" placeholder="Masukkan judul buku" required>
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Pengarang</label>
                                <input type="text" name="pengarang"
                                       class="form-control @error('pengarang') is-invalid @enderror"
                                       value="{{ old('pengarang') }}" placeholder="Nama pengarang" required>
                                @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Penerbit</label>
                                <input type="text" name="penerbit"
                                       class="form-control @error('penerbit') is-invalid @enderror"
                                       value="{{ old('penerbit') }}" placeholder="Nama penerbit" required>
                                @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold" style="color: #111E36;">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit"
                                       class="form-control @error('tahun_terbit') is-invalid @enderror"
                                       value="{{ old('tahun_terbit', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" required>
                                @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" style="color: #111E36;">Kategori</label>
                                <input type="text" name="kategori"
                                       class="form-control @error('kategori') is-invalid @enderror"
                                       value="{{ old('kategori') }}" placeholder="Contoh: Komputer" required>
                                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" style="color: #111E36;">Stok Awal</label>
                                <input type="number" name="stok"
                                       class="form-control @error('stok') is-invalid @enderror"
                                       value="{{ old('stok', 1) }}" min="0" placeholder="Jumlah stok" required>
                                @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #111E36;">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak"
                                   class="form-control @error('lokasi_rak') is-invalid @enderror"
                                   value="{{ old('lokasi_rak') }}" placeholder="Contoh: R-01" required>
                            @error('lokasi_rak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between pt-2 border-top form-actions">
                            <a href="{{ route('buku.index') }}" class="btn px-4 text-white" style="background-color: #5E6D82;">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #156B66;">
                                <i class="bi bi-check-lg me-1"></i> Simpan Buku
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection