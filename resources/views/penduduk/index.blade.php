@extends('layouts.gymove')

@section('title', 'Data Penduduk')
@section('page-title', 'Data Penduduk')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Daftar Data Penduduk</h4>
                    <div>
                        <a href="{{ route('penduduk.import.form') }}" class="btn btn-success btn-sm me-2">
                            Import Excel
                        </a>
                        <a href="{{ route('penduduk.create') }}" class="btn btn-primary btn-sm">
                            + Tambah Penduduk
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Eksperimen Client-Side: Sembunyikan filter manual karena DataTables punya fiturnya sendiri --}}
                    {{-- @include('layouts.partials.filter') --}}

                    {{-- Notifikasi sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Notifikasi Error --}}
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="example" class="display table table-hover align-middle table-sm" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap; width: 1%;">No</th>
                                    <th style="white-space: nowrap; width: 1%;">NIK</th>
                                    <th>Nama</th>
                                    <th style="white-space: nowrap;">Tempat, Tgl Lahir</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>Status Kawin</th>
                                    <th style="white-space: nowrap; width: 1%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penduduk as $index => $p)
                                    <tr>
                                        <td style="white-space: nowrap;">{{ $loop->iteration }}</td>
                                        <td style="white-space: nowrap;">{{ $p->nik }}</td>
                                        <td>{{ $p->nama }}</td>
                                        <td style="white-space: nowrap;">{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->format('d/m/Y') }}</td>
                                        <td>{{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                        <td>{{ $p->alamat }}</td>
                                        <td>{{ $p->status_kawin }}</td>
                                        <td style="white-space: nowrap;">
                                            <div class="d-flex">
                                                <a href="{{ route('penduduk.edit', $p->id) }}" class="btn btn-primary shadow btn-xs sharp me-1" title="Edit">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <form action="{{ route('penduduk.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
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
                                        <td colspan="8" class="text-center">Belum ada data penduduk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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
