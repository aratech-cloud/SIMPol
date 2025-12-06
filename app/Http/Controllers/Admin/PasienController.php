<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    // Menampilkan daftar pasien
    public function index()
    {
        $pasien = Pasien::all();
        return view('admin.pasien.index', compact('pasien'));
    }

    // Form untuk tambah pasien
    public function create()
    {
        return view('admin.pasien.create');
    }

    // Menyimpan data pasien baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:20',
            'no_hp' => 'required|string|max:15',
        ]);

        Pasien::create($request->all());

        return redirect()->route('admin.pasien.index')->with('success', 'Pasien berhasil ditambahkan!');
    }

    // Form untuk edit data pasien
    public function edit(Pasien $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    // Mengupdate data pasien
    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:20',
            'no_hp' => 'required|string|max:15',
        ]);

        $pasien->update($request->all());

        return redirect()->route('admin.pasien.index')->with('success', 'Pasien berhasil diperbarui!');
    }

    // Menghapus data pasien
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('admin.pasien.index')->with('success', 'Pasien berhasil dihapus!');
    }
}
