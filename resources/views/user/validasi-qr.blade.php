<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen - Desa Payudan Dungdang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f2d4e;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --success: #10b981;
            --danger: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .validation-card {
            background: var(--white);
            border-radius: 20px;
            padding: 40px 30px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 40px rgba(15, 45, 78, 0.08);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .icon-circle.valid { background: #d1fae5; color: var(--success); }
        .icon-circle.invalid { background: #fee2e2; color: var(--danger); }
        
        .icon-circle svg { width: 40px; height: 40px; }

        .status-title {
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .valid .status-title { color: var(--success); }
        .invalid .status-title { color: var(--danger); }

        .status-desc {
            font-size: 0.9rem;
            color: var(--gray-600);
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .data-box {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 20px;
            text-align: left;
        }

        .data-row {
            margin-bottom: 16px;
        }
        .data-row:last-child { margin-bottom: 0; }

        .data-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .data-val {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--navy);
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-100);
        }
        
        .footer-logo {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            margin-bottom: 10px;
            object-fit: cover;
        }
        
        .footer-text {
            font-size: 0.8rem;
            color: var(--gray-400);
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="validation-card {{ $isValid ? 'valid' : 'invalid' }}">
        
        @if($isValid)
            <!-- DOKUMEN ASLI -->
            <div class="icon-circle valid">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            
            <h1 class="status-title">DOKUMEN ASLI</h1>
            <p class="status-desc">Surat ini telah divalidasi dan secara sah dikeluarkan oleh Sistem Informasi Desa Payudan Dungdang.</p>
            
            <div class="data-box">
                <div class="data-row">
                    <div class="data-label">Nomor Surat</div>
                    <div class="data-val">{{ $pengajuan->nomor_surat }}</div>
                </div>
                <div class="data-row">
                    <div class="data-label">Jenis Dokumen</div>
                    <div class="data-val">{{ $pengajuan->jenisSurat->nama_surat }}</div>
                </div>
                <div class="data-row">
                    <div class="data-label">Atas Nama</div>
                    <div class="data-val">{{ $pengajuan->penduduk->nama }}</div>
                </div>
                <div class="data-row">
                    <div class="data-label">Tanggal Diterbitkan</div>
                    <div class="data-val">{{ $pengajuan->updated_at->translatedFormat('d F Y') }}</div>
                </div>
            </div>

        @else
            <!-- DOKUMEN PALSU -->
            <div class="icon-circle invalid">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </div>
            
            <h1 class="status-title">TIDAK VALID</h1>
            <p class="status-desc">Dokumen ini <b>tidak ditemukan</b> dalam sistem database kami, atau data telah dimodifikasi (PALSU).</p>
        @endif

        <div class="footer">
            @if (file_exists(public_path('assets/images/logo-desa.png')))
                <img src="{{ asset('assets/images/logo-desa.png') }}" class="footer-logo" alt="Logo Desa">
            @endif
            <div class="footer-text">
                Pemerintah Desa Payudan Dungdang<br>
                Kecamatan Guluk-Guluk, Sumenep
            </div>
        </div>

    </div>

</body>
</html>
