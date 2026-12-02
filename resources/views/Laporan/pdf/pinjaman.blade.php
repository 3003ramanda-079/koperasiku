<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pinjaman</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background-color: #efefef; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td { font-weight: bold; background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Laporan Pinjaman Koperasi</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    @php
        $grandPinjaman = 0;
        $grandTagihan = 0;
        $grandDibayar = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Tanggal Cair</th>
                <th class="text-right">Jumlah Pinjaman</th>
                <th class="text-right">Total Tagihan</th>
                <th class="text-right">Sudah Dibayar</th>
                <th class="text-right">Sisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pinjamans as $index => $pinjaman)
                @php
                    $jumlahPinjaman = (float) ($pinjaman->jumlah_disetujui ?? 0);
                    $tagihan = (float) ($pinjaman->angsurans?->sum('total_tagihan') ?? 0);
                    $dibayar = (float) ($pinjaman->angsurans?->sum('total_dibayar') ?? 0);
                    $sisa = $tagihan - $dibayar;

                    $grandPinjaman += $jumlahPinjaman;
                    $grandTagihan += $tagihan;
                    $grandDibayar += $dibayar;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
                    <td>{{ $pinjaman->disbursed_at ? \Illuminate\Support\Carbon::parse($pinjaman->disbursed_at)->format('d-m-Y') : '-' }}</td>
                    <td class="text-right">{{ number_format($jumlahPinjaman, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($tagihan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($dibayar, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($sisa, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($pinjaman->status ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data pinjaman.</td>
                </tr>
            @endforelse
        </tbody>
        @if($pinjamans->isNotEmpty())
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right">Total</td>
                    <td class="text-right">{{ number_format($grandPinjaman, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($grandTagihan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($grandDibayar, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($grandTagihan - $grandDibayar, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>