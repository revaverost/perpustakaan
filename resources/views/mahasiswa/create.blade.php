@extends('layouts.app')

@section('content')
<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header text-white fw-bold py-3 d-flex align-items-center gap-2"
                     style="background: linear-gradient(135deg, #111E36, #1F3E6E);">
                    <i class="bi bi-person-plus-fill fs-5"></i>
                    <span>Tambah Anggota Mahasiswa</span>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('mahasiswa.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="nim" class="form-label fw-bold" style="color: #111E36;">
                                    NIM <span style="color: #9B1C1C;">*</span>
                                </label>
                                <input id="nim" type="text" name="nim"
                                       class="form-control @error('nim') is-invalid @enderror"
                                       value="{{ old('nim') }}" placeholder="Contoh: 230101001" maxlength="9" required>
                                @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Nama Lengkap</label>
                                <input type="text" name="nama"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama') }}" placeholder="Nama lengkap anggota" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold" style="color: #111E36;">Jurusan / Program Studi</label>
                                <input type="text" name="jurusan"
                                       class="form-control @error('jurusan') is-invalid @enderror"
                                       value="{{ old('jurusan') }}" placeholder="Teknik Informatika" required>
                                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" style="color: #111E36;">Angkatan</label>
                                <input type="number" name="angkatan"
                                       class="form-control @error('angkatan') is-invalid @enderror"
                                       value="{{ old('angkatan', date('Y')) }}" min="2000" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" required>
                                @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Email</label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">No. HP / WhatsApp</label>
                                <input type="tel" name="no_hp"
                                       class="form-control @error('no_hp') is-invalid @enderror"
                                       value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Password Login <span style="color: #9B1C1C;">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Konfirmasi Password <span style="color: #9B1C1C;">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                            </div>
                        </div> --}}

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #111E36;">Status Keanggotaan</label>
                            <select name="status_aktif" class="form-select @error('status_aktif') is-invalid @enderror" required>
                                <option value="1" {{ old('status_aktif') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status_aktif') == '0' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                            @error('status_aktif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between pt-2 border-top form-actions">
                            <a href="{{ route('mahasiswa.index') }}" class="btn px-4 text-white" style="background-color: #5E6D82;">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #156B66;">
                                <i class="bi bi-check-lg me-1"></i> Simpan Mahasiswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection