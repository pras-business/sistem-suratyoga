@extends('layouts.gymove')

@section('title', 'Preview Surat')
@section('page-title', 'Preview Tampilan Surat (DOCX)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Preview Dokumen: {{ $pengajuan->jenisSurat->nama_surat ?? '-' }}</h4>
                <a href="{{ route('permohonan.index') }}" class="btn btn-outline-danger btn-sm">
                    <i class="flaticon-381-left-arrow me-2"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="alert alert-warning alert-dismissible fade show mb-4">
                    <strong>Perhatian:</strong> Tampilan di bawah ini adalah render (gambar ulang) dokumen menggunakan Javascript. Bentuk font, margin, atau spasi mungkin terlihat sedikit berbeda dengan versi aslinya jika dibuka menggunakan aplikasi Microsoft Word yang sesungguhnya. Preview ini bertujuan mengecek apakah teks berlebih atau merusak kolom.
                </div>

                <!-- Container untuk DOCX Preview -->
                <div id="docx-container" style="background-color: #f1f5f9; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; min-height: 800px; display: flex; justify-content: center; overflow-x: auto;">
                    <div id="loading-indicator" style="text-align: center; margin-top: 50px;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-3">Merender dokumen...</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/jszip/dist/jszip.min.js"></script>
<script src="https://unpkg.com/docx-preview/dist/docx-preview.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const base64 = "{{ $base64Docx }}";
        const binaryString = window.atob(base64);
        const len = binaryString.length;
        const bytes = new Uint8Array(len);
        for (let i = 0; i < len; i++) {
            bytes[i] = binaryString.charCodeAt(i);
        }
        const blob = new Blob([bytes], { type: "application/vnd.openxmlformats-officedocument.wordprocessingml.document" });

        const container = document.getElementById("docx-container");
        const loading = document.getElementById("loading-indicator");

        // Options for docx-preview
        const options = {
            className: "docx", // class name/prefix for default and document style classes
            inWrapper: true, // enables rendering of wrapper around document content
            ignoreWidth: false, // disables rendering width of page
            ignoreHeight: false, // disables rendering height of page
            ignoreFonts: false, // disables fonts rendering
            breakPages: true, // enables page breaking on page breaks
            ignoreLastRenderedPageBreak: true, // disables page breaking on lastRenderedPageBreak elements
            experimental: false, // enables experimental features (fields rendering)
            trimXmlDeclaration: true, // if true, xml declaration will be removed from xml string before parsing
            useBase64URL: false, // if true, images, fonts, etc. will be converted to base 64 URL, otherwise URL.createObjectURL is used
            useMathMLPolyfill: false, // includes MathML polyfills for chrome/edge, etc.
            showChanges: false // experimental: render revisions (adds/dels)
        };

        docx.renderAsync(blob, container, null, options)
            .then(function() {
                loading.style.display = 'none';
                console.log("DOCX Rendered Successfully.");
            })
            .catch(function(error) {
                loading.innerHTML = '<p class="text-danger">Gagal merender dokumen. Format mungkin tidak didukung penuh.</p>';
                console.error("Error rendering docx:", error);
            });
    });
</script>
@endsection
