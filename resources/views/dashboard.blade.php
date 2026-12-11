@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: #111E36;">Dashboard Analitik</h1>
        <p class="mb-0 small" style="color: #5E6D82;">Ringkasan aktivitas perpustakaan 7 hari terakhir.</p>
    </div>

    {{-- TOMBOL MANUAL KIRIM EMAIL REMINDER H-1 (KHUSUS PUSTAKAWAN) --}}
    @if(Auth::user()->role !== 'Admin')
        <div>
            <form action="{{ route('peminjaman.reminder.h1') }}" method="POST" class="d-inline form-konfirmasi"
                  data-pesan="Kirim email pengingat tenggat H-1 ke semua mahasiswa yang masa pinjamnya berakhir besok?"
                  data-aksi="Kirim Reminder">
                @csrf
                <button type="submit" class="btn text-white shadow-sm px-3 fw-semibold d-flex align-items-center gap-2"
                        style="background-color: #C97009;">
                    <i class="bi bi-envelope-exclamation-fill"></i>
                    <span>Kirim Reminder Tenggat H-1</span>
                    <span class="badge bg-white" style="color: #C97009;">{{ $jumlahTenggatBesok ?? 0 }}</span>
                </button>
            </form>
        </div>
    @endif
</div>

{{-- KARTU STATISTIK UTAMA (5 METRIK) --}}
<div class="row g-3 mb-4">
    @foreach ([
        ['Total Buku', $totalBuku, 'bi-book', '#1F3E6E', 'rgba(31, 62, 110, 0.12)', null],
        ['Total Anggota', $totalMahasiswa, 'bi-people', '#156B66', 'rgba(21, 107, 102, 0.12)', null],
        ['Peminjaman Aktif', $peminjamanAktif, 'bi-journal-arrow-up', '#C97009', 'rgba(201, 112, 9, 0.12)', null],
        ['Total Denda', 'Rp '.number_format($totalDenda, 0, ',', '.'), 'bi-cash-coin', '#9B1C1C', 'rgba(155, 28, 28, 0.12)', null],
        ['Email Terkirim', number_format($totalEmailTerkirim ?? 0, 0, ',', '.'), 'bi-envelope-check-fill', '#111E36', 'rgba(17, 30, 54, 0.10)', 'Hari ini: ' . ($emailHariIni ?? 0) . ' email']
    ] as [$label, $value, $icon, $hexColor, $bgTint, $subtext])
    <div class="col-12 col-sm-6 col-lg-4 col-xl">
        <div class="card border-0 shadow-sm h-100" style="border-top: 3px solid {{ $hexColor }} !important;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-semibold" style="color: #5E6D82;">{{ $label }}</div>
                    <div class="fs-4 fw-bold mt-1" style="color: #111E36;">{{ $value }}</div>
                    @if($subtext)
                        <div class="small mt-1 fw-medium" style="color: #156B66; font-size: 0.75rem;">
                            <i class="bi bi-dot"></i>{{ $subtext }}
                        </div>
                    @endif
                </div>
                <div class="rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="background-color: {{ $bgTint }}; color: {{ $hexColor }}; width: 48px; height: 48px;">
                    <i class="bi {{ $icon }} fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- GRAFIK TREN PEMINJAMAN & LOG EMAIL TERBARU --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-bold mb-3" style="color: #111E36;">Tren Peminjaman</h2>
                <div style="height: 280px"><canvas id="loanTrendChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 3px solid #156B66 !important;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0" style="color: #111E36;">
                    <i class="bi bi-send-check me-1" style="color: #156B66;"></i> Log Email Terakhir
                </h2>
                <span class="badge px-2 py-1" style="background-color: rgba(21, 107, 102, 0.12); color: #156B66;">
                    Total: {{ $totalEmailTerkirim ?? 0 }}
                </span>
            </div>
            <div class="card-body p-0" style="max-height: 295px; overflow-y: auto;">
                <ul class="list-group list-group-flush">
                    @forelse(($riwayatEmail ?? []) as $log)
                        <li class="list-group-item px-3 py-2">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="fw-semibold small text-truncate" style="color: #111E36;" title="{{ $log['subjek'] }}">
                                    {{ $log['subjek'] }}
                                </div>
                                <span class="badge flex-shrink-0" style="background-color: #F1F5F9; color: #5E6D82; font-size: 0.68rem;">
                                    {{ $log['waktu'] }}
                                </span>
                            </div>
                            <div class="small text-truncate mt-1" style="color: #5E6D82; font-size: 0.75rem;">
                                <i class="bi bi-envelope me-1"></i>{{ $log['penerima'] }} &bull; {{ $log['petugas'] }}
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center py-5 border-0" style="color: #5E6D82;">
                            <i class="bi bi-envelope-slash fs-3 d-block mb-2"></i>
                            <span class="small">Belum ada riwayat email terkirim.</span>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- TABEL AKTIVITAS ANGGOTA --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5 fw-bold mb-3" style="color: #111E36;">Member Activity Monitoring</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #F1F5F9; color: #111E36;">
                    <tr>
                        <th class="ps-3">Anggota</th>
                        <th>Aktivitas</th>
                        <th>Buku</th>
                        <th>Tanggal</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                    <tr>
                        <td class="ps-3 fw-semibold" style="color: #111E36;">{{ $activity->mahasiswa->nama ?? 'Anggota dihapus' }}</td>
                        <td style="color: #5E6D82;">Meminjam buku</td>
                        <td>
                            {{ $activity->detailPeminjaman->first()?->buku?->judul ?? 'Tidak tersedia' }}
                            @if($activity->detailPeminjaman->count() > 1)
                                <span class="small" style="color: #5E6D82;">(+{{ $activity->detailPeminjaman->count() - 1 }} lainnya)</span>
                            @endif
                        </td>
                        <td style="color: #5E6D82;">{{ \Carbon\Carbon::parse($activity->tgl_pinjam)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            @if($activity->status === 'Dipinjam')
                                <span class="badge px-3 py-2" style="background-color: #C97009; color: #FFFFFF;">{{ $activity->status }}</span>
                            @else
                                <span class="badge px-3 py-2" style="background-color: #156B66; color: #FFFFFF;">{{ $activity->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4" style="color: #5E6D82;">Belum ada aktivitas peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('loanTrendChart'), {
    type: 'line',
    data: {
        labels: @json($trendLabels),
        datasets: [{
            label: 'Peminjaman',
            data: @json($trendValues),
            borderColor: '#1F3E6E',
            backgroundColor: 'rgba(31, 62, 110, 0.14)',
            pointBackgroundColor: '#111E36',
            pointBorderColor: '#FFFFFF',
            pointRadius: 4,
            fill: true,
            tension: 0.35
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: { grid: { display: false }, ticks: { color: '#5E6D82' } },
            y: { beginAtZero: true, grid: { color: 'rgba(94, 109, 130, 0.12)' }, ticks: { precision: 0, color: '#5E6D82' } }
        },
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush