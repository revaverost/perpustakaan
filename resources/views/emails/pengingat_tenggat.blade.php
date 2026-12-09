<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pengingat Batas Waktu Pengembalian Buku - SIPERPUS</title>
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
        .warning-box {
            background-color: rgba(201, 112, 9, 0.08);
            border: 1px solid rgba(201, 112, 9, 0.3);
            border-left: 4px solid #C97009;
            border-radius: 6px;
            padding: 14px 16px;
            margin: 16px 0;
            font-size: 13px;
            color: #9A5304;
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
            <p style="margin:4px 0 0; font-size:13px; color:#CBD5E1;">Pengingat Batas Waktu Pengembalian Buku</p>
        </div>

        <div class="content">
            <p style="margin-top:0;">Halo, <strong style="color:#111E36;">{{ $peminjaman->mahasiswa->nama ?? '-' }}</strong> <span style="color:#5E6D82;">(NIM: {{ $peminjaman->nim }})</span>,</p>
            <p style="color:#334155;">Kami mengingatkan bahwa masa peminjaman buku Anda dengan ID transaksi <strong style="color:#1F3E6E;">#{{ $peminjaman->id_peminjaman }}</strong> akan jatuh tempo <strong style="color:#C97009;">besok</strong>.</p>

            <div class="warning-box">
                <strong style="color:#111E36;">Batas Pengembalian (Tenggat):</strong> <strong style="color:#C97009;">{{ \Carbon\Carbon::parse($peminjaman->tgl_tenggat)->format('d/m/Y') }}</strong><br>
                Harap segera mengembalikan buku ke perpustakaan tepat waktu untuk menghindari denda keterlambatan sebesar <strong style="color:#9B1C1C;">Rp 1.000 / hari</strong>.
            </div>

            <p style="margin-bottom: 6px; color:#111E36;"><strong>Daftar Buku yang Masih Dipinjam:</strong></p>
            <table>
                <thead>
                    <tr>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th style="text-align:center;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sisaBuku as $detail)
                        <tr>
                            <td><span class="kode-badge">{{ $detail->kode_buku }}</span></td>
                            <td style="color:#111E36;">{{ $detail->buku->judul ?? '-' }}</td>
                            <td style="text-align:center; font-weight:bold; color:#156B66;">{{ $detail->jumlah }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="footer">
            Email ini dikirim otomatis oleh <strong>Sistem Informasi Perpustakaan Kampus (SIPERPUS)</strong>.
        </div>
    </div>
</body>
</html>