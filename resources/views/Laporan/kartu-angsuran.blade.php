<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Angsuran Pinjaman</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #333;
        }
        h2, h3 {
            text-align: center;
            margin: 4px;
        }
        .subtitle {
            text-align: center;
            margin-bottom: 18px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #777;
            padding: 7px;
        }
        th {
            background: #e8eef5;
        }
        .no-border td {
            border: none;
            padding: 4px;
        }
        .text-right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .summary {
            margin-top: 15px;
        }
        .summary td {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>KOPERASI SIMPAN PINJAM</h2>
    <h3>KARTU ANGSURAN PINJAMAN</h3>
    <p class="subtitle">
        Dokumen administrasi pembayaran angsuran anggota
    </p>

    <table class="no-border">
        <tr>
            <td width="22%">Nama Anggota</td>
            <td width="33%">: {{ $pinjaman->anggota->nama ?? '-' }}</td>
            <td width="22%">Nomor Pinjaman</td>
            <td>: {{ $pinjaman->id }}</td>
        </tr>
        <tr>
            <td>No. Anggota</td>
            <td>: {{ $pinjaman->anggota->no_anggota ?? '-' }}</td>
            <td>Bunga</td>
            <td>: {{ $pinjaman->bunga_persen ?? 0 }}% per tahun</td>
        </tr>
        <tr>
            <td>Jumlah Pinjaman</td>
            <td>: Rp {{ number_format((float) ($pinjaman->jumlah_disetujui ?? 0), 2, ',', '.') }}</td>
            <td>Tenor</td>
            <td>: {{ $pinjaman->tenor_bulan ?? 0 }} Bulan</td>
        </tr>
        <tr>
            <td>Tanggal Pencairan</td>
            <td>: {{ $pinjaman->disbursed_at?->format('d-m-Y') ?? '-' }}</td>
            <td>Status Pinjaman</td>
            <td>: {{ strtoupper($pinjaman->status ?? '-') }}</td>
        </tr>
    </table>

    <h4>Jadwal Pembayaran Angsuran</h4>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jatuh Tempo</th>
                <th>Pokok</th>
                <th>Bunga</th>
                <th>Total Tagihan</th>
                <th>Dibayar</th>
                <th>Sisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pinjaman->angsurans as $angsuran)
                @php
                    $sisa = (float) $angsuran->total_tagihan - (float) $angsuran->total_dibayar;
                @endphp
                <tr>
                    <td class="center">{{ $angsuran->angsuran_ke }}</td>
                    <td class="center">
                        {{ $angsuran->jatuh_tempo ? \Carbon\Carbon::parse($angsuran->jatuh_tempo)->format('d-m-Y') : '-' }}
                    </td>
                    <td class="text-right">{{ number_format((float) $angsuran->pokok, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format((float) $angsuran->bunga, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format((float) $angsuran->total_tagihan, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format((float) $angsuran->total_dibayar, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($sisa, 2, ',', '.') }}</td>
                    <td class="center">{{ strtoupper($angsuran->status ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Belum ada jadwal angsuran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @php
        $totalTagihan = (float) $pinjaman->angsurans->sum('total_tagihan');
        $totalDibayar = (float) $pinjaman->angsurans->sum('total_dibayar');
        $sisaPinjaman = $totalTagihan - $totalDibayar;
    @endphp

    <table class="summary">
        <thead>
            <tr>
                <th>Total Tagihan</th>
                <th>Total Dibayar</th>
                <th>Sisa Pinjaman</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-right">
                    Rp {{ number_format($totalTagihan, 2, ',', '.') }}
                </td>
                <td class="text-right">
                    Rp {{ number_format($totalDibayar, 2, ',', '.') }}
                </td>
                <td class="text-right">
                    Rp {{ number_format($sisaPinjaman, 2, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <table class="no-border" style="margin-top: 35px;">
        <tr>
            <td width="62%"></td>
            <td class="center">
                Dicetak: {{ now()->format('d-m-Y') }}<br>
                Petugas Koperasi
                <br><br><br><br>
                (................................)
            </td>
        </tr>
    </table>
</body>
</html>