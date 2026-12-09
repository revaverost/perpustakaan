@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: #111E36;">Dashboard Analitik</h1>
        <p class="mb-0 small" style="color: #5E6D82;">Ringkasan aktivitas perpustakaan 7 hari terakhir.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['Total Buku', $totalBuku, 'bi-book', '#1F3E6E', 'rgba(31, 62, 110, 0.12)'],
        ['Total Anggota', $totalMahasiswa, 'bi-people', '#156B66', 'rgba(21, 107, 102, 0.12)'],
        ['Peminjaman Aktif', $peminjamanAktif, 'bi-journal-arrow-up', '#C97009', 'rgba(201, 112, 9, 0.12)'],
        ['Total Denda', 'Rp '.number_format($totalDenda, 0, ',', '.'), 'bi-cash-coin', '#9B1C1C', 'rgba(155, 28, 28, 0.12)']
    ] as [$label, $value, $icon, $hexColor, $bgTint])
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-top: 3px solid {{ $hexColor }} !important;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-semibold" style="color: #5E6D82;">{{ $label }}</div>
                    <div class="fs-4 fw-bold mt-1" style="color: #111E36;">{{ $value }}</div>
                </div>
                <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background-color: {{ $bgTint }}; color: {{ $hexColor }}; width: 52px; height: 52px;">
                    <i class="bi {{ $icon }} fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h5 fw-bold mb-3" style="color: #111E36;">Tren Peminjaman</h2>
        <div style="height: 280px"><canvas id="loanTrendChart"></canvas></div>
    </div>
</div>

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