<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratController extends Controller
{
    public function index()
    {
        $kategori = KategoriSurat::with('jenisSurat')->orderBy('created_at', 'desc')->get();
        return view('kategori_surat.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori_surat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'keterangan'    => 'nullable|string',
        ]);

        KategoriSurat::create(array_merge($request->all(), ['timeout_menit' => 0]));

        return redirect()->route('kategori-surat.index')->with('success', 'Kategori surat berhasil ditambahkan.');
    }

    public function edit(KategoriSurat $kategoriSurat)
    {
        return view('kategori_surat.edit', compact('kategoriSurat'));
    }

    public function update(Request $request, KategoriSurat $kategoriSurat)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'keterangan'    => 'nullable|string',
        ]);

        $kategoriSurat->update(array_merge($request->all(), ['timeout_menit' => 0]));

        return redirect()->route('kategori-surat.index')->with('success', 'Kategori surat berhasil diupdate.');
    }

    public function destroy(KategoriSurat $kategoriSurat)
    {
        $kategoriSurat->delete();
        return redirect()->route('kategori-surat.index')->with('success', 'Kategori surat berhasil dihapus.');
    }
}
