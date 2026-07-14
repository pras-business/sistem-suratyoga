<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Payudan Dungdang — Layanan Surat Digital</title>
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
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --gray-900: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--gray-900);
            background: var(--white);
        }

        nav {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 0.75rem;
        }

        .nav-logo-text strong {
            display: block;
            font-size: 0.85rem;
            color: var(--navy);
            font-weight: 700;
        }

        .nav-logo-text span {
            font-size: 0.72rem;
            color: var(--gray-400);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 35px;
            list-style: none;
        }

        .nav-links a {
            font-size: 0.85rem;
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--navy);
        }

        .nav-cta {
            background: var(--navy);
            color: white !important;
            padding: 9px 22px;
            border-radius: 8px;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        .nav-cta:hover {
            background: var(--navy-light) !important;
        }

        /* ── Nav link cek status ── */
        .nav-cek {
            color: var(--accent) !important;
            font-weight: 600 !important;
        }

        .nav-cek:hover {
            color: var(--navy) !important;
        }

        .hero {
            min-height: 100vh;
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 100px 5% 60px;
            gap: 60px;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--gray-50) 60%, #dbeafe 100%);
            z-index: 0;
        }

        .hero-left {
            position: relative;
            z-index: 1;
        }

        .hero-right {
            position: relative;
            z-index: 1;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: var(--accent);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid #bfdbfe;
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 900;
            line-height: 1.1;
            color: var(--navy);
            margin-bottom: 20px;
            letter-spacing: -1.5px;
        }

        .hero-title .highlight {
            color: var(--accent);
        }

        .hero-desc {
            font-size: 1rem;
            color: var(--gray-600);
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 440px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-main {
            background: var(--navy);
            color: white;
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-main:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(15, 45, 78, 0.25);
        }

        .btn-outline {
            background: transparent;
            color: var(--navy);
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            border: 2px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            border-color: var(--navy);
        }

        .hero-stats {
            display: flex;
            gap: 30px;
            margin-top: 48px;
            padding-top: 32px;
            border-top: 1px solid #e2e8f0;
        }

        .hero-stat h4 {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--navy);
        }

        .hero-stat p {
            font-size: 0.78rem;
            color: var(--gray-400);
            margin-top: 2px;
        }

        .hero-img-wrap {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(15, 45, 78, 0.2);
            position: relative;
        }

        .hero-img-wrap img {
            width: 100%;
            height: 480px;
            object-fit: cover;
            display: block;
        }

        .hero-img-badge {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .badge-icon {
            width: 40px;
            height: 40px;
            background: var(--navy);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.65rem;
            font-weight: 800;
            flex-shrink: 0;
            text-align: center;
            line-height: 1.2;
        }

        .badge-text strong {
            display: block;
            font-size: 0.82rem;
            color: var(--navy);
            font-weight: 700;
        }

        .badge-text span {
            font-size: 0.72rem;
            color: var(--gray-400);
        }

        section {
            padding: 90px 5%;
        }

        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.5px;
            margin-bottom: 12px;
        }

        .section-desc {
            font-size: 0.9rem;
            color: var(--gray-600);
            line-height: 1.7;
            max-width: 500px;
        }

        .cara-section {
            background: var(--white);
        }

        .cara-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            margin-top: 60px;
        }

        .cara-step {
            display: flex;
            gap: 20px;
            padding: 24px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .cara-step:last-child {
            border-bottom: none;
        }

        .step-num {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .step-content h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .step-content p {
            font-size: 0.82rem;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .cara-visual {
            background: var(--navy);
            border-radius: 20px;
            padding: 40px;
            color: white;
        }

        .cara-visual h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .kategori-item {
            background: rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .kategori-item h5 {
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .kategori-item p {
            font-size: 0.75rem;
            opacity: 0.6;
            line-height: 1.5;
        }

        .timeout-badge {
            font-size: 0.7rem;
            background: rgba(255, 255, 255, 0.12);
            padding: 3px 10px;
            border-radius: 10px;
            margin-top: 8px;
            display: inline-block;
            opacity: 0.8;
        }

        .layanan-section {
            background: var(--gray-50);
        }

        .layanan-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 50px;
        }

        .layanan-card {
            background: white;
            border-radius: 16px;
            padding: 28px 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.25s;
        }

        .layanan-card:hover {
            border-color: var(--accent);
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(37, 99, 235, 0.1);
        }

        .layanan-card-num {
            width: 36px;
            height: 36px;
            background: #eff6ff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-weight: 800;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }

        .layanan-card h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .layanan-card p {
            font-size: 0.8rem;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .cta-section {
            background: var(--navy);
            color: white;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
        }

        .cta-section p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            margin-bottom: 32px;
        }

        .btn-white {
            background: white;
            color: var(--navy);
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        footer {
            background: var(--gray-900);
            color: rgba(255, 255, 255, 0.4);
            padding: 30px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
        }

        footer span {
            color: rgba(255, 255, 255, 0.7);
        }

        /* ── Modal (shared base) ── */
        .modal-bg {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.7);
            z-index: 999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .modal-bg.open {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 90%;
            max-width: 420px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal h3 {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .modal p {
            font-size: 0.82rem;
            color: var(--gray-600);
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .modal label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .modal input {
            width: 100%;
            padding: 13px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border 0.2s;
        }

        .modal input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .modal-btn {
            width: 100%;
            margin-top: 14px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .modal-btn:hover {
            background: var(--navy-light);
        }

        .modal-close {
            width: 100%;
            margin-top: 10px;
            background: none;
            border: none;
            color: var(--gray-400);
            font-size: 0.82rem;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            padding: 6px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.8rem;
            margin-bottom: 14px;
        }

        /* ── Status result di dalam modal cek status ── */
        .status-result {
            background: var(--gray-50);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-top: 16px;
        }

        .status-result-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .status-nama {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--navy);
        }

        .status-nik {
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

        .status-divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 12px 0;
        }

        .status-row-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            margin-bottom: 8px;
        }

        .status-row-item:last-child {
            margin-bottom: 0;
        }

        .status-row-item .lbl {
            color: var(--gray-400);
        }

        .status-row-item .val {
            color: var(--navy);
            font-weight: 600;
        }

        .status-empty {
            text-align: center;
            padding: 20px 0;
            color: var(--gray-400);
            font-size: 0.85rem;
        }

        .status-empty span {
            display: block;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        /* loading spinner */
        .spinner {
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }

        .spinner-ring {
            width: 28px;
            height: 28px;
            border: 3px solid #e2e8f0;
            border-top-color: var(--navy);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media(max-width:900px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 90px;
            }

            .hero-right {
                display: none;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .cara-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .layanan-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            footer {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav>
        <a href="#" class="nav-logo">
            @if (file_exists(public_path('assets/images/logo-desa.png')))
                <img src="{{ asset('assets/images/logo-desa.png') }}"
                    style="width:38px;height:38px;border-radius:10px;object-fit:cover;" alt="">
            @else
                <div class="nav-logo-icon">PD</div>
            @endif
            <div class="nav-logo-text">
                <strong>Desa Payudan Dungdang</strong>
                <span>Kec. Guluk-guluk, Sumenep</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#cara">Cara Pengajuan</a></li>
            <li><a href="#layanan">Layanan</a></li>
            {{-- BARU: link cek status di navbar --}}
            <li><a href="#" class="nav-cek" onclick="bukaCekStatus(); return false;">Cek Status Surat</a></li>
            <li><a href="{{ route('login') }}" class="nav-cta">Login Admin</a></li>
        </ul>
    </nav>

    <section class="hero" id="beranda">
        <div class="hero-left">
            <div class="hero-tag">Layanan Administrasi Digital</div>
            <h1 class="hero-title">Urus Surat Desa<br><span class="highlight">Lebih Mudah,</span><br>Lebih Cepat.</h1>
            <p class="hero-desc">Ajukan permohonan surat kependudukan Desa Payudan Dungdang secara digital. Validasi NIK
                otomatis, antrian teratur, dan surat siap lebih cepat.</p>
            <div class="hero-actions">
                <button class="btn-main" onclick="bukaModal()">Ajukan Surat Sekarang</button>
                {{-- BARU: tombol cek status di hero --}}
                <button class="btn-outline" onclick="bukaCekStatus()">Cek Status Surat</button>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <h4>3</h4>
                    <p>Kategori Surat</p>
                </div>
                <div class="hero-stat">
                    <h4>100%</h4>
                    <p>Validasi NIK</p>
                </div>
                <div class="hero-stat">
                    <h4>Digital</h4>
                    <p>Arsip Surat</p>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <div class="hero-img-wrap">
                <img src="{{ asset('assets/images/balai-desa.jpeg') }}" alt="Balai Desa Payudan Dungdang">
                <div class="hero-img-badge">
                    <div class="badge-icon">DESA</div>
                    <div class="badge-text">
                        <strong>Balai Desa Payudan Dungdang</strong>
                        <span>Kec. Guluk-guluk, Kab. Sumenep</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cara-section" id="cara">
        <div class="section-label">Panduan</div>
        <h2 class="section-title">Cara Mengajukan Surat</h2>
        <p class="section-desc">Proses pengajuan surat yang mudah dan transparan dalam beberapa langkah sederhana.</p>
        <div class="cara-grid">
            <div class="cara-steps">
                <div class="cara-step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <h4>Masukkan NIK</h4>
                        <p>Validasi identitas Anda sebagai warga Desa Payudan Dungdang menggunakan NIK 16 digit.</p>
                    </div>
                </div>
                <div class="cara-step">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <h4>Pilih Jenis Surat</h4>
                        <p>Pilih jenis surat yang ingin diajukan sesuai kebutuhan Anda.</p>
                    </div>
                </div>
                <div class="cara-step">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <h4>Isi Formulir</h4>
                        <p>Lengkapi data yang diperlukan sesuai kategori surat dalam batas waktu yang ditentukan.</p>
                    </div>
                </div>
                <div class="cara-step">
                    <div class="step-num">4</div>
                    <div class="step-content">
                        <h4>Ambil Surat</h4>
                        <p>Surat yang sudah diproses dapat diambil langsung di kantor desa.</p>
                    </div>
                </div>
            </div>
            <div class="cara-visual">
                <h3>Kategori Surat</h3>
                <div class="kategori-item">
                    <h5>Sederhana</h5>
                    <p>Tidak memerlukan data tambahan. Langsung ajukan dan tunggu diproses.</p>
                    <span class="timeout-badge">3 menit</span>
                </div>
                <div class="kategori-item">
                    <h5>Menengah</h5>
                    <p>Memerlukan keterangan tambahan seperti nama acara, lokasi, dll.</p>
                    <span class="timeout-badge">10 menit</span>
                </div>
                <div class="kategori-item">
                    <h5>Kompleks</h5>
                    <p>Memerlukan berkas pendukung seperti KK, akta, atau dokumen lain.</p>
                    <span class="timeout-badge">15 menit</span>
                </div>
            </div>
        </div>
    </section>

    <section class="layanan-section" id="layanan">
        <div class="section-label">Layanan</div>
        <h2 class="section-title">Jenis Surat Yang Tersedia</h2>
        <p class="section-desc">Berbagai layanan administrasi kependudukan untuk warga Desa Payudan Dungdang.</p>
        <div class="layanan-grid">
            <div class="layanan-card">
                <div class="layanan-card-num">01</div>
                <h4>Surat Keterangan Domisili</h4>
                <p>Bukti tempat tinggal resmi yang dikeluarkan oleh pemerintah desa.</p>
            </div>
            <div class="layanan-card">
                <div class="layanan-card-num">02</div>
                <h4>Surat Keterangan Usaha</h4>
                <p>Surat resmi untuk keperluan perizinan usaha warga desa.</p>
            </div>
            <div class="layanan-card">
                <div class="layanan-card-num">03</div>
                <h4>Surat Keterangan Tidak Mampu</h4>
                <p>Untuk keperluan beasiswa, keringanan biaya, dan bantuan sosial.</p>
            </div>
            <div class="layanan-card">
                <div class="layanan-card-num">04</div>
                <h4>Surat Keterangan Kelahiran</h4>
                <p>Dokumen kelahiran untuk keperluan administrasi kependudukan.</p>
            </div>
            <div class="layanan-card">
                <div class="layanan-card-num">05</div>
                <h4>Surat Keterangan Ahli Waris</h4>
                <p>Untuk keperluan pengurusan warisan dan kepemilikan aset.</p>
            </div>
            <div class="layanan-card">
                <div class="layanan-card-num">06</div>
                <h4>Dan Surat Lainnya</h4>
                <p>Berbagai jenis surat keterangan lain sesuai kebutuhan warga desa.</p>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <h2>Siap Mengajukan Surat?</h2>
        <p>Siapkan NIK Anda dan ajukan permohonan surat sekarang juga.</p>
        <button class="btn-white" onclick="bukaModal()">Ajukan Surat Sekarang</button>
    </section>

    <footer>
        <span>© {{ date('Y') }} Desa Payudan Dungdang</span>
        <span>Sistem Administrasi Surat-Menyurat Digital</span>
        <span>Kec. Guluk-guluk, Kab. Sumenep, Jawa Timur</span>
    </footer>

    {{-- ==================== MODAL AJUKAN SURAT (tidak berubah) ==================== --}}
    <div class="modal-bg" id="modalNik">
        <div class="modal">
            <h3>Ajukan Permohonan Surat</h3>
            <p>Masukkan NIK Anda untuk memverifikasi identitas sebagai warga Desa Payudan Dungdang.</p>
            @if ($errors->any())
                <div class="error-box">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('user.validasi-nik') }}" method="POST">
                @csrf
                <label>Nomor Induk Kependudukan (NIK)</label>
                <input type="text" name="nik" maxlength="16" placeholder="Masukkan 16 digit NIK"
                    value="{{ old('nik') }}" required>
                <button type="submit" class="modal-btn">Validasi dan Lanjutkan</button>
            </form>
            <button class="modal-close" onclick="tutupModal()">Tutup</button>
        </div>
    </div>
    @if ($bukaCekStatus)
        document.addEventListener('DOMContentLoaded', function() { bukaCekStatus(); });
    @endif

    {{-- ==================== MODAL CEK STATUS (BARU) ==================== --}}
    <div class="modal-bg" id="modalCekStatus">
        <div class="modal">
            <h3>Cek Status Pengajuan</h3>
            <p>Masukkan NIK Anda untuk melihat status permohonan surat yang pernah diajukan.</p>

            <div id="cekStatusForm">
                <label>Nomor Induk Kependudukan (NIK)</label>
                <input type="text" id="nikCekStatus" maxlength="16" placeholder="Masukkan 16 digit NIK"
                    oninput="this.value = this.value.replace(/\D/g, '')"
                    onkeydown="if(event.key==='Enter') cekStatusHandler()">
                <div id="cekStatusError" class="error-box" style="display:none; margin-top:12px;"></div>
                <button class="modal-btn" onclick="cekStatusHandler()">Cek Status</button>
            </div>

            <div id="cekStatusLoading" class="spinner" style="display:none;">
                <div class="spinner-ring"></div>
            </div>

            <div id="cekStatusResult" style="display:none;"></div>

            <button class="modal-close" onclick="tutupCekStatus()">Tutup</button>
        </div>
    </div>

    <script>
        /* ── Modal ajukan surat ── */
        function bukaModal() {
            document.getElementById('modalNik').classList.add('open');
        }

        function tutupModal() {
            document.getElementById('modalNik').classList.remove('open');
        }

        document.getElementById('modalNik').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });

        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                bukaModal();
            });
        @endif

        /* ── Modal cek status ── */
        function bukaCekStatus() {
            resetCekStatus();
            document.getElementById('modalCekStatus').classList.add('open');
            setTimeout(() => document.getElementById('nikCekStatus').focus(), 300);
        }

        function tutupCekStatus() {
            document.getElementById('modalCekStatus').classList.remove('open');
        }

        document.getElementById('modalCekStatus').addEventListener('click', function(e) {
            if (e.target === this) tutupCekStatus();
        });

        function resetCekStatus() {
            document.getElementById('nikCekStatus').value = '';
            document.getElementById('cekStatusError').style.display = 'none';
            document.getElementById('cekStatusResult').style.display = 'none';
            document.getElementById('cekStatusResult').innerHTML = '';
            document.getElementById('cekStatusForm').style.display = 'block';
            document.getElementById('cekStatusLoading').style.display = 'none';
        }

        function statusBadgeHtml(status) {
            const map = {
                'menunggu': ['menunggu', 'Menunggu'],
                'diproses': ['diproses', 'Diproses'],
                'selesai': ['selesai', 'Selesai'],
                'ditolak': ['ditolak', 'Ditolak'],
            };
            const [cls, label] = map[status] ?? ['menunggu', status];
            return `<span class="status-badge ${cls}">${label}</span>`;
        }

        async function cekStatusHandler() {
            const nik = document.getElementById('nikCekStatus').value.trim();
            const errBox = document.getElementById('cekStatusError');

            if (nik.length !== 16) {
                errBox.textContent = 'NIK harus 16 digit.';
                errBox.style.display = 'block';
                return;
            }

            errBox.style.display = 'none';
            document.getElementById('cekStatusLoading').style.display = 'flex';
            document.getElementById('cekStatusResult').style.display = 'none';

            try {
                const res = await fetch("{{ route('user.cek-status') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nik
                    })
                });

                const data = await res.json();
                document.getElementById('cekStatusLoading').style.display = 'none';
                const resultEl = document.getElementById('cekStatusResult');
                resultEl.style.display = 'block';

                if (!data.success) {
                    resultEl.innerHTML = `
                        <div class="status-empty">
                            <span>🔍</span>
                            ${data.message ?? 'NIK tidak ditemukan atau belum pernah mengajukan surat.'}
                        </div>`;
                    return;
                }

                const list = data.pengajuan;

                if (!list || list.length === 0) {
                    resultEl.innerHTML = `
                        <div class="status-empty">
                            <span>📭</span>
                            Belum ada pengajuan surat untuk NIK ini.
                        </div>`;
                    return;
                }

                let html = '';
                list.forEach(item => {
                    html += `
                    <div class="status-result">
                        <div class="status-result-header">
                            <div>
                                <div class="status-nama">${item.nama}</div>
                                <div class="status-nik">NIK: ${nik}</div>
                            </div>
                            ${statusBadgeHtml(item.status)}
                        </div>
                        <hr class="status-divider">
                        <div class="status-row-item">
                            <span class="lbl">Jenis surat</span>
                            <span class="val">${item.jenis_surat}</span>
                        </div>
                        <div class="status-row-item">
                            <span class="lbl">Nomor surat</span>
                            <span class="val">${item.nomor_surat ?? '-'}</span>
                        </div>
                        <div class="status-row-item">
                            <span class="lbl">Tanggal ajuan</span>
                            <span class="val">${item.tanggal}</span>
                        </div>
                        ${item.file_url ? `
                        <hr class="status-divider">
                        <a href="${item.file_url}" target="_blank" class="modal-btn" style="display:inline-block; text-align:center; text-decoration:none; padding:10px; margin-top:8px;">
                            ⬇ Unduh Surat Asli (PDF/Word)
                        </a>` : ''}
                    </div>`;
                });

                resultEl.innerHTML = html;

            } catch (e) {
                document.getElementById('cekStatusLoading').style.display = 'none';
                document.getElementById('cekStatusError').textContent = 'Terjadi kesalahan. Coba lagi.';
                document.getElementById('cekStatusError').style.display = 'block';
            }
        }
    </script>
</body>

</html>
