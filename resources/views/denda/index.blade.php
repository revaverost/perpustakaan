@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-5">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Daftar Tagihan Denda</h4>
        <p class="small mb-0" style="color: #5E6D82;">Kelola denda keterlambatan pengembalian dan kerusakan buku</p>
    </div>
    
    {{-- Filter Status Bayar & Tombol Export --}}
    <div class="col-md-7 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
        <div class="btn-group shadow-sm" role="group" aria-label="Filter Status">
            <a href="{{ route('denda.index', ['status' => 'Belum Lunas']) }}" 
               class="btn btn-sm fw-semibold"
               style="{{ $status === 'Belum Lunas' ? 'background-color: #9B1C1C; border-color: #9B1C1C; color: #FFFFFF;' : 'background-color: #FFFFFF; border-color: #9B1C1C; color: #9B1C1C;' }}">
                <i class="bi bi-clock-history me-1"></i> Belum Lunas
            </a>
            <a href="{{ route('denda.index', ['status' => 'Lunas']) }}" 
               class="btn btn-sm fw-semibold"
               style="{{ $status === 'Lunas' ? 'background-color: #156B66; border-color: #156B66; color: #FFFFFF;' : 'background-color: #FFFFFF; border-color: #156B66; color: #156B66;' }}">
                <i class="bi bi-check-circle me-1"></i> Lunas
            </a>
            <a href="{{ route('denda.index', ['status' => 'Semua']) }}" 
               class="btn btn-sm fw-semibold"
               style="{{ $status === 'Semua' ? 'background-color: #1F3E6E; border-color: #1F3E6E; color: #FFFFFF;' : 'background-color: #FFFFFF; border-color: #5E6D82; color: #5E6D82;' }}">
                Semua Data
            </a>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('denda.export.pdf', request()->query()) }}" class="btn btn-sm text-white shadow-sm px-3" style="background-color: #9B1C1C;">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('denda.export.csv', request()->query()) }}" class="btn btn-sm text-white shadow-sm px-3" style="background-color: #156B66;">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #C97009 !important;">
    <div class="card-body p-0 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #111E36; color: #FFFFFF;">
                    <tr>
                        <th class="ps-3 py-3">ID Denda</th>
                        <th class="py-3">Mahasiswa Peminjam</th>
                        <th class="py-3">Rincian Keterlambatan</th>
                        <th class="py-3">Keterangan / Alasan</th>
                        <th class="py-3">Total Denda</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 {{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">Tanggal Bayar / Metode</th>
                        @if(Auth::user()->role !== 'Admin')
                            <th class="text-center pe-3 py-3">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($denda as $d)
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="badge px-2 py-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace; font-size: 0.85rem;">
                                    #{{ $d->id_denda }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #111E36;">{{ $d->pengembalian->peminjaman->mahasiswa->nama ?? '-' }}</div>
                                <div class="small" style="color: #5E6D82;">NIM: {{ $d->pengembalian->peminjaman->nim ?? '-' }}</div>
                            </td>
                            <td>
                                @if($d->pengembalian->terlambat_hari > 0)
                                    <span class="badge px-2 py-1" style="background-color: rgba(201, 112, 9, 0.14); color: #C97009; border: 1px solid rgba(201, 112, 9, 0.3);">
                                        Telat {{ $d->pengembalian->terlambat_hari }} Hari
                                    </span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: rgba(21, 107, 102, 0.14); color: #156B66; border: 1px solid rgba(21, 107, 102, 0.3);">
                                        Tepat Waktu
                                    </span>
                                @endif
                                <div class="small mt-1" style="color: #5E6D82;">
                                    ID Pinjam: #{{ $d->pengembalian->id_peminjaman }}
                                </div>
                            </td>
                            <td>
                                <small style="color: #5E6D82;">{{ $d->keterangan ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="fw-bold fs-6" style="color: #9B1C1C;">
                                    Rp {{ number_format($d->jumlah_denda, 0, ',', '.') }}
                                </span>
                                <div class="small" style="color: #5E6D82;">
                                    Telat: Rp {{ number_format($d->denda_terlambat, 0, ',', '.') }} |
                                    Fisik: Rp {{ number_format($d->denda_fisik, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                @if($d->status_bayar === 'Lunas')
                                    <span class="badge px-2 py-1" style="background-color: #156B66; color: #FFFFFF;">
                                        <i class="bi bi-check-lg me-1"></i> Lunas
                                    </span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: #9B1C1C; color: #FFFFFF;">
                                        <i class="bi bi-exclamation-circle me-1"></i> Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="{{ Auth::user()->role === 'Admin' ? 'pe-3' : '' }}">
                                @if($d->status_bayar === 'Lunas')
                                    <div class="small fw-semibold" style="color: #111E36;">
                                        {{ \Carbon\Carbon::parse($d->tgl_bayar)->format('d/m/Y H:i') }}
                                    </div>
                                    <span class="badge border px-2 py-1" style="background-color: #F8FAFC; color: #111E36;">
                                        {{ $d->metode_bayar }}
                                    </span>
                                @else
                                    <span class="small" style="color: #5E6D82;">-</span>
                                @endif
                            </td>
                            @if(Auth::user()->role !== 'Admin')
                                <td class="text-center pe-3">
                                    @if($d->status_bayar === 'Belum Lunas')
                                        <a href="{{ route('denda.show', $d->id_denda) }}" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #156B66;">
                                            <i class="bi bi-cash-stack me-1"></i> Proses Bayar
                                        </a>
                                    @else
                                        <a href="{{ route('denda.show', $d->id_denda) }}" class="btn btn-sm text-white px-3" style="background-color: #5E6D82;">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role !== 'Admin' ? 8 : 7 }}" class="text-center py-4" style="color: #5E6D82;">
                                <i class="bi bi-cash-coin fs-2 d-block mb-2" style="color: #5E6D82;"></i>
                                Tidak ada catatan denda {{ $status !== 'Semua' ? 'dengan status ' . strtolower($status) : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($denda->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $denda->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection