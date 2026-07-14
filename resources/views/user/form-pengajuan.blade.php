<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan Surat - Desa Payudan Dungdang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --navy: #0f2d4e;
            --navy-light: #1a4a6e;
            --accent: #2563eb;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --gray-900: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            min-height: 100vh;
            padding: 40px 16px;
        }

        .top-bar {
            max-width: 560px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-bar-logo {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 0.7rem;
            flex-shrink: 0;
        }

        .top-bar-text strong {
            display: block;
            font-size: 0.82rem;
            color: var(--navy);
            font-weight: 700;
        }

        .top-bar-text span {
            font-size: 0.72rem;
            color: var(--gray-400);
        }

        .main-card {
            background: var(--white);
            border-radius: 20px;
            padding: 36px 32px;
            max-width: 560px;
            margin: 0 auto;
            border: 1px solid var(--gray-200);
            box-shadow: 0 4px 24px rgba(15, 45, 78, 0.06);
        }

        .page-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .page-sub {
            font-size: 0.8rem;
            color: var(--gray-400);
            margin-bottom: 24px;
        }

        .surat-header {
            background: var(--navy);
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 18px;
        }

        .surat-header-label {
            font-size: 0.68rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 5px;
        }

        .surat-header-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 10px;
        }

        .kategori-badge {
            display: inline-block;
            background: rgba(37, 99, 235, 0.25);
            color: #93c5fd;
            border: 1px solid rgba(147, 197, 253, 0.25);
            border-radius: 100px;
            padding: 3px 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--gray-100);
            margin: 0 0 22px;
        }

        .info-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.82rem;
            line-height: 1.6;
            margin-bottom: 6px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .info-box svg {
            width: 16px;
            height: 16px;
            stroke: #22c55e;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 10px;
            padding: 11px 16px;
            font-size: 0.8rem;
            margin-bottom: 18px;
        }

        .form-field {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .form-label .req {
            color: #dc2626;
        }

        .form-control {
            width: 100%;
            padding: 11px 15px;
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            font-size: 0.88rem;
            font-family: 'Inter', sans-serif;
            color: var(--gray-900);
            background: var(--white);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            resize: vertical;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-hint {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 5px;
        }

        .btn-submit {
            width: 100%;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 0.92rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(15, 45, 78, 0.22);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 14px;
            font-size: 0.8rem;
            color: var(--gray-400);
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--navy);
        }

        @media (max-width: 600px) {
            .main-card {
                padding: 26px 20px;
            }

            body {
                padding: 20px 12px;
            }
        }
    </style>
</head>

<body>

    <div class="top-bar">
        @if (file_exists(public_path('assets/images/logo-desa.png')))
            <img src="{{ asset('assets/images/logo-desa.png') }}"
                style="width:34px;height:34px;border-radius:9px;object-fit:cover;" alt="">
        @else
            <div class="top-bar-logo">PD</div>
        @endif
        <div class="top-bar-text">
            <strong>Desa Payudan Dungdang</strong>
            <span>Layanan Surat Digital</span>
        </div>
    </div>

    <div class="main-card">

        <h1 class="page-title">Form Pengajuan Surat</h1>
        <p class="page-sub">Lengkapi data berikut untuk mengajukan permohonan surat.</p>

        <div class="surat-header">
            <div class="surat-header-label">Jenis Surat</div>
            <div class="surat-header-name">{{ $jenisSurat->nama_surat }}</div>
            <span class="kategori-badge">{{ $jenisSurat->kategori->nama_kategori }}</span>
        </div>

        <hr class="divider">

        @if ($errors->any())
            <div class="error-box">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('user.submit-pengajuan', $jenisSurat->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            @php $kategori = strtolower($jenisSurat->kategori->nama_kategori); @endphp

            {{-- Sederhana --}}
            @if ($kategori == 'sederhana' && empty($jenisSurat->form_fields))
                <div class="info-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    <span>Surat kategori <strong>Sederhana</strong> tidak memerlukan data tambahan. Langsung klik
                        Ajukan.</span>
                </div>
            @endif

            {{-- Menengah --}}
            @if ($kategori == 'menengah')
                <div class="form-field">
                    <label class="form-label">Keterangan Tambahan <span class="req">*</span></label>
                    <textarea name="keterangan_tambahan" class="form-control" rows="4"
                        placeholder="Contoh: Nama acara, lokasi, jumlah peserta, dll." required>{{ old('keterangan_tambahan') }}</textarea>
                </div>
            @endif

            {{-- Kompleks --}}
            @if ($kategori == 'kompleks')
                <div class="form-field">
                    <label class="form-label">Keterangan Tambahan <span class="req">*</span></label>
                    <textarea name="keterangan_tambahan" class="form-control" rows="4"
                        placeholder="Jelaskan keperluan surat Anda secara detail." required>{{ old('keterangan_tambahan') }}</textarea>
                </div>
                <div class="form-field">
                    <label class="form-label">File Pendukung <span class="req">*</span></label>
                    <input type="file" name="file_pendukung[]" multiple class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                        required>
                    <p class="form-hint">Anda bisa memilih lebih dari 1 file sekaligus. Format: PDF, JPG, PNG. Maksimal 2MB per file.</p>
                </div>
            @endif
            
            {{-- Form Dinamis (Jika Ada) --}}
            @if (!empty($jenisSurat->form_fields))
                <hr class="divider" style="margin: 20px 0; border: none; border-top: 1px dashed #e2e8f0;">
                <h4 style="font-size: 0.95rem; color: var(--navy); margin-bottom: 15px;">Informasi Spesifik</h4>
                
                @foreach ($jenisSurat->form_fields as $field)
                    <div class="form-field">
                        <label class="form-label">{{ $field['label'] }} <span class="req">*</span></label>
                        @if ($field['type'] == 'textarea')
                            <textarea name="data_isian[{{ $field['name'] }}]" class="form-control" rows="3" required></textarea>
                        @elseif ($field['type'] == 'date')
                            <input type="date" name="data_isian[{{ $field['name'] }}]" class="form-control" required>
                        @elseif ($field['type'] == 'number')
                            <input type="number" name="data_isian[{{ $field['name'] }}]" class="form-control" required>
                        @else
                            <input type="text" name="data_isian[{{ $field['name'] }}]" class="form-control" required>
                        @endif
                    </div>
                @endforeach
            @endif

            <button type="submit" class="btn-submit">
                <span>Ajukan Surat</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg>
            </button>
        </form>

        <a href="{{ route('user.pilih-surat') }}" class="back-link">← Pilih surat lain</a>

    </div>

</body>

</html>
