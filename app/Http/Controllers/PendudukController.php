<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use App\Imports\PendudukImport;
use Maatwebsite\Excel\Facades\Excel;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = Penduduk::query();

        if ($request->filled('cari')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                  ->orWhere('nik', 'like', '%' . $request->cari . '%');
            });
        }
        if ($request->filled('huruf')) {
            $query->where('nama', 'like', $request->huruf . '%');
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        // Ambil semua data (untuk eksperimen Client-Side DataTables)
        $penduduk = $query->orderBy('created_at', 'desc')->get();
        
        return view('penduduk.index', compact('penduduk'));
    }

    public function create()
    {
        return view('penduduk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik'            => 'required|digits:16',
            'nama'           => 'required|string|max:255',
            'tempat_lahir'   => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:L,P',
            'alamat'         => 'required|string',
            'rt_rw'          => 'nullable|string|max:10',
            'agama'          => 'required|string|max:50',
            'pekerjaan'      => 'nullable|string|max:100',
            'status_kawin'   => 'required|string|max:50',
        ]);

        // Cek duplikat NIK via hash
        $nikHash = hash('sha256', $request->nik);
        if (Penduduk::where('nik_hash', $nikHash)->exists()) {
            return back()->withErrors(['nik' => 'NIK sudah terdaftar di sistem.'])->withInput();
        }

        Penduduk::create([
            'nik'           => $request->nik,
            'nik_hash'      => $nikHash,
            'nama'          => $request->nama,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'rt_rw'         => $request->rt_rw,
            'agama'         => $request->agama,
            'pekerjaan'     => $request->pekerjaan,
            'status_kawin'  => $request->status_kawin,
        ]);

        return redirect()->route('penduduk.index')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function show(Penduduk $penduduk)
    {
        return view('penduduk.show', compact('penduduk'));
    }

    public function edit(Penduduk $penduduk)
    {
        return view('penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, Penduduk $penduduk)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'tempat_lahir'   => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:L,P',
            'alamat'         => 'required|string',
            'rt_rw'          => 'nullable|string|max:10',
            'agama'          => 'required|string|max:50',
            'pekerjaan'      => 'nullable|string|max:100',
            'status_kawin'   => 'required|string|max:50',
        ]);

        $penduduk->update($request->except(['nik', 'nik_hash']));

        return redirect()->route('penduduk.index')->with('success', 'Data penduduk berhasil diupdate.');
    }

    public function destroy(Penduduk $penduduk)
    {
        $penduduk->delete();
        return redirect()->route('penduduk.index')->with('success', 'Data penduduk berhasil dihapus.');
    }

    public function importForm()
    {
        return view('penduduk.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048',
        ]);

        try {
            Excel::import(new PendudukImport, $request->file('file'));
            return redirect()->route('penduduk.index')->with('success', 'Data penduduk berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimpor data! Pastikan format Excel Anda benar. Pesan Error: ' . $e->getMessage());
        }
    }
}
