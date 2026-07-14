<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisSuratController extends Controller
{
    public function index()
    {
        $jenisSurat = JenisSurat::with('kategori')->orderBy('created_at', 'desc')->get();
        return view('jenis_surat.index', compact('jenisSurat'));
    }

    public function create()
    {
        $kategori = KategoriSurat::all();
        return view('jenis_surat.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_surat_id' => 'required|exists:kategori_surat,id',
            'nama_surat'        => 'required|string|max:255',
            'keterangan'        => 'nullable|string',
            'template_surat'    => 'nullable|file|mimes:docx|max:10240',
            'form_fields'       => 'nullable|array',
            'is_active'         => 'nullable|boolean',
        ]);

        $templatePath = null;
        if ($request->hasFile('template_surat')) {
            $templatePath = $request->file('template_surat')->store('template', 'public');
        }

        JenisSurat::create([
            'kategori_surat_id' => $request->kategori_surat_id,
            'nama_surat'        => $request->nama_surat,
            'keterangan'        => $request->keterangan,
            'template_surat'    => $templatePath,
            'form_fields'       => $request->form_fields,
            'is_active'         => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('kategori-surat.index')->with('success', 'Jenis surat berhasil ditambahkan.');
    }

    public function edit(JenisSurat $jenisSurat)
    {
        $kategori = KategoriSurat::all();
        return view('jenis_surat.edit', compact('jenisSurat', 'kategori'));
    }

    public function update(Request $request, JenisSurat $jenisSurat)
    {
        $request->validate([
            'kategori_surat_id' => 'required|exists:kategori_surat,id',
            'nama_surat'        => 'required|string|max:255',
            'keterangan'        => 'nullable|string',
            'template_surat'    => 'nullable|file|mimes:docx|max:10240',
            'form_fields'       => 'nullable|array',
            'is_active'         => 'nullable|boolean',
        ]);

        $templatePath = $jenisSurat->template_surat;
        if ($request->hasFile('template_surat')) {
            if ($templatePath && Storage::disk('public')->exists($templatePath)) {
                Storage::disk('public')->delete($templatePath);
            }
            $templatePath = $request->file('template_surat')->store('template', 'public');
        }

        $jenisSurat->update([
            'kategori_surat_id' => $request->kategori_surat_id,
            'nama_surat'        => $request->nama_surat,
            'keterangan'        => $request->keterangan,
            'template_surat'    => $templatePath,
            'form_fields'       => $request->form_fields,
            'is_active'         => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('kategori-surat.index')->with('success', 'Jenis surat berhasil diupdate.');
    }

    public function destroy(JenisSurat $jenisSurat)
    {
        if ($jenisSurat->template_surat && Storage::disk('public')->exists($jenisSurat->template_surat)) {
            Storage::disk('public')->delete($jenisSurat->template_surat);
        }
        $jenisSurat->delete();
        return redirect()->route('kategori-surat.index')->with('success', 'Jenis surat berhasil dihapus.');
    }

    public function getFields($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        return response()->json([
            'fields' => $jenisSurat->form_fields ?? []
        ]);
    }
}
