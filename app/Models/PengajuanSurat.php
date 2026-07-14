<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'penduduk_id',
        'jenis_surat_id',
        'nomor_surat',
        'status',
        'keterangan_tambahan',
        'data_isian',
        'file_pendukung',
        'kode_qr',
        'file_surat',
        'expired_at',
        'diproses_oleh',
    ];

    protected function casts(): array
    {
        return [
            'expired_at' => 'datetime',
            'file_pendukung' => 'array',
            'data_isian' => 'array',
        ];
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
