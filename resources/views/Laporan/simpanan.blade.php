@extends('layouts.app')

@section('title', 'Laporan Simpanan')
@section('page-title', 'Laporan Simpanan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Laporan Simpanan</h3>
            <p class="text-muted mb-0">
                Rekap transaksi simpanan anggota koperasi.
            </p>
        </div>

        <a href="{{ route('laporan.simpanan') }}" class="btn btn-secondary btn-sm">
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

    {{-- Filter & Export --}}
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.simpanan') }}" class="row">
                <div class="col-md-2">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date"
                           id="tanggal_mulai"
                           name="tanggal_mulai"
                           class="form-control @error('tanggal_mulai') is-invalid @enderror"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-2">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date"
                           id="tanggal_akhir"
                           name="tanggal_akhir"
                           class="form-control @error('tanggal_akhir') is-invalid @enderror"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-2">
                    <label for="jenis">Jenis Simpanan</label>
                    <select id="jenis" name="jenis" class="form-control">
                        <option value="">Semua Jenis</option>
                        <option value="pokok" @selected(request('jenis') == 'pokok')>Simpanan Pokok</option>
                        <option value="wajib" @selected(request('jenis') == 'wajib')>Simpanan Wajib</option>
                        <option value="sukarela" @selected(request('jenis') == 'sukarela')>Simpanan Sukarela</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') == 'pending')>Pending</option>
                        <option value="berhasil" @selected(request('status') == 'berhasil')>Berhasil</option>
                        <option value="dibatalkan" @selected(request('status') == 'dibatalkan')>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex flex-wrap align-items-end mt-3 mt-md-0">
                    <button type="submit" class="btn btn-primary mr-2 mb-1">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>

                    <a href="{{ route('laporan.simpanan') }}" class="btn btn-secondary mr-2 mb-1">
                        Reset
                    </a>

                    <a href="{{ route('laporan.simpanan.pdf', request()->query()) }}" class="btn btn-danger mr-2 mb-1">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>

                    <a href="{{ route('laporan.simpanan.excel', request()->query()) }}" class="btn btn-success mb-1">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row">
        <div class="col-md-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h4>{{ number_format($simpanans->total(), 0, ',', '.') }}</h4>
                    <p>Jumlah Transaksi Simpanan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-list"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h4>
                        Rp {{ number_format($rekap['total_simpanan'] ?? 0, 0, ',', '.') }}
                    </h4>
                    <p>Total Nominal Simpanan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-piggy-bank"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Simpanan --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Daftar Simpanan</h3>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Anggota</th>
                            <th>Jenis Simpanan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($simpanans as $index => $simpanan)
                            @php
                                $status = $simpanan->status ?? 'berhasil';
                            @endphp
                            <tr>
                                <td>{{ $simpanans->firstItem() + $index }}</td>
                                <td>{{ $simpanan->created_at?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $simpanan->anggota->nama ?? '-' }}</td>
                                <td>{{ ucfirst($simpanan->jenis ?? '-') }}</td>
                                <td>
                                    Rp {{ number_format($simpanan->jumlah ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($status === 'berhasil')
                                        <span class="badge badge-success">Berhasil</span>
                                    @elseif($status === 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @else
                                        <span class="badge badge-danger">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Tidak ada data simpanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $simpanans->links() }}
        </div>
    </div>

</div>
@endsection