@extends('layouts.app')

@section('title', 'WhatsApp Bot & Notifikasi')
@section('page_title', 'WhatsApp Bot & Notifikasi')

@section('content')
@php
    $simData = session('simulation_result') ? json_decode(session('simulation_result'), true) : null;
    $isTokenActive = !empty($configStatus['has_token']);
@endphp

<div class="container-fluid">
    {{-- Notifikasi Flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-times-circle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-times-circle mr-2"></i><strong>Periksa kembali input Anda:</strong>
            <ul class="mb-0 mt-1 pl-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Ringkasan Status Sistem --}}
    <div class="row">
        <div class="col-md-4">
            <div class="info-box shadow-sm">
                <span class="info-box-icon {{ $isTokenActive ? 'bg-success' : 'bg-warning' }}">
                    <i class="fab fa-whatsapp"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Mode Pengiriman WA</span>
                    <span class="info-box-number">
                        {{ $isTokenActive ? 'Aktif (WA Asli)' : 'Simulasi Log' }}
                    </span>
                    <small class="text-muted">
                        {{ $isTokenActive ? 'Siap kirim ke nomor WA' : 'Isi WA_API_TOKEN di .env' }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-info">
                    <i class="fas fa-plug"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Endpoint Webhook Bot</span>
                    <span class="info-box-number text-sm font-weight-normal text-monospace">
                        {{ $configStatus['webhook_url'] ?? url('/webhook/whatsapp') }}
                    </span>
                    <small class="text-muted">
                        Token Webhook: {{ !empty($configStatus['has_webhook_token']) ? 'Terpasang' : 'Tidak diset' }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-primary">
                    <i class="fas fa-server"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">API Gateway URL</span>
                    <span class="info-box-number text-sm font-weight-normal text-monospace">
                        {{ $configStatus['url'] ?? 'https://api.fonnte.com/send' }}
                    </span>
                    <small class="text-muted">Total Anggota: {{ $anggotas->count() }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Kolom Kiri: Kirim Pesan Manual / Notifikasi --}}
        <div class="col-lg-6">
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-paper-plane mr-1 text-primary"></i> Kirim Pesan / Notifikasi WA
                    </h3>
                </div>
                <form action="{{ route('whatsapp.send') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if ($anggotas->isNotEmpty())
                            <div class="form-group">
                                <label for="pilih_anggota_kirim">Pilih Anggota (Opsional)</label>
                                <select id="pilih_anggota_kirim" class="form-control custom-select">
                                    <option value="">-- Pilih anggota untuk mengisi nomor otomatis --</option>
                                    @foreach ($anggotas as $agt)
                                        @php
                                            $hp = $agt->no_hp ?? $agt->telepon ?? $agt->no_telepon ?? $agt->nomor_hp ?? $agt->hp ?? $agt->phone ?? '';
                                        @endphp
                                        @if ($hp !== '')
                                            <option value="{{ $hp }}">{{ $agt->nama ?? $agt->name }} ({{ $hp }})</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="target">Nomor WhatsApp Tujuan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                </div>
                                <input
                                    type="text"
                                    name="target"
                                    id="target"
                                    class="form-control"
                                    placeholder="Contoh: 081234567890 atau 6281234567890"
                                    value="{{ old('target') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap">
                                <label for="message" class="mb-0">Isi Pesan <span class="text-danger">*</span></label>
                                <div class="btn-group btn-group-xs mt-1 mt-sm-0">
                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-template" data-template="Halo Bapak/Ibu Anggota, ini informasi resmi dari *KoperasiKu*. Silakan balas *MENU* untuk cek saldo, tagihan, atau pinjaman.">
                                        Template Info
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-template" data-template="Assalamu'alaikum, pengingat jadwal angsuran pinjaman di *KoperasiKu*. Mohon konfirmasi jika sudah melakukan pembayaran. Terima kasih.">
                                        Pengingat Tagihan
                                    </button>
                                </div>
                            </div>
                            <textarea
                                name="message"
                                id="message"
                                rows="4"
                                class="form-control"
                                placeholder="Tulis pesan atau notifikasi untuk anggota..."
                                required
                            >{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <small class="text-muted">Nomor otomatis dinormalisasi ke format 62...</small>
                        <button type="submit" class="btn btn-primary">
                            <i class="fab fa-whatsapp mr-1"></i> Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Simulasi Pesan Masuk Bot --}}
        <div class="col-lg-6">
            <div class="card card-success card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-robot mr-1 text-success"></i> Simulasi Pesan Masuk Bot
                    </h3>
                </div>
                <form action="{{ route('whatsapp.simulate') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if ($anggotas->isNotEmpty())
                            <div class="form-group">
                                <label for="pilih_anggota_sim">Pilih Anggota Terdaftar (Opsional)</label>
                                <select id="pilih_anggota_sim" class="form-control custom-select">
                                    <option value="">-- Pilih anggota terdaftar --</option>
                                    @foreach ($anggotas as $agt)
                                        @php
                                            $hp = $agt->no_hp ?? $agt->telepon ?? $agt->no_telepon ?? $agt->nomor_hp ?? $agt->hp ?? $agt->phone ?? '';
                                        @endphp
                                        @if ($hp !== '')
                                            <option value="{{ $hp }}">{{ $agt->nama ?? $agt->name }} ({{ $hp }})</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="sender">Nomor Pengirim (Anggota) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input
                                    type="text"
                                    name="sender"
                                    id="sender"
                                    class="form-control"
                                    placeholder="Contoh: 081234567890"
                                    value="{{ old('sender') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap">
                                <label for="sim_message" class="mb-0">Perintah Uji <span class="text-danger">*</span></label>
                                <div class="btn-group mt-1 mt-sm-0">
                                    @foreach (['MENU', 'SALDO', 'TAGIHAN', 'PINJAMAN'] as $cmd)
                                        <button type="button" class="btn btn-outline-success btn-sm btn-cmd" data-cmd="{{ $cmd }}">
                                            {{ $cmd }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <input
                                type="text"
                                name="message"
                                id="sim_message"
                                class="form-control"
                                placeholder="Ketik MENU, SALDO, TAGIHAN, atau PINJAMAN"
                                value="{{ old('message', 'MENU') }}"
                                required
                            >
                        </div>

                        @if ($simData)
                            <div class="callout callout-info mt-3 mb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Hasil Simulasi Webhook</strong>
                                    <span class="badge badge-{{ ($simData['status'] ?? '') === 'ok' ? 'success' : 'secondary' }}">
                                        Status: {{ strtoupper((string) ($simData['status'] ?? '-')) }}
                                    </span>
                                </div>
                                <div class="mt-2 small text-muted">
                                    Pesan balasan {{ !empty($simData['sent']) ? 'terkirim ke API WA' : 'dicatat ke storage/logs/laravel.log (mode simulasi)' }}.
                                </div>
                                <pre class="bg-dark text-light p-2 rounded mt-2 mb-0 small"><code>{{ json_encode($simData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <small class="text-muted">Menguji alur `/webhook/whatsapp` secara lokal</small>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-play mr-1"></i> Jalankan Simulasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectKirim = document.getElementById('pilih_anggota_kirim');
    const inputTarget = document.getElementById('target');
    if (selectKirim && inputTarget) {
        selectKirim.addEventListener('change', function () {
            if (this.value) inputTarget.value = this.value;
        });
    }

    const selectSim = document.getElementById('pilih_anggota_sim');
    const inputSender = document.getElementById('sender');
    if (selectSim && inputSender) {
        selectSim.addEventListener('change', function () {
            if (this.value) inputSender.value = this.value;
        });
    }

    const inputMsg = document.getElementById('message');
    document.querySelectorAll('.btn-template').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (inputMsg) {
                inputMsg.value = this.getAttribute('data-template') || '';
                inputMsg.focus();
            }
        });
    });

    const inputCmd = document.getElementById('sim_message');
    document.querySelectorAll('.btn-cmd').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (inputCmd) {
                inputCmd.value = this.getAttribute('data-cmd') || '';
                inputCmd.focus();
            }
        });
    });
});
</script>
@endpush