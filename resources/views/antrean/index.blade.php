@extends('layouts.gymove')

@section('title', 'Antrean Pengajuan Surat')
@section('page-title', 'Antrean Pengajuan Surat (FIFO)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Daftar Antrean Menunggu</h4>
                    <p class="text-muted mb-0 fs-13">Sistem beroperasi dengan algoritma FIFO (First In, First Out). Anda hanya bisa memproses antrean teratas.</p>
                </div>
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
                                <th style="white-space: nowrap; width: 1%;">No. Antrean</th>
                                <th style="white-space: nowrap; width: 1%;">Waktu Masuk</th>
                                <th>Pemohon (NIK)</th>
                                <th>Jenis Surat</th>
                                <th style="white-space: nowrap; width: 1%;">Status</th>
                                <th style="white-space: nowrap; width: 1%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($antrean as $index => $item)
                                <tr>
                                    <td style="white-space: nowrap;">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @php
                                            $days = $item->created_at->startOfDay()->diffInDays(now()->startOfDay());
                                        @endphp
                                        @if($days == 0)
                                            <span class="badge badge-success light badge-xs mb-1">HARI INI</span><br>
                                        @elseif($days == 1)
                                            <span class="badge badge-warning light badge-xs mb-1">KEMARIN</span><br>
                                        @else
                                            <span class="badge badge-danger light badge-xs mb-1">{{ $days }} HARI LALU (URGENT)</span><br>
                                        @endif
                                        {{ $item->created_at->format('d M Y') }} <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        {{ $item->penduduk->nama }}<br>
                                        <small class="text-muted">{{ $item->penduduk->nik }}</small>
                                    </td>
                                    <td>{{ $item->jenisSurat->nama_surat ?? '-' }}</td>
                                    <td style="white-space: nowrap;">
                                        <span class="badge badge-warning">{{ strtoupper($item->status) }}</span>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @if($index == 0)
                                            <form action="{{ route('antrean.eksekusi') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-xs shadow">Proses</button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary btn-xs shadow" disabled>Terkunci</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <h5 class="text-muted">Tidak ada antrean surat saat ini.</h5>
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
