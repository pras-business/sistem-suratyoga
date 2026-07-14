@extends('layouts.gymove')

@section('title', 'Kategori Surat')
@section('page-title', 'Kategori Surat')

@section('content')
<style>
    /* Override accordion icons to use down arrow (collapsed) and minus (expanded) */
    .accordion-button::after {
        background-image: none !important;
        font-family: "FontAwesome";
        content: "\f107" !important; /* chevron-down */
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease-in-out;
    }
    .accordion-button:not(.collapsed)::after {
        background-image: none !important;
        content: "\f068" !important; /* minus */
        transform: none !important;
    }
</style>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Master Data Surat</h4>
                    <a href="{{ route('kategori-surat.create') }}" class="btn btn-primary btn-sm">
                        + Tambah Kategori
                    </a>
                </div>
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="accordion" id="accordionKategori">
                        @forelse($kategori as $index => $k)
                            <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 10px;">
                                <h2 class="accordion-header" id="heading-{{ $k->id }}">
                                    <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $k->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse-{{ $k->id }}" style="font-weight: bold; color: #0f2d4e; background-color: #f8fafc; border-radius: 10px;">
                                        Kategori: {{ $k->nama_kategori }}
                                        <span class="badge bg-primary ms-2">{{ $k->jenisSurat->count() }} Surat</span>
                                    </button>
                                </h2>
                                <div id="collapse-{{ $k->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading-{{ $k->id }}" data-bs-parent="#accordionKategori">
                                    <div class="accordion-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <p class="mb-0 text-muted">{{ $k->keterangan ?? 'Tidak ada keterangan kategori' }}</p>
                                            <div>
                                                <a href="{{ route('kategori-surat.edit', $k->id) }}" class="btn btn-warning btn-sm me-1">Edit Kategori</a>
                                                <form action="{{ route('kategori-surat.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kategori ini beserta isinya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm me-3">Hapus</button>
                                                </form>
                                                <a href="{{ route('jenis-surat.create', ['kategori_id' => $k->id]) }}" class="btn btn-info btn-sm">
                                                    + Tambah Jenis Surat
                                                </a>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-hover table-responsive-md">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th width="5%">No</th>
                                                        <th>Nama Surat</th>
                                                        <th>Keterangan</th>
                                                        <th width="10%">Status</th>
                                                        <th width="15%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($k->jenisSurat as $jsIndex => $j)
                                                        <tr>
                                                            <td>{{ $jsIndex + 1 }}</td>
                                                            <td>{{ $j->nama_surat }}</td>
                                                            <td>{{ $j->keterangan ?? '-' }}</td>
                                                            <td>
                                                                @if ($j->is_active)
                                                                    <span class="badge badge-success">Aktif</span>
                                                                @else
                                                                    <span class="badge badge-danger">Nonaktif</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="d-flex">
                                                                    <a href="{{ route('jenis-surat.edit', $j->id) }}" class="btn btn-primary shadow btn-xs sharp me-1" title="Edit">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </a>
                                                                    <form action="{{ route('jenis-surat.destroy', $j->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus surat ini?')">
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
                                                            <td colspan="5" class="text-center text-muted">Belum ada jenis surat di kategori ini.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">Belum ada data Kategori Surat.</div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
