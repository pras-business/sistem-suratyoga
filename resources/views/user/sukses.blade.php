<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berhasil - Desa Payudan Dungdang</title>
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
            max-width: 540px;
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
            max-width: 540px;
            margin: 0 auto;
            border: 1px solid var(--gray-200);
            box-shadow: 0 4px 24px rgba(15, 45, 78, 0.06);
        }

        /* ── Success banner ── */
        .success-banner {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 24px;
        }

        .success-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            background: #dcfce7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-icon svg {
            width: 20px;
            height: 20px;
            stroke: #16a34a;
        }

        .success-banner-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #166534;
            margin-bottom: 3px;
        }

        .success-banner-sub {
            font-size: 0.8rem;
            color: #166534;
            opacity: 0.8;
            line-height: 1.5;
        }

        /* ── Detail pengajuan ── */
        .detail-box {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .detail-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .detail-nama {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--navy);
        }

        .detail-nik {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 2px;
        }

        .status-badge {
            display: inline-block;
            border-radius: 100px;
            padding: 4px 12px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge.menunggu {
            background: #fef9c3;
            color: #854d0e;
        }

        .status-badge.diproses {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge.ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .detail-divider {
            border: none;
            border-top: 1px solid var(--gray-200);
            margin: 12px 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.82rem;
            margin-bottom: 10px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .detail-row .lbl {
            color: var(--gray-400);
        }

        .detail-row .val {
            color: var(--navy);
            font-weight: 600;
            text-align: right;
        }

        /* ── Info box ── */
        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
        }

        .info-box-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-box-title svg {
            width: 14px;
            height: 14px;
            stroke: #1e40af;
            flex-shrink: 0;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.78rem;
            color: #1e40af;
            margin-bottom: 6px;
            line-height: 1.5;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #3b82f6;
            flex-shrink: 0;
            margin-top: 6px;
        }

        /* ── Buttons ── */
        .btn-main {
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .btn-main:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(15, 45, 78, 0.22);
        }

        .btn-outline {
            width: 100%;
            background: transparent;
            color: var(--navy);
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            padding: 13px;
            font-size: 0.88rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline:hover {
            border-color: var(--navy);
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

        {{-- Success banner --}}
        <div class="success-banner">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M20 6L9 17l-5-5" />
                </svg>
            </div>
            <div>
                <div class="success-banner-title">Pengajuan berhasil dikirim!</div>
                <div class="success-banner-sub">Surat Anda masuk ke antrian pemrosesan petugas desa.</div>
            </div>
        </div>

        {{-- Detail pengajuan --}}
        <div class="detail-box">
            <div class="detail-header">
                <div>
                    <div class="detail-nama">{{ $pengajuan->penduduk->nama }}</div>
                    <div class="detail-nik">NIK: {{ $nik }}</div>
                </div>
                <span class="status-badge {{ $pengajuan->status }}">
                    {{ ucfirst($pengajuan->status) }}
                </span>
            </div>
            <hr class="detail-divider">
            <div class="detail-row">
                <span class="lbl">Jenis surat</span>
                <span class="val">{{ $pengajuan->jenisSurat->nama_surat }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Kategori</span>
                <span class="val">{{ $pengajuan->jenisSurat->kategori->nama_kategori }}</span>
            </div>
            @if ($pengajuan->nomor_surat)
                <div class="detail-row">
                    <span class="lbl">Nomor surat</span>
                    <span class="val">{{ $pengajuan->nomor_surat }}</span>
                </div>
            @endif
            <div class="detail-row">
                <span class="lbl">Tanggal ajuan</span>
                <span class="val">{{ $pengajuan->created_at->translatedFormat('d F Y, H:i') }}</span>
            </div>
        </div>

        {{-- Info --}}
        <div class="info-box">
            <div class="info-box-title">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                Informasi Pengambilan
            </div>
            <div class="info-item">
                <div class="info-dot"></div>
                <span>Surat diproses petugas sesuai urutan antrian (FIFO).</span>
            </div>
            <div class="info-item">
                <div class="info-dot"></div>
                <span>Cek status kapan saja lewat tombol <strong>"Cek Status Surat"</strong> di halaman utama
                    menggunakan NIK Anda.</span>
            </div>
            <div class="info-item">
                <div class="info-dot"></div>
                <span>Surat yang sudah selesai dapat diambil langsung di Kantor Desa Payudan Dungdang.</span>
            </div>
        </div>

        {{-- Buttons --}}
        <a href="{{ route('user.index') }}" class="btn-main">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            Kembali ke Halaman Utama
        </a>

        <a href="{{ route('user.index') }}?cek=1" class="btn-outline">
            Cek Status Surat Lain
        </a>

    </div>

</body>

</html>
