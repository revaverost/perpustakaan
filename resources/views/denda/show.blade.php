@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4 overflow-hidden">
                <div class="card-header text-white py-3 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(135deg, #111E36, #1F3E6E);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-receipt-cutoff fs-5"></i>
                        <h5 class="mb-0 fw-bold">Rincian Tagihan Denda #{{ $denda->id_denda }}</h5>
                    </div>
                    @if($denda->status_bayar === 'Lunas')
                        <span class="badge px-3 py-2" style="background-color: #156B66; color: #FFFFFF;">
                            <i class="bi bi-check-circle me-1"></i> {{ $denda->status_bayar }}
                        </span>
                    @else
                        <span class="badge px-3 py-2" style="background-color: #9B1C1C; color: #FFFFFF;">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $denda->status_bayar }}
                        </span>
                    @endif
                </div>
                <div class="card-body p-4 bg-white">
                    {{-- Informasi Peminjam --}}
                    <div class="row mb-3 pb-3 border-bottom">
                        <div class="col-md-6">
                            <p class="small mb-1" style="color: #5E6D82;">NIM / Nama Mahasiswa</p>
                            <h6 class="fw-bold mb-0" style="color: #111E36;">
                                {{ $denda->pengembalian->peminjaman->mahasiswa->nim }} - {{ $denda->pengembalian->peminjaman->mahasiswa->nama }}
                            </h6>
                        </div>
                        <div class="col-md-6 text-md-end mt-2 mt-md-0">
                            <p class="small mb-1" style="color: #5E6D82;">Tanggal Dikembalikan</p>
                            <h6 class="fw-bold mb-0" style="color: #111E36;">
                                {{ \Carbon\Carbon::parse($denda->pengembalian->tgl_kembali)->format('d M Y') }}
                            </h6>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle my-3">
                            <thead style="background-color: #F1F5F9; color: #111E36;">
                                <tr>
                                    <th class="py-2">Keterangan Pelanggaran</th>
                                    <th class="text-end py-2">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($denda->denda_terlambat > 0)
                                    <tr>
                                        <td style="color: #111E36;">
                                            Terlambat {{ $denda->pengembalian->terlambat_hari ?? 0 }} Hari (Rp 1.000 / Hari)
                                        </td>
                                        <td class="text-end fw-medium" style="color: #111E36;">
                                            Rp {{ number_format($denda->denda_terlambat, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endif

                                @if($denda->denda_fisik > 0)
                                    @php
                                        // Ambil daftar buku dalam transaksi pengembalian yang sama yang memiliki kondisi rusak/hilang
                                        $bukuBermasalah = \App\Models\Pengembalian::with('buku')
                                            ->where('id_peminjaman', $denda->pengembalian->id_peminjaman)
                                            ->where('tgl_kembali', $denda->pengembalian->tgl_kembali)
                                            ->where('kondisi', '!=', 'Baik')
                                            ->get();
                                    @endphp

                                    <tr>
                                        <td style="color: #111E36;">
                                            Kerusakan / Kehilangan Buku:
                                            <ul class="mb-0 ps-3 small mt-1" style="color: #5E6D82;">
                                                @forelse($bukuBermasalah as $item)
                                                    <li>
                                                        <strong style="color: #111E36;">[{{ $item->kode_buku }}]</strong> {{ $item->buku->judul ?? '' }} — 
                                                        Kondisi: <span class="fw-semibold" style="color: #9B1C1C;">{{ $item->kondisi }}</span>
                                                        @if($item->keterangan_kondisi)
                                                            ({{ $item->keterangan_kondisi }})
                                                        @endif
                                                    </li>
                                                @empty
                                                    <li>[{{ $denda->pengembalian->kode_buku }}] — Kondisi: {{ $denda->pengembalian->kondisi }}</li>
                                                @endforelse
                                            </ul>
                                        </td>
                                        <td class="text-end align-middle fw-medium" style="color: #111E36;">
                                            Rp {{ number_format($denda->denda_fisik, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot class="fw-bold" style="background-color: #F8FAFC;">
                                <tr>
                                    <td style="color: #111E36;">TOTAL DENDA</td>
                                    <td class="text-end fs-5" style="color: #9B1C1C;">
                                        Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($denda->status_bayar === 'Lunas')
                        <div class="alert mt-3 mb-0" style="background-color: rgba(21, 107, 102, 0.1); border-color: rgba(21, 107, 102, 0.25); color: #0F524E;">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div>
                                    <strong><i class="bi bi-check-circle-fill me-1"></i> Status: Lunas</strong><br>
                                    <span class="small">
                                        Dibayar pada: <strong>{{ \Carbon\Carbon::parse($denda->tgl_bayar)->format('d M Y H:i') }}</strong> | 
                                        Metode: <strong>{{ $denda->metode_bayar }}</strong> | 
                                        Petugas: <strong>{{ $denda->pengembalian->user->nama ?? '-' }}</strong>
                                    </span>
                                </div>
                                <a href="{{ route('denda.index') }}" class="btn btn-sm text-white" style="background-color: #5E6D82;">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-4">
                            <a href="{{ route('denda.index') }}" class="btn px-4 text-white" style="background-color: #5E6D82;">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="button" class="btn px-4 fw-semibold text-white" style="background-color: #156B66;" data-bs-toggle="modal" data-bs-target="#modalPelunasan">
                                <i class="bi bi-cash-coin me-1"></i> Proses Pembayaran Denda
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Form Pelunasan Denda --}}
<div class="modal fade" id="modalPelunasan" tabindex="-1" aria-labelledby="modalPelunasanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow overflow-hidden">
            <form action="{{ route('denda.bayar', $denda->id_denda) }}" method="POST">
                @csrf
                <div class="modal-header text-white py-3" style="background-color: #156B66;">
                    <h5 class="modal-title fw-bold mb-0" id="modalPelunasanLabel">
                        <i class="bi bi-shield-check me-2"></i>Konfirmasi Pelunasan Denda
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="small mb-1" style="color: #5E6D82;">Total pembayaran denda yang diterima:</p>
                    <h3 class="fw-bold mb-3" style="color: #156B66;">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</h3>

                    <div class="mb-2">
                        <label for="metode_bayar" class="form-label fw-bold" style="color: #111E36;">Pilih Metode Pembayaran</label>
                        <select name="metode_bayar" id="metode_bayar" class="form-select" required>
                            <option value="Tunai" selected>Tunai (Cash)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn text-white" style="background-color: #5E6D82;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-semibold text-white px-4" style="background-color: #156B66;">
                        <i class="bi bi-check-lg me-1"></i> Pelunasan Diterima
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection