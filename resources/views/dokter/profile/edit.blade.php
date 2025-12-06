@extends('layouts.app')

@section('title', 'Edit Profile Dokter')

@section('content_header')
    <h1>Edit Profile Dokter</h1>
@stop

@section('content')
    <div class="container-fluid">
        <div class="app-content-header mt-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Edit Profile Dokter</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Profile Dokter</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row d-flex justify-content-center align-items-center" style="min-height: 70vh;">
            <div class="col-md-11">
                <div class="card shadow-lg border-light">
                    <div class="card-header bg-success text-white rounded-top">
                        <h4 class="mb-0">Edit Profile Dokter</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('dokter.profile.update') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="row">
                                <!-- Nama Dokter -->
                                <div class="col-md-6 mb-4">
                                    <div class="form-group">
                                        <label for="nama" class="font-weight-bold">Nama Dokter</label>
                                        <input type="text"
                                            class="form-control border border-primary @error('nama') is-invalid @enderror"
                                            id="nama" name="nama" value="{{ old('nama', $dokter->nama) }}" required
                                            placeholder="Masukkan Nama Dokter">
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Nomor HP -->
                                <div class="col-md-6 mb-4">
                                    <div class="form-group">
                                        <label for="no_hp" class="font-weight-bold">Nomor HP</label>
                                        <input type="text"
                                            class="form-control border border-primary @error('no_hp') is-invalid @enderror"
                                            id="no_hp" name="no_hp" value="{{ old('no_hp', $dokter->no_hp) }}"
                                            required placeholder="Masukkan Nomor HP">
                                        @error('no_hp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Poli -->
                                <div class="col-md-6 mb-4">
                                    <div class="form-group">
                                        <label for="id_poli" class="font-weight-bold">Poli</label>
                                        <select
                                            class="form-control border border-primary @error('id_poli') is-invalid @enderror"
                                            id="id_poli" name="id_poli" required>
                                            <option value="">Pilih Poli</option>
                                            @foreach ($polis as $poli)
                                                <option value="{{ $poli->id }}"
                                                    {{ old('id_poli', $dokter->id_poli) == $poli->id ? 'selected' : '' }}>
                                                    {{ $poli->nama_poli }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('id_poli')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="col-md-6 mb-4">
                                    <div class="form-group">
                                        <label for="alamat" class="font-weight-bold">Alamat</label>
                                        <textarea class="form-control border border-primary @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                                            rows="4" required placeholder="Masukkan Alamat Dokter">{{ old('alamat', $dokter->alamat) }}</textarea>
                                        @error('alamat')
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
                                <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary px-4">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@push('scripts')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endpush
