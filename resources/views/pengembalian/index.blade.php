@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Riwayat Pengembalian Buku</h4>
        <p class="small mb-0" style="color: #5E6D82;">Catatan pengembalian buku dan status keterlambatan</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
        <a href="{{ route('pengembalian.export.pdf', request()->query()) }}" class="btn btn-sm text-white shadow-sm px-3" style="background-color: #9B1C1C;">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
        <a href="{{ route('pengembalian.export.csv', request()->query()) }}" class="btn btn-sm text-white shadow-sm px-3" style="background-color: #156B66;">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
    </div>
</div>

{{-- FORM FILTER TANGGAL PENGEMBALIAN --}}
<form method="GET" action="{{ route('pengembalian.index') }}" class="card border-0 shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end bg-white">
        <div class="col-md-4">
            <label class="form-label small fw-bold" style="color: #111E36;">Tanggal mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold" style="color: #111E36;">Tanggal akhir</label>
            <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn text-white fw-semibold px-3" style="background-color: #1F3E6E;">
                <i class="bi bi-filter me-1"></i> Filter
            </button>
            <a href="{{ route('pengembalian.index') }}" class="btn text-white px-3" style="background-color: #5E6D82;">
                Reset
            </a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #156B66 !important;">
    <div class="card-body p-0 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #111E36; color: #FFFFFF;">
                    <tr>
                        <th class="ps-3 py-3">ID Kembali</th>
                        <th class="py-3">ID Pinjam</th>
                        <th class="py-3">Peminjam</th>
                        <th class="py-3">Tgl Kembali</th>
                        <th class="py-3">Keterlambatan</th>
                        <th class="py-3">Kondisi Fisik</th>
                        <th class="py-3">Penerima (Petugas)</th>
                        <th class="text-end py-3 {{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">Denda Keterlambatan/Fisik</th>
                        @if(Auth::user()->role !== 'Admin')
                            <th class="text-center pe-3 py-3">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $k)
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="badge px-2 py-1" style="background-color: rgba(21, 107, 102, 0.12); color: #156B66; font-family: monospace; font-size: 0.85rem;">
                                    #{{ $k->id_pengembalian }}
                                </span>
                            </td>
                            <td>
                                <span class="badge px-2 py-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace; font-size: 0.85rem;">
                                    #{{ $k->id_peminjaman }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #111E36;">{{ $k->peminjaman->mahasiswa->nama ?? '-' }}</div>
                                <div class="small" style="color: #5E6D82;">NIM: {{ $k->peminjaman->nim ?? '-' }}</div>
                            </td>
                            <td style="color: #5E6D82;">{{ \Carbon\Carbon::parse($k->tgl_kembali)->format('d/m/Y') }}</td>
                            <td>
                                @if($k->terlambat_hari > 0)
                                    <span class="badge px-2 py-1" style="background-color: #9B1C1C; color: #FFFFFF;">
                                        Telat {{ $k->terlambat_hari }} Hari
                                    </span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: #156B66; color: #FFFFFF;">
                                        Tepat Waktu
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <span class="badge px-2 py-1 me-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace;">
                                        {{ $k->kode_buku }}
                                    </span>
                                    <span style="color: #111E36;">{{ $k->buku->judul ?? '' }}:</span>
                                    @if($k->kondisi === 'Baik')
                                        <span class="badge ms-1 px-2 py-1" style="background-color: #1F3E6E; color: #FFFFFF;">
                                            {{ $k->kondisi }}
                                        </span>
                                    @else
                                        <span class="badge ms-1 px-2 py-1" style="background-color: #C97009; color: #FFFFFF;">
                                            {{ $k->kondisi }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <small style="color: #5E6D82;">{{ $k->user->nama ?? $k->nip }}</small>
                            </td>
                            <td class="text-end {{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">
                                @if($k->denda)
                                    <div class="fw-bold" style="color: #9B1C1C;">
                                        Rp {{ number_format($k->denda->jumlah_denda, 0, ',', '.') }}
                                    </div>
                                    @if(Auth::user()->role !== 'Admin')
                                        <a href="{{ route('denda.show', $k->denda->id_denda) }}"
                                           class="badge text-decoration-none px-2 py-1 mt-1"
                                           style="{{ $k->denda->status_bayar === 'Lunas' ? 'background-color: #156B66; color: #FFFFFF;' : 'background-color: rgba(155, 28, 28, 0.1); border: 1px solid #9B1C1C; color: #9B1C1C;' }}">
                                            {{ $k->denda->status_bayar }}
                                        </a>
                                    @else
                                        <span class="badge px-2 py-1 mt-1"
                                              style="{{ $k->denda->status_bayar === 'Lunas' ? 'background-color: #156B66; color: #FFFFFF;' : 'background-color: rgba(155, 28, 28, 0.1); border: 1px solid #9B1C1C; color: #9B1C1C;' }}">
                                            {{ $k->denda->status_bayar }}
                                        </span>
                                    @endif
                                @else
                                    <span class="small" style="color: #5E6D82;">-</span>
                                @endif
                            </td>
                            @if(Auth::user()->role !== 'Admin')
                                <td class="text-center pe-3">
                                    <form action="{{ route('pengembalian.destroy', $k->id_pengembalian) }}" method="POST" class="d-inline form-hapus" data-pesan="Hapus riwayat pengembalian #{{ $k->id_pengembalian }}? Buku akan dikembalikan ke daftar Peminjaman aktif." data-aksi="Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-white px-2" style="background-color: #9B1C1C;" title="Batalkan & Kembalikan ke Peminjaman">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role !== 'Admin' ? 9 : 8 }}" class="text-center py-4" style="color: #5E6D82;">
                                <i class="bi bi-inbox fs-2 d-block mb-2" style="color: #5E6D82;"></i>
                                Belum ada catatan pengembalian buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengembalian->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $pengembalian->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection