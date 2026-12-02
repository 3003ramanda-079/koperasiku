@extends('layouts.app')

@section('title', 'Laporan Angsuran')
@section('page-title', 'Laporan Angsuran')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Laporan Angsuran</h3>
            <p class="text-muted mb-0">
                Rekap tagihan, pembayaran, dan status angsuran pinjaman koperasi.
            </p>
        </div>

        <a href="{{ route('laporan.angsuran') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-sync-alt mr-1"></i> Muat Ulang
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.angsuran') }}" class="row">
                <div class="col-md-3">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date"
                           id="tanggal_mulai"
                           name="tanggal_mulai"
                           class="form-control @error('tanggal_mulai') is-invalid @enderror"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-3">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date"
                           id="tanggal_akhir"
                           name="tanggal_akhir"
                           class="form-control @error('tanggal_akhir') is-invalid @enderror"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-3">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" @selected(request('status') == 'belum_bayar')>Belum Bayar</option>
                        <option value="sebagian" @selected(request('status') == 'sebagian')>Sebagian</option>
                        <option value="lunas" @selected(request('status') == 'lunas')>Lunas</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end mt-3 mt-md-0">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>

                    <a href="{{ route('laporan.angsuran') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row">
        <div class="col-md-4">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h4>
                        Rp {{ number_format($rekap['total_tagihan'] ?? 0, 0, ',', '.') }}
                    </h4>
                    <p>Total Tagihan Angsuran</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h4>
                        Rp {{ number_format($rekap['total_dibayar'] ?? 0, 0, ',', '.') }}
                    </h4>
                    <p>Total Sudah Dibayar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h4>
                        Rp {{ number_format($rekap['sisa_tagihan'] ?? 0, 0, ',', '.') }}
                    </h4>
                    <p>Sisa Tagihan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Angsuran --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Daftar Angsuran</h3>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Angsuran Ke</th>
                            <th>Jatuh Tempo</th>
                            <th>Total Tagihan</th>
                            <th>Sudah Dibayar</th>
                            <th>Sisa</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($angsurans as $index => $angsuran)
                            @php
                                $totalTagihan = (float) ($angsuran->total_tagihan ?? 0);
                                $totalDibayar = (float) ($angsuran->total_dibayar ?? 0);
                                $sisa = $angsuran->sisa_tagihan ?? ($totalTagihan - $totalDibayar);
                                $status = $angsuran->status ?? 'belum_bayar';
                            @endphp
                            <tr>
                                <td>{{ $angsurans->firstItem() + $index }}</td>
                                <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                                <td>{{ $angsuran->angsuran_ke ?? '-' }}</td>
                                <td>
                                    {{ $angsuran->jatuh_tempo ? \Illuminate\Support\Carbon::parse($angsuran->jatuh_tempo)->format('d-m-Y') : '-' }}
                                </td>
                                <td>
                                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp {{ number_format($sisa, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($status === 'lunas')
                                        <span class="badge badge-success">Lunas</span>
                                    @elseif($status === 'sebagian')
                                        <span class="badge badge-warning">Sebagian</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Tidak ada data angsuran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $angsurans->links() }}
        </div>
    </div>

</div>
@endsection