@extends('layouts.gymove')

@section('title', 'Proses Antrean Surat')
@section('page-title', 'Validasi & Proses Antrean')

@section('content')
<div class="row">
    <div class="col-xl-8 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Data Pemohon Surat</h4>
            </div>
            <div class="card-body">
                <div class="basic-list-group">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Waktu Pengajuan 
                            <span class="badge badge-primary badge-pill">{{ $pengajuan->created_at->format('d M Y, H:i') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Jenis Surat Diminta 
                            <span class="font-w600 text-black">{{ $pengajuan->jenisSurat->nama_surat ?? '-' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Nama Lengkap 
                            <span class="font-w600 text-black">{{ $pengajuan->penduduk->nama }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            NIK 
                            <span class="font-w600 text-black">{{ $pengajuan->penduduk->nik }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Tempat, Tgl Lahir 
                            <span class="text-black">{{ $pengajuan->penduduk->tempat_lahir }}, {{ $pengajuan->penduduk->tanggal_lahir->format('d/m/Y') }}</span>
                        </li>
                    </ul>
                </div>
                
                @if($pengajuan->keterangan_tambahan)
                <div class="mt-4">
                    <h5 class="text-primary">Keterangan Tambahan dari Warga:</h5>
                    <p class="mb-0 text-dark">{{ $pengajuan->keterangan_tambahan }}</p>
                </div>
                @endif

                @if($pengajuan->file_pendukung && is_array($pengajuan->file_pendukung) && count($pengajuan->file_pendukung) > 0)
                <div class="mt-4">
                    <h5 class="text-primary">Berkas Pendukung:</h5>
                    <div class="d-flex flex-column gap-2 mt-2">
                        @foreach($pengajuan->file_pendukung as $index => $file)
                            <a href="{{ Storage::url($file) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">
                                <i class="fa fa-download me-2"></i> Download Berkas {{ $index + 1 }}
                            </a>
                        @endforeach
                    </div>
                </div>
                @elseif($pengajuan->file_pendukung && is_string($pengajuan->file_pendukung))
                <div class="mt-4">
                    <h5 class="text-primary">Berkas Pendukung:</h5>
                    <a href="{{ Storage::url($pengajuan->file_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fa fa-download me-2"></i> Download Berkas
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-4">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="card-title text-white">Eksekusi Surat</h4>
            </div>
            <div class="card-body">
                <p class="text-muted fs-14">Pastikan data warga di samping sudah benar. Jika Anda menekan tombol di bawah, sistem akan secara otomatis:</p>
                <ul class="text-muted fs-13 mb-4 pl-3">
                    <li>Membuat Nomor Surat resmi secara otomatis.</li>
                    <li>Membuat QR Code Validasi Keaslian Surat.</li>
                    <li>Menyatukan semua data ke dalam template Ms. Word.</li>
                </ul>
                
                <form action="{{ route('antrean.generate', $pengajuan->id) }}" method="POST">
                    @csrf
                    
                    <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Apakah Anda yakin ingin Generate Surat ini sekarang?')">
                        <i class="flaticon-381-print me-2"></i> Eksekusi & Generate Otomatis
                    </button>
                    
                    <a href="{{ route('antrean.index') }}" class="btn btn-outline-danger btn-block mt-3">Kembali ke Antrean</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
