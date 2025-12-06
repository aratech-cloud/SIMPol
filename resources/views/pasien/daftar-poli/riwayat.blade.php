@extends('layouts.app')

@section('title', 'Riwayat Pemeriksaan')

@section('content')
    <div class="container-fluid py-3">
        <div class="app-content-header mb-4 mt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Riwayat Pemeriksaan</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pasien.daftar-poli.index') }}">Daftar Poli</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Riwayat Pemeriksaan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header" style="background-color: #007BFF; color: #ffffff;">
                        <h5 class="card-title mb-0">Riwayat Pemeriksaan</h5>
                    </div>
                    <div class="card-body">
                        <!-- Detail Pemeriksaan -->
                        @if ($data->periksas->count() > 0)
                            <div class="mb-4 border-2 card">
                                <div class="bg-white card-header border-bottom">
                                    <h5 class="mb-0 font-semibold text-gray-800 card-title">Detail Pemeriksaan</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="font-semibold text-gray-700 form-label">Tanggal
                                                Pemeriksaan</label>
                                            <div class="form-control-plaintext">
                                                {{ \Carbon\Carbon::parse($data->periksas->first()->tgl_periksa)->translatedFormat('d F Y H:i') }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="font-semibold text-gray-700 form-label">Catatan
                                                Pemeriksaan</label>
                                            <div class="form-control-plaintext">
                                                {{ $data->periksas->first()->catatan ?: 'Tidak ada catatan' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Daftar Obat yang Diresepkan -->
                            <div class="mb-4 border-2 card">
                                <div class="bg-white card-header border-bottom">
                                    <h5 class="mb-0 font-semibold text-gray-800 card-title">Daftar Obat Diresepkan</h5>
                                </div>
                                <div class="card-body">
                                    @if ($data->periksas->first()->detailPeriksas->count() > 0)
                                        <ul class="list-group list-group-flush">
                                            @php
                                                $totalHargaObat = 0;
                                            @endphp
                                            @foreach ($data->periksas->first()->detailPeriksas as $detail)
                                                <li
                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>{{ $detail->obat->nama_obat }}</span>
                                                    <span
                                                        class="badge bg-light text-dark">{{ $detail->obat->kemasan }}</span>
                                                    <span class="badge bg-success text-white">
                                                        Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}
                                                    </span>
                                                    @php
                                                        $totalHargaObat += $detail->obat->harga;
                                                    @endphp
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted">Tidak ada obat yang diresepkan.</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Total Harga Obat -->
                            <div class="mb-4 border-2 card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-semibold text-gray-800">Total Harga Obat</span>
                                        <span class="fw-bold fs-5 text-primary">
                                            Rp {{ number_format($totalHargaObat, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Biaya Pemeriksaan -->
                            <div class="mb-4 border-2 card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-semibold text-gray-800">Biaya Pemeriksaan</span>
                                        <span class="fw-bold fs-5 text-primary">
                                            Rp 150.000
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Pembayaran -->
                            <div class="mb-4 border-2 card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-semibold text-gray-800">Total Pembayaran</span>
                                        <span class="fw-bold fs-5 text-danger">
                                            Rp {{ number_format(150000 + $totalHargaObat, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Kembali -->
                            <div class="mt-4">
                                <a href="{{ route('pasien.daftar-poli.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        @else
                            <p class="text-muted">Riwayat pemeriksaan tidak ditemukan.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
