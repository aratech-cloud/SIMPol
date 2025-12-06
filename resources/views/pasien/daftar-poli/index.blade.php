@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">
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
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <!-- Form Daftar Poli -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header" style="background-color: #007BFF; color: #ffffff;">
                        <h5 class="card-title mb-0">Form Daftar Poli</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('pasien.daftar-poli.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label>No RM</label>
                                <input type="text" class="form-control" value="{{ $pasien->no_rm }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label>Pilih Poli</label>
                                <select id="poli" class="form-select" required>
                                    <option value="">-- Pilih Poli --</option>
                                    @foreach ($poliList as $poli)
                                        <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Pilih Jadwal</label>
                                <select name="id_jadwal" id="jadwal" class="form-select" required></select>
                            </div>
                            <div class="mb-3">
                                <label>Keluhan</label>
                                <textarea name="keluhan" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Daftar</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header" style="background-color: #007BFF; color: #ffffff;">
                        <h5 class="card-title mb-0">Riwayat Daftar Poli</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped" id="riwayat-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Poli</th>
                                    <th>Dokter</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Antrian</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayat as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</td>
                                        <td>{{ $item->jadwalPeriksa->dokter->nama ?? '-' }}</td>
                                        <td>{{ $item->jadwalPeriksa->hari }}</td>
                                        <td>{{ $item->jadwalPeriksa->jam_mulai }} -
                                            {{ $item->jadwalPeriksa->jam_selesai }}</td>
                                        <td>{{ $item->no_antrian }}</td>
                                        <td>
                                            @if ($item->periksas->count())
                                                <span class="badge bg-success">Sudah Diperiksa</span>
                                            @else
                                                <span class="badge bg-danger">Belum Diperiksa</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->periksas->count() > 0)
                                                <!-- Jika sudah diperiksa, tampilkan tombol Riwayat -->
                                                <a href="{{ route('pasien.riwayat-pemeriksaan', $item->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="bi bi-file-earmark-medical"></i> Riwayat
                                                </a>
                                            @else
                                                <!-- Jika belum diperiksa, tampilkan tombol Detail -->
                                                <a href="{{ route('pasien.daftar-poli.detail', $item->id) }}"
                                                    class="btn btn-success btn-sm">
                                                    <i class="bi bi-eye"></i> Detail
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

    <!-- Script -->
    @push('scripts')
        <script>
            document.getElementById('poli').addEventListener('change', function() {
                const poliId = this.value;
                const jadwalSelect = document.getElementById('jadwal');
                jadwalSelect.innerHTML = '<option value="">Memuat...</option>';

                fetch("{{ url('pasien/jadwal-by-poli') }}/" + poliId)
                    .then(response => response.json())
                    .then(data => {
                        jadwalSelect.innerHTML = '';
                        data.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.text =
                                `${item.hari} | ${item.jam_mulai} - ${item.jam_selesai} (Dr. ${item.dokter.nama})`;
                            jadwalSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Gagal memuat jadwal:', error);
                        jadwalSelect.innerHTML = '<option value="">Gagal memuat jadwal</option>';
                    });
            });

            // DataTables
            document.addEventListener("DOMContentLoaded", function() {
                $('#riwayat-table').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                    }
                });
            });
        </script>
    @endpush
@endsection
