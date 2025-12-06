<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemeriksaController extends Controller
{
    /**
     * Menampilkan halaman daftar pasien yang ingin diperiksa oleh dokter.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        /** @var \App\Models\Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        // Mendapatkan jadwal aktif (status = 1)
        $jadwal = $dokter->jadwals()->where('status', 1)->first();

        if ($jadwal) {
            $daftarPoli = DaftarPoli::where('id_jadwal', $jadwal->id)->get();
            return view('dokter.memeriksa.index', compact('daftarPoli'));
        }

        return redirect()->back()->with('error', 'Jadwal periksa tidak ditemukan.');
    }

    /**
     * Menampilkan halaman untuk memeriksa pasien tertentu.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $daftarPoli = DaftarPoli::findOrFail($id); // Mencari pasien yang ingin diperiksa
        $obats = Obat::all(); // Mendapatkan semua obat untuk dipilih
        return view('dokter.memeriksa.show', compact('daftarPoli', 'obats'));
    }

    /**
     * Menyimpan data pemeriksaan pasien.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl_periksa' => 'required|date',
            'catatan' => 'nullable|string',
            'obat' => 'required|array', // Menyimpan beberapa obat yang diberikan
            'obat.*' => 'exists:obat,id', // Validasi obat yang dipilih ada di tabel obat
        ]);

        // Biaya pemeriksaan tetap 150.000
        $biayaPeriksa = 150000;

        // Simpan data pemeriksaan
        $periksa = Periksa::create([
            'id_daftar_poli' => $request->id_daftar_poli,
            'tgl_periksa' => $request->tgl_periksa,
            'catatan' => $request->catatan,
            'biaya_periksa' => $biayaPeriksa, // Biaya pemeriksaan tetap
        ]);

        // Menyimpan detail obat yang diberikan kepada pasien
        $totalObat = 0;
        foreach ($request->obat as $obatId) {
            $obat = Obat::find($obatId);
            $totalObat += $obat->harga; // Menambahkan harga obat yang dipilih
            $periksa->detailPeriksas()->create([
                'id_obat' => $obatId,
            ]);
        }

        // Hitung total pembayaran
        $totalPembayaran = $biayaPeriksa + $totalObat;

        // Update total pembayaran
        $periksa->update(['biaya_periksa' => $totalPembayaran]);

        // Redirect setelah berhasil
        return redirect()->route('dokter.memeriksa.index')->with('success', 'Pemeriksaan berhasil disimpan.');
    }

     public function edit($id)
    {
        // Mencari data pemeriksaan berdasarkan ID
        $periksa = Periksa::findOrFail($id);

        // Mendapatkan semua obat yang tersedia
        $obats = Obat::all();

        // Mengembalikan view dengan data pemeriksaan dan obat yang tersedia
        return view('dokter.memeriksa.edit', compact('periksa', 'obats'));
    }
    
    public function update(Request $request, $id)
{
    $request->validate([
        'tgl_periksa' => 'required|date',
        'catatan' => 'nullable|string',
        'obat' => 'required|array',
        'obat.*' => 'exists:obat,id',
    ]);

    $periksa = Periksa::findOrFail($id);
    $periksa->tgl_periksa = $request->tgl_periksa;
    $periksa->catatan = $request->catatan;
    $periksa->biaya_periksa = 150000;  // Biaya tetap
    $periksa->save();

    // Hapus obat sebelumnya dan simpan obat yang baru
    $periksa->detailPeriksas()->delete();

    foreach ($request->obat as $obatId) {
        $periksa->detailPeriksas()->create([
            'id_obat' => $obatId,
        ]);
    }

    return redirect()->route('dokter.memeriksa.index')->with('success', 'Pemeriksaan berhasil diperbarui!');
}

}
