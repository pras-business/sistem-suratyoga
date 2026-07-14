<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Penduduk;
use App\Models\KategoriSurat;
use App\Models\JenisSurat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Operator & Kepala Desa
        User::create([
            'name' => 'Operator Desa',
            'email' => 'operator@desa.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        User::create([
            'name' => 'Kepala Desa',
            'email' => 'kades@desa.com',
            'password' => Hash::make('password123'),
            'role' => 'kepala_desa',
        ]);

        // 2. Data Kategori Surat
        $kategoriSederhana = KategoriSurat::create([
            'nama_kategori' => 'Sederhana',
            'keterangan' => 'Hanya butuh NIK',
            'timeout_menit' => 30
        ]);

        $kategoriMenengah = KategoriSurat::create([
            'nama_kategori' => 'Menengah',
            'keterangan' => 'Butuh input keterangan tambahan',
            'timeout_menit' => 60
        ]);

        $kategoriKompleks = KategoriSurat::create([
            'nama_kategori' => 'Kompleks',
            'keterangan' => 'Butuh input keterangan & upload berkas',
            'timeout_menit' => 120
        ]);

        // 3. Data Jenis Surat
        JenisSurat::create([
            'kategori_surat_id' => $kategoriSederhana->id,
            'nama_surat' => 'Surat Keterangan Domisili',
            'keterangan' => 'Surat untuk menyatakan warga berdomisili di desa ini.',
            'is_active' => true,
        ]);

        JenisSurat::create([
            'kategori_surat_id' => $kategoriMenengah->id,
            'nama_surat' => 'Surat Pengantar SKCK',
            'keterangan' => 'Pengantar kepolisian, perlu input "Keperluan".',
            'is_active' => true,
        ]);

        JenisSurat::create([
            'kategori_surat_id' => $kategoriKompleks->id,
            'nama_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'keterangan' => 'Surat butuh upload foto KTP, KK, dan Surat RT.',
            'is_active' => true,
        ]);

        // 4. Data Penduduk Dummy
        Penduduk::create([
            'nik' => '3529012345670001',
            'nik_hash' => hash('sha256', '3529012345670001'),
            'nama' => 'Budi Santoso',
            'tempat_lahir' => 'Sumenep',
            'tanggal_lahir' => '1990-05-15',
            'jenis_kelamin' => 'L',
            'alamat' => 'Dusun Kebun Raya RT 01 RW 02',
            'rt_rw' => '01/02',
            'agama' => 'Islam',
            'pekerjaan' => 'Petani',
            'status_kawin' => 'Kawin',
        ]);

        Penduduk::create([
            'nik' => '3529012345670002',
            'nik_hash' => hash('sha256', '3529012345670002'),
            'nama' => 'Siti Aminah',
            'tempat_lahir' => 'Sumenep',
            'tanggal_lahir' => '1995-10-20',
            'jenis_kelamin' => 'P',
            'alamat' => 'Dusun Kebun Raya RT 02 RW 02',
            'rt_rw' => '02/02',
            'agama' => 'Islam',
            'pekerjaan' => 'Mengurus Rumah Tangga',
            'status_kawin' => 'Kawin',
        ]);
    }
}
