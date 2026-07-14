<?php

namespace Database\Seeders;

use App\Models\KategoriSurat;
use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kategori Sederhana
        $katSederhana = KategoriSurat::firstOrCreate(
            ['nama_kategori' => 'Sederhana'],
            [
                'timeout_menit' => 0,
                'keterangan' => 'Hanya memerlukan validasi NIK tanpa isian tambahan.'
            ]
        );

        $sederhanaList = [
            'Surat Keterangan Domisili',
            'Surat Keterangan Penduduk',
            'Surat Keterangan Tidak Mampu',
            'Surat Keterangan Belum Menikah',
            'Surat Keterangan Tidak Memiliki Usaha',
            'Surat Keterangan Pengganti Tagihan PBB'
        ];

        foreach ($sederhanaList as $surat) {
            JenisSurat::firstOrCreate(
                ['nama_surat' => $surat],
                [
                    'kategori_surat_id' => $katSederhana->id,
                    'is_active' => true,
                    'keterangan' => 'Otomatis diisi oleh seeder'
                ]
            );
        }

        // 2. Kategori Menengah
        $katMenengah = KategoriSurat::firstOrCreate(
            ['nama_kategori' => 'Menengah'],
            [
                'timeout_menit' => 0,
                'keterangan' => 'Membutuhkan 1 input keterangan tambahan/keperluan dari warga.'
            ]
        );

        $menengahList = [
            'Surat Keterangan Usaha',
            'Surat Keterangan Kelakuan Baik',
            'Surat Keterangan Kehilangan',
            'Surat Keterangan Izin Sakit',
            'Surat Keterangan Kematian',
            'Surat Keterangan Beda Nama',
            'Surat Keterangan Beda Tanggal Lahir',
            'Surat Keterangan Suami/Istri di Luar Negeri',
            'Surat Pernyataan Cerai / Talak'
        ];

        foreach ($menengahList as $surat) {
            JenisSurat::firstOrCreate(
                ['nama_surat' => $surat],
                [
                    'kategori_surat_id' => $katMenengah->id,
                    'is_active' => true,
                    'keterangan' => 'Otomatis diisi oleh seeder'
                ]
            );
        }

        // 3. Kategori Kompleks
        $katKompleks = KategoriSurat::firstOrCreate(
            ['nama_kategori' => 'Kompleks'],
            [
                'timeout_menit' => 0,
                'keterangan' => 'Membutuhkan upload berkas pendukung ganda (KK, KTP, Surat RT).'
            ]
        );

        $kompleksList = [
            'Surat Keterangan Pindah',
            'Surat Keterangan Bepergian',
            'Surat Keterangan Kelahiran',
            'Surat Keterangan Pengantar Nikah',
            'Surat Keterangan Ahli Waris',
            'Surat Pernyataan Pembagian Ahli Waris',
            'Surat Pernyataan Jual Beli Tanah',
            'Surat Pernyataan Hibah Tanah',
            'Surat Rekomendasi Khusus'
        ];

        foreach ($kompleksList as $surat) {
            JenisSurat::firstOrCreate(
                ['nama_surat' => $surat],
                [
                    'kategori_surat_id' => $katKompleks->id,
                    'is_active' => true,
                    'keterangan' => 'Otomatis diisi oleh seeder'
                ]
            );
        }
    }
}
