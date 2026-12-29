@extends('layouts.main')
@section('title', $title ?? 'Karir di PT CSS - Peluang Karir Depo & Logistik')

@section('content')
<div class="bg-body-tertiary min-vh-100 text-body" x-data="careerPage()" @keydown.escape.window="closeJobModal()">

    {{-- ========================================================= --}}
    {{-- 1. HERO SECTION & KEY HIGHLIGHTS BANNER                   --}}
    {{-- ========================================================= --}}
    <section class="position-relative isolate overflow-hidden text-white pt-3 pb-3 px-3 px-sm-4 px-lg-5">
        {{-- Background decorative ambient lights --}}
        <div class="position-absolute inset-0 -z-10 opacity-25 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:20px_20px]"></div>
        <div class="position-absolute -top-32 -right-32 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>
        <div class="position-absolute -bottom-24 -left-24 w-88 h-88 bg-sky-400/20 rounded-pill blur-3xl pe-none"></div>

        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-3xl mx-auto">
                {{-- Corporate Badge --}}
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-body backdrop-blur-md border border-white/20 fs-xs fw-semibold text-primary mb-3 shadow-sm">
                    <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-pulse"></span>
                    <span>Pusat Karir & Rekrutmen Resmi • PT Cipta Sinergi Sejahtera</span>
                </div>

                <h1 class="fs-2 display-6 text-6xl fw-bold text-white mb-3 lh-sm">
                    Karir di PT CSS
                </h1>
                <p class="fs-5 text-light fw-light lh-lg mb-3">
                    Temukan peluang berkarir dan berkembang bersama tim logistik dan operasional depo kami. Bangun masa depan profesional Anda di garda terdepan industri maritim dan rantai pasok nasional.
                </p>

                {{-- Action Buttons --}}
                <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 fs-sm fw-semibold">
                    <button @click="scrollToSection('lowongan-kerja')" type="button" class="px-3 py-3 bg-primary text-white text-body rounded-3 fw-bold shadow-lg shadow-sky-500/20 d-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-briefcase fs-xs"></i>
                        <span>Lihat Lowongan Aktif</span>
                        <span class="px-2 py-1 rounded-pill bg-dark text-white fs-xs fw-bold" x-text="positions.length"></span>
                    </button>
                    <button @click="scrollToSection('form-lamaran')" type="button" class="px-3 py-3 bg-body text-white rounded-3 border border-white/20 backdrop-blur-sm d-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-paper-plane text-primary"></i>
                        <span>Kirim Lamaran Cepat</span>
                    </button>
                    <button @click="scrollToSection('budaya-benefit')" type="button" class="px-3 py-3 bg-body text-light rounded-3 border border-white/10 d-flex align-items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-medal text-primary"></i>
                        <span>Budaya & Benefit</span>
                    </button>
                </div>
            </div>

            {{-- Metric Highlights Bar --}}
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 gap-sm-4 mt-3 pt-3 border-top border-white/15">
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">500+</div>
                    <div class="fs-xs text-light fw-medium">Talenta & Tenaga Ahli</div>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">100%</div>
                    <div class="fs-xs text-light fw-medium">Rekrutmen Bebas Biaya</div>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">IICL & K3</div>
                    <div class="fs-xs text-light fw-medium">Sertifikasi & Pelatihan</div>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">98%</div>
                    <div class="fs-xs text-light fw-medium">Tingkat Kepuasan Tim</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 2. QUICK STATS & ANTI-FRAUD NOTICE                        --}}
    {{-- ========================================================= --}}
    <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 -mt-10 position-relative z-10">
        <div class="bg-body rounded-4 p-3 p-sm-4 shadow-lg border border-secondary-subtle d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-12 h-12 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center flex-shrink-0 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="fs-sm fs-6 fw-bold text-body">Himbauan Keamanan Rekrutmen PT CSS</h3>
                    <p class="fs-xs text-body-secondary">
                        Proses rekrutmen PT Cipta Sinergi Sejahtera <strong class="text-body">100% GRATIS</strong>. Kami tidak pernah memungut biaya atau bekerjasama dengan agen tiket perjalanan manapun.
                    </p>
                </div>
            </div>
            <div class="flex-shrink-0 d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-emerald text-success fs-xs fw-bold border border-success-subtle">
                    <i class="fa-solid fa-check-circle"></i> Kanal Resmi Terverifikasi
                </span>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 3. CULTURE, VALUES & BENEFITS (MENGAPA PT CSS?)            --}}
    {{-- ========================================================= --}}
    <section id="budaya-benefit" class="py-3 px-3 px-sm-4 px-lg-5 max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-3">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                <i class="fa-solid fa-star"></i>
                <span>Mengapa Memilih Kami</span>
            </div>
            <h2 class="fs-3 fs-1 fw-bold text-body">
                Tumbuh, Berkarya, dan Unggul Bersama PT CSS
            </h2>
            <p class="fs-sm fs-6 text-body-secondary mt-3 fw-normal">
                Kami percaya bahwa keunggulan operasional depo petikemas berakar dari kesejahteraan, keselamatan, dan pengembangan kompetensi berkelanjutan setiap anggota tim.
            </p>
        </div>

        <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-3 gap-3 gap-sm-5">
            {{-- Benefit 1: Pelatihan & Sertifikasi --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group">
                <div class="w-13 h-13 rounded-4 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-2">Sertifikasi & Jenjang Pelatihan</h3>
                <p class="fs-sm text-body-secondary lh-lg">
                    Kesempatan pelatihan bersertifikasi internasional seperti standar inspeksi <strong class="text-body">IICL</strong>, Surat Izin Operator (SIO) Alat Berat Depnaker, dan sertifikasi K3 Umum.
                </p>
            </div>

            {{-- Benefit 2: Keselamatan Kerja Utama --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group">
                <div class="w-13 h-13 rounded-4 surface-soft-emerald text-success d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-2">Prioritas Keselamatan & K3 Prima</h3>
                <p class="fs-sm text-body-secondary lh-lg">
                    Komitmen kuat terhadap standar keselamatan kerja pelabuhan (Zero Accident), penyediaan APD premium lengkap, serta perlindungan asuransi kesehatan & ketenagakerjaan komprehensif.
                </p>
            </div>

            {{-- Benefit 3: Kompensasi & Kesejahteraan --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group">
                <div class="w-13 h-13 rounded-4 surface-soft-amber text-warning d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-2">Kompensasi & Insentif Transparan</h3>
                <p class="fs-sm text-body-secondary lh-lg">
                    Paket remunerasi kompetitif di atas standar industri, tunjangan operasional shift, insentif produktivitas, serta perhitungan lembur yang transparan dan tepat waktu.
                </p>
            </div>

            {{-- Benefit 4: Teknologi Smart Yard --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group">
                <div class="w-13 h-13 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-2">Inovasi Digital & Smart Depo</h3>
                <p class="fs-sm text-body-secondary lh-lg">
                    Bekerja dengan ekosistem teknologi modern, mulai dari Smart Yard Management System, integrasi EDI pelayaran global, hingga otomasi data real-time.
                </p>
            </div>

            {{-- Benefit 5: Lingkungan Kerja Kolaboratif --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group">
                <div class="w-13 h-13 rounded-4 surface-soft-cyan text-primary d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-people-group"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-2">Budaya Kebersamaan & Sinergi</h3>
                <p class="fs-sm text-body-secondary lh-lg">
                    Lingkungan kerja yang hangat, suportif, dan bebas diskriminasi. Di PT CSS, suara dan gagasan setiap individu didengar dan dihargai untuk kemajuan bersama.
                </p>
            </div>

            {{-- Benefit 6: Jenjang Karir Jelas --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm group">
                <div class="w-13 h-13 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-2">Jalur Karir Berbasis Prestasi</h3>
                <p class="fs-sm text-body-secondary lh-lg">
                    Peluang promosi terbuka berdasarkan pencapaian dan kinerja riil. Kami secara konsisten memprioritaskan talenta internal untuk posisi kepemimpinan baru.
                </p>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 4. JOB VACANCIES LIST & LIVE SEARCH FILTER                 --}}
    {{-- ========================================================= --}}
    <section id="lowongan-kerja" class="border py-3 bg-body-tertiary border-y border-secondary-subtle scroll-mt-20">
        <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5">
            
            {{-- Header Section --}}
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-3 gap-3">
                <div>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-[#1b3a82]/10 text-indigo fs-xs fw-bold text-uppercase mb-2">
                        <i class="fa-solid fa-id-badge"></i>
                        <span>Peluang Terbuka</span>
                    </div>
                    <h2 class="fs-2 fw-bold text-body">
                        Daftar Lowongan Pekerjaan Aktif
                    </h2>
                    <p class="fs-xs text-body-secondary mt-1">
                        Pilih posisi yang sesuai dengan keahlian Anda dan jadilah bagian dari transformasi logistik maritim kami.
                    </p>
                </div>

                {{-- Live Search & Type Selector --}}
                <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-3 w-100 w-md-auto">
                    {{-- Search Input --}}
                    <div class="position-relative flex-grow-1 w-72">
                        <div class="position-absolute left-3.5 top-1/2 text-body-secondary pe-none">
                            <i class="fa-solid fa-magnifying-glass fs-sm"></i>
                        </div>
                        <input autocomplete="off" type="text" 
                               x-model="searchQuery" 
                               placeholder="Cari posisi atau keahlian..." 
                               class="w-100 ps-3 pe-3 py-2 rounded-3 bg-body text-body fs-xs border border-secondary-subtle shadow-sm" />
                        <button x-show="searchQuery" 
                                @click="searchQuery = ''" 
                                type="button" 
                                class="position-absolute right-2.5 top-1/2 text-body-secondary">
                            <i class="fa-solid fa-circle-xmark fs-xs"></i>
                        </button>
                    </div>

                    {{-- Type Filter --}}
                    <select x-model="filterType" 
                            class="px-3 py-2 rounded-3 bg-body text-body fs-xs border border-secondary-subtle shadow-sm cursor-pointer">
                        <option value="all">Semua Tipe Pekerjaan</option>
                        <option value="fulltime">Full Time</option>
                        <option value="intern">Program Magang</option>
                    </select>
                </div>
            </div>

            {{-- Department Filter Tabs --}}
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-3 mb-3 scrollbar-thin">
                @foreach($departments as $deptKey => $deptLabel)
                <button @click="activeDepartment = '{{ $deptKey }}'" 
                        type="button" 
                        class="px-3 py-2 rounded-3 fs-xs fw-semibold flex-shrink-0 d-flex align-items-center gap-2 cursor-pointer shadow-sm"
                        :class="activeDepartment === '{{ $deptKey }}' ? 'bg-[#1b3a82] text-white shadow shadow-blue-900/20' : 'bg-body text-body-secondary border border-secondary-subtle'">
                    <span>{{ $deptLabel }}</span>
                    <span class="px-2 py-1 rounded-pill fs-xs fw-bold"
                          :class="activeDepartment === '{{ $deptKey }}' ? 'bg-light bg-opacity-25 text-white' : 'bg-body-secondary text-body-secondary'">
                        {{ $departmentCounts[$deptKey] ?? 0 }}
                    </span>
                </button>
                @endforeach
            </div>

            {{-- Job Listings Grid --}}
            <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-3 gap-3">
                <template x-for="job in filteredPositions" :key="job.id">
                    <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between group">
                        <div>
                            {{-- Top Row: Department & Badge --}}
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <span class="fs-xs fw-bold text-primary text-uppercase surface-soft-cyan px-2 py-1 rounded-3" x-text="job.department"></span>
                                <span class="fs-xs fw-semibold px-2 py-1 rounded-3 border" :class="job.badge_color" x-text="job.badge"></span>
                            </div>

                            {{-- Title & Icon --}}
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="w-11 h-11 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center flex-shrink-0 fs-6 fw-bold shadow-sm">
                                    <i class="fa-solid" :class="job.icon || 'fa-briefcase'"></i>
                                </div>
                                <div>
                                    <h3 class="fs-5 fw-bold text-body line-clamp-2" x-text="job.title"></h3>
                                    <div class="d-flex align-items-center gap-2 fs-xs text-body-secondary mt-1">
                                        <span class="d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-location-dot text-body-secondary"></i>
                                            <span x-text="job.location"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Short Description --}}
                            <p class="fs-xs text-body-secondary line-clamp-3 lh-lg mb-3" x-text="job.description"></p>

                            {{-- Meta Tags (Experience, Education, Salary) --}}
                            <div class="bs-stack-2 pt-3 border-top border-secondary-subtle fs-xs text-body-secondary mb-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-body-secondary fw-medium">Pengalaman:</span>
                                    <span class="fw-semibold text-body" x-text="job.experience"></span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-body-secondary fw-medium">Pendidikan:</span>
                                    <span class="fw-semibold text-body" x-text="job.education"></span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-body-secondary fw-medium">Estimasi Gaji:</span>
                                    <span class="fw-bold text-success" x-text="job.salary_range"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center gap-2">
                            <button @click="openJobModal(job)" 
                                    type="button" 
                                    class="flex-grow-1 py-2 px-3 rounded-3 bg-body-tertiary text-body-secondary fw-bold fs-xs d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                                <i class="fa-regular fa-eye"></i>
                                <span>Lihat Detail</span>
                            </button>
                            <button @click="applyForJob(job)" 
                                    type="button" 
                                    class="flex-grow-1 py-2 px-3 rounded-3 bg-[#1b3a82] text-white fw-bold fs-xs shadow-sm d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-paper-plane text-primary"></i>
                                <span>Lamar Posisi</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Empty State --}}
            <div x-show="filteredPositions.length === 0" class="bg-body rounded-4 p-3 text-center border border-secondary-subtle shadow-sm max-w-md mx-auto my-3">
                <div class="w-16 h-16 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center mx-auto mb-3 fs-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3 class="fs-5 fw-bold text-body mb-1">Posisi Tidak Ditemukan</h3>
                <p class="fs-xs text-body-secondary mb-3">
                    Tidak ada lowongan yang sesuai dengan kata kunci atau filter pencarian Anda.
                </p>
                <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3">
                    <button @click="searchQuery = ''; activeDepartment = 'all'; filterType = 'all'" 
                            type="button" 
                            class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-xs fw-bold">
                        Reset Filter
                    </button>
                    <button @click="applyForJob({ title: 'General Talent Pool / Lamaran Terbuka', department: 'Semua Departemen', type: 'Full Time' })" 
                            type="button" 
                            class="px-3 py-2 rounded-3 bg-[#1b3a82] text-white fs-xs fw-bold">
                        Kirim Lamaran Terbuka
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 5. RECRUITMENT ROADMAP (TAHAPAN SELEKSI RESMI)             --}}
    {{-- ========================================================= --}}
    <section class="py-3 px-3 px-sm-4 px-lg-5 max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-3">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                <i class="fa-solid fa-list-check"></i>
                <span>Alur Seleksi</span>
            </div>
            <h2 class="fs-3 fs-1 fw-bold text-body">
                Tahapan Rekrutmen di PT CSS
            </h2>
            <p class="fs-sm fs-6 text-body-secondary mt-3 fw-normal">
                Proses rekrutmen kami dirancang transparan, terstruktur, dan berorientasi pada pencocokan potensi talenta terbaik.
            </p>
        </div>

        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3 position-relative">
            {{-- Step 1 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm text-center d-flex flex-column align-items-center position-relative group">
                <div class="w-12 h-12 rounded-4 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fw-bold fs-5 mb-3 shadow-sm">
                    1
                </div>
                <h4 class="fs-sm fw-bold text-body mb-2">Pendaftaran Online</h4>
                <p class="fs-xs text-body-secondary lh-lg">
                    Pengisian formulir online dan submit berkas CV melalui laman karir resmi ini.
                </p>
            </div>

            {{-- Step 2 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm text-center d-flex flex-column align-items-center position-relative group">
                <div class="w-12 h-12 rounded-4 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fw-bold fs-5 mb-3 shadow-sm">
                    2
                </div>
                <h4 class="fs-sm fw-bold text-body mb-2">Screening & HR Test</h4>
                <p class="fs-xs text-body-secondary lh-lg">
                    Review kualifikasi dokumen dan wawancara awal dengan tim Talent Acquisition (3-5 hari).
                </p>
            </div>

            {{-- Step 3 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm text-center d-flex flex-column align-items-center position-relative group">
                <div class="w-12 h-12 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-5 mb-3 shadow-sm">
                    3
                </div>
                <h4 class="fs-sm fw-bold text-body mb-2">Wawancara User</h4>
                <p class="fs-xs text-body-secondary lh-lg">
                    Wawancara teknis bersama Kepala Divisi terkait dan uji praktek / studi kasus operasional.
                </p>
            </div>

            {{-- Step 4 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm text-center d-flex flex-column align-items-center position-relative group">
                <div class="w-12 h-12 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-5 mb-3 shadow-sm">
                    4
                </div>
                <h4 class="fs-sm fw-bold text-body mb-2">Medical Check-Up</h4>
                <p class="fs-xs text-body-secondary lh-lg">
                    Pemeriksaan kesehatan di klinik rekanan resmi untuk memastikan kesiapan fisik kerja.
                </p>
            </div>

            {{-- Step 5 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm text-center d-flex flex-column align-items-center position-relative group">
                <div class="w-12 h-12 rounded-4 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold fs-5 mb-3 shadow-sm">
                    5
                </div>
                <h4 class="fs-sm fw-bold text-body mb-2">Offering & Onboard</h4>
                <p class="fs-xs text-body-secondary lh-lg">
                    Penandatanganan kontrak kerja dan orientasi penyambutan ke keluarga besar PT CSS.
                </p>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 6. APPLICATION FORM SECTION (FORMULIR ONLINE LENGKAP)      --}}
    {{-- ========================================================= --}}
    <section id="form-lamaran" class="py-3 bg-body-tertiary border-top border-secondary-subtle scroll-mt-16">
        <div class="max-w-4xl mx-auto px-3 px-sm-4 px-lg-5">
            
            {{-- Form Header --}}
            <div class="text-center max-w-2xl mx-auto mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-[#1b3a82]/10 text-indigo fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-file-pen"></i>
                    <span>Formulir Pendaftaran</span>
                </div>
                <h2 class="fs-2 fw-bold text-body">
                    Kirimkan Lamaran Anda Sekarang
                </h2>
                <p class="fs-xs text-body-secondary mt-2">
                    Lengkapi data diri dan unggah berkas resume Anda. Tim HR kami akan mereview setiap lamaran dengan teliti.
                </p>
            </div>

            {{-- Success Card (If submitted via AJAX or Session) --}}
            <div x-show="formSubmitted" 
                 x-transition 
                 class="mb-3 p-3 p-sm-5 rounded-4 surface-soft-emerald border border-success-subtle text-success shadow">
                <div class="d-flex align-items-start gap-3">
                    <div class="w-12 h-12 rounded-pill bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0 fs-4 fw-bold">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3 class="fs-5 fw-bold text-success">Lamaran Anda Berhasil Terkirim!</h3>
                        <p class="fs-sm mt-1 text-success lh-lg" x-text="successMessage"></p>
                        <div class="mt-3 d-flex flex-wrap gap-3">
                            <button @click="resetForm()" 
                                    type="button" 
                                    class="px-3 py-2 rounded-3 bg-success text-white fs-xs fw-bold shadow-sm cursor-pointer">
                                Kirim Lamaran Lain
                            </button>
                            <button @click="scrollToSection('lowongan-kerja')" 
                                    type="button" 
                                    class="px-3 py-2 rounded-3 bg-body border border-success-subtle text-success fs-xs fw-bold cursor-pointer">
                                Kembali ke Daftar Posisi
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
            <div x-show="!formSubmitted" class="mb-3 p-3 rounded-4 surface-soft-emerald border border-success-subtle text-success shadow d-flex align-items-start gap-3">
                <div class="w-10 h-10 rounded-pill bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-bold">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-success">Lamaran Berhasil Diterima!</h3>
                    <p class="fs-sm mt-1 text-success">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            {{-- Error Message Alert --}}
            <div x-show="errorMessage" 
                 x-transition 
                 class="mb-3 p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-danger fs-5 flex-shrink-0 mt-1"></i>
                <div>
                    <h4 class="fs-sm fw-bold">Mohon Periksa Kembali Isian Anda</h4>
                    <p class="fs-xs text-danger mt-1" x-text="errorMessage"></p>
                </div>
            </div>

            {{-- Main Form Container --}}
            <div x-show="!formSubmitted" class="bg-body rounded-4 p-3 p-sm-5 border border-secondary-subtle shadow-lg">
                <form @submit.prevent="submitApplication($event)" 
                      action="{{ route('career.apply') }}" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      class="bs-stack-5">
                    @csrf

                    {{-- SECTION 1: POSISI YANG DILAMAR --}}
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <span class="w-6 h-6 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">A</span>
                            <h3 class="fs-sm fw-bold text-body text-uppercase">Informasi Lowongan & Minat Karir</h3>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            {{-- Posisi --}}
                            <div class="bs-sm-col-span-2">
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Posisi Pekerjaan yang Dilamar <span class="text-danger">*</span>
                                </label>
                                <select name="position" 
                                        x-model="form.position" 
                                        required 
                                        class="w-100 px-3 py-3 rounded-3 border border-secondary-subtle fs-sm text-body bg-body cursor-pointer fw-medium">
                                    <option value="" disabled selected>-- Pilih Posisi yang Ingin Dilamar --</option>
                                    @foreach($positions as $pos)
                                    <option value="{{ $pos['title'] }}">{{ $pos['title'] }} ({{ $pos['department'] }})</option>
                                    @endforeach
                                    <option value="Posisi Lainnya / General Application">Posisi Lainnya / General Application (Talent Pool)</option>
                                </select>
                            </div>

                            {{-- Tipe Pekerjaan --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Tipe Pekerjaan <span class="text-danger">*</span>
                                </label>
                                <select name="employment_type" 
                                        x-model="form.employment_type" 
                                        required 
                                        class="w-100 px-3 py-3 rounded-3 border border-secondary-subtle fs-sm text-body bg-body cursor-pointer">
                                    <option value="Full Time">Full Time (Karyawan Penuh Waktu)</option>
                                    <option value="Kontrak">Kontrak Proyek (Contract)</option>
                                    <option value="Magang">Program Magang / Internship</option>
                                </select>
                            </div>

                            {{-- Kesiapan Mulai --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Kesiapan Bergabung (Availability) <span class="text-danger">*</span>
                                </label>
                                <select name="availability" 
                                        x-model="form.availability" 
                                        required 
                                        class="w-100 px-3 py-3 rounded-3 border border-secondary-subtle fs-sm text-body bg-body cursor-pointer">
                                    <option value="Segera / Secepatnya">Segera / Secepatnya (Immediately)</option>
                                    <option value="1 Minggu">1 Minggu Setelah Penawaran</option>
                                    <option value="2 Minggu">2 Minggu (Two Weeks Notice)</option>
                                    <option value="1 Bulan Notice">1 Bulan (One Month Notice)</option>
                                    <option value="Negosiasi">Dapat Dinegosiasikan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 2: DATA PRIBADI --}}
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <span class="w-6 h-6 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">B</span>
                            <h3 class="fs-sm fw-bold text-body text-uppercase">Data Pribadi & Kontak</h3>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            {{-- Nama Lengkap --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Nama Lengkap Sesuai KTP <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="full_name" 
                                       x-model="form.full_name" 
                                       required 
                                       placeholder="Contoh: Budi Santoso" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Alamat Email Aktif <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       x-model="form.email" 
                                       required 
                                       placeholder="budi.santoso@email.com" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>

                            {{-- No WhatsApp --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    No. WhatsApp / HP Aktif <span class="text-danger">*</span>
                                </label>
                                <input type="tel" 
                                       name="phone" 
                                       x-model="form.phone" 
                                       required 
                                       placeholder="Contoh: 081234567890" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>

                            {{-- Kota Domisili --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Kota Domisili Saat Ini <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="city" 
                                       x-model="form.city" 
                                       required 
                                       placeholder="Contoh: Surabaya / Sidoarjo / Gresik" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 3: PENDIDIKAN & PENGALAMAN --}}
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <span class="w-6 h-6 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">C</span>
                            <h3 class="fs-sm fw-bold text-body text-uppercase">Pendidikan, Pengalaman & Ekspektasi</h3>
                        </div>

                        <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                            {{-- Pendidikan Terakhir --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Pendidikan Terakhir <span class="text-danger">*</span>
                                </label>
                                <select name="education" 
                                        x-model="form.education" 
                                        required 
                                        class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body bg-body cursor-pointer">
                                    <option value="SMA / SMK Sederajat">SMA / SMK Sederajat</option>
                                    <option value="Diploma (D1 - D3)">Diploma (D1 - D3)</option>
                                    <option value="Sarjana Terapan (D4) / S1">Sarjana Terapan (D4) / Sarjana (S1)</option>
                                    <option value="Magister (S2)">Magister (S2)</option>
                                </select>
                            </div>

                            {{-- Jurusan --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Jurusan / Bidang Keahlian
                                </label>
                                <input type="text" 
                                       name="major" 
                                       x-model="form.major" 
                                       placeholder="Contoh: Logistik / Teknik Mesin / Informatika" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>

                            {{-- Pengalaman Kerja --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Tingkat Pengalaman Kerja <span class="text-danger">*</span>
                                </label>
                                <select name="experience_level" 
                                        x-model="form.experience_level" 
                                        required 
                                        class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body bg-body cursor-pointer">
                                    <option value="Fresh Graduate / Lulusan Baru">Fresh Graduate / Lulusan Baru</option>
                                    <option value="1 - 2 Tahun">1 - 2 Tahun Pengalaman</option>
                                    <option value="3 - 5 Tahun">3 - 5 Tahun Pengalaman</option>
                                    <option value="Lebih dari 5 Tahun">Lebih dari 5 Tahun (Senior)</option>
                                </select>
                            </div>

                            {{-- Ekspektasi Gaji --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Ekspektasi Gaji Bulanan (Rp)
                                </label>
                                <input type="text" 
                                       name="expected_salary" 
                                       x-model="form.expected_salary" 
                                       placeholder="Contoh: Rp 6.000.000 (Opsional)" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>

                            {{-- Link LinkedIn / Portofolio --}}
                            <div class="bs-sm-col-span-2">
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Tautan LinkedIn / Portofolio Online <span class="text-body-secondary fw-normal">(Opsional)</span>
                                </label>
                                <input type="url" 
                                       name="linkedin_url" 
                                       x-model="form.linkedin_url" 
                                       placeholder="https://linkedin.com/in/profil-anda atau https://portofolio-anda.com" 
                                       class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 4: UPLOAD CV & SURAT PENGANTAR --}}
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary-subtle">
                            <span class="w-6 h-6 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">D</span>
                            <h3 class="fs-sm fw-bold text-body text-uppercase">Berkas Resume & Pengantar</h3>
                        </div>

                        <div class="bs-stack-3">
                            {{-- Upload CV --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Unggah CV / Resume Terbaru <span class="text-body-secondary fw-normal">(Format PDF, DOC, DOCX • Maks. 5MB)</span>
                                </label>
                                <div class="position-relative border border-2 border-dashed border-secondary-subtle rounded-4 p-3 text-center bg-body-tertiary group">
                                    <input type="file" 
                                           name="resume" 
                                           accept=".pdf,.doc,.docx" 
                                           @change="handleFileChange($event)" 
                                           class="position-absolute inset-0 w-100 h-100 opacity-0 cursor-pointer z-10" />
                                    
                                    <div x-show="!selectedFileName" class="bs-stack-2">
                                        <div class="w-12 h-12 rounded-pill surface-soft-cyan text-indigo d-flex align-items-center justify-content-center mx-auto fs-4">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>
                                        <div class="fs-sm fw-bold text-body">
                                            Klik untuk memilih file CV atau tarik file ke sini
                                        </div>
                                        <p class="fs-xs text-body-secondary">
                                            Pastikan riwayat pendidikan dan pengalaman kerja tercantum jelas
                                        </p>
                                    </div>

                                    <div x-show="selectedFileName" class="d-flex align-items-center justify-content-center gap-3 p-2">
                                        <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-5">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="text-start">
                                            <div class="fs-sm fw-bold text-body" x-text="selectedFileName"></div>
                                            <div class="fs-xs text-body-secondary" x-text="selectedFileSize"></div>
                                        </div>
                                        <span class="fs-xs fw-bold text-success surface-soft-emerald px-2 py-1 rounded-3 border border-success-subtle">
                                            File Terpilih
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Cover Letter / Deskripsi Singkat --}}
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Surat Pengantar / Mengapa Anda Tertarik Bergabung di PT CSS?
                                </label>
                                <textarea name="cover_letter" 
                                          x-model="form.cover_letter" 
                                          rows="4" 
                                          placeholder="Ceritakan secara singkat tentang motivasi Anda, keahlian utama, dan bagaimana Anda dapat berkontribusi bagi operasional depo PT CSS..." 
                                          class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body resize-y"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 5: PERSETUJUAN & SUBMIT BUTTON --}}
                    <div class="pt-3 border-top border-secondary-subtle bs-stack-4">
                        <label class="d-flex align-items-start gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   x-model="form.agreement" 
                                   required 
                                   class="border mt-1 w-4 h-4 rounded-2 border-secondary-subtle text-indigo cursor-pointer" />
                            <span class="fs-xs text-body-secondary lh-lg">
                                Saya menyatakan bahwa seluruh informasi dan berkas yang saya berikan adalah benar, akurat, dan dapat dipertanggungjawabkan. Saya menyetujui pemrosesan data pribadi untuk keperluan seleksi dan rekrutmen PT Cipta Sinergi Sejahtera.
                            </span>
                        </label>

                        <button type="submit" 
                                :disabled="isSubmitting" 
                                class="w-100 py-3 px-3 rounded-4 bg-[#1b3a82] text-white fw-bold fs-6 shadow-lg shadow-blue-950/20 d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                            <span x-show="!isSubmitting" class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-paper-plane text-primary"></i>
                                <span>Kirimkan Lamaran Pekerjaan</span>
                            </span>
                            <span x-show="isSubmitting" class="d-flex align-items-center gap-2">
                                <svg class="animate-spin -ml-1 me-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Sedang Mengirimkan Berkas...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 7. TESTIMONIALS & EMPLOYEE STORIES                        --}}
    {{-- ========================================================= --}}
    <section class="py-3 px-3 px-sm-4 px-lg-5 max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-3">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                <i class="fa-solid fa-comment-dots"></i>
                <span>Suara Tim PT CSS</span>
            </div>
            <h2 class="fs-3 fs-1 fw-bold text-body">
                Pengalaman Berkembang Bersama Kami
            </h2>
            <p class="fs-sm fs-6 text-body-secondary mt-3 fw-normal">
                Dengarkan langsung cerita dari para profesional yang setiap hari menggerakkan denyut logistik di Container Yard PT CSS.
            </p>
        </div>

        <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
            {{-- Testimonial 1 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between position-relative">
                <div class="text-primary fs-2 font-serif mb-3">“</div>
                <p class="fs-sm text-body-secondary lh-lg fst-italic mb-3">
                    Bekerja sebagai Yard Planner di PT CSS memberi saya pengalaman luar biasa dalam merancang pergerakan ribuan TEUs petikemas. Dukungan sistem Smart Yard yang modern membuat koordinasi lapangan sangat presisi dan efisien.
                </p>
                <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary-subtle">
                    <div class="w-11 h-11 rounded-pill surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fw-bold fs-sm">
                        RA
                    </div>
                    <div>
                        <h4 class="fs-sm fw-bold text-body">Rina Anggraini</h4>
                        <p class="fs-xs text-body-secondary">Yard Planning Specialist • 4 Th di PT CSS</p>
                    </div>
                </div>
            </div>

            {{-- Testimonial 2 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between position-relative">
                <div class="text-primary fs-2 font-serif mb-3">“</div>
                <p class="fs-sm text-body-secondary lh-lg fst-italic mb-3">
                    Standar keselamatan K3 di PT CSS bukan sekadar slogan, melainkan budaya harian. Sebagai operator Reach Stacker, unit alat berat kami selalu terawat prima dan ada apresiasi bonus Zero Accident rutin.
                </p>
                <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary-subtle">
                    <div class="w-11 h-11 rounded-pill surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold fs-sm">
                        BI
                    </div>
                    <div>
                        <h4 class="fs-sm fw-bold text-body">Bambang Irawan</h4>
                        <p class="fs-xs text-body-secondary">Senior Reach Stacker Operator • 6 Th di PT CSS</p>
                    </div>
                </div>
            </div>

            {{-- Testimonial 3 --}}
            <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between position-relative">
                <div class="text-primary fs-2 font-serif mb-3">“</div>
                <p class="fs-sm text-body-secondary lh-lg fst-italic mb-3">
                    Saya bergabung melalui program MT dan difasilitasi mengikuti ujian sertifikasi inspeksi IICL. Jenjang karirnya sangat objektif dan manajemen selalu mendukung pengembangan ilmu staf muda.
                </p>
                <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary-subtle">
                    <div class="w-11 h-11 rounded-pill surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold fs-sm">
                        DP
                    </div>
                    <div>
                        <h4 class="fs-sm fw-bold text-body">Dimas Prasetyo, S.T.</h4>
                        <p class="fs-xs text-body-secondary">Supervisor M&R Depo • 3 Th di PT CSS</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 8. RECRUITMENT FAQ ACCORDION                              --}}
    {{-- ========================================================= --}}
    <section class="py-3 bg-body-tertiary border-top border-secondary-subtle">
        <div class="max-w-4xl mx-auto px-3 px-sm-4 px-lg-5">
            <div class="text-center max-w-2xl mx-auto mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-[#1b3a82]/10 text-indigo fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-circle-question"></i>
                    <span>Tanya Jawab</span>
                </div>
                <h2 class="fs-2 fw-bold text-body">
                    Pertanyaan Seputar Rekrutmen
                </h2>
                <p class="fs-xs text-body-secondary mt-2">
                    Informasi penting yang sering ditanyakan oleh para pelamar kerja di PT CSS.
                </p>
            </div>

            <div class="bs-stack-3">
                {{-- FAQ 1 --}}
                <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <button @click="toggleFaq(0)" 
                            type="button" 
                            class="w-100 p-3 text-start fw-bold text-body fs-sm fs-6 d-flex align-items-center justify-content-between gap-3 cursor-pointer">
                        <span>Apakah ada pungutan biaya selama proses seleksi di PT CSS?</span>
                        <i class="fa-solid fa-chevron-down fs-xs text-body-secondary" :class="openFaqIndex === 0 ? 'text-primary' : ''"></i>
                    </button>
                    <div x-show="openFaqIndex === 0" x-collapse class="px-3 pb-3 fs-xs text-body-secondary lh-lg border-top border-secondary-subtle pt-3">
                        <strong class="text-body">Sama sekali TIDAK ADA.</strong> Seluruh proses rekrutmen di PT Cipta Sinergi Sejahtera bersifat 100% gratis. Kami tidak pernah meminta pembayaran untuk tiket transportasi, akomodasi, atau tes apapun. Mohon berhati-hati terhadap segala bentuk penipuan yang mengatasnamakan manajemen PT CSS.
                    </div>
                </div>

                {{-- FAQ 2 --}}
                <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <button @click="toggleFaq(1)" 
                            type="button" 
                            class="w-100 p-3 text-start fw-bold text-body fs-sm fs-6 d-flex align-items-center justify-content-between gap-3 cursor-pointer">
                        <span>Berapa lama waktu yang dibutuhkan untuk proses review berkas?</span>
                        <i class="fa-solid fa-chevron-down fs-xs text-body-secondary" :class="openFaqIndex === 1 ? 'text-primary' : ''"></i>
                    </button>
                    <div x-show="openFaqIndex === 1" x-collapse class="px-3 pb-3 fs-xs text-body-secondary lh-lg border-top border-secondary-subtle pt-3">
                        Tim Talent Acquisition kami biasanya membutuhkan waktu 3 hingga 5 hari kerja untuk meninjau berkas lamaran Anda. Kandidat yang memenuhi kualifikasi awal akan dihubungi langsung melalui nomor WhatsApp dan alamat email yang Anda cantumkan di formulir.
                    </div>
                </div>

                {{-- FAQ 3 --}}
                <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <button @click="toggleFaq(2)" 
                            type="button" 
                            class="w-100 p-3 text-start fw-bold text-body fs-sm fs-6 d-flex align-items-center justify-content-between gap-3 cursor-pointer">
                        <span>Apakah fresh graduate / lulusan baru diperbolehkan melamar?</span>
                        <i class="fa-solid fa-chevron-down fs-xs text-body-secondary" :class="openFaqIndex === 2 ? 'text-primary' : ''"></i>
                    </button>
                    <div x-show="openFaqIndex === 2" x-collapse class="px-3 pb-3 fs-xs text-body-secondary lh-lg border-top border-secondary-subtle pt-3">
                        Tentu saja! Kami memiliki banyak posisi yang terbuka untuk fresh graduate dari jenjang SMK, Diploma, hingga Sarjana S1, seperti staf administrasi billing, tally gate, inspeksi kontainer awal, maupun Program Magang Kampus Merdeka 2026.
                    </div>
                </div>

                {{-- FAQ 4 --}}
                <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <button @click="toggleFaq(3)" 
                            type="button" 
                            class="w-100 p-3 text-start fw-bold text-body fs-sm fs-6 d-flex align-items-center justify-content-between gap-3 cursor-pointer">
                        <span>Bagaimana jika posisi yang saya inginkan belum tercantum di daftar lowongan?</span>
                        <i class="fa-solid fa-chevron-down fs-xs text-body-secondary" :class="openFaqIndex === 3 ? 'text-primary' : ''"></i>
                    </button>
                    <div x-show="openFaqIndex === 3" x-collapse class="px-3 pb-3 fs-xs text-body-secondary lh-lg border-top border-secondary-subtle pt-3">
                        Anda tetap dapat mengirimkan CV Anda melalui opsi <strong class="text-body">General Talent Pool / Lamaran Terbuka</strong> pada form di atas. Profil Anda akan tersimpan di bank data talent PT CSS dan akan kami hubungi begitu terdapat kebutuhan posisi yang sesuai.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 9. JOB DETAILS MODAL POPUP                                --}}
    {{-- ========================================================= --}}
    <div x-show="isModalOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs d-flex align-items-center justify-content-center p-3 p-sm-4"
         style="display: none;">
        
        <div @click.outside="closeJobModal()" 
             x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-body rounded-4 max-w-2xl w-100 max-h-[90vh] d-flex flex-column overflow-hidden shadow-lg border border-secondary-subtle">
            
            {{-- Modal Header --}}
            <div class="p-3 p-sm-5 text-white position-relative">
                <button @click="closeJobModal()" 
                        type="button" 
                        class="position-absolute right-5 top-5 w-8 h-8 rounded-pill bg-body text-white d-flex align-items-center justify-content-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-body border border-white/20 fs-xs fw-semibold text-primary mb-3" x-text="selectedJob ? selectedJob.department : ''"></div>
                <h3 class="fs-3 fw-bold text-white" x-text="selectedJob ? selectedJob.title : ''"></h3>
                
                <div class="d-flex flex-wrap align-items-center gap-y-2 gap-x-4 mt-3 fs-xs text-light">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-location-dot text-primary"></i>
                        <span x-text="selectedJob ? selectedJob.location : ''"></span>
                    </span>
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-briefcase text-primary"></i>
                        <span x-text="selectedJob ? selectedJob.type : ''"></span>
                    </span>
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-money-bill-wave text-success"></i>
                        <span x-text="selectedJob ? selectedJob.salary_range : ''"></span>
                    </span>
                </div>
            </div>

            {{-- Modal Body (Scrollable) --}}
            <div class="p-3 p-sm-5 overflow-y-auto bs-stack-4 text-body-secondary fs-sm">
                {{-- Overview --}}
                <div>
                    <h4 class="fs-xs fw-bold text-indigo text-uppercase mb-2">Deskripsi Pekerjaan</h4>
                    <p class="text-body-secondary lh-lg" x-text="selectedJob ? selectedJob.description : ''"></p>
                </div>

                {{-- Responsibilities --}}
                <div x-show="selectedJob && selectedJob.responsibilities && selectedJob.responsibilities.length > 0">
                    <h4 class="fs-xs fw-bold text-indigo text-uppercase mb-2">Tanggung Jawab Utama</h4>
                    <ul class="bs-stack-2 text-body-secondary">
                        <template x-for="(resp, idx) in (selectedJob ? selectedJob.responsibilities : [])" :key="idx">
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-circle-check text-primary fs-xs flex-shrink-0 mt-1"></i>
                                <span class="lh-lg" x-text="resp"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                {{-- Requirements --}}
                <div x-show="selectedJob && selectedJob.requirements && selectedJob.requirements.length > 0">
                    <h4 class="fs-xs fw-bold text-indigo text-uppercase mb-2">Kualifikasi & Persyaratan</h4>
                    <ul class="bs-stack-2 text-body-secondary">
                        <template x-for="(req, idx) in (selectedJob ? selectedJob.requirements : [])" :key="idx">
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-arrow-right text-primary fs-xs flex-shrink-0 mt-1"></i>
                                <span class="lh-lg" x-text="req"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                {{-- Benefits --}}
                <div x-show="selectedJob && selectedJob.benefits && selectedJob.benefits.length > 0">
                    <h4 class="fs-xs fw-bold text-indigo text-uppercase mb-2">Paket Benefit & Fasilitas</h4>
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-2">
                        <template x-for="(ben, idx) in (selectedJob ? selectedJob.benefits : [])" :key="idx">
                            <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs fw-medium text-body">
                                <i class="fa-solid fa-gift text-success"></i>
                                <span x-text="ben"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="p-3 p-sm-4 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3">
                <button @click="closeJobModal()" 
                        type="button" 
                        class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-xs fw-bold cursor-pointer">
                    Tutup
                </button>
                <button @click="applyForJob(selectedJob)" 
                        type="button" 
                        class="px-3 py-2 rounded-3 bg-[#1b3a82] text-white fs-xs fw-bold shadow d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-paper-plane text-primary"></i>
                    <span>Lamar Posisi Ini</span>
                </button>
            </div>
        </div>
    </div>

</div>

{{-- Inline Javascript Logic with Alpine.js --}}
<script>
function careerPage() {
    return {
        // Positions data from Laravel backend
        positions: @json($positions),
        
        // Active Filters
        activeDepartment: 'all',
        searchQuery: '',
        filterType: 'all',
        
        // Job Modal State
        isModalOpen: false,
        selectedJob: null,
        
        // Form Data State
        form: {
            full_name: '',
            email: '',
            phone: '',
            position: '',
            department: '',
            employment_type: 'Full Time',
            experience_level: 'Fresh Graduate / Lulusan Baru',
            education: 'Sarjana Terapan (D4) / S1',
            major: '',
            city: '',
            expected_salary: '',
            availability: 'Segera / Secepatnya',
            linkedin_url: '',
            portfolio_url: '',
            cover_letter: '',
            agreement: false,
        },
        
        // File selection state
        selectedFileName: '',
        selectedFileSize: '',
        
        // Submit State
        isSubmitting: false,
        formSubmitted: false,
        successMessage: '',
        errorMessage: '',
        
        // FAQ State
        openFaqIndex: 0,
        
        // Filtered Positions Computed
        get filteredPositions() {
            return this.positions.filter(pos => {
                // Department match
                const matchDept = this.activeDepartment === 'all' || pos.department_id === this.activeDepartment;
                
                // Type match
                const matchType = this.filterType === 'all' || 
                    (this.filterType === 'fulltime' && pos.type.toLowerCase().includes('full')) ||
                    (this.filterType === 'intern' && pos.type.toLowerCase().includes('magang'));
                
                // Search query match
                const q = this.searchQuery.toLowerCase().trim();
                const matchSearch = !q || 
                    pos.title.toLowerCase().includes(q) ||
                    pos.department.toLowerCase().includes(q) ||
                    pos.location.toLowerCase().includes(q) ||
                    pos.description.toLowerCase().includes(q) ||
                    (pos.requirements && pos.requirements.some(req => req.toLowerCase().includes(q))) ||
                    (pos.responsibilities && pos.responsibilities.some(resp => resp.toLowerCase().includes(q)));
                
                return matchDept && matchType && matchSearch;
            });
        },
        
        openJobModal(job) {
            this.selectedJob = job;
            this.isModalOpen = true;
            document.body.style.overflow = 'hidden';
        },
        
        closeJobModal() {
            this.isModalOpen = false;
            document.body.style.overflow = 'auto';
        },
        
        applyForJob(job) {
            if (!job) return;
            this.closeJobModal();
            this.form.position = job.title;
            this.form.department = job.department;
            if (job.type && job.type.toLowerCase().includes('magang')) {
                this.form.employment_type = 'Magang';
            } else {
                this.form.employment_type = 'Full Time';
            }
            this.scrollToSection('form-lamaran');
        },
        
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran berkas melebihi batas maksimal 5MB.');
                    event.target.value = '';
                    this.selectedFileName = '';
                    this.selectedFileSize = '';
                    return;
                }
                this.selectedFileName = file.name;
                this.selectedFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            } else {
                this.selectedFileName = '';
                this.selectedFileSize = '';
            }
        },
        
        scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        },
        
        toggleFaq(index) {
            this.openFaqIndex = this.openFaqIndex === index ? -1 : index;
        },
        
        submitApplication(event) {
            if (!this.form.agreement) {
                alert('Silakan centang persetujuan pemrosesan data pelamar kerja.');
                return;
            }
            
            this.isSubmitting = true;
            this.errorMessage = '';
            
            const formEl = event.target;
            const formData = new FormData(formEl);
            
            fetch('{{ route('career.apply') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => {
                if (!res.ok) {
                    return res.json().then(err => Promise.reject(err));
                }
                return res.json();
            })
            .then(data => {
                this.isSubmitting = false;
                this.formSubmitted = true;
                this.successMessage = data.message || 'Lamaran Anda telah berhasil dikirim ke tim HR PT CSS!';
                this.scrollToSection('form-lamaran');
            })
            .catch(err => {
                this.isSubmitting = false;
                if (err && err.errors) {
                    const firstKey = Object.keys(err.errors)[0];
                    this.errorMessage = err.errors[firstKey][0];
                } else if (err && err.message) {
                    this.errorMessage = err.message;
                } else {
                    this.errorMessage = 'Terjadi kendala saat mengirim lamaran. Silakan periksa kembali isian berkas atau coba beberapa saat lagi.';
                }
            });
        },
        
        resetForm() {
            this.formSubmitted = false;
            this.form = {
                full_name: '',
                email: '',
                phone: '',
                position: '',
                department: '',
                employment_type: 'Full Time',
                experience_level: 'Fresh Graduate / Lulusan Baru',
                education: 'Sarjana Terapan (D4) / S1',
                major: '',
                city: '',
                expected_salary: '',
                availability: 'Segera / Secepatnya',
                linkedin_url: '',
                portfolio_url: '',
                cover_letter: '',
                agreement: false,
            };
            this.selectedFileName = '';
            this.selectedFileSize = '';
            this.errorMessage = '';
        }
    };
}
</script>
@endsection
