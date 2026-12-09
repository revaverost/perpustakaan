@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Profil Saya</h4>
        <p class="small mb-0" style="color: #5E6D82;">Kelola informasi akun dan password</p>
    </div>
</div>

<div class="row g-4">
    {{-- KARTU INFORMASI AKUN --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-top: 3px solid #1F3E6E !important;">
            <div class="card-header text-white fw-bold py-3 d-flex align-items-center gap-2"
                 style="background: linear-gradient(135deg, #111E36, #1F3E6E);">
                <i class="bi bi-person-badge fs-5"></i>
                <span>Informasi Akun</span>
            </div>
            <div class="card-body p-4 bg-white">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #111E36;">NIP</label>
                        <input type="text" class="form-control" style="background-color: #F1F5F9; color: #5E6D82; font-family: monospace;" value="{{ $user->nip }}" disabled>
                        <div class="form-text" style="color: #5E6D82;">NIP tidak dapat diubah.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #111E36;">Role</label>
                        <input type="text" class="form-control" style="background-color: #F1F5F9; color: #5E6D82;" value="{{ $user->role }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold" style="color: #111E36;">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $user->nama) }}" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-bold" style="color: #111E36;">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #156B66;">
                        <i class="bi bi-save me-1"></i> Simpan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- KARTU UBAH PASSWORD --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-top: 3px solid #9B1C1C !important;">
            <div class="card-header text-white fw-bold py-3 d-flex align-items-center gap-2"
                 style="background: linear-gradient(135deg, #111E36, #9B1C1C);">
                <i class="bi bi-shield-lock fs-5"></i>
                <span>Ubah Password</span>
            </div>
            <div class="card-body p-4 bg-white">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-bold" style="color: #111E36;">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold" style="color: #111E36;">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-bold" style="color: #111E36;">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #9B1C1C;">
                        <i class="bi bi-key me-1"></i> Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection