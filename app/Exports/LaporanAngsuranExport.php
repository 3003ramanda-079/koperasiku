<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanAngsuranExport implements FromView
{
    public function __construct(
        private readonly Collection $angsurans,
        private readonly array $rekap = []
    ) {}

    public function view(): View
    {
        return view('Laporan.pdf.angsuran', [
            'angsurans' => $this->angsurans,
            'rekap' => $this->rekap,
            'isExcel' => true,
        ]);
    }
}