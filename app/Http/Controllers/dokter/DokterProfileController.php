<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DokterProfileController extends Controller
{
    // Menampilkan halaman profile
   public function edit()
{
    // Mendapatkan data dokter yang sedang login
    $dokter = Auth::guard('dokter')->user();
    
    // Mengambil data Poli
    $polis = Poli::all();
    
    // Mengirim data dokter dan polis ke view
    return view('dokter.profile.edit', compact('dokter', 'polis'));
}


    // Menyimpan perubahan data profile
public function update(Request $request)
{
    /** @var \App\Models\Dokter $dokter */
    $dokter = Auth::guard('dokter')->user();

    $request->validate([
        'nama'    => 'required|string|max:255',
        'alamat'  => 'required|string|max:255',
        'no_hp'   => 'required|string|max:15',
        'id_poli' => 'required|exists:poli,id',
    ]);

    $dokter->update([
        'nama'    => $request->nama,
        'alamat'  => $request->alamat,
        'no_hp'   => $request->no_hp,
        'id_poli' => $request->id_poli,
    ]);

    return redirect()->route('dokter.profile.edit')->with('success', 'Profile berhasil diperbarui.');
}


}
