@extends('layouts.app')

@section('title', 'Edit Pemeriksaan Pasien')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Edit Pemeriksaan Pasien</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dokter.memeriksa.index') }}">Jadwal Memeriksa</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Pemeriksaan Pasien</li>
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
                            <div class="card-header bg-success text-white">
                                <h4 class="card-title">Form Edit Pemeriksaan Pasien</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('dokter.memeriksa.update', $periksa->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id_daftar_poli" value="{{ $periksa->daftarPoli->id }}">

                                    <div class="form-group">
                                        <label for="nama_pasien">Nama Pasien</label>
                                        <input type="text" name="nama_pasien" class="form-control"
                                            value="{{ $periksa->daftarPoli->pasien->nama }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label for="no_rm">No RM</label>
                                        <input type="text" name="no_rm" class="form-control"
                                            value="{{ $periksa->daftarPoli->pasien->no_rm }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label for="tgl_periksa">Tanggal Pemeriksaan</label>
                                        <input type="date" name="tgl_periksa" class="form-control"
                                            value="{{ $periksa->tgl_periksa }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="catatan">Catatan</label>
                                        <textarea name="catatan" class="form-control" rows="3">{{ $periksa->catatan }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="obat">Pilih Obat</label>
                                        <select name="obat[]" id="obat" class="form-control" multiple required>
                                            @foreach ($obats as $obat)
                                                <option value="{{ $obat->id }}"
                                                    @if ($periksa->detailPeriksas->pluck('id_obat')->contains($obat->id)) selected @endif
                                                    data-price="{{ $obat->harga }}">
                                                    {{ $obat->nama_obat }} - Rp
                                                    {{ number_format($obat->harga, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Menampilkan harga total obat yang dipilih -->
                                    <div class="form-group">
                                        <label for="harga_obat">Harga Obat</label>
                                        <input type="text" id="harga_obat" class="form-control" value="Rp 0" readonly>
                                    </div>

                                    <!-- Menampilkan Biaya Pemeriksaan -->
                                    <div class="form-group">
                                        <label for="biaya_periksa">Biaya Pemeriksaan</label>
                                        <input type="text" name="biaya_periksa" id="biaya_periksa" class="form-control"
                                            value="Rp 150.000" readonly>
                                    </div>

                                    <!-- Menampilkan Total Pembayaran -->
                                    <div class="form-group">
                                        <label for="total_pembayaran">Total Pembayaran</label>
                                        <input type="text" id="total_pembayaran" class="form-control" value="Rp 150.000"
                                            readonly>
                                    </div>

                                    <button type="submit" class="btn btn-primary mt-3">Simpan Pemeriksaan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <!-- Import SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Import Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 untuk input obat, memungkinkan pemilihan ganda
            $('#obat').select2({
                placeholder: "Pilih Obat", // Placeholder text
                allowClear: true, // Mengizinkan untuk menghapus pilihan
            });

            // Fungsi untuk menghitung harga obat yang dipilih dan total pembayaran
            function calculatePrice() {
                let selectedOptions = document.getElementById('obat').selectedOptions;
                let totalHargaObat = 0;

                // Iterasi melalui setiap opsi yang dipilih dan menambahkan harga obat
                for (let option of selectedOptions) {
                    totalHargaObat += parseInt(option.getAttribute('data-price'));
                }

                // Menampilkan total harga obat yang dipilih
                document.getElementById('harga_obat').value = 'Rp ' + totalHargaObat.toLocaleString();

                // Biaya pemeriksaan tetap adalah Rp 150.000
                let biayaPeriksa = 150000;

                // Menghitung total pembayaran sebagai jumlah biaya pemeriksaan dan harga obat
                let totalPembayaran = biayaPeriksa + totalHargaObat;

                // Menampilkan total pembayaran
                document.getElementById('total_pembayaran').value = 'Rp ' + totalPembayaran.toLocaleString();

                // Memperbarui biaya pemeriksaan di input
                document.getElementById('biaya_periksa').value = 'Rp ' + biayaPeriksa.toLocaleString();
            }

            // Event listener untuk mendeteksi perubahan pada pilihan obat
            $('#obat').on('change', function() {
                calculatePrice(); // Memanggil fungsi untuk menghitung harga dan total pembayaran
            });

            // Memanggil fungsi untuk pertama kali saat halaman dimuat agar harga dihitung
            calculatePrice();
        });
    </script>
@endpush
