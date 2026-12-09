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
                        <span>Edit Data Petugas</span>
                    </div>
                    <span class="badge bg-white px-2 py-1" style="color: #111E36; font-family: monospace;">{{ $user->nip }}</span>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('user.update', $user->nip) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">NIP (Primary Key)</label>
                                <input type="text" class="form-control" style="background-color: #F1F5F9; color: #5E6D82;" value="{{ $user->nip }}" disabled readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Nama Petugas</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $user->nama) }}" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #111E36;">Role Akses</label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="Admin" {{ old('role', $user->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="Pustakawan" {{ old('role', $user->role) == 'Pustakawan' ? 'selected' : '' }}>Pustakawan</option>
                                </select>
                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #111E36;">
                                Password Baru <small class="fw-normal" style="color: #5E6D82;">(Kosongkan jika tidak ingin mengganti password)</small>
                            </label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Isi hanya jika ingin memperbarui password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between pt-2 border-top form-actions">
                            <a href="{{ route('user.index') }}" class="btn px-4 text-white" style="background-color: #5E6D82;">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn px-4 fw-semibold text-white" style="background-color: #C97009;">
                                <i class="bi bi-save me-1"></i> Perbarui Petugas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection