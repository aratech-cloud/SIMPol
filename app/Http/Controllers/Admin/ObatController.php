<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        // Menampilkan daftar obat
        $obats = Obat::all();
        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        // Menampilkan form untuk membuat obat baru
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'required|string|max:255',
            'harga' => 'required|numeric',
        ]);

        // Menyimpan data obat ke database
        Obat::create($request->all());

        // Redirect ke halaman obat
        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        // Menampilkan form untuk edit data obat
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        // Validasi inputan
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'required|string|max:255',
            'harga' => 'required|numeric',
        ]);

        // Update data obat
        $obat->update($request->all());

        // Redirect ke halaman obat
        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {

        if(DetailPeriksa::where('id_obat', $obat->id)->exists()) {
            // Jika obat masih digunakan di detail periksa, tampilkan pesan error
            return redirect()->route('admin.obat.index')->with('error', 'Obat tidak dapat dihapus karena masih digunakan di detail periksa.');
        }

        // Menghapus data obat
        $obat->delete();

        // Redirect ke halaman obat
        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}
