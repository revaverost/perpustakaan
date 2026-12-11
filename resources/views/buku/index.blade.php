@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Katalog Buku</h4>
        <p class="small mb-0" style="color: #5E6D82;">Kelola inventaris dan ketersediaan stok buku</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('buku.create') }}" class="btn text-white shadow-sm px-3 fw-semibold" style="background-color: #1F3E6E;">
            <i class="bi bi-journal-plus me-1"></i> Tambah Buku
        </a>
    </div>
</div>

{{-- FORM PENCARIAN BUKU --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3 bg-white">
        <form action="{{ route('buku.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9 col-lg-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="color: #5E6D82;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0"
                           value="{{ request('search') }}"
                           placeholder="Cari berdasarkan kode buku, judul, pengarang, atau penerbit...">
                </div>
            </div>
            <div class="col-md-3 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn text-white fw-semibold w-100" style="background-color: #1F3E6E;">
                    Cari
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('buku.index') }}" class="btn text-white" style="background-color: #5E6D82;" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- TABEL KATALOG BUKU --}}
<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #1F3E6E !important;">
    <div class="card-body p-0 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #111E36; color: #FFFFFF;">
                    <tr>
                        <th class="ps-3 py-3">Kode Buku</th>
                        <th class="py-3">Judul Buku</th>
                        <th class="py-3">Pengarang / Penerbit</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Stok</th>
                        <th class="py-3">Harga (Rp)</th>
                        <th class="py-3">Lokasi Rak</th>
                        <th class="text-center pe-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $b)
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="badge px-2 py-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace; font-size: 0.85rem;">
                                    {{ $b->kode_buku }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #111E36;">{{ $b->judul }}</div>
                                <small style="color: #5E6D82;">Tahun {{ $b->tahun_terbit }}</small>
                            </td>
                            <td>
                                <div style="color: #111E36;">{{ $b->pengarang }}</div>
                                <small style="color: #5E6D82;">{{ $b->penerbit }}</small>
                            </td>
                            <td>
                                <span class="badge px-2 py-1" style="background-color: #5E6D82; color: #FFFFFF;">
                                    {{ $b->kategori }}
                                </span>
                            </td>
                            <td>
                                @if($b->stok > 0)
                                    <span class="badge px-2 py-1" style="background-color: #156B66; color: #FFFFFF;">
                                        {{ $b->stok }} Eksemplar
                                    </span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: #9B1C1C; color: #FFFFFF;">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge border px-2 py-1" style="background-color: #F8FAFC; color: #111E36;">
                                    {{ number_format($b->harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge border px-2 py-1" style="background-color: #F8FAFC; color: #111E36;">
                                    {{ $b->lokasi_rak }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('buku.edit', $b->kode_buku) }}" class="btn btn-sm me-1 text-white" style="background-color: #C97009;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                @php
                                    $bukuTerpakai = ($b->detail_peminjaman_count ?? 0) > 0 || ($b->pengembalian_count ?? 0) > 0;
                                @endphp

                                @if($bukuTerpakai)
                                    <button type="button" class="btn btn-sm text-white opacity-50" style="background-color: #5E6D82; cursor: not-allowed;"
                                            title="Buku tercatat dalam riwayat transaksi peminjaman/pengembalian" disabled>
                                        <i class="bi bi-lock-fill"></i> Hapus
                                    </button>
                                @else
                                    <form action="{{ route('buku.destroy', $b->kode_buku) }}" method="POST" class="d-inline form-hapus" data-pesan="Yakin ingin menghapus buku {{ $b->judul }}?">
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
                            <td colspan="8" class="text-center py-4" style="color: #5E6D82;">
                                @if(request()->filled('search'))
                                    Buku dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada buku terdaftar.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($buku->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $buku->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection