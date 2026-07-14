@extends('layouts.gymove')

@section('title', 'Data Permohonan')
@section('page-title', 'Data Seluruh Permohonan Warga')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Riwayat & Daftar Permohonan Masuk</h4>
            </div>
            <div class="card-body">
                {{-- Eksperimen Client-Side: Sembunyikan filter manual karena DataTables punya fiturnya sendiri --}}
                {{-- @include('layouts.partials.filter') --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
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
                                <th style="white-space: nowrap; width: 1%;">Waktu Pengajuan</th>
                                <th>Pemohon (NIK)</th>
                                <th>Jenis Surat</th>
                                <th style="white-space: nowrap; width: 1%;">Status</th>
                                <th style="white-space: nowrap; width: 1%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permohonan as $index => $item)
                                <tr>
                                    <td style="white-space: nowrap;">{{ $loop->iteration }}</td>
                                    <td style="white-space: nowrap;">
                                        @php
                                            $days = $item->created_at->startOfDay()->diffInDays(now()->startOfDay());
                                        @endphp
                                        @if($days == 0)
                                            <span class="badge badge-success light badge-xs mb-1">HARI INI</span><br>
                                        @elseif($days == 1)
                                            <span class="badge badge-warning light badge-xs mb-1">KEMARIN</span><br>
                                        @else
                                            <span class="badge badge-danger light badge-xs mb-1">{{ $days }} HARI LALU</span><br>
                                        @endif
                                        {{ $item->created_at->format('d M Y') }} <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        {{ $item->penduduk->nama }}<br>
                                        <small class="text-muted">{{ $item->penduduk->nik }}</small>
                                    </td>
                                    <td>{{ $item->jenisSurat->nama_surat ?? '-' }}</td>
                                    <td style="white-space: nowrap;">
                                        @if($item->status == 'menunggu')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @elseif($item->status == 'diproses')
                                            <span class="badge badge-info">Diproses</span>
                                        @elseif($item->status == 'selesai')
                                            <span class="badge badge-success">Selesai</span>
                                        @else
                                            <span class="badge badge-secondary">{{ strtoupper($item->status) }}</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <div class="d-flex">
                                            @if($item->status == 'diproses')
                                                <a href="{{ route('antrean.proses', $item->id) }}" class="btn btn-success shadow btn-xs sharp me-1" title="Lanjutkan Proses">
                                                    <i class="fa fa-play"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('permohonan.preview', $item->id) }}" class="btn btn-info shadow btn-xs sharp me-1" title="Preview Surat" target="_blank">
                                                <i class="flaticon-381-view-2"></i>
                                            </a>
                                            <a href="{{ route('permohonan.edit', $item->id) }}" class="btn btn-primary shadow btn-xs sharp me-1" title="Edit Data">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <h5 class="text-muted">Tidak ada data permohonan.</h5>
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
