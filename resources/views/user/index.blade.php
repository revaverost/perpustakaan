@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1" style="color: #111E36;">Data Petugas Perpustakaan</h4>
        <p class="small mb-0" style="color: #5E6D82;">Kelola akun pustakawan dan admin aplikasi</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('user.create') }}" class="btn text-white shadow-sm px-3 fw-semibold" style="background-color: #1F3E6E;">
            <i class="bi bi-person-plus me-1"></i> Tambah Petugas
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #1F3E6E !important;">
    <div class="card-body p-0 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #111E36; color: #FFFFFF;">
                    <tr>
                        <th class="ps-3 py-3">NIP</th>
                        <th class="py-3">Nama Petugas</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Role</th>
                        <th class="text-center pe-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="badge px-2 py-1" style="background-color: rgba(31, 62, 110, 0.1); color: #1F3E6E; font-family: monospace; font-size: 0.85rem;">
                                    {{ $u->nip }}
                                </span>
                            </td>
                            <td class="fw-semibold" style="color: #111E36;">{{ $u->nama }}</td>
                            <td style="color: #5E6D82;">{{ $u->email }}</td>
                            <td>
                                @if($u->role === 'Admin')
                                    <span class="badge px-2 py-1" style="background-color: #111E36; color: #FFFFFF;">
                                        <i class="bi bi-shield-lock me-1"></i>{{ $u->role }}
                                    </span>
                                @else
                                    <span class="badge px-2 py-1" style="background-color: #156B66; color: #FFFFFF;">
                                        <i class="bi bi-person-badge me-1"></i>{{ $u->role }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('user.edit', $u->nip) }}" class="btn btn-sm me-1 text-white" style="background-color: #C97009;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                @php
                                    $punyaTransaksi = ($u->peminjaman_count ?? 0) > 0 || ($u->pengembalian_count ?? 0) > 0;
                                    $akunSendiri = $u->nip === Auth::user()->nip;
                                @endphp

                                @if($punyaTransaksi || $akunSendiri)
                                    <button type="button" class="btn btn-sm text-white opacity-50" style="background-color: #5E6D82; cursor: not-allowed;"
                                            title="{{ $akunSendiri ? 'Akun sedang digunakan' : 'Petugas memiliki riwayat transaksi' }}" disabled>
                                        <i class="bi bi-lock-fill"></i> Hapus
                                    </button>
                                @else
                                    <form action="{{ route('user.destroy', $u->nip) }}" method="POST" class="d-inline form-hapus" data-pesan="Yakin ingin menghapus petugas {{ $u->nama }}?">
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
                            <td colspan="5" class="text-center py-4" style="color: #5E6D82;">Belum ada data petugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection