@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Daftar Transaksi Peminjaman</h4>
        <p class="small mb-0" style="color: #5E6D82;">Kelola dan pantau peminjaman buku mahasiswa</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
        <div class="d-flex gap-2">
            <a href="{{ route('peminjaman.export.pdf', request()->query()) }}" class="btn btn-sm text-white shadow-sm px-3" style="background-color: #9B1C1C;">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('peminjaman.export.csv', request()->query()) }}" class="btn btn-sm text-white shadow-sm px-3" style="background-color: #156B66;">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
            </a>
        </div>
        @if(Auth::user()->role !== 'Admin')
            <a href="{{ route('peminjaman.create') }}" class="btn btn-sm text-white shadow-sm px-3 fw-semibold" style="background-color: #1F3E6E;">
                <i class="bi bi-plus-lg me-1"></i> Transaksi Peminjaman Baru
            </a>
        @endif
    </div>
</div>

<form method="GET" action="{{ route('peminjaman.index') }}" class="card border-0 shadow-sm mb-3">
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
            <a href="{{ route('peminjaman.index') }}" class="btn text-white px-3" style="background-color: #5E6D82;">
                Reset
            </a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #1F3E6E !important;">
    <div class="card-body p-0 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #111E36; color: #FFFFFF;">
                    <tr>
                        <th class="ps-3 py-3">ID</th>
                        <th class="py-3">Mahasiswa</th>
                        <th class="py-3">Buku Dipinjam</th>
                        <th class="py-3">Tgl Pinjam</th>
                        <th class="py-3">Tgl Tenggat</th>
                        <th class="py-3 {{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">Petugas (NIP)</th>
                        <th class="py-3 {{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">Status</th>
                        @if(Auth::user()->role !== 'Admin')
                            <th class="text-center pe-3 py-3">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="badge px-2 py-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace; font-size: 0.85rem;">
                                    #{{ $p->id_peminjaman }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #111E36;">{{ $p->mahasiswa->nama ?? '-' }}</div>
                                <div class="small" style="color: #5E6D82;">NIM: {{ $p->nim }}</div>
                            </td>
                            <td>
                                @php
                                    $kodeSudahKembali = $p->pengembalian->pluck('kode_buku')->toArray();
                                    $sisaBuku = $p->detailPeminjaman->reject(function ($detail) use ($kodeSudahKembali) {
                                        return in_array($detail->kode_buku, $kodeSudahKembali);
                                    });
                                @endphp

                                <ul class="list-unstyled mb-0 small">
                                    @foreach($sisaBuku as $detail)
                                        <li class="mb-1">
                                            <i class="bi bi-book me-1" style="color: #1F3E6E;"></i> 
                                            <span style="color: #111E36;">{{ $detail->buku->judul ?? $detail->kode_buku }}</span>
                                            <span class="badge ms-1 px-2" style="background-color: #5E6D82; color: #FFFFFF;">x{{ $detail->jumlah }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td style="color: #5E6D82;">{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }}</td>
                            <td>
                                @if(\Carbon\Carbon::parse($p->tgl_tenggat)->isPast() && $p->status === 'Dipinjam')
                                    <span class="fw-bold" style="color: #9B1C1C;">
                                        {{ \Carbon\Carbon::parse($p->tgl_tenggat)->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span style="color: #111E36;">
                                        {{ \Carbon\Carbon::parse($p->tgl_tenggat)->format('d/m/Y') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small style="color: #5E6D82;">{{ $p->user->nama ?? $p->nip }}</small>
                            </td>
                            <td class="{{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">
                                @if($p->status === 'Dipinjam')
                                    <span class="badge px-2 py-1" style="background-color: #C97009; color: #FFFFFF;">Dipinjam</span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: #156B66; color: #FFFFFF;">Selesai</span>
                                @endif

                                @if($p->jumlah_perpanjang > 0)
                                    <br><span class="badge mt-1 px-2 py-1" style="background-color: rgba(31, 62, 110, 0.12); color: #1F3E6E; font-size: 0.7rem;">
                                        <i class="bi bi-clock-history me-1"></i>Diperpanjang {{ $p->jumlah_perpanjang }}x
                                    </span>
                                @endif
                            </td>
                            @if(Auth::user()->role !== 'Admin')
                                <td class="text-center pe-3">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        @if($p->status === 'Dipinjam')
                                            <a href="{{ route('pengembalian.create', $p->id_peminjaman) }}" class="btn btn-sm text-white px-2" style="background-color: #156B66;">
                                                <i class="bi bi-box-arrow-in-down-left me-1"></i> Kembalikan
                                            </a>
                                            <form action="{{ route('peminjaman.perpanjang', $p->id_peminjaman) }}" method="POST" class="d-inline form-konfirmasi" data-pesan="Perpanjang masa pinjam 7 hari?" data-aksi="Perpanjang">
                                                @csrf
                                                <button type="submit" class="btn btn-sm text-white px-2" style="background-color: #1F3E6E;">
                                                    <i class="bi bi-clock-history me-1"></i> Perpanjang
                                                </button>
                                            </form>
                                        @else
                                            <span class="small fw-semibold me-1" style="color: #156B66;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Tuntas
                                            </span>
                                        @endif

                                        <form action="{{ route('peminjaman.destroy', $p->id_peminjaman) }}" method="POST" class="d-inline form-hapus" data-pesan="Yakin ingin menghapus transaksi peminjaman #{{ $p->id_peminjaman }}?" data-aksi="Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-white px-2" style="background-color: #9B1C1C;" title="Hapus Transaksi">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role !== 'Admin' ? 8 : 7 }}" class="text-center py-4" style="color: #5E6D82;">
                                <i class="bi bi-inbox fs-2 d-block mb-2" style="color: #5E6D82;"></i>
                                Belum ada transaksi peminjaman buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($peminjaman->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $peminjaman->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection