@extends('layouts.gymove')

@section('title', 'Arsip Digital Surat')
@section('page-title', 'Arsip Digital Surat')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Riwayat Dokumen Surat</h4>
            </div>
            <div class="card-body">
                {{-- Eksperimen Client-Side: Sembunyikan filter manual karena DataTables punya fiturnya sendiri --}}
                {{-- @include('layouts.partials.filter') --}}

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="example" class="display table table-hover align-middle table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="white-space: nowrap; width: 1%;">No</th>
                                <th style="white-space: nowrap; width: 1%;">Waktu Selesai</th>
                                <th style="white-space: nowrap; width: 1%;">Nomor Surat</th>
                                <th>Pemohon (NIK)</th>
                                <th>Jenis Dokumen</th>
                                <th style="white-space: nowrap; width: 1%;">Status</th>
                                <th style="white-space: nowrap; width: 1%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($arsip as $index => $item)
                                <tr>
                                    <td style="white-space: nowrap;">{{ $loop->iteration }}</td>
                                    <td style="white-space: nowrap;">
                                        {{ $item->updated_at->format('d M Y') }}<br>
                                        <small class="text-muted">{{ $item->updated_at->format('H:i') }}</small>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <span class="font-w600 text-black">{{ $item->nomor_surat ?? '-' }}</span>
                                    </td>
                                    <td>
                                        {{ $item->penduduk->nama }}<br>
                                        <small class="text-muted">{{ $item->penduduk->nik }}</small>
                                    </td>
                                    <td>{{ $item->jenisSurat->nama_surat ?? $item->jenisSurat->nama_jenis_surat }}</td>
                                    <td style="white-space: nowrap;">
                                        @if($item->status == 'selesai')
                                            <span class="badge badge-success">Selesai</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <div class="d-flex">
                                            @if($item->status == 'selesai' && $item->file_surat)
                                                <a href="{{ route('arsip.download', $item->id) }}" class="btn btn-primary shadow btn-xs sharp me-1" title="Download">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-secondary shadow btn-xs sharp me-1" disabled title="File Tidak Tersedia">
                                                    <i class="flaticon-381-close"></i>
                                                </button>
                                            @endif
                                            
                                            <a href="{{ route('arsip.edit', $item->id) }}" class="btn btn-info shadow btn-xs sharp me-1" title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            
                                            <form action="{{ route('arsip.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus permanen arsip ini? File dokumen juga akan terhapus.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger shadow btn-xs sharp" title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <h5 class="text-muted">Belum ada dokumen yang diarsipkan.</h5>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <!-- Datatable -->
    <script src="{{ asset('assets/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins-init/datatables.init.js') }}"></script>
@endsection
