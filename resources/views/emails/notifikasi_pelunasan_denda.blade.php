<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi Pelunasan Denda - SIPERPUS</title>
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
        .badge-lunas {
            display: inline-block;
            background-color: #156B66;
            color: #FFFFFF;
            padding: 3px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
            letter-spacing: 0.5px;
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
        .total-row {
            background-color: rgba(21, 107, 102, 0.1);
            font-weight: bold;
            color: #156B66;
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
            <p style="margin:4px 0 0; font-size:13px; color:#CBD5E1;">Kuitansi Pelunasan Denda Perpustakaan</p>
        </div>

        <div class="content">
            @php
                $peminjaman = $denda->pengembalian->peminjaman ?? null;
                $mahasiswa = $peminjaman->mahasiswa ?? null;
            @endphp

            <p style="margin-top:0;">Halo, <strong style="color:#111E36;">{{ $mahasiswa->nama ?? '-' }}</strong> <span style="color:#5E6D82;">(NIM: {{ $peminjaman->nim ?? '-' }})</span>,</p>
            <p style="color:#334155;">Pembayaran tagihan denda Anda telah kami terima. Berikut adalah rincian bukti pelunasan transaksi Anda:</p>

            <div class="info-box">
                <strong style="color:#5E6D82;">ID Tagihan Denda:</strong> <strong style="color:#1F3E6E;">#{{ $denda->id_denda }}</strong> <span style="color:#5E6D82;">(Ref. Peminjaman #{{ $peminjaman->id_peminjaman ?? '-' }})</span><br>
                <strong style="color:#5E6D82;">Status Pembayaran:</strong> <span class="badge-lunas">LUNAS</span><br>
                <strong style="color:#5E6D82;">Tanggal &amp; Waktu Bayar:</strong> {{ $denda->tgl_bayar ? \Carbon\Carbon::parse($denda->tgl_bayar)->format('d/m/Y H:i') : '-' }}<br>
                <strong style="color:#5E6D82;">Metode Pembayaran:</strong> {{ $denda->metode_bayar ?? '-' }}
            </div>

            <p style="margin-bottom: 6px; color:#111E36;"><strong>Rincian Komponen Denda:</strong></p>
            <table>
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th style="text-align:right; width: 35%;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @if($denda->denda_terlambat > 0)
                        <tr>
                            <td>Denda Keterlambatan ({{ $denda->pengembalian->terlambat_hari ?? 0 }} Hari)</td>
                            <td style="text-align:right;">Rp {{ number_format($denda->denda_terlambat, 0, ',', '.') }}</td>
                        </tr>
                    @endif

                    @if($denda->denda_fisik > 0)
                        <tr>
                            <td>
                                Denda Kerusakan / Kehilangan Buku:
                                @if($bukuBermasalah->isNotEmpty())
                                    <ul style="margin: 6px 0 0; padding-left: 16px; font-size: 12px; color: #5E6D82;">
                                        @foreach($bukuBermasalah as $item)
                                            <li>
                                                <strong style="color:#111E36;">[{{ $item->kode_buku }}]</strong> {{ $item->buku->judul ?? '' }} 
                                                (<span style="color:#9B1C1C; font-weight:bold;">{{ $item->kondisi }}</span>)
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                            <td style="text-align:right; vertical-align: top;">Rp {{ number_format($denda->denda_fisik, 0, ',', '.') }}</td>
                        </tr>
                    @endif

                    <tr class="total-row">
                        <td style="color:#111E36;">TOTAL DIBAYARKAN</td>
                        <td style="text-align:right; font-size:14px;">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <p style="margin-top: 18px; margin-bottom: 0; font-size: 12px; color: #5E6D82;">
                Simpan email ini sebagai bukti sah pelunasan kewajiban administrasi perpustakaan Anda.
            </p>
        </div>

        <div class="footer">
            Email ini dikirim otomatis oleh <strong>Sistem Informasi Perpustakaan Kampus (SIPERPUS)</strong>.
        </div>
    </div>
</body>
</html>