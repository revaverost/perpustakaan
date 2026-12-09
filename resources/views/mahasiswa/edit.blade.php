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
                                <label class="form-label fw-bold" style="color: #111E36;">NIM (Primary Key)</label>
                                <input type="text" class="form-control" style="background-color: #F1F5F9; color: #5E6D82;" value="{{ $mahasiswa->nim }}" disabled readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $mahasiswa->nama) }}" placeholder="Nama lengkap anggota" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold" style="color: #111E36;">Jurusan / Program Studi</label>
                                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required>
                                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" style="color: #111E36;">Angkatan</label>
                                <input type="number" name="angkatan" class="form-control @error('angkatan') is-invalid @enderror" value="{{ old('angkatan', $mahasiswa->angkatan) }}" min="2000" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" required>
                                @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $mahasiswa->email) }}" placeholder="nama@kampus.ac.id" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">No. HP / WhatsApp</label>
                                <input type="tel" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $mahasiswa->no_hp) }}" placeholder="08xxxxxxxxxx">
                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Password Baru</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                            </div>
                        </div> --}}

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #111E36;">Status Keanggotaan</label>
                            <select name="status_aktif" class="form-select @error('status_aktif') is-invalid @enderror" required>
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