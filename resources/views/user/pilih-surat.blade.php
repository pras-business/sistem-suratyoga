<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Surat - Desa Payudan Dungdang</title>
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

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            min-height: 100vh;
            padding: 40px 16px;
        }

        .top-bar {
            max-width: 620px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-bar-logo {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: var(--navy);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 800; font-size: 0.7rem; flex-shrink: 0;
        }

        .top-bar-text strong { display: block; font-size: 0.82rem; color: var(--navy); font-weight: 700; }
        .top-bar-text span  { font-size: 0.72rem; color: var(--gray-400); }

        .main-card {
            background: var(--white);
            border-radius: 20px;
            padding: 36px 32px;
            max-width: 620px;
            margin: 0 auto;
            border: 1px solid var(--gray-200);
            box-shadow: 0 4px 24px rgba(15,45,78,0.06);
        }

        .page-title { font-size: 1.15rem; font-weight: 700; color: var(--navy); margin-bottom: 4px; }
        .page-sub   { font-size: 0.8rem; color: var(--gray-400); margin-bottom: 24px; }

        .welcome-box {
            background: var(--navy);
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 24px;
        }
        .welcome-box .label {
            font-size: 0.72rem; font-weight: 500;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 4px;
        }
        .welcome-box .name { font-size: 1.1rem; font-weight: 700; color: var(--white); }

        .list-desc { font-size: 0.85rem; color: var(--gray-600); margin-bottom: 20px; }

        .kategori-details {
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            margin-bottom: 12px;
            overflow: hidden;
            background: var(--white);
        }
        .kategori-summary {
            padding: 16px 20px;
            cursor: pointer;
            font-weight: 700;
            color: var(--navy);
            background: #f8fafc;
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        }
        .kategori-summary::-webkit-details-marker {
            display: none;
        }
        .kategori-summary:hover {
            background: #f1f5f9;
        }
        .kategori-summary::after {
            content: '+';
            font-size: 1.2rem;
            color: var(--navy);
            transition: transform 0.2s;
        }
        .kategori-details[open] .kategori-summary::after {
            content: '-';
        }
        .kategori-details[open] .kategori-summary {
            border-bottom: 1.5px solid var(--gray-200);
        }
        .kategori-content {
            padding: 16px;
        }

        .surat-card {
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 8px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        }
        .surat-card:last-child {
            margin-bottom: 0;
        }
        .surat-card:hover {
            border-color: var(--accent);
            background: #f0f7ff;
            transform: translateX(4px);
            box-shadow: 0 4px 14px rgba(37,99,235,0.08);
        }
        .surat-card:hover .arrow { opacity: 1; transform: translateX(0); }

        .surat-name { font-size: 0.9rem; font-weight: 600; color: var(--navy); margin-bottom: 2px; }
        .surat-meta { font-size: 0.78rem; color: var(--gray-400); }

        .arrow {
            color: var(--accent); font-size: 1rem;
            opacity: 0; transform: translateX(-4px);
            transition: all 0.2s; flex-shrink: 0;
        }

        .empty-state { text-align: center; color: var(--gray-400); padding: 40px 0; font-size: 0.88rem; }

        .divider { border: none; border-top: 1px solid var(--gray-100); margin: 24px 0 0; }

        .back-link {
            display: block; text-align: center; margin-top: 16px;
            font-size: 0.8rem; color: var(--gray-400); text-decoration: none; transition: color 0.2s;
        }
        .back-link:hover { color: var(--navy); }

        @media (max-width: 600px) {
            .main-card { padding: 26px 20px; }
            body { padding: 20px 12px; }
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

        <h1 class="page-title">Pilih Jenis Surat</h1>
        <p class="page-sub">Pilih surat yang ingin Anda ajukan.</p>

        <div class="welcome-box">
            <div class="label">Selamat datang,</div>
            <div class="name">{{ session('penduduk_nama') }}</div>
        </div>

        <p class="list-desc">Silakan pilih jenis surat yang ingin Anda ajukan:</p>

        @forelse($jenisSurat as $namaKategori => $suratList)
            <details class="kategori-details">
                <summary class="kategori-summary">
                    Kategori {{ $namaKategori }}
                </summary>
                <div class="kategori-content">
                    @foreach ($suratList as $surat)
                        <a href="{{ route('user.form-pengajuan', $surat->id) }}" class="surat-card">
                            <div>
                                <div class="surat-name">{{ $surat->nama_surat }}</div>
                                @if ($surat->keterangan)
                                    <div class="surat-meta">{{ $surat->keterangan }}</div>
                                @endif
                            </div>
                            <span class="arrow">→</span>
                        </a>
                    @endforeach
                </div>
            </details>
        @empty
            <div class="empty-state">Belum ada jenis surat yang tersedia.</div>
        @endforelse

        <hr class="divider">
        <a href="{{ route('user.index') }}" class="back-link">← Kembali ke halaman utama</a>

    </div>

</body>
</html>
