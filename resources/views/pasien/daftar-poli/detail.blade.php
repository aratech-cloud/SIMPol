@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="app-content-header mb-4 mt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Daftar Dokter</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">

            {{-- Card Antrian --}}
            <div class="col-md-4 mb-4">
                <div class="card shadow text-center border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Nomor Antrian Anda</h5>
                    </div>
                    <div class="card-body">
                        <h1 class="display-3 fw-bold text-primary">{{ $data->no_antrian }}</h1>
                    </div>
                </div>
            </div>

            {{-- Detail Info --}}
            <div class="col-md-8 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Detail Daftar Poli</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Poli:</strong>
                            {{ $data->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</li>
                        <li class="list-group-item"><strong>Dokter:</strong> {{ $data->jadwalPeriksa->dokter->nama ?? '-' }}
                        </li>
                        <li class="list-group-item"><strong>Hari:</strong> {{ $data->jadwalPeriksa->hari }}</li>
                        <li class="list-group-item"><strong>Jam:</strong> {{ $data->jadwalPeriksa->jam_mulai }} -
                            {{ $data->jadwalPeriksa->jam_selesai }}</li>
                        <li class="list-group-item"><strong>Keluhan:</strong> {{ $data->keluhan }}</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
@endsection
