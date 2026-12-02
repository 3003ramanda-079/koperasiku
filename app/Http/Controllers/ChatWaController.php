<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\WaPesan;
use App\Services\WhatsAppNotifier;
use App\Support\WhatsApp;
use Illuminate\Http\Request;

class ChatWaController extends Controller
{
    private function hanyaStaf(Request $request): void
    {
        abort_if($request->user()->role === 'user', 403, 'Anda tidak memiliki hak akses.');
    }

    public function index(Request $request)
    {
        $this->hanyaStaf($request);

        $anggotas = Anggota::orderBy('nama')->get(['id', 'no_anggota', 'nama', 'no_hp']);

        $terpilih = $request->filled('anggota_id')
            ? $anggotas->firstWhere('id', (int) $request->anggota_id)
            : null;

        $riwayat = $terpilih
            ? WaPesan::where('anggota_id', $terpilih->id)->latest('id')->limit(100)->get()->reverse()->values()
            : collect();

        return view('chat-wa.index', [
            'anggotas' => $anggotas,
            'terpilih' => $terpilih,
            'nomor'    => $terpilih ? WhatsApp::nomor($terpilih->no_hp) : null,
            'riwayat'  => $riwayat,
        ]);
    }

    public function store(Request $request, WhatsAppNotifier $wa)
    {
        $this->hanyaStaf($request);

        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id'],
            'pesan'      => ['required', 'string', 'max:1000'],
        ], [
            'anggota_id.required' => 'Pilih anggota tujuan dulu.',
            'pesan.required'      => 'Pesan tidak boleh kosong.',
            'pesan.max'           => 'Pesan maksimal 1000 karakter.',
        ]);

        $anggota = Anggota::findOrFail($data['anggota_id']);
        $kembali = redirect()->route('chatwa.index', ['anggota_id' => $anggota->id]);

        $nomor = WhatsApp::nomor($anggota->no_hp);

        if (! $nomor) {
            return $kembali->withInput()
                ->with('wa_error', 'No. HP anggota kosong atau tidak valid. Perbaiki dulu di Data Anggota.');
        }

        $hasil = $wa->kirim($nomor, $data['pesan']);

        WaPesan::create([
            'anggota_id' => $anggota->id,
            'user_id'    => $request->user()->id,
            'nomor'      => $nomor,
            'pesan'      => $data['pesan'],
            'berhasil'   => $hasil['ok'],
            'respon'     => $hasil['respon'],
        ]);

        if (! $hasil['ok']) {
            return $kembali->withInput()
                ->with('wa_error', 'Pesan gagal terkirim. Cek token Fonnte dan pastikan device masih terhubung.');
        }

        return $kembali->with('wa_ok', 'Pesan terkirim ke WhatsApp ' . $anggota->nama . '.');
    }
}