@extends('layouts.app')

@section('title', 'Jadwal Memeriksa Pasien')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Jadwal Memeriksa Pasien</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Jadwal Memeriksa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <!-- Menampilkan Toast Alert jika ada pesan success -->
                @if (session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: '{{ session('success') }}',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    </script>
                @endif

                <!-- Menampilkan Toast Alert jika ada pesan error -->
                @if (session('error'))
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: '{{ session('error') }}',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    </script>
                @endif

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Daftar Pasien untuk Diperiksa</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>No Urut</th>
                                                <th>Nama Pasien</th>
                                                <th>Keluhan</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($daftarPoli as $index => $daftar)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $daftar->pasien->nama }}</td>
                                                    <td>{{ $daftar->keluhan }}</td>
                                                    <td>
                                                        @if ($daftar->periksas->count() > 0)
                                                            <span class="badge bg-success">Sudah Diperiksa</span>
                                                        @else
                                                            <span class="badge bg-warning">Belum Diperiksa</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($daftar->periksas->count() > 0)
                                                            <!-- Tampilkan tombol Edit jika sudah diperiksa -->
                                                            <a href="{{ route('dokter.memeriksa.edit', $daftar->periksas->first()->id) }}"
                                                                class="btn btn-warning btn-sm">
                                                                <i class="bi bi-pencil"></i> Edit
                                                            </a>
                                                        @else
                                                            <!-- Tampilkan tombol Periksa jika belum diperiksa -->
                                                            <a href="{{ route('dokter.memeriksa.show', $daftar->id) }}"
                                                                class="btn btn-info btn-sm">
                                                                <i class="bi bi-eye"></i> Periksa
                                                            </a>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
