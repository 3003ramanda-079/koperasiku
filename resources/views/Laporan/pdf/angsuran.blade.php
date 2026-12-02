<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Angsuran</title>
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
    <h2>Laporan Angsuran Koperasi</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    @php
        $grandTagihan = 0;
        $grandDibayar = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th class="text-center">Angsuran Ke</th>
                <th>Jatuh Tempo</th>
                <th class="text-right">Total Tagihan</th>
                <th class="text-right">Sudah Dibayar</th>
                <th class="text-right">Sisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($angsurans as $index => $angsuran)
                @php
                    $tagihan = (float) ($angsuran->total_tagihan ?? 0);
                    $dibayar = (float) ($angsuran->total_dibayar ?? 0);
                    $sisa = $tagihan - $dibayar;

                    $grandTagihan += $tagihan;
                    $grandDibayar += $dibayar;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                    <td class="text-center">{{ $angsuran->angsuran_ke ?? '-' }}</td>
                    <td>{{ $angsuran->jatuh_tempo ? \Illuminate\Support\Carbon::parse($angsuran->jatuh_tempo)->format('d-m-Y') : '-' }}</td>
                    <td class="text-right">{{ number_format($tagihan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($dibayar, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($sisa, 0, ',', '.') }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $angsuran->status ?? '-')) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data angsuran.</td>
                </tr>
            @endforelse
        </tbody>
        @if($angsurans->isNotEmpty())
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" class="text-right">Total</td>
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