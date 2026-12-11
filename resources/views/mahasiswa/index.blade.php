@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Data Mahasiswa / Anggota</h4>
        <p class="small mb-0" style="color: #5E6D82;">Kelola informasi anggota perpustakaan</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('mahasiswa.create') }}" class="btn text-white shadow-sm px-3 fw-semibold" style="background-color: #1F3E6E;">
            <i class="bi bi-person-add me-1"></i> Tambah Mahasiswa
        </a>
    </div>
</div>

{{-- FORM PENCARIAN MAHASISWA --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3 bg-white">
        <form action="{{ route('mahasiswa.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9 col-lg-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="color: #5E6D82;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0"
                           value="{{ request('search') }}"
                           placeholder="Cari berdasarkan NIM, nama lengkap, jurusan, atau email...">
                </div>
            </div>
            <div class="col-md-3 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn text-white fw-semibold w-100" style="background-color: #1F3E6E;">
                    Cari
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('mahasiswa.index') }}" class="btn text-white" style="background-color: #5E6D82;" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- TABEL DATA MAHASISWA --}}
<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #1F3E6E !important;">
    <div class="card-body p-0 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #111E36; color: #FFFFFF;">
                    <tr>
                        <th class="ps-3 py-3">NIM</th>
                        <th class="py-3">Nama Lengkap</th>
                        <th class="py-3">Jurusan / Angkatan</th>
                        <th class="py-3">Kontak</th>
                        <th class="py-3">Status</th>
                        <th class="text-center pe-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $m)
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="badge px-2 py-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace; font-size: 0.85rem;">
                                    {{ $m->nim }}
                                </span>
                            </td>
                            <td class="fw-semibold" style="color: #111E36;">{{ $m->nama }}</td>
                            <td>
                                <div style="color: #111E36;">{{ $m->jurusan }}</div>
                                <small style="color: #5E6D82;">Angkatan {{ $m->angkatan }}</small>
                            </td>
                            <td>
                                <div style="color: #111E36;">{{ $m->email }}</div>
                                <small style="color: #5E6D82;">{{ $m->no_hp ?? '-' }}</small>
                            </td>
                            <td>
                                @if($m->status_aktif)
                                    <span class="badge px-2 py-1" style="background-color: #156B66; color: #FFFFFF;">Aktif</span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: #5E6D82; color: #FFFFFF;">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('mahasiswa.edit', $m->nim) }}" class="btn btn-sm me-1 text-white" style="background-color: #C97009;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                @if(($m->peminjaman_count ?? 0) > 0)
                                    <button type="button" class="btn btn-sm text-white opacity-50" style="background-color: #5E6D82; cursor: not-allowed;"
                                            title="Mahasiswa memiliki riwayat transaksi peminjaman" disabled>
                                        <i class="bi bi-lock-fill"></i> Hapus
                                    </button>
                                @else
                                    <form action="{{ route('mahasiswa.destroy', $m->nim) }}" method="POST" class="d-inline form-hapus" data-pesan="Yakin ingin menghapus anggota {{ $m->nama }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-white" style="background-color: #9B1C1C;">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: #5E6D82;">
                                @if(request()->filled('search'))
                                    Mahasiswa dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada data mahasiswa.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($mahasiswa->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $mahasiswa->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection