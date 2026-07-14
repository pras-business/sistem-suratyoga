<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Landing page
    public function index()
    {
        // Jika dari halaman sukses klik "Cek Status Surat Lain", buka modal otomatis
        $bukaCekStatus = request()->query('cek') == '1';
        return view('user.landing', compact('bukaCekStatus'));
    }

    // Proses validasi NIK
    public function validasiNik(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16',
        ]);

        $nikHash  = hash('sha256', $request->nik);
        $penduduk = Penduduk::where('nik_hash', $nikHash)->first();

        if (!$penduduk) {
            return back()->withErrors([
                'nik' => 'NIK tidak ditemukan. Pastikan NIK Anda terdaftar di Desa Payudan Dungdang.'
            ])->withInput();
        }

        session([
            'penduduk_id'   => $penduduk->id,
            'penduduk_nama' => $penduduk->nama,
            'penduduk_nik'  => $request->nik,
        ]);

        return redirect()->route('user.pilih-surat');
    }

    // Halaman pilih jenis surat
    public function pilihSurat()
    {
        if (!session('penduduk_id')) {
            return redirect()->route('user.index')->withErrors(['nik' => 'Silakan validasi NIK terlebih dahulu.']);
        }

        $jenisSurat = JenisSurat::with('kategori')
            ->where('is_active', 1)
            ->get()
            ->groupBy('kategori.nama_kategori');

        return view('user.pilih-surat', compact('jenisSurat'));
    }

    // Halaman form pengajuan surat
    public function formPengajuan(Request $request, $jenisSuratId)
    {
        if (!session('penduduk_id')) {
            return redirect()->route('user.index')->withErrors(['nik' => 'Silakan validasi NIK terlebih dahulu.']);
        }

        $jenisSurat = JenisSurat::with('kategori')->findOrFail($jenisSuratId);

        return view('user.form-pengajuan', compact('jenisSurat'));
    }

    // Proses submit pengajuan surat
    public function submitPengajuan(Request $request, $jenisSuratId)
    {
        if (!session('penduduk_id')) {
            return redirect()->route('user.index');
        }

        $jenisSurat = JenisSurat::with('kategori')->findOrFail($jenisSuratId);

        $request->validate([
            'keterangan_tambahan' => 'nullable|string',
            'file_pendukung'      => 'nullable|array',
            'file_pendukung.*'    => 'file|mimes:pdf,jpg,jpeg,png|max:2048',
            'data_isian'          => 'nullable|array',
        ]);

        $filePaths = [];
        if ($request->hasFile('file_pendukung')) {
            foreach ($request->file('file_pendukung') as $file) {
                $filePaths[] = $file->store('file_pendukung', 'public');
            }
        }

        $pengajuan = PengajuanSurat::create([
            'penduduk_id'         => session('penduduk_id'),
            'jenis_surat_id'      => $jenisSuratId,
            'status'              => 'menunggu',
            'keterangan_tambahan' => $request->keterangan_tambahan,
            'data_isian'          => $request->data_isian,
            'file_pendukung'      => empty($filePaths) ? null : $filePaths,
        ]);

        // Simpan NIK sementara untuk ditampilkan di halaman sukses
        $nik = session('penduduk_nik');

        // Hapus session setelah submit
        session()->forget(['penduduk_id', 'penduduk_nama', 'penduduk_nik']);

        return redirect()->route('user.sukses', $pengajuan->id)->with('nik', $nik);
    }

    // Halaman sukses — tampil detail pengajuan
    public function sukses($pengajuanId)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat.kategori'])
            ->findOrFail($pengajuanId);

        // Ambil NIK dari session (di-flash saat redirect)
        $nik = session('nik') ?? '****************';

        return view('user.sukses', compact('pengajuan', 'nik'));
    }

    // Cek status pengajuan via NIK (AJAX)
    public function cekStatus(Request $request)
    {
        $request->validate(['nik' => 'required|digits:16']);

        $nikHash  = hash('sha256', $request->nik);
        $penduduk = Penduduk::where('nik_hash', $nikHash)->first();

        if (!$penduduk) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak ditemukan. Pastikan NIK Anda terdaftar di Desa Payudan Dungdang.',
            ]);
        }

        $pengajuan = PengajuanSurat::with('jenisSurat')
            ->where('penduduk_id', $penduduk->id)
            ->latest()
            ->get()
            ->map(fn($p) => [
                'nama'        => $penduduk->nama,
                'jenis_surat' => $p->jenisSurat->nama_surat,
                'nomor_surat' => $p->nomor_surat,
                'status'      => $p->status,
                'tanggal'     => $p->created_at->translatedFormat('d F Y'),
                'file_url'    => $p->status === 'selesai' && $p->file_surat ? route('arsip.download', $p->id) : null,
            ]);

        return response()->json([
            'success'   => true,
            'pengajuan' => $pengajuan,
        ]);
    }

    // Validasi QR Surat
    public function validasiQr(Request $request)
    {
        $kode = $request->query('kode');
        $pengajuan = null;

        if ($kode) {
            // Kode QR diformat sebagai {id}-{timestamp}
            // Kita ambil ID-nya (elemen pertama setelah di-explode)
            $parts = explode('-', $kode);
            $id = $parts[0] ?? null;

            if ($id) {
                $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat'])->find($id);
            }
        }

        // Cek validitas:
        // 1. Apakah pengajuan ditemukan?
        // 2. Apakah statusnya 'selesai'? (Kalau belum selesai berarti bukan dokumen asli final)
        // 3. Apakah QR Code yang disematkan sama persis (untuk mencegah ID ditebak)?
        
        $isValid = false;
        
        if ($pengajuan && $pengajuan->status === 'selesai') {
            // Pastikan URL kode_qr sama dengan URL validasi saat ini
            $expectedUrl = route('user.index') . '/validasi?kode=' . $kode;
            if ($pengajuan->kode_qr === $expectedUrl) {
                $isValid = true;
            }
        }

        return view('user.validasi-qr', compact('isValid', 'pengajuan'));
    }
}
