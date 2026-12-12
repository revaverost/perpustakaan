@extends('layouts.app')

@section('content')
<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header text-white fw-bold py-3 d-flex align-items-center justify-content-between"
                     style="background: linear-gradient(135deg, #111E36, #C97009);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square fs-5"></i>
                        <span>Edit Data Buku</span>
                    </div>
                    <span class="badge bg-white px-2 py-1" style="color: #111E36;">{{ $buku->kode_buku }}</span>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('buku.update', $buku->kode_buku) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Kode Buku</label>
                                <input type="text" class="form-control" style="background-color: #F1F5F9; color: #5E6D82;" value="{{ $buku->kode_buku }}" disabled readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="harga" class="form-label fw-bold" style="color: #111E36;">
                                    Harga Buku (Rp) <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="harga" type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $buku->harga) }}" min="0" placeholder="Contoh: 150000" required>
                                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="judul" class="form-label fw-bold" style="color: #111E36;">
                                Judul Buku <span style="color: #9B1C1C;">*</span>
                            </label>
                            <input id="judul" type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $buku->judul) }}" placeholder="Masukkan judul buku" required>
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="pengarang" class="form-label fw-bold" style="color: #111E36;">
                                    Pengarang <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="pengarang" type="text" name="pengarang" class="form-control @error('pengarang') is-invalid @enderror" value="{{ old('pengarang', $buku->pengarang) }}" placeholder="Nama pengarang" required>
                                @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="penerbit" class="form-label fw-bold" style="color: #111E36;">
                                    Penerbit <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="penerbit" type="text" name="penerbit" class="form-control @error('penerbit') is-invalid @enderror" value="{{ old('penerbit', $buku->penerbit) }}" placeholder="Nama penerbit" required>
                                @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="tahun_terbit" class="form-label fw-bold" style="color: #111E36;">
                                    Tahun Terbit <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="tahun_terbit" type="number" name="tahun_terbit" class="form-control @error('tahun_terbit') is-invalid @enderror" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" required>
                                @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="kategori" class="form-label fw-bold" style="color: #111E36;">
                                    Kategori <span style="color: #9B1C1C;">*</span>
                                </label>
                                @php
                                    $daftarKategori = [
                                        'Rekayasa Perangkat Lunak',
                                        'Pemrograman & Algoritma',
                                        'Basis Data',
                                        'Jaringan & Keamanan Siber',
                                        'Kecerdasan Buatan & Data',
                                        'Sistem Operasi',
                                        'Matematika & Statistika',
                                        'Teknik & Rekayasa',
                                        'Ekonomi & Bisnis',
                                        'Manajemen & Akuntansi',
                                        'Hukum & Politik',
                                        'Komunikasi & Sosial',
                                        'Sastra & Bahasa',
                                        'Sejarah & Filsafat',
                                        'Metodologi Penelitian',
                                    ];
                                    $selectedKategori = old('kategori', $buku->kategori);
                                @endphp
                                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                    <option value="" disabled {{ $selectedKategori ? '' : 'selected' }}>-- Pilih Kategori --</option>
                                    @foreach($daftarKategori as $kat)
                                        <option value="{{ $kat }}" {{ $selectedKategori === $kat ? 'selected' : '' }}>
                                            {{ $kat }}
                                        </option>
                                    @endforeach
                                    @if($selectedKategori && !in_array($selectedKategori, $daftarKategori))
                                        <option value="{{ $selectedKategori }}" selected>{{ $selectedKategori }}</option>
                                    @endif
                                </select>
                                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="stok" class="form-label fw-bold" style="color: #111E36;">
                                    Stok Buku <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="stok" type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $buku->stok) }}" min="0" placeholder="Jumlah stok" required>
                                @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="lokasi_rak" class="form-label fw-bold" style="color: #111E36;">
                                Lokasi Rak <span style="color: #9B1C1C;">*</span>
                            </label>
                            <input id="lokasi_rak" type="text" name="lokasi_rak" class="form-control @error('lokasi_rak') is-invalid @enderror" value="{{ old('lokasi_rak', $buku->lokasi_rak) }}" placeholder="Contoh: R-01" required>
                            @error('lokasi_rak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between pt-2 border-top form-actions">
                            <a href="{{ route('buku.index') }}" class="btn px-4 text-white" style="background-color: #5E6D82;">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #C97009;">
                                <i class="bi bi-save me-1"></i> Perbarui Buku
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection