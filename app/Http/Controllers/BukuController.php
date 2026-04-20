<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $allBuku = Buku::with(['kategori', 'penerbit'])->latest()->get();
        return view('buku.index', compact('allBuku'));
    }

    public function create()
    {
        // PERBAIKAN: Gunakan nama variabel jamak ($kategoris) supaya jelas ini adalah kumpulan data
        $penerbits = Penerbit::all();
        $kategoris = Kategori::all();
        
        // Kirim ke view
        return view('buku.create', compact('penerbits', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|digits:4',
            'kategori_id' => 'required|exists:kategoris,id',
            'penerbit_id' => 'required|exists:penerbits,id',
        ]);

        Buku::create($validateData);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'penerbit']);
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        // Samakan dengan create agar konsisten
        $penerbits = Penerbit::all();
        $kategoris = Kategori::all();
        return view('buku.edit', compact('buku', 'penerbits', 'kategoris'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validateData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|digits:4',
            'kategori_id' => 'required|exists:kategoris,id',
            'penerbit_id' => 'required|exists:penerbits,id',
        ]);

        $buku->update($validateData);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}