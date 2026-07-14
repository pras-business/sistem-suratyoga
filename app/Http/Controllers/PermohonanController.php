<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\Storage;

class PermohonanController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::with(['penduduk', 'jenisSurat'])
            ->whereIn('status', ['menunggu', 'diproses']);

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

        $permohonan = $query->orderBy('created_at', 'desc')->get();
            
        return view('permohonan.index', compact('permohonan'));
    }

    public function edit($id)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat'])->findOrFail($id);
        return view('permohonan.edit', compact('pengajuan'));
    }

    public function update(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        
        $request->validate([
            'keterangan_tambahan' => 'nullable|string',
        ]);

        $pengajuan->keterangan_tambahan = $request->keterangan_tambahan;
        $pengajuan->save();

        return redirect()->route('permohonan.index')->with('success', 'Data permohonan berhasil diperbarui.');
    }

    public function preview($id)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat'])->findOrFail($id);
        $penduduk = $pengajuan->penduduk;
        $jenisSurat = $pengajuan->jenisSurat;

        if (!$jenisSurat->template_surat) {
            return redirect()->back()->with('error', 'Template surat belum diunggah untuk jenis surat ini.');
        }

        $templatePath = storage_path('app/public/' . $jenisSurat->template_surat);
        
        if (!file_exists($templatePath)) {
            return redirect()->back()->with('error', 'File template surat tidak ditemukan di server.');
        }

        $templateProcessor = new TemplateProcessor($templatePath);

        // Nomor Surat Dummy untuk Preview
        $nomorSuratDummy = '140/[PREVIEW]/DS/' . date('Y');

        // Ganti variabel standar di template
        $templateProcessor->setValue('nomor_surat', $nomorSuratDummy);
        $templateProcessor->setValue('nama', $penduduk->nama);
        $templateProcessor->setValue('nik', $penduduk->nik); 
        $templateProcessor->setValue('tempat_lahir', $penduduk->tempat_lahir);
        $templateProcessor->setValue('tanggal_lahir', $penduduk->tanggal_lahir->format('d-m-Y'));
        $templateProcessor->setValue('jenis_kelamin', $penduduk->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan');
        $templateProcessor->setValue('agama', $penduduk->agama);
        $templateProcessor->setValue('pekerjaan', $penduduk->pekerjaan);
        $templateProcessor->setValue('alamat', $penduduk->alamat);
        $templateProcessor->setValue('keterangan', $pengajuan->keterangan_tambahan ?? '-');
        $templateProcessor->setValue('keperluan', $pengajuan->keterangan_tambahan ?? '-');
        $templateProcessor->setValue('tanggal_hari_ini', Carbon::now()->isoFormat('D MMMM Y'));
        
        // Abaikan gambar QR Code untuk preview
        $templateProcessor->setValue('qrcode', '[QR CODE AKAN MUNCUL DISINI SAAT DIGENERATE]');

        $outputFileName = 'Preview-' . str_replace(' ', '-', $jenisSurat->nama_surat) . '-' . $penduduk->nama . '.docx';
        $outputPath = storage_path('app/public/temp/' . $outputFileName);
        
        if (!file_exists(storage_path('app/public/temp'))) {
            mkdir(storage_path('app/public/temp'), 0777, true);
        }

        $templateProcessor->saveAs($outputPath);

        $base64Docx = base64_encode(file_get_contents($outputPath));
        unlink($outputPath);

        return view('permohonan.preview', compact('pengajuan', 'base64Docx'));
    }
}
