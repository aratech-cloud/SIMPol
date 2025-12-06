<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    // Menampilkan daftar poli
    public function index()
    {
        $polis = Poli::all(); // Ambil semua data poli
        return view('admin.poli.index', compact('polis'));
    }

    // Form untuk menambah poli
    public function create()
    {
        return view('admin.poli.create');
    }

    // Menyimpan data poli
    public function store(Request $request)
    {
        $request->validate([
            'nama_poli' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Poli::create($request->all());

        return redirect()->route('admin.poli.index')->with('success', 'Poli berhasil ditambahkan!');
    }

    // Form untuk mengedit poli
    public function edit(Poli $poli)
    {
        return view('admin.poli.edit', compact('poli'));
    }

    // Memperbarui data poli
    public function update(Request $request, Poli $poli)
    {
        $request->validate([
            'nama_poli' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $poli->update($request->all());

        return redirect()->route('admin.poli.index')->with('success', 'Poli berhasil diperbarui!');
    }

    // Menghapus data poli
    public function destroy(Poli $poli)
    {
        $poli->delete();
        return redirect()->route('admin.poli.index')->with('success', 'Poli berhasil dihapus!');
    }
}
