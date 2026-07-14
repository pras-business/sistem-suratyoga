<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    /**
     * Menampilkan daftar riwayat surat yang selesai / ditolak
     */
    public function index(Request $request)
    {
        $query = PengajuanSurat::with(['penduduk', 'jenisSurat'])
            ->whereIn('status', ['selesai', 'ditolak'])
            ->orderBy('updated_at', 'desc');

        if ($request->filled('cari')) {
            $query->whereHas('penduduk', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                  ->orWhere('nik', 'like', '%' . $request->cari . '%');
            });
        }
        if ($request->filled('huruf')) {
            $query->whereHas('penduduk', function($q) use ($request) {
                $q->where('nama', 'like', $request->huruf . '%');
            });
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $arsip = $query->get();

        return view('arsip.index', compact('arsip'));
    }

    public function edit($id)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat'])->findOrFail($id);
        return view('arsip.edit', compact('pengajuan'));
    }

    public function update(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $request->validate(['keterangan_tambahan' => 'nullable|string']);
        $pengajuan->keterangan_tambahan = $request->keterangan_tambahan;
        $pengajuan->save();
        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        
        // Hapus file surat jika ada
        if ($pengajuan->file_surat && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengajuan->file_surat)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pengajuan->file_surat);
        }

        $pengajuan->delete();
        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil dihapus permanen.');
    }

    /**
     * Download dokumen surat yang sudah digenerate
     */
    public function download($id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);

        if (!$pengajuan->file_surat) {
            return back()->with('error', 'File fisik surat tidak ditemukan di sistem.');
        }

        $path = storage_path('app/public/' . $pengajuan->file_surat);

        if (!file_exists($path)) {
            return back()->with('error', 'File fisik surat tidak ditemukan di sistem.');
        }

        return response()->download($path);
    }
}
