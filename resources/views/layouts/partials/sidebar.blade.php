<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">

            <li>
                <a href="{{ route('dashboard') }}" class="ai-icon">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-label">Manajemen Data</li>
            <li>
                <a href="{{ route('penduduk.index') }}" class="ai-icon">
                    <i class="flaticon-381-television"></i>
                    <span class="nav-text">Data Penduduk</span>
                </a>
            </li>
            
            <li class="nav-label">Manajemen Surat</li>
            <li>
                <a href="{{ route('kategori-surat.index') }}" class="ai-icon">
                    <i class="flaticon-381-layer-1"></i>
                    <span class="nav-text">Master Data Surat</span>
                </a>
            </li>

            <li class="nav-label">Operasional</li>
            <li>
                <a href="{{ route('permohonan.index') }}" class="ai-icon">
                    <i class="flaticon-381-controls-3"></i>
                    <span class="nav-text">Data Permohonan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('antrean.index') }}" class="ai-icon">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Antrean Pengajuan Surat</span>
                </a>
            </li>
            <li>
                <a href="{{ route('arsip.index') }}" class="ai-icon">
                    <i class="flaticon-381-briefcase"></i>
                    <span class="nav-text">Arsip Digital Surat</span>
                </a>
            </li>

            <li class="nav-label">Pengaturan</li>
            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-settings-2"></i>
                    <span class="nav-text">Manajemen Role/User</span>
                </a>
            </li>

            {{-- Khusus role Kepala Desa --}}
            {{-- <li class="nav-label">Kepala Desa</li>
            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-heart"></i>
                    <span class="nav-text">Tanda Tangan Digital</span>
                </a>
            </li> --}}

        </ul>

        <div class="copyright">
            <p><strong>Sistem Surat Menyurat</strong> © {{ date('Y') }}</p>
        </div>
    </div>
</div>
