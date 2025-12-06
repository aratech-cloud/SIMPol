@extends('layouts.app')

@section('title', 'Edit Obat')

@section('content')
    <div class="container-fluid">
        <div class="app-content-header mt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Edit Data Obat</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.obat.index') }}">Obat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Data Obat</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row d-flex justify-content-center align-items-center" style="min-height: 70vh;">
            <div class="col-md-11">
                <div class="card shadow-lg border-light">
                    <div class="card-header bg-success text-white rounded-top">
                        <h4 class="mb-0">Edit Obat</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.obat.update', $obat->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Nama Obat -->
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="nama_obat" class="font-weight-bold">Nama Obat</label>
                                        <input type="text"
                                            class="form-control @error('nama_obat') is-invalid @enderror border border-primary"
                                            id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}"
                                            required placeholder="Masukkan Nama Obat">
                                        @error('nama_obat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Kemasan -->
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="kemasan" class="font-weight-bold">Kemasan</label>
                                        <input type="text" name="kemasan" id="kemasan"
                                            class="form-control @error('kemasan') is-invalid @enderror border border-primary"
                                            value="{{ old('kemasan', $obat->kemasan) }}" required
                                            placeholder="Masukkan Kemasan Obat">
                                        @error('kemasan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Harga -->
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="harga" class="font-weight-bold">Harga</label>
                                        <input type="number" name="harga" id="harga"
                                            class="form-control @error('harga') is-invalid @enderror border border-primary"
                                            value="{{ old('harga', $obat->harga) }}" required
                                            placeholder="Masukkan Harga Obat">
                                        @error('harga')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Button -->
                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('admin.obat.index') }}" class="btn btn-secondary px-4">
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
