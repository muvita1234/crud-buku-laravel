<?php

namespace App\Http\Controllers;

use App\Models\Penerbit; 
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    /**
     * Menampilkan daftar semua penerbit.
     */
    public function index()
    {
        $allPenerbit = Penerbit::all();
        return view('penerbit.index', compact('allPenerbit'));
    }

    /**
     * Menampilkan form untuk membuat penerbit baru.
     */
    public function create()
    {
        return view('penerbit.create');
    }

    /**
     * Menyimpan data penerbit baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nsms_penerbit' => 'required|max:100',
        ]);

        Penerbit::create([
            'nama_penerbit' => $request->nsms_penerbit,
        ]);

        return redirect()->route('penerbit.index')->with('success', 'Penerbit berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu penerbit.
     */
    public function show(Penerbit $penerbit)
    {
        return view('penerbit.show', compact('penerbit'));
    }

    /**
     * Menampilkan form edit untuk satu penerbit.
     */
    public function edit(Penerbit $penerbit)
    {
        return view('penerbit.edit', compact('penerbit'));
    }

    /**
     * Memperbarui data penerbit di database.
     */
    public function update(Request $request, Penerbit $penerbit)
    {
        $request->validate([
            'nsms_penerbit' => 'required|max:100',
        ]);

        $penerbit->update([
            'nama_penerbit' => $request->nsms_penerbit,
        ]);

        return redirect()->route('penerbit.index')->with('success', 'Penerbit berhasil diperbarui!');
    }

    /**
     * Menghapus data penerbit.
     */
    public function destroy(Penerbit $penerbit)
    {
        // PERBAIKAN: Hapus buku yang terkait dulu agar tidak error Foreign Key
        if ($penerbit->bukus()->exists()) {
            $penerbit->bukus()->delete();
        }

        $penerbit->delete();

        return redirect()->route('penerbit.index')->with('success', 'Penerbit dan buku terkait berhasil dihapus!');
    }
}