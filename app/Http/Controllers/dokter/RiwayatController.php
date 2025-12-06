<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;   // Model Pasien
use App\Models\Periksa; // Model Pemeriksaan
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    /**
     * Menampilkan daftar riwayat pemeriksaan untuk semua pasien.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua data pasien tanpa filter berdasarkan role
        $pasien = User::all(); // Mengambil semua pasien, pastikan tidak ada filter berdasarkan 'role'

        /** @var \App\Models\Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();  // Mendapatkan dokter yang sedang login

        // Ambil semua riwayat pemeriksaan untuk semua pasien, tanpa filter berdasarkan dokter tertentu
        $pasien = Pasien::get(); // Mengambil semua pasien dengan role 'pasien'
        // $riwayat = Periksa::with('daftarPoli')  // Relasi ke daftar poli
            // ->get();  // Mendapatkan semua riwayat pemeriksaan untuk semua pasien

        return view('dokter.riwayat-periksa.index', compact( 'pasien')); // Kirim data ke view
    }

    /**
     * Menampilkan riwayat pemeriksaan berdasarkan ID pasien.
     *
     * @param int $id ID pasien
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Mencari pasien berdasarkan ID yang diberikan
        $pasien = Pasien::findOrFail($id);  // Jika tidak ditemukan, akan melemparkan 404 error

        // Mengambil riwayat pemeriksaan berdasarkan ID pasien
        $riwayat = Periksa::whereHas('daftarPoli', function ($query) use ($id) {
            $query->where('id_pasien', $id);  // Mengambil riwayat pemeriksaan yang terkait dengan pasien
        })
        ->get();  // Mendapatkan semua riwayat pemeriksaan pasien tersebut

        // Mengirimkan data pasien dan riwayat pemeriksaan ke view 'dokter.riwayat.show'
        return view('dokter.riwayat-periksa.show', compact('pasien', 'riwayat'));  // Mengirim data ke view
    }
}
