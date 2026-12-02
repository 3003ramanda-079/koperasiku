<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanPinjamanExport implements FromView
{
    public function __construct(
        private readonly Collection $pinjamans,
        private readonly array $rekap = []
    ) {}

    public function view(): View
    {
        return view('Laporan.pdf.pinjaman', [
            'pinjamans' => $this->pinjamans,
            'rekap' => $this->rekap,
            'isExcel' => true,
        ]);
    }
}
