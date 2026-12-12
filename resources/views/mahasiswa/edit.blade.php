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
                        <span>Edit Data Mahasiswa</span>
                    </div>
                    <span class="badge bg-white px-2 py-1" style="color: #111E36; font-family: monospace;">{{ $mahasiswa->nim }}</span>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('mahasiswa.update', $mahasiswa->nim) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">NIM</label>
                                <input type="text" class="form-control" style="background-color: #F1F5F9; color: #5E6D82;" value="{{ $mahasiswa->nim }}" disabled readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-bold" style="color: #111E36;">
                                    Nama Lengkap <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="nama" type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $mahasiswa->nama) }}" placeholder="Nama lengkap anggota" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="jurusan" class="form-label fw-bold" style="color: #111E36;">
                                    Jurusan / Program Studi <span style="color: #9B1C1C;">*</span>
                                </label>
                                @php
                                    $daftarProdi = [
                                        'Rekayasa Perangkat Lunak',
                                        'Teknik Informatika',
                                        'Sistem Informasi',
                                        'Ilmu Komputer',
                                        'Teknologi Informasi',
                                        'Sains Data',
                                        'Teknik Elektro',
                                        'Manajemen',
                                        'Akuntansi',
                                        'Ilmu Komunikasi',
                                    ];
                                    $selectedProdi = old('jurusan', $mahasiswa->jurusan);
                                @endphp
                                <select id="jurusan" name="jurusan" class="form-select @error('jurusan') is-invalid @enderror" required>
                                    <option value="" disabled {{ $selectedProdi ? '' : 'selected' }}>-- Pilih Jurusan / Program Studi --</option>
                                    @foreach($daftarProdi as $prodi)
                                        <option value="{{ $prodi }}" {{ $selectedProdi === $prodi ? 'selected' : '' }}>
                                            {{ $prodi }}
                                        </option>
                                    @endforeach
                                    {{-- Tetap tampilkan nilai lama jika data sebelumnya di luar 10 daftar di atas --}}
                                    @if($selectedProdi && !in_array($selectedProdi, $daftarProdi))
                                        <option value="{{ $selectedProdi }}" selected>{{ $selectedProdi }}</option>
                                    @endif
                                </select>
                                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="angkatan" class="form-label fw-bold" style="color: #111E36;">
                                    Angkatan <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="angkatan" type="number" name="angkatan" class="form-control @error('angkatan') is-invalid @enderror" value="{{ old('angkatan', $mahasiswa->angkatan) }}" min="2000" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" required>
                                @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold" style="color: #111E36;">
                                    Email <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $mahasiswa->email) }}" placeholder="nama@kampus.ac.id" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label fw-bold" style="color: #111E36;">
                                    No. HP / WhatsApp <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="no_hp" type="tel" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $mahasiswa->no_hp) }}" placeholder="08xxxxxxxxxx" required>
                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="status_aktif" class="form-label fw-bold" style="color: #111E36;">
                                Status Keanggotaan <span style="color: #9B1C1C;">*</span>
                            </label>
                            <select id="status_aktif" name="status_aktif" class="form-select @error('status_aktif') is-invalid @enderror" required>
                                <option value="1" {{ old('status_aktif', $mahasiswa->status_aktif) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status_aktif', $mahasiswa->status_aktif) == 0 ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                            @error('status_aktif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between pt-2 border-top form-actions">
                            <a href="{{ route('mahasiswa.index') }}" class="btn px-4 text-white" style="background-color: #5E6D82;">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #C97009;">
                                <i class="bi bi-save me-1"></i> Perbarui Mahasiswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection