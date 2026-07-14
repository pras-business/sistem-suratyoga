@extends('layouts.gymove')

@section('title', 'Jenis Surat')
@section('page-title', 'Jenis Surat')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Daftar Jenis Surat</h4>
                    <a href="{{ route('jenis-surat.create') }}" class="btn btn-primary btn-sm">
                        + Tambah Jenis Surat
                    </a>
                </div>
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Surat</th>
                                    <th>Kategori</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jenisSurat as $index => $j)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $j->nama_surat }}</td>
                                        <td>{{ $j->kategori->nama_kategori }}</td>
                                        <td>{{ $j->keterangan ?? '-' }}</td>
                                        <td>
                                            @if ($j->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('jenis-surat.edit', $j->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('jenis-surat.destroy', $j->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Yakin hapus jenis surat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada jenis surat.</td>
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
