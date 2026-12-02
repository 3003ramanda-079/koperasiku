<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Simpanan</title>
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
    <h2>Laporan Simpanan Koperasi</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    @php
        $grandNominal = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Anggota</th>
                <th>Jenis</th>
                <th class="text-right">Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($simpanans as $index => $simpanan)
                @php
                    $nominal = (float) ($simpanan->jumlah ?? 0);
                    $grandNominal += $nominal;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $simpanan->created_at ? \Illuminate\Support\Carbon::parse($simpanan->created_at)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $simpanan->anggota->nama ?? '-' }}</td>
                    <td>{{ ucfirst($simpanan->jenis ?? '-') }}</td>
                    <td class="text-right">{{ number_format($nominal, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($simpanan->status ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data simpanan.</td>
                </tr>
            @endforelse
        </tbody>
        @if($simpanans->isNotEmpty())
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" class="text-right">Total Nominal</td>
                    <td class="text-right">{{ number_format($grandNominal, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>