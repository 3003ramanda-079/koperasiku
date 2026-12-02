<?php

namespace App\Http\Controllers;

use App\Exports\LaporanAngsuranExport;
use App\Exports\LaporanPinjamanExport;
use App\Exports\LaporanSimpananExport;
use App\Models\Angsuran;
use App\Models\PembayaranAngsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Laporan pinjaman dan tunggakan (halaman web).
     */
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = Pinjaman::with(['anggota', 'angsurans'])
            ->whereIn('status', ['dicairkan', 'lunas']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('disbursed_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('disbursed_at', '<=', $request->tanggal_akhir);
        }

        $pinjamans = (clone $query)
            ->latest('disbursed_at')
            ->paginate(15)
            ->withQueryString();

        $pinjamanIds = (clone $query)->pluck('id');

        $rekap = [
            'total_pinjaman' => Pinjaman::whereIn('id', $pinjamanIds)
                ->sum('jumlah_disetujui'),

            'total_pokok' => Angsuran::whereIn('pinjaman_id', $pinjamanIds)
                ->sum('pokok'),

            'total_bunga' => Angsuran::whereIn('pinjaman_id', $pinjamanIds)
                ->sum('bunga'),

            'total_dibayar' => PembayaranAngsuran::whereHas(
                'angsuran',
                fn ($q) => $q->whereIn('pinjaman_id', $pinjamanIds)
            )->sum('jumlah_bayar'),

            'sisa_piutang' => Angsuran::whereIn('pinjaman_id', $pinjamanIds)
                ->selectRaw('COALESCE(SUM(total_tagihan - total_dibayar), 0) as total')
                ->value('total') ?? 0,
        ];

        $tunggakan = Angsuran::with('pinjaman.anggota')
            ->whereIn('pinjaman_id', $pinjamanIds)
            ->whereDate('jatuh_tempo', '<', today())
            ->where('status', '!=', 'lunas')
            ->orderBy('jatuh_tempo')
            ->get();

        return view('Laporan.pinjaman', compact(
            'pinjamans',
            'rekap',
            'tunggakan'
        ));
    }

    /**
     * Laporan simpanan (halaman web).
     */
    public function simpanan(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $query = Simpanan::with('anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $simpanans = (clone $query)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $rekap = [
            'total_simpanan' => (clone $query)->sum('nominal'),
        ];

        return view('Laporan.simpanan', compact('simpanans', 'rekap'));
    }

    /**
     * Laporan angsuran (halaman web).
     */
    public function angsuran(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'nullable|string',
        ]);

        $query = Angsuran::with('pinjaman.anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $angsurans = (clone $query)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $rekap = [
            'total_tagihan' => (clone $query)->sum('total_tagihan'),
            'total_dibayar' => (clone $query)->sum('total_dibayar'),
            'sisa_tagihan' => (clone $query)
                ->selectRaw('COALESCE(SUM(total_tagihan - total_dibayar), 0) as total')
                ->value('total') ?? 0,
        ];

        return view('Laporan.angsuran', compact('angsurans', 'rekap'));
    }

    /**
     * Cetak kartu angsuran PDF.
     */
    public function kartuAngsuran(Pinjaman $pinjaman)
    {
        abort_unless(
            in_array($pinjaman->status, ['dicairkan', 'lunas']),
            404,
            'Kartu angsuran belum tersedia.'
        );

        $pinjaman->load([
            'anggota',
            'angsurans' => function ($query) {
                $query->orderBy('angsuran_ke')->with('pembayarans');
            },
        ]);

        $pdf = Pdf::loadView('Laporan.kartu-angsuran', compact('pinjaman'))
            ->setPaper('a4', 'portrait');

        return $this->streamPdf($pdf, 'kartu-angsuran-' . $pinjaman->id . '.pdf');
    }

    /**
     * Cetak kwitansi pembayaran.
     */
    public function kwitansi(PembayaranAngsuran $pembayaran)
    {
        $pembayaran->load([
            'angsuran.pinjaman.anggota',
            'petugas',
        ]);

        $pdf = Pdf::loadView('Laporan.kwitansi', compact('pembayaran'))
            ->setPaper('a5', 'landscape');

        return $this->streamPdf($pdf, 'kwitansi-' . $pembayaran->kode_pembayaran . '.pdf');
    }

    /**
     * Cetak laporan pinjaman PDF.
     */
    public function cetakLaporan(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = Pinjaman::with(['anggota', 'angsurans'])
            ->whereIn('status', ['dicairkan', 'lunas']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('disbursed_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('disbursed_at', '<=', $request->tanggal_akhir);
        }

        $pinjamans = $query->orderBy('disbursed_at')->get();

        $rekap = [
            'total_pinjaman' => $pinjamans->sum('jumlah_disetujui'),

            'total_pokok' => $pinjamans->sum(
                fn ($p) => $p->angsurans->sum('pokok')
            ),

            'total_bunga' => $pinjamans->sum(
                fn ($p) => $p->angsurans->sum('bunga')
            ),

            'total_dibayar' => $pinjamans->sum(
                fn ($p) => $p->angsurans->sum('total_dibayar')
            ),

            'sisa_piutang' => $pinjamans->sum(
                fn ($p) => $p->angsurans->sum(
                    fn ($a) => (float) $a->total_tagihan - (float) $a->total_dibayar
                )
            ),
        ];

        $periode = [
            'mulai' => $request->tanggal_mulai,
            'akhir' => $request->tanggal_akhir,
        ];

        $pdf = Pdf::loadView(
            'Laporan.cetak-pinjaman',
            compact('pinjamans', 'rekap', 'periode')
        )->setPaper('a4', 'landscape');

        return $this->streamPdf($pdf, 'laporan-pinjaman.pdf');
    }

    /**
     * Cetak laporan simpanan PDF.
     */
    public function simpananPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $query = Simpanan::with('anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $simpanans = $query->latest()->get();
        $rekap = [
            'total_simpanan' => $simpanans->sum('nominal'),
        ];

        $pdf = Pdf::loadView('Laporan.pdf.simpanan', compact('simpanans', 'rekap'))
            ->setPaper('a4', 'landscape');

        return $this->streamPdf($pdf, 'laporan-simpanan.pdf');
    }

    /**
     * Cetak laporan angsuran PDF.
     */
    public function angsuranPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'nullable|string',
        ]);

        $query = Angsuran::with('pinjaman.anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $angsurans = $query->latest()->get();
        $rekap = [
            'total_tagihan' => $angsurans->sum('total_tagihan'),
            'total_dibayar' => $angsurans->sum('total_dibayar'),
            'sisa_tagihan' => $angsurans->sum(
                fn ($a) => (float) $a->total_tagihan - (float) $a->total_dibayar
            ),
        ];

        $pdf = Pdf::loadView('Laporan.pdf.angsuran', compact('angsurans', 'rekap'))
            ->setPaper('a4', 'landscape');

        return $this->streamPdf($pdf, 'laporan-angsuran.pdf');
    }

    /**
     * Export laporan pinjaman Excel.
     */
    public function pinjamanExcel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = Pinjaman::with(['anggota', 'angsurans'])
            ->whereIn('status', ['dicairkan', 'lunas']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('disbursed_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('disbursed_at', '<=', $request->tanggal_akhir);
        }

        return Excel::download(
            new LaporanPinjamanExport($query->orderBy('disbursed_at')->get()),
            'laporan-pinjaman.xlsx'
        );
    }

    /**
     * Export laporan simpanan Excel.
     */
    public function simpananExcel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $query = Simpanan::with('anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return Excel::download(
            new LaporanSimpananExport($query->latest()->get()),
            'laporan-simpanan.xlsx'
        );
    }

    /**
     * Export laporan angsuran Excel.
     */
    public function angsuranExcel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'nullable|string',
        ]);

        $query = Angsuran::with('pinjaman.anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return Excel::download(
            new LaporanAngsuranExport($query->latest()->get()),
            'laporan-angsuran.xlsx'
        );
    }

    /**
     * Stream PDF dengan membersihkan output buffer lebih dulu,
     * supaya teks/spasi nyasar (atau Debugbar) tidak merusak PDF.
     */
    private function streamPdf($pdf, string $filename)
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return $pdf->stream($filename);
    }
}