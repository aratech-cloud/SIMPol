<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Dokter;
use App\Models\JadwalPeriksa;
use App\Models\Periksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('poli')->paginate(10); // Menambahkan pagination
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::all();
        return view('admin.dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'id_poli' => 'required|exists:poli,id',
        ]);

        try {
            DB::beginTransaction();
            
            Dokter::create($validated);
            
            DB::commit();
            
            // Menambahkan alert setelah berhasil menambah data
            session()->flash('success', 'Data dokter berhasil ditambahkan');
            return redirect()->route('admin.dokter.index');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menambahkan data dokter');
            return back()->withInput();
        }
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::all();
        return view('admin.dokter.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'id_poli' => 'required|exists:poli,id',
        ]);

        try {
            DB::beginTransaction();
            
            $dokter->update($validated);
            
            DB::commit();
            
            // Menambahkan alert setelah berhasil memperbarui data
            session()->flash('success', 'Data dokter berhasil diperbarui');
            return redirect()->route('admin.dokter.index');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal memperbarui data dokter');
            return back()->withInput();
        }
    }

    public function destroy(Dokter $dokter)
    {
//         $jadwalPeriksa = JadwalPeriksa::where('id_dokter', $dokter->id)->get();
// foreach ($jadwalPeriksa->detailPeriksa as $detail) {
//     $detail->delete();
// }
        // $jadwal = JadwalPeriksa::where('id_dokter', $dokter->id)->get();
        // foreach ($jadwal as $jad) {
        //     $daftarPoli = DaftarPoli::where('id_jadwal', $jad->id)->get();
        //     foreach ($daftarPoli as $daftar) {
        //         $periksa = Periksa::where('id_daftar_poli', $daftar->id)->get();
        //         foreach ($periksa as $per) {
        //             DetailPeriksa::where('id_periksa', $per->id)->delete(); 
        //             $per->delete(); 
        //         }
        //         $daftar->delete();
        //     }
        //     $jad->delete();
        // }
        $dokter->delete();

        session()->flash('success', 'Data dokter berhasil dihapus');
        return redirect()->route('admin.dokter.index');
    }

public function destroy_(Dokter $dokter)
{
    try {
        DB::beginTransaction();

        // 1. Mengambil semua jadwal periksa yang terkait dengan dokter
        $jadwals = $dokter->jadwals;  // Mengambil semua jadwal yang terkait dengan dokter ini

        // 2. Hapus data terkait di tabel periksa yang terkait dengan daftar_poli (berelasi dengan jadwal)
        foreach ($jadwals as $jadwal) {
            // Menghapus data periksa yang terkait dengan daftar_poli yang terkait dengan jadwal
            $jadwal->periksas->each(function ($periksa) {
                // Menghapus data yang terkait di tabel detail_periksa
                $periksa->detailPeriksas()->delete();  // Menghapus detail_periksa yang terkait dengan periksa
            });

            // Menghapus data periksa
            $jadwal->periksas()->delete();

            // Menghapus daftar_poli yang terkait dengan jadwal
            $jadwal->daftarPolis()->delete();
        }

        // 3. Hapus jadwal periksa yang terkait dengan dokter
        $dokter->jadwals()->delete();

        // 4. Hapus dokter
        $dokter->delete();

        DB::commit();

        session()->flash('success', 'Data dokter berhasil dihapus');
        return redirect()->route('admin.dokter.index');
    } catch (\Exception $e) {
        DB::rollBack();
        session()->flash('error', 'Gagal menghapus data dokter. Error: ' . $e->getMessage());
        return back();
    }
}










}
