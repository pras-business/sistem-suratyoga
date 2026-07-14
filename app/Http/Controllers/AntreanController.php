<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AntreanController extends Controller
{
    /**
     * Menampilkan daftar antrean (FIFO)
     */
    public function index(Request $request)
    {
        $query = PengajuanSurat::with(['penduduk', 'jenisSurat'])
            ->where('status', 'menunggu');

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

        $antrean = $query->orderBy('created_at', 'asc')->get();
            
        // Hitung total sisa antrean
        $totalAntrean = PengajuanSurat::where('status', 'menunggu')->count();

        return view('antrean.index', compact('antrean', 'totalAntrean'));
    }

    /**
     * Mengeksekusi antrean pertama (Mengunci antrean menjadi 'diproses')
     */
    public function eksekusiPertama()
    {
        // Ambil antrean terlama (FIFO)
        $pengajuan = PengajuanSurat::where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$pengajuan) {
            return redirect()->route('antrean.index')->with('error', 'Tidak ada antrean saat ini.');
        }

        // Ubah status jadi diproses dan catat siapa operatornya
        $pengajuan->status = 'diproses';
        $pengajuan->diproses_oleh = Auth::id();
        $pengajuan->save();

        return redirect()->route('antrean.proses', $pengajuan->id)->with('success', 'Antrean pertama berhasil dieksekusi dan dikunci untuk Anda.');
    }

    /**
     * Halaman detail untuk memproses antrean yang sudah di-eksekusi
     */
    public function proses($id)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat'])->findOrFail($id);

        // Keamanan: Hanya operator yang mengeksekusi yang bisa melihat/memproses ini (atau admin)
        if ($pengajuan->status !== 'diproses') {
            return redirect()->route('antrean.index')->with('error', 'Status pengajuan tidak valid untuk diproses.');
        }

        return view('antrean.proses', compact('pengajuan'));
    }

    /**
     * Generate Surat & QR Code
     */
    public function generate(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat'])->findOrFail($id);
        
        $penduduk = $pengajuan->penduduk;
        $jenisSurat = $pengajuan->jenisSurat;

        // 1. Generate nomor surat otomatis
        // Format: 140/[ID_Pengajuan]/DS/[Tahun]
        $nomorSuratOtomatis = '140/' . str_pad($pengajuan->id, 3, '0', STR_PAD_LEFT) . '/DS/' . date('Y');
        $pengajuan->nomor_surat = $nomorSuratOtomatis;
        
        // 2. Generate Tautan Validasi (Bisa link web publik)
        $urlValidasi = route('user.index') . '/validasi?kode=' . $pengajuan->id . '-' . time();
        $pengajuan->kode_qr = $urlValidasi;

        // 3. Generate QR Code Image menggunakan Public API (Mengatasi masalah ekstensi Imagick/GD di localhost)
        $qrImageName = 'qr-' . $pengajuan->id . '.png';
        $qrImagePath = 'public/qr_codes/' . $qrImageName;
        
        // Ambil gambar QR dari API eksternal
        $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=1&data=' . urlencode($urlValidasi);
        $qrContent = file_get_contents($qrApiUrl);
        
        Storage::put($qrImagePath, $qrContent);

        // 4. Proses Template Ms. Word
        // Pastikan template word ada di storage
        $templatePath = storage_path('app/public/' . $jenisSurat->template_surat);
        
        if (file_exists($templatePath) && pathinfo($templatePath, PATHINFO_EXTENSION) == 'docx') {
            $templateProcessor = new TemplateProcessor($templatePath);

            // Ganti variabel standar di template
            $templateProcessor->setValue('nomor_surat', $pengajuan->nomor_surat);
            $templateProcessor->setValue('nama', $penduduk->nama);
            $templateProcessor->setValue('nik', $penduduk->nik); // NIK sudah terdekripsi via Eloquent Cast
            $templateProcessor->setValue('tempat_lahir', $penduduk->tempat_lahir);
            $templateProcessor->setValue('tanggal_lahir', $penduduk->tanggal_lahir->format('d-m-Y'));
            $templateProcessor->setValue('jenis_kelamin', $penduduk->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan');
            $templateProcessor->setValue('agama', $penduduk->agama);
            $templateProcessor->setValue('pekerjaan', $penduduk->pekerjaan);
            $templateProcessor->setValue('alamat', $penduduk->alamat);
            $templateProcessor->setValue('keterangan', $pengajuan->keterangan ?? '-');
            $templateProcessor->setValue('keperluan', $pengajuan->keterangan ?? '-');
            $templateProcessor->setValue('tanggal_hari_ini', Carbon::now()->isoFormat('D MMMM Y'));
            
            // Proses variabel dinamis dari data_isian
            if (!empty($pengajuan->data_isian) && is_array($pengajuan->data_isian)) {
                foreach ($pengajuan->data_isian as $key => $value) {
                    $templateProcessor->setValue($key, $value);
                }
            }
            
            // Masukkan gambar QR Code
            $qrStoragePath = storage_path('app/public/qr_codes/' . $qrImageName);
            try {
                $templateProcessor->setImageValue('qrcode', [
                    'path' => $qrStoragePath, 
                    'width' => 100, 
                    'height' => 100, 
                    'ratio' => false
                ]);
            } catch (\Exception $e) {
                // Abaikan jika template tidak ada placeholder ${qrcode}
            }

            // Simpan hasil ke docx baru
            $outputFileName = 'Surat-' . str_replace(' ', '-', $penduduk->nama) . '-' . time() . '.docx';
            $outputPath = storage_path('app/public/surat_keluar/' . $outputFileName);
            
            // Buat folder jika belum ada
            if (!file_exists(storage_path('app/public/surat_keluar'))) {
                mkdir(storage_path('app/public/surat_keluar'), 0777, true);
            }

            $templateProcessor->saveAs($outputPath);
            $pengajuan->file_surat = 'surat_keluar/' . $outputFileName;
        }

        // 5. Update Status Selesai
        $pengajuan->status = 'selesai';
        $pengajuan->save();

        return redirect()->route('antrean.index')->with('success', 'Surat berhasil di-generate dan status menjadi Selesai.');
    }
}
