<?php

namespace App\Imports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PendudukImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Skip baris kalau NIK kosong
        if (empty($row['nik'])) {
            return null;
        }

        $tanggal_lahir = null;
        if (!empty($row['tanggal_lahir'])) {
            if (is_numeric($row['tanggal_lahir'])) {
                try {
                    $tanggal_lahir = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_lahir'])->format('Y-m-d');
                } catch (\Exception $e) {
                    $tanggal_lahir = null;
                }
            } else {
                $tanggal_lahir = date('Y-m-d', strtotime($row['tanggal_lahir']));
            }
        }

        // Pastikan NIK tidak menjadi format scientific (E+) jika di-convert dari float excel
        $nik_raw = $row['nik'];
        if (is_float($nik_raw) || is_numeric($nik_raw)) {
            $nik = number_format($nik_raw, 0, '', '');
        } else {
            $nik = (string) $nik_raw;
        }
        
        $nikHash = hash('sha256', $nik);

        // Skip kalau NIK sudah ada
        if (Penduduk::where('nik_hash', $nikHash)->exists()) {
            return null;
        }

        // Normalisasi Jenis Kelamin (Laki-laki -> L, Perempuan -> P)
        $jk_raw = strtolower(trim($row['jenis_kelamin'] ?? 'L'));
        $jenis_kelamin = ($jk_raw == 'p' || $jk_raw == 'perempuan' || str_contains($jk_raw, 'perempuan')) ? 'P' : 'L';

        return new Penduduk([
            'nik'           => $nik,
            'nik_hash'      => $nikHash,
            'nama'          => $row['nama'] ?? '',
            'tempat_lahir'  => $row['tempat_lahir'] ?? '',
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $jenis_kelamin,
            'alamat'        => $row['alamat'] ?? '',
            'rt_rw'         => $row['rt_rw'] ?? null,
            'agama'         => $row['agama'] ?? '',
            'pekerjaan'     => $row['pekerjaan'] ?? null,
            'status_kawin'  => $row['status_kawin'] ?? '',
        ]);
    }
}
