@extends('layouts.app')

@section('title', 'WhatsApp Bot')

@push('styles')
<style>
    .wa-chat {
        height: 420px;
        overflow-y: auto;
        background: #efeae2;
        padding: 1rem;
        border-radius: 6px;
    }
    .wa-bubble {
        max-width: 75%;
        margin: 0 0 .5rem auto;
        padding: .5rem .75rem;
        background: #d9fdd3;
        border-radius: 8px;
        box-shadow: 0 1px 1px rgba(0, 0, 0, .1);
        word-wrap: break-word;
    }
    .wa-text { white-space: pre-wrap; }
    .wa-bubble.gagal { background: #fde2e2; }
    .wa-meta {
        margin-top: 2px;
        font-size: .7rem;
        color: #667781;
        text-align: right;
    }
    .wa-empty {
        height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        text-align: center;
    }
</style>
@endpush

@section('content')

<div class="mb-3">
    <h2 class="h4 mb-1">WhatsApp Bot</h2>
    <p class="text-muted mb-0">Kirim pesan WhatsApp langsung ke anggota koperasi.</p>
</div>

@if(session('wa_ok'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i> {{ session('wa_ok') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

@if(session('wa_error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('wa_error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="row">

    {{-- ============ PILIH ANGGOTA ============ --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user mr-2"></i>Anggota Tujuan</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('chatwa.index') }}">
                    <div class="form-group">
                        <label for="anggota_id">Pilih anggota</label>
                        <select name="anggota_id" id="anggota_id" class="form-control"
                                onchange="this.form.submit()">
                            <option value="">-- Pilih anggota --</option>
                            @foreach($anggotas as $a)
                                <option value="{{ $a->id }}" @selected($terpilih && $terpilih->id === $a->id)>
                                    {{ $a->nama }} ({{ $a->no_anggota }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <noscript>
                        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
                    </noscript>
                </form>

                @if($terpilih)
                    <hr>
                    <dl class="mb-0">
                        <dt class="text-muted small">Nama</dt>
                        <dd>{{ $terpilih->nama }}</dd>
                        <dt class="text-muted small">No. Anggota</dt>
                        <dd>{{ $terpilih->no_anggota }}</dd>
                        <dt class="text-muted small">No. WhatsApp</dt>
                        <dd class="mb-0">
                            @if($nomor)
                                <i class="fab fa-whatsapp text-success"></i> {{ $nomor }}
                            @else
                                <span class="text-danger">Kosong atau tidak valid</span>
                            @endif
                        </dd>
                    </dl>
                @endif
            </div>
        </div>
    </div>

    {{-- ============ PERCAKAPAN ============ --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fab fa-whatsapp mr-2 text-success"></i>
                    {{ $terpilih ? 'Riwayat Pesan: ' . $terpilih->nama : 'Riwayat Pesan' }}
                </h3>
            </div>
            <div class="card-body">

                @if($terpilih)

                    <div class="wa-chat" id="waChat">
                        @forelse($riwayat as $p)
                            <div class="wa-bubble {{ $p->berhasil ? '' : 'gagal' }}">
                                <div class="wa-text">{{ $p->pesan }}</div>
                                @unless($p->berhasil)
                                    <div class="small text-danger mt-1">{{ \Illuminate\Support\Str::limit((string) $p->respon, 160) }}</div>
                                @endunless
                                <div class="wa-meta">
                                    {{ $p->created_at?->format('d-m-Y H:i') }}
                                    @if($p->berhasil)
                                        <i class="fas fa-check text-success"></i>
                                    @else
                                        <i class="fas fa-times text-danger"></i> gagal
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted mt-5">
                                Belum ada pesan ke anggota ini.
                            </div>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('chatwa.store') }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="anggota_id" value="{{ $terpilih->id }}">

                        <div class="form-group mb-2">
                            <label for="pesan">Pesan</label>
                            <textarea name="pesan" id="pesan" rows="3" maxlength="1000"
                                      class="form-control @error('pesan') is-invalid @enderror"
                                      placeholder="Tulis pesan untuk {{ $terpilih->nama }}..."
                                      style="height:auto">{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Maksimal 1000 karakter.</small>
                            <button type="submit" class="btn btn-success" @disabled(! $nomor)>
                                <i class="fas fa-paper-plane"></i> Kirim Pesan
                            </button>
                        </div>
                    </form>

                @else

                    <div class="wa-empty">
                        <div>
                            <i class="fab fa-whatsapp fa-3x mb-2"></i>
                            <div>Pilih anggota di sebelah kiri untuk mulai mengirim pesan.</div>
                        </div>
                    </div>

                @endif

            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function () {
        var box = document.getElementById('waChat');
        if (box) { box.scrollTop = box.scrollHeight; }
    })();
</script>
@endpush