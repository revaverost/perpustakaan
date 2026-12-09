<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pengembalian Buku - SIPERPUS</title>
    <style>
        body {
            margin: 0;
            padding: 20px 0;
            background-color: #F8FAFC;
            font-family: Arial, Helvetica, sans-serif;
            color: #111E36;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(17, 30, 54, 0.06);
        }
        .header {
            background-color: #111E36;
            background: linear-gradient(135deg, #111E36, #1F3E6E);
            color: #FFFFFF;
            padding: 24px 20px;
            text-align: center;
        }
        .content {
            padding: 24px;
        }
        .info-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-left: 4px solid #156B66;
            border-radius: 6px;
            padding: 14px 16px;
            margin: 16px 0;
            font-size: 13px;
            color: #111E36;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #CBD5E1;
            padding: 10px 12px;
            text-align: left;
            font-size: 13px;
        }
        th {
            background-color: #111E36;
            color: #FFFFFF;
            font-weight: bold;
        }
        .kode-badge {
            display: inline-block;
            background-color: #EEF2F6;
            color: #1F3E6E;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-weight: bold;
        }
        .alert-denda {
            background-color: #FEF2F2;
            border: 1px solid rgba(155, 28, 28, 0.25);
            border-left: 4px solid #9B1C1C;
            border-radius: 6px;
            padding: 14px 16px;
            margin-top: 16px;
            color: #9B1C1C;
            font-size: 13px;
        }
        .alert-lunas {
            background-color: rgba(21, 107, 102, 0.08);
            border: 1px solid rgba(21, 107, 102, 0.25);
            border-left: 4px solid #156B66;
            border-radius: 6px;
            padding: 14px 16px;
            margin-top: 16px;
            color: #156B66;
            font-size: 13px;
        }
        .alert-parsial {
            background-color: rgba(201, 112, 9, 0.08);
            border: 1px solid rgba(201, 112, 9, 0.3);
            border-left: 4px solid #C97009;
            border-radius: 6px;
            padding: 14px 16px;
            margin-top: 16px;
            color: #9A5304;
            font-size: 13px;
        }
        .footer {
            background-color: #F1F5F9;
            border-top: 1px solid #E2E8F0;
            padding: 14px 20px;
            text-align: center;
            font-size: 12px;
            color: #5E6D82;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0; font-size:20px; letter-spacing:0.5px;">SIPERPUS</h2>
            <p style="margin:4px 0 0; font-size:13px; color:#CBD5E1;">Bukti Pengembalian Buku Perpustakaan</p>
        </div>

        <div class="content">
            <p style="margin-top:0;">Halo, <strong style="color:#111E36;">{{ $peminjaman->mahasiswa->nama ?? '-' }}</strong> <span style="color:#5E6D82;">(NIM: {{ $peminjaman->nim }})</span>,</p>
            <p style="color:#334155;">Pengembalian buku untuk transaksi peminjaman <strong style="color:#1F3E6E;">#{{ $peminjaman->id_peminjaman }}</strong> telah diproses dengan rincian berikut:</p>

            <div class="info-box">
                <strong style="color:#5E6D82;">Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d/m/Y') }}<br>
                <strong style="color:#5E6D82;">Tanggal Tenggat:</strong> {{ \Carbon\Carbon::parse($peminjaman->tgl_tenggat)->format('d/m/Y') }}<br>
                <strong style="color:#5E6D82;">Tanggal Dikembalikan:</strong> {{ \Carbon\Carbon::parse($daftarBukuKembali->first()->tgl_kembali ?? now())->format('d/m/Y') }}<br>
                <strong style="color:#5E6D82;">Status Transaksi Peminjaman:</strong> <strong style="color:#111E36;">{{ $peminjaman->status }}</strong>
            </div>

            <p style="margin-bottom: 6px; color:#111E36;"><strong>Buku yang Dikembalikan:</strong></p>
            <table>
                <thead>
                    <tr>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Kondisi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftarBukuKembali as $item)
                        <tr>
                            <td><span class="kode-badge">{{ $item->kode_buku }}</span></td>
                            <td style="color:#111E36;">{{ $item->buku->judul ?? '-' }}</td>
                            <td>
                                @if($item->kondisi === 'Baik')
                                    <strong style="color:#156B66;">{{ $item->kondisi }}</strong>
                                @else
                                    <strong style="color:#C97009;">{{ $item->kondisi }}</strong>
                                @endif
                            </td>
                            <td style="color:#5E6D82;">{{ $item->keterangan_kondisi ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($denda && $denda->jumlah_denda > 0)
                <div class="alert-denda">
                    <strong>Rincian Tagihan Denda (#{{ $denda->id_denda }}):</strong><br>
                    - Denda Keterlambatan ({{ $daftarBukuKembali->first()->terlambat_hari ?? 0 }} hari): Rp {{ number_format($denda->denda_terlambat, 0, ',', '.') }}<br>
                    - Denda Kerusakan / Hilang: Rp {{ number_format($denda->denda_fisik, 0, ',', '.') }}<br>
                    <hr style="border:0; border-top:1px solid rgba(155, 28, 28, 0.25); margin:8px 0;">
                    <strong>Total Tagihan Denda: Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</strong> ({{ $denda->status_bayar }})
                </div>
            @else
                <div class="alert-lunas">
                    <strong>Status Denda:</strong> Dikembalikan tepat waktu &amp; kondisi baik (Tidak ada denda).
                </div>
            @endif

            @if($sisaBukuBelumKembali->isNotEmpty())
                <div class="alert-parsial">
                    <strong>Perhatian (Pengembalian Sebagian):</strong><br>
                    Masih terdapat <strong>{{ $sisaBukuBelumKembali->count() }} judul buku</strong> dari transaksi #{{ $peminjaman->id_peminjaman }} yang belum dikembalikan:
                    <ul style="margin:6px 0 0; padding-left:18px;">
                        @foreach($sisaBukuBelumKembali as $sisa)
                            <li><strong>[{{ $sisa->kode_buku }}]</strong> {{ $sisa->buku->judul ?? '-' }} (x{{ $sisa->jumlah }})</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="footer">
            Email ini dikirim otomatis oleh <strong>Sistem Informasi Perpustakaan Kampus (SIPERPUS)</strong>.
        </div>
    </div>
</body>
</html>