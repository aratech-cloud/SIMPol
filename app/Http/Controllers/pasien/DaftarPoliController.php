<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Pasien;
use App\Models\Poli;
use Illuminate\Support\Facades\Auth;

class DaftarPoliController extends Controller
{
    public function index()
    {
        $pasien = Auth::user(); // diasumsikan sudah login sebagai pasien
        $poliList = Poli::all();

       $riwayat = DaftarPoli::with(['jadwalPeriksa.dokter.poli'])
    ->where('id_pasien', $pasien->id)
    ->orderBy('created_at', 'desc')
    ->get();

        return view('pasien.daftar-poli.index', compact('pasien', 'poliList', 'riwayat'));
    }

    public function getJadwalByPoli($id)
{
    $jadwal = JadwalPeriksa::with('dokter')
        ->whereHas('dokter', function ($query) use ($id) {
            $query->where('id_poli', $id);
        })
        ->where('status', 1)
        ->get();

    return response()->json($jadwal);
}


   public function store(Request $request)
{
    $request->validate([
        'id_jadwal' => 'required',
        'keluhan' => 'required',
    ]);

    $pasien = Auth::user();

    // Hitung jumlah daftar poli yang sudah ada pada jadwal tersebut
    $jumlahJanji = DaftarPoli::where('id_jadwal', $request->id_jadwal)->count();

    // Nomor antrian = jumlah yang sudah ada + 1
    $noAntrian = $jumlahJanji + 1;

    DaftarPoli::create([
        'id_pasien' => $pasien->id,
        'id_jadwal' => $request->id_jadwal,
        'keluhan' => $request->keluhan,
        'no_antrian' => $noAntrian,
    ]);

    return redirect()->back()->with('success', 'Berhasil daftar poli. Nomor Antrian Anda: ' . $noAntrian);
}


    public function show($id)
    {
        $data = DaftarPoli::with(['jadwalPeriksa.dokter', 'jadwalPeriksa.poli'])
            ->findOrFail($id);

        return view('pasien.daftar-poli.detail', compact('data'));
    }
    public function riwayatPemeriksaan($id)
{
    // Ambil data pendaftaran poli berdasarkan id pasien dan id pendaftaran poli
    $data = DaftarPoli::with(['periksas', 'jadwalPeriksa.dokter', 'jadwalPeriksa.poli'])
        ->where('id', $id)
        ->where('id_pasien', Auth::id()) // Memastikan data yang diambil sesuai dengan pasien yang sedang login
        ->firstOrFail();

    // Mengirim data riwayat pemeriksaan untuk ditampilkan di view
    return view('pasien.daftar-poli.riwayat', compact('data'));
}

    
}
