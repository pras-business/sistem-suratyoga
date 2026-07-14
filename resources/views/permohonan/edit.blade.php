@extends('layouts.gymove')

@section('title', 'Edit Permohonan')
@section('page-title', 'Edit Data Permohonan Warga')

@section('content')
<div class="row">
    <div class="col-xl-8 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Koreksi Data Permohonan</h4>
            </div>
            <div class="card-body">
                
                <div class="alert alert-info alert-dismissible fade show mb-4">
                    <strong>Catatan:</strong> Fitur ini digunakan untuk mengoreksi kesalahan pengetikan atau menambah informasi pada kolom "Keterangan / Keperluan" yang diisi oleh warga sebelum surat dieksekusi.
                </div>

                <div class="basic-list-group mb-4">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Nama Pemohon
                            <span class="font-w600 text-black">{{ $pengajuan->penduduk->nama }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            NIK
                            <span class="font-w600 text-black">{{ $pengajuan->penduduk->nik }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Jenis Surat
                            <span class="font-w600 text-primary">{{ $pengajuan->jenisSurat->nama_surat ?? '-' }}</span>
                        </li>
                    </ul>
                </div>

                <form action="{{ route('permohonan.update', $pengajuan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group mb-3">
                        <label class="form-label font-w600">Keterangan / Keperluan (Diisi oleh warga)</label>
                        <textarea name="keterangan_tambahan" class="form-control" rows="5" placeholder="Keterangan tambahan atau keperluan surat">{{ old('keterangan_tambahan', $pengajuan->keterangan_tambahan) }}</textarea>
                        @error('keterangan_tambahan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('permohonan.index') }}" class="btn btn-outline-danger me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
