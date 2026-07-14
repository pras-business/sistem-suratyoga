@extends('layouts.gymove')

@section('title', 'Import Data Penduduk')
@section('page-title', 'Import Data Penduduk')

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Import Data Penduduk via Excel</h4>
                </div>
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <strong>Format Excel yang benar:</strong>
                        <p class="mb-1">Baris pertama harus berisi header kolom dengan nama persis seperti ini:</p>
                        <code>nik | nama | tempat_lahir | tanggal_lahir | jenis_kelamin | alamat | rt_rw | agama | pekerjaan
                            | status_kawin</code>
                        <p class="mt-2 mb-0">Format tanggal: <strong>YYYY-MM-DD</strong> (contoh: 2000-01-25). Jenis
                            kelamin: <strong>L</strong> atau <strong>P</strong>.</p>
                    </div>

                    <form action="{{ route('penduduk.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih File Excel <span class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                            <small class="text-muted">Format: .xlsx atau .xls, maksimal 2MB</small>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Import Sekarang</button>
                            <a href="{{ route('penduduk.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
