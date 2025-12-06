@extends('layouts.app')

@section('title', 'Riwayat Pemeriksaan Pasien')

@section('content')
    <div class="container-fluid py-3">
        <div class="app-content-header mb-4 mt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Riwayat Pemeriksaan Pasien: {{ $pasien->nama }}</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dokter.riwayat-periksa.index') }}">Daftar
                                    Pasien</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Riwayat Pemeriksaan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Riwayat Pemeriksaan</h4>
                            </div>
                            <div class="card-body">
                                @if ($riwayat->isEmpty())
                                    <p class="text-muted">Pasien belum pernah melakukan pemeriksaan.</p>
                                @else
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Periksa</th>
                                                <th>Keluhan</th>
                                                <th>Catatan</th>
                                                <th>Biaya Pemeriksaan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($riwayat as $key => $periksa)
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td>{{ $periksa->tgl_periksa }}</td>
                                                    <td>{{ $periksa->janjiPeriksa->keluhan ?? 'Tidak ada keluhan' }}</td>
                                                    <td>{{ $periksa->catatan }}</td>
                                                    <td>Rp. {{ number_format($periksa->biaya_periksa, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
