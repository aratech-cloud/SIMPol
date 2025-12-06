@extends('layouts.app')

@section('title', 'Tambah Jadwal Periksa Dokter')

@section('content')
    <div class="container-fluid">
        <div class="app-content-header mt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Tambah Jadwal Periksa Dokter</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dokter.jadwal.index') }}">Jadwal Periksa</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah Jadwal Periksa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row d-flex justify-content-center align-items-center" style="min-height: 70vh;">
            <div class="col-md-11">
                <div class="card shadow-lg border-light">
                    <div class="card-header bg-success text-white rounded-top">
                        <h4 class="mb-0">Tambah Jadwal Periksa</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('dokter.jadwal.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Hari -->
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="hari" class="font-weight-bold">Hari</label>
                                        <select name="hari" id="hari"
                                            class="form-control @error('hari') is-invalid @enderror border border-primary"
                                            required>
                                            <option value="Senin">Senin</option>
                                            <option value="Selasa">Selasa</option>
                                            <option value="Rabu">Rabu</option>
                                            <option value="Kamis">Kamis</option>
                                            <option value="Jumat">Jumat</option>
                                            <option value="Sabtu">Sabtu</option>
                                            <option value="Minggu">Minggu</option>
                                        </select>
                                        @error('hari')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Jam Mulai -->
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="jam_mulai" class="font-weight-bold">Jam Mulai</label>
                                        <input type="time" name="jam_mulai" id="jam_mulai"
                                            class="form-control @error('jam_mulai') is-invalid @enderror border border-primary"
                                            required>
                                        @error('jam_mulai')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Jam Selesai -->
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="jam_selesai" class="font-weight-bold">Jam Selesai</label>
                                        <input type="time" name="jam_selesai" id="jam_selesai"
                                            class="form-control @error('jam_selesai') is-invalid @enderror border border-primary"
                                            required>
                                        @error('jam_selesai')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Button -->
                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save"></i> Simpan Jadwal
                                </button>
                                <a href="{{ route('dokter.jadwal.index') }}" class="btn btn-secondary px-4">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
