@extends('layouts.gymove')

@section('title', 'Edit Jenis Surat')
@section('page-title', 'Edit Jenis Surat')

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Form Edit Jenis Surat</h4>
                </div>
                <div class="card-body">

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

                    <form action="{{ route('jenis-surat.update', $jenisSurat->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Surat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_surat" class="form-control"
                                    value="{{ old('nama_surat', $jenisSurat->nama_surat) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_surat_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}"
                                            {{ old('kategori_surat_id', $jenisSurat->kategori_surat_id) == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kategori }}

                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control"
                                    value="{{ old('keterangan', $jenisSurat->keterangan) }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Template Surat (.docx)</label>
                                @if($jenisSurat->template_surat)
                                    <div class="mb-2">
                                        <span class="badge bg-success">File template sudah diupload</span>
                                        <small class="text-muted d-block">Upload file baru di bawah ini jika ingin menggantinya.</small>
                                    </div>
                                @endif
                                <input type="file" name="template_surat" class="form-control" accept=".docx">
                                <small class="text-muted">Variabel: ${nama}, ${nik}, ${alamat}, ${tempat_lahir},
                                    ${tanggal_lahir}, ${jenis_kelamin}, ${agama}, ${pekerjaan}, ${nomor_surat},
                                    ${tanggal_hari_ini}, ${qrcode}</small>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <hr>
                                <label class="form-label font-w600" style="font-size: 16px;">Konfigurasi Form Tambahan (Opsi Khusus)</label>
                                <p class="text-muted mb-2">Tambahkan kolom isian dinamis jika surat ini membutuhkan data spesifik.</p>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm" id="dynamicFieldTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Label Kolom (Ditampilkan ke Warga)</th>
                                                <th>Nama Variabel (Untuk di Word)</th>
                                                <th style="width: 25%">Tipe Isian</th>
                                                <th style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamicFieldBody">
                                            @php
                                                $fields = $jenisSurat->form_fields ?? [];
                                            @endphp
                                            @foreach($fields as $i => $field)
                                                <tr>
                                                    <td>
                                                        <input type="text" name="form_fields[{{ $i }}][label]" class="form-control field-label" value="{{ $field['label'] }}" required onkeyup="updateName(this, {{ $i }})">
                                                    </td>
                                                    <td>
                                                        <div class="input-group">
                                                            <span class="input-group-text">${</span>
                                                            <input type="text" name="form_fields[{{ $i }}][name]" class="form-control field-name" value="{{ $field['name'] }}" required readonly>
                                                            <span class="input-group-text">}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <select name="form_fields[{{ $i }}][type]" class="form-control" required>
                                                            <option value="text" {{ $field['type'] == 'text' ? 'selected' : '' }}>Teks Pendek</option>
                                                            <option value="textarea" {{ $field['type'] == 'textarea' ? 'selected' : '' }}>Teks Panjang</option>
                                                            <option value="date" {{ $field['type'] == 'date' ? 'selected' : '' }}>Tanggal</option>
                                                            <option value="number" {{ $field['type'] == 'number' ? 'selected' : '' }}>Angka</option>
                                                        </select>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-danger btn-sm sharp" onclick="this.closest('tr').remove()"><i class="fa fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addField()">+ Tambah Kolom Isian Baru</button>
                                <hr>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1"
                                        {{ old('is_active', $jenisSurat->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Aktif (dapat dipilih user)</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('jenis-surat.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let fieldCount = {{ count($jenisSurat->form_fields ?? []) }};

    function addField() {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <input type="text" name="form_fields[${fieldCount}][label]" class="form-control field-label" placeholder="Contoh: Nama Usaha" required onkeyup="updateName(this, ${fieldCount})">
            </td>
            <td>
                <div class="input-group">
                    <span class="input-group-text">$\{</span>
                    <input type="text" name="form_fields[${fieldCount}][name]" class="form-control field-name" placeholder="nama_usaha" required readonly>
                    <span class="input-group-text">}</span>
                </div>
            </td>
            <td>
                <select name="form_fields[${fieldCount}][type]" class="form-control" required>
                    <option value="text">Teks Pendek</option>
                    <option value="textarea">Teks Panjang</option>
                    <option value="date">Tanggal</option>
                    <option value="number">Angka</option>
                </select>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm sharp" onclick="this.closest('tr').remove()"><i class="fa fa-trash"></i></button>
            </td>
        `;
        document.getElementById('dynamicFieldBody').appendChild(tr);
        fieldCount++;
    }

    function updateName(input, index) {
        // slugify the label for the variable name
        let val = input.value.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/(^_|_$)/g, '');
        input.closest('tr').querySelector('.field-name').value = val;
    }
</script>
@endsection
