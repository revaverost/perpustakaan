<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;
use App\Models\Denda;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::sum('stok');
        $totalMahasiswa = Mahasiswa::where('status_aktif', true)->count();
        $peminjamanAktif = Peminjaman::where('status', 'Dipinjam')->count();
        $totalDenda = Denda::sum('jumlah_denda');

        // Statistik email terkirim & target reminder H-1 (tanpa tabel database baru)
        $totalEmailTerkirim = (int) Cache::get('siperpus_total_email', 0);
        $emailHariIni = (int) Cache::get('siperpus_email_' . now()->toDateString(), 0);
        $riwayatEmail = Cache::get('siperpus_riwayat_email', []);
        $jumlahTenggatBesok = Peminjaman::where('status', 'Dipinjam')
            ->whereDate('tgl_tenggat', Carbon::tomorrow()->toDateString())
            ->count();

        $startDate = Carbon::today()->subDays(6);
        $loanTrend = Peminjaman::query()
            ->whereDate('tgl_pinjam', '>=', $startDate)
            ->selectRaw('DATE(tgl_pinjam) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $trendLabels = [];
        $trendValues = [];
        for ($date = $startDate->copy(); $date->lte(Carbon::today()); $date->addDay()) {
            $key = $date->toDateString();
            $trendLabels[] = $date->translatedFormat('d M');
            $trendValues[] = (int) ($loanTrend[$key] ?? 0);
        }

        $activities = Peminjaman::with(['mahasiswa', 'detailPeminjaman.buku'])
            ->latest('tgl_pinjam')->latest('id_peminjaman')->take(10)->get();

        return view('dashboard', compact(
            'totalBuku',
            'totalMahasiswa',
            'peminjamanAktif',
            'totalDenda',
            'totalEmailTerkirim',
            'emailHariIni',
            'riwayatEmail',
            'jumlahTenggatBesok',
            'trendLabels',
            'trendValues',
            'activities'
        ));
    }
}