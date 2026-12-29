@extends('layouts.main')
@section('title', $title ?? 'Tentang Kami - PT Cipta Sinergi Sejahtera')

@section('content')
<div class="bg-body-tertiary min-vh-100 text-body" x-data="aboutPage()">

    {{-- ========================================================= --}}
    {{-- 1. HERO SECTION                                           --}}
    {{-- ========================================================= --}}
    <section class="position-relative isolate overflow-hidden text-white pt-3 pb-3 px-3 px-sm-4 px-lg-5">
        {{-- Background decorative patterns and glowing ambient lighting --}}
        <div class="position-absolute inset-0 -z-10 opacity-25 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:20px_20px]"></div>
        <div class="position-absolute -top-32 -right-32 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>
        <div class="position-absolute -bottom-24 -left-24 w-88 h-88 bg-sky-400/20 rounded-pill blur-3xl pe-none"></div>

        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-3xl mx-auto">
                {{-- Corporate Badge --}}
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-body backdrop-blur-md border border-white/20 fs-xs fw-semibold text-primary mb-3 shadow-sm">
                    <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-pulse"></span>
                    <span>Profil Perusahaan • PT Cipta Sinergi Sejahtera</span>
                </div>

                <h1 class="fs-2 display-6 text-6xl fw-bold text-white mb-3 lh-sm">
                    Solusi Depo Petikemas & Logistik Maritim Terpadu
                </h1>
                <p class="fs-5 text-light fw-light lh-lg mb-3">
                    Menghubungkan arus kargo nasional dengan layanan depo petikemas berstandar internasional, armada alat berat terawat, sistem <span class="text-primary fw-semibold">Smart Yard Management</span> real-time, dan dedikasi operasional 24 jam non-stop.
                </p>

                {{-- Action Buttons --}}
                <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 fs-sm fw-semibold">
                    <a href="#profil-kami" class="px-3 py-3 bg-primary text-white text-body rounded-3 fw-bold shadow-lg shadow-sky-500/20 d-flex align-items-center gap-2">
                        <span>Jelajahi Profil & Visi</span>
                        <i class="fa-solid fa-arrow-down fs-xs"></i>
                    </a>
                    <a href="/block" class="px-3 py-3 bg-body text-white rounded-3 border border-white/20 backdrop-blur-sm d-flex align-items-center gap-2">
                        <i class="fa-solid fa-cubes text-primary"></i>
                        <span>Cek Denah Blok Depo</span>
                    </a>
                    <a href="/support" class="px-3 py-3 bg-body text-light rounded-3 border border-white/10 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-headset text-primary"></i>
                        <span>Pusat Bantuan</span>
                    </a>
                </div>
            </div>

            {{-- Metric Highlights Bar --}}
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 gap-sm-4 mt-3 pt-3 border-top border-white/15">
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">15.000+</div>
                    <div class="fs-xs text-light fw-medium">TEUs Kapasitas Yard</div>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">13 Blok</div>
                    <div class="fs-xs text-light fw-medium">Area Penumpukan (A-M)</div>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">24 / 7</div>
                    <div class="fs-xs text-light fw-medium">Layanan Gate Operasional</div>
                </div>
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 text-center">
                    <div class="fs-1 fw-bold text-primary mb-1">99.8%</div>
                    <div class="fs-xs text-light fw-medium">Akurasi Tally & Inventory</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 2. TENTANG PT CSS (WHO WE ARE & STORY)                     --}}
    {{-- ========================================================= --}}
    <section id="profil-kami" class="py-3 px-3 px-sm-4 px-lg-5 max-w-7xl mx-auto">
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 align-items-center">
            
            {{-- Left Content: Narrative --}}
            <div class="bs-lg-col-span-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-anchor"></i>
                    <span>Tentang Perusahaan</span>
                </div>
                <h2 class="fs-1 fw-bold text-body lh-sm mb-3">
                    Mitra Terpercaya Pengelolaan Petikemas & Ekosistem Rantai Pasok Maritim
                </h2>
                <div class="bs-stack-3 text-body-secondary fs-6 lh-lg">
                    <p>
                        <strong class="text-body fw-semibold">PT Cipta Sinergi Sejahtera (CSS)</strong> merupakan perusahaan penyedia layanan depo petikemas, pergudangan, dan integrator logistik maritim yang berpusat di Surabaya — episentrum perdagangan maritim terpenting di Indonesia Timur.
                    </p>
                    <p>
                        Didukung oleh infrastruktur lapangan penumpukan (Container Yard) berkekuatan beban tinggi, armada alat berat <em>Reach Stacker</em> dan <em>Heavy Forklift</em> mutakhir, serta tim operasional yang berpengalaman, kami berkomitmen menghadirkan efisiensi waktu singgah (turnaround time) truk yang prima dan keselamatan kargo tanpa kompromi.
                    </p>
                    <p>
                        Kami memadukan ketangguhan fisik lapangan dengan inovasi sistem manajemen digital. Setiap kontainer yang masuk (Gate-In) dan keluar (Gate-Out) terdata secara presisi melalui sistem monitoring berbasis tier, row, dan slot yang dapat dipantau langsung oleh mitra pelayaran (Shipping Lines) dan pemilik barang.
                    </p>
                </div>

                {{-- Feature Bullet Points --}}
                <div class="mt-3 d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-body border border-secondary-subtle shadow-sm">
                        <div class="w-10 h-10 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center flex-shrink-0 fw-bold">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-body">Lokasi Depo Strategis</h4>
                            <p class="fs-xs text-body-secondary mt-1">Akses langsung ke jalur arteri logistik dan Pelabuhan Tanjung Perak.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-body border border-secondary-subtle shadow-sm">
                        <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center flex-shrink-0 fw-bold">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-body">Standar Mutu IICL & K3</h4>
                            <p class="fs-xs text-body-secondary mt-1">Inspeksi fisik ketat, perbaikan bersertifikasi, dan pengawasan 24/7.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-body border border-secondary-subtle shadow-sm">
                        <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center flex-shrink-0 fw-bold">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-body">Smart Yard Monitoring</h4>
                            <p class="fs-xs text-body-secondary mt-1">Visibilitas posisi slot & tier kontainer secara digital dan transparan.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-body border border-secondary-subtle shadow-sm">
                        <div class="w-10 h-10 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center flex-shrink-0 fw-bold">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-body">Fast Gate Cycle Time</h4>
                            <p class="fs-xs text-body-secondary mt-1">Pelayanan bongkar muat cepat meminimalkan antrean armada truk.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Content: Visual Showcase Card --}}
            <div class="bs-lg-col-span-5">
                <div class="position-relative">
                    {{-- Decorative gradient background backdrop --}}
                    <div class="position-absolute -inset-4 rounded-4 blur-2xl -z-10"></div>
                    
                    <div class="bg-body rounded-4 overflow-hidden shadow-lg border border-secondary-subtle">
                        {{-- Image Banner --}}
                        <div class="position-relative h-64 h-72 overflow-hidden bg-dark text-white">
                            <img src="{{ asset('images/home/cy.png') }}" 
                                 alt="Container Yard PT CSS" 
                                 class="w-100 h-100 object-cover">
                            <div class="position-absolute inset-0"></div>
                            
                            {{-- Overlay Tag --}}
                            <div class="position-absolute bottom-4 left-4 right-4 text-white">
                                <span class="px-2 py-1 rounded-2 bg-success text-white text-body fw-bold fs-2xs text-uppercase">
                                    Depo Terintegrasi
                                </span>
                                <h3 class="fs-5 fw-bold text-white mt-2">Fasilitas Penumpukan Container Yard (CY)</h3>
                                <p class="fs-xs text-light fw-light">Kapasitas penumpukan hingga Tier 5 dengan penataan rapi.</p>
                            </div>
                        </div>

                        {{-- Card Details --}}
                        <div class="p-3 bg-body bs-stack-3">
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-secondary-subtle fs-sm">
                                <span class="text-body-secondary fw-medium">Kantor Pusat</span>
                                <span class="fw-bold text-body">Surabaya, Jawa Timur</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-secondary-subtle fs-sm">
                                <span class="text-body-secondary fw-medium">Fokus Layanan</span>
                                <span class="fw-bold text-body">CY, LOLO, M&R, Gudang WMS</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-secondary-subtle fs-sm">
                                <span class="text-body-secondary fw-medium">Jenis Petikemas</span>
                                <span class="fw-bold text-body">20' GP, 40' GP, 40' HC, Reefer</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 fs-sm">
                                <span class="text-body-secondary fw-medium">Sistem Keamanan</span>
                                <span class="fw-bold text-success d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check"></i>
                                    24/7 CCTV & Security Guard
                                </span>
                            </div>

                            <a href="/block" class="d-block w-100 py-3 px-3 bg-[#1b3a82] text-white text-center fw-bold fs-sm rounded-3 shadow-sm">
                                Lihat Visualisasi Blok Depo Aktif &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 3. VISI, MISI & CORE VALUES (S.I.N.E.R.G.I)                --}}
    {{-- ========================================================= --}}
    <section class="border py-3 border-y border-secondary-subtle">
        <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5">
            
            <div class="text-center max-w-3xl mx-auto mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-compass"></i>
                    <span>Landasan & Nilai Budaya</span>
                </div>
                <h2 class="fs-1 fw-bold text-body">
                    Visi, Misi & Tata Nilai Perusahaan
                </h2>
                <p class="fs-6 text-body-secondary mt-3 fw-normal">
                    Komitmen kami dalam mengedepankan kualitas, kecepatan, dan integritas di setiap rantai pelayanan.
                </p>
            </div>

            {{-- Visi & Misi Cards --}}
            <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 mb-3">
                
                {{-- Visi Card --}}
                <div class="bs-lg-col-span-5 text-white rounded-4 p-3 shadow-lg d-flex flex-column justify-content-between position-relative overflow-hidden">
                    <div class="position-absolute -right-12 -bottom-12 w-48 h-48 bg-sky-400/10 rounded-pill blur-2xl pe-none"></div>
                    <div>
                        <div class="w-12 h-12 rounded-4 bg-body backdrop-blur-md border border-white/20 text-primary d-flex align-items-center justify-content-center mb-3 fs-4">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <span class="fs-xs fw-bold text-uppercase text-primary">Visi Perusahaan</span>
                        <h3 class="fs-2 fw-bold text-white mt-2 mb-3 lh-sm">
                            Menjadi Integrator Depo Petikemas Unggul & Terpercaya di Indonesia
                        </h3>
                        <p class="text-light fs-sm lh-lg fw-light">
                            Menjadi tolok ukur penyedia layanan depo kontainer dan logistik maritim terdepan nasional melalui penguatan infrastruktur modern, keandalan operasional, tata kelola berintegritas, dan akselerasi transformasi digital.
                        </p>
                    </div>

                    <div class="mt-3 pt-3 border-top border-white/15 d-flex align-items-center gap-3 fs-xs text-primary fw-medium">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-double text-success"></i>
                            Standar Global
                        </span>
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-double text-success"></i>
                            Ekosistem Digital
                        </span>
                    </div>
                </div>

                {{-- Misi Card --}}
                <div class="bs-lg-col-span-7 bg-body rounded-4 p-3 shadow-lg border border-secondary-subtle d-flex flex-column justify-content-between">
                    <div>
                        <div class="w-12 h-12 rounded-4 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center mb-3 fs-4 fw-bold">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>
                        <span class="fs-xs fw-bold text-uppercase text-primary">Misi Perusahaan</span>
                        <h3 class="fs-3 fw-bold text-body mt-2 mb-3">
                            4 Langkah Strategis Pengabdian Kami
                        </h3>

                        <div class="bs-stack-3">
                            <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                                <span class="w-7 h-7 rounded-3 bg-[#1b3a82] text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-xs">1</span>
                                <div>
                                    <h4 class="fs-sm fw-bold text-body">Kecepatan & Presisi Bongkar Muat</h4>
                                    <p class="fs-xs text-body-secondary mt-1">Memberikan layanan Lift-On / Lift-Off (LOLO), penumpukan, dan pergudangan dengan turn-around time efisien dan zero accident.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                                <span class="w-7 h-7 rounded-3 bg-[#1b3a82] text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-xs">2</span>
                                <div>
                                    <h4 class="fs-sm fw-bold text-body">Transformasi Smart Yard & Transparansi</h4>
                                    <p class="fs-xs text-body-secondary mt-1">Mengimplementasikan sistem informasi depo terintegrasi, electronic interchange receipt (EIR), dan portal pelacakan kargo 24/7.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                                <span class="w-7 h-7 rounded-3 bg-[#1b3a82] text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-xs">3</span>
                                <div>
                                    <h4 class="fs-sm fw-bold text-body">Kepatuhan Standar Mutu IICL & K3</h4>
                                    <p class="fs-xs text-body-secondary mt-1">Menjaga standar pemeliharaan, inspeksi, dan perbaikan petikemas sesuai spesifikasi internasional dan keselamatan lingkungan kerja.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-body-tertiary border border-secondary-subtle">
                                <span class="w-7 h-7 rounded-3 bg-[#1b3a82] text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-xs">4</span>
                                <div>
                                    <h4 class="fs-sm fw-bold text-body">Sinergi Kemitraan Berkelanjutan</h4>
                                    <p class="fs-xs text-body-secondary mt-1">Membangun hubungan jangka panjang yang saling menguntungkan dengan shipping lines, forwarder, transporter, dan komunitas maritim.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Core Values (SINERGI) --}}
            <div class="bg-body rounded-4 p-3 p-sm-5 shadow-lg border border-secondary-subtle">
                <div class="text-center max-w-2xl mx-auto mb-3">
                    <span class="fs-xs fw-bold text-uppercase text-indigo">Budaya Perusahaan</span>
                    <h3 class="fs-2 fw-bold text-body mt-1">
                        Tata Nilai Utama: <span class="text-indigo">S.I.N.E.R.G.I</span>
                    </h3>
                    <p class="fs-sm text-body-secondary mt-2">
                        Pondasi moral, etika, dan dedikasi seluruh insan PT Cipta Sinergi Sejahtera dalam melayani Anda.
                    </p>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    
                    {{-- S --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group">
                        <div class="w-12 h-12 rounded-3 bg-blue-900 text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            S
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Safety First</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Memprioritaskan keselamatan kerja (K3), perlindungan kargo, dan zero accident di seluruh area operasional yard dan gudang.
                        </p>
                    </div>

                    {{-- I --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group">
                        <div class="w-12 h-12 rounded-3 bg-[#1b3a82] text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            I
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Integrity</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Menjunjung tinggi transparansi data tally, akurasi kondisi fisik kontainer (EIR), dan kejujuran dalam setiap transaksi bisnis.
                        </p>
                    </div>

                    {{-- N --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group">
                        <div class="w-12 h-12 rounded-3 bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            N
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Nimble & Agile</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Cepat tanggap, adaptif terhadap fluktuasi volume kargo, dan sigap menghadirkan solusi operasional di lapangan.
                        </p>
                    </div>

                    {{-- E --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group">
                        <div class="w-12 h-12 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            E
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Excellence</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Berkomitmen pada standar kualitas tertinggi, kebersihan fasilitas, dan pemeliharaan alat berat yang konsisten.
                        </p>
                    </div>

                    {{-- R --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group">
                        <div class="w-12 h-12 rounded-3 bg-info text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            R
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Reliability 24/7</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Keandalan kesiapan gerbang gate in/out 24 jam non-stop dan dukungan customer service yang responsif.
                        </p>
                    </div>

                    {{-- G --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group">
                        <div class="w-12 h-12 rounded-3 bg-success text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            G
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Growth Mindset</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Terus bertumbuh, berinovasi mengembangkan teknologi depo, serta meningkatkan kapabilitas sumber daya manusia.
                        </p>
                    </div>

                    {{-- I --}}
                    <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle group bs-sm-col-span-2 bs-lg-col-span-2">
                        <div class="w-12 h-12 rounded-3 bg-blue-950 text-white d-flex align-items-center justify-content-center fw-bold fs-4 mb-3">
                            I
                        </div>
                        <h4 class="fs-6 fw-bold text-body">Integrative Ecosystem</h4>
                        <p class="fs-xs text-body-secondary mt-2 lh-lg">
                            Menyatukan rantai nilai transportasi darat, pelayaran laut, kepabeanan, dan pergudangan dalam satu ekosistem logistik yang efisien dan terhubung.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 4. LAYANAN & FASILITAS UNGGULAN DEPO                      --}}
    {{-- ========================================================= --}}
    <section class="py-3 px-3 px-sm-4 px-lg-5 max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-3">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Fasilitas & Kapabilitas</span>
            </div>
            <h2 class="fs-1 fw-bold text-body">
                Layanan & Infrastruktur Depo Terpadu
            </h2>
            <p class="fs-6 text-body-secondary mt-3 fw-normal">
                Fasilitas lengkap dengan dukungan alat berat modern, sistem manajemen pintar, dan penanganan kargo spesialis.
            </p>
        </div>

        {{-- Grid Services --}}
        <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-3 gap-3">
            
            {{-- Service 1: Container Yard --}}
            <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow group d-flex flex-column justify-content-between">
                <div>
                    <div class="h-48 overflow-hidden position-relative bg-dark text-white">
                        <img src="{{ asset('images/home/cy.png') }}" alt="Container Yard Depo PT CSS" class="w-100 h-100 object-cover">
                        <div class="position-absolute top-3 right-3 px-3 py-1 rounded-pill bg-blue-900/80 backdrop-blur-md text-white fs-2xs fw-bold">
                            Blok A - M
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fw-bold mb-3">
                            <i class="fa-solid fa-cubes"></i>
                        </div>
                        <h3 class="fs-5 fw-bold text-body mb-2">Container Yard & Stacking</h3>
                        <p class="fs-xs text-body-secondary lh-lg">
                            Lapangan penumpukan petikemas kapasitas tinggi dengan konstruksi perkerasan beton heavy-duty. Mengakomodasi penataan hingga Tier 5 dengan manajemen slot digital yang tertata rapi.
                        </p>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                    <span>Penumpukan 20ft & 40ft</span>
                    <a href="/block" class="d-flex align-items-center gap-1">Cek Blok Depo &rarr;</a>
                </div>
            </div>

            {{-- Service 2: Stuffing & Stripping --}}
            <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow group d-flex flex-column justify-content-between">
                <div>
                    <div class="h-48 overflow-hidden position-relative bg-dark text-white">
                        <img src="{{ asset('images/home/stuffing-stripping.png') }}" alt="Stuffing & Stripping Kargo" class="w-100 h-100 object-cover">
                        <div class="position-absolute top-3 right-3 px-3 py-1 rounded-pill bg-success text-white backdrop-blur-md fs-2xs fw-bold">
                            Kargo Cepat
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold mb-3">
                            <i class="fa-solid fa-dolly"></i>
                        </div>
                        <h3 class="fs-5 fw-bold text-body mb-2">Stuffing & Stripping Kargo</h3>
                        <p class="fs-xs text-body-secondary lh-lg">
                            Pemuatan dan pembongkaran muatan barang ke dan dari petikemas (Stuffing/Stripping) yang dilakukan oleh tenaga tally berpengalaman, didukung ramp loading dock dan forklift modern.
                        </p>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-success">
                    <span>Export & Import Cargo</span>
                    <a href="/support" class="d-flex align-items-center gap-1">Pelajari Prosedur &rarr;</a>
                </div>
            </div>

            {{-- Service 3: Pergudangan & WMS --}}
            <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow group d-flex flex-column justify-content-between">
                <div>
                    <div class="h-48 overflow-hidden position-relative bg-dark text-white">
                        <img src="{{ asset('images/home/gudang.jpeg') }}" alt="Pergudangan Modern & WMS" class="w-100 h-100 object-cover">
                        <div class="position-absolute top-3 right-3 px-3 py-1 rounded-pill btn-indigo backdrop-blur-md text-white fs-2xs fw-bold">
                            CFS Covered
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold mb-3">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <h3 class="fs-5 fw-bold text-body mb-2">Pergudangan & WMS System</h3>
                        <p class="fs-xs text-body-secondary lh-lg">
                            Fasilitas gudang tertutup (Covered Warehouse / CFS) bebas banjir, aman, dan higienis. Terintegrasi dengan sistem Warehouse Management System (WMS) untuk pelacakan batch dan mutasi stok.
                        </p>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                    <span>Sewa Ruang & Manajemen Stok</span>
                    <a href="/support#hubungi-kami" class="d-flex align-items-center gap-1">Request Penawaran &rarr;</a>
                </div>
            </div>

            {{-- Service 4: LOLO & Heavy Equipment --}}
            <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow group d-flex flex-column justify-content-between">
                <div>
                    <div class="h-48 overflow-hidden position-relative bg-dark text-white">
                        <img src="{{ asset('images/home/Gemini_Generated_Image_1stpmz1stpmz1stp.png') }}" alt="Reach Stacker LOLO" class="w-100 h-100 object-cover">
                        <div class="position-absolute top-3 right-3 px-3 py-1 rounded-pill btn-amber backdrop-blur-md text-white fs-2xs fw-bold">
                            Reach Stacker
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fw-bold mb-3">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                        </div>
                        <h3 class="fs-5 fw-bold text-body mb-2">LOLO (Lift-On / Lift-Off)</h3>
                        <p class="fs-xs text-body-secondary lh-lg">
                            Layanan bongkar muat kontainer dari dan ke atas truk trailer menggunakan armada Reach Stacker (Kalmar, Konecranes) dan Heavy Forklift dengan operator bersertifikasi resmi K3.
                        </p>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-warning">
                    <span>Fast Turnaround Time</span>
                    <span class="text-body-secondary">Gate 24 Jam</span>
                </div>
            </div>

            {{-- Service 5: M&R & Container Washing --}}
            <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow group d-flex flex-column justify-content-between">
                <div>
                    <div class="h-48 overflow-hidden position-relative bg-dark text-white">
                        <img src="{{ asset('images/home/20_feet_1.png') }}" alt="Maintenance & Repair IICL" class="w-100 h-100 object-cover">
                        <div class="position-absolute top-3 right-3 px-3 py-1 rounded-pill bg-info text-white backdrop-blur-md fs-2xs fw-bold">
                            IICL Standard
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-cyan text-info d-flex align-items-center justify-content-center fw-bold mb-3">
                            <i class="fa-solid fa-wrench"></i>
                        </div>
                        <h3 class="fs-5 fw-bold text-body mb-2">Maintenance, Repair & Washing</h3>
                        <p class="fs-xs text-body-secondary lh-lg">
                            Layanan inspeksi struktur kontainer, perbaikan dinding, atap, lantai kayu, perbaikan pintu berstandar IICL, serta fasilitas pencucian kontainer (Water Wash & Chemical Wash).
                        </p>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-info">
                    <span>Kesiapan Kontainer Siap Muat (Cargo Worthy)</span>
                    <span class="text-body-secondary">IICL Certified</span>
                </div>
            </div>

            {{-- Service 6: Smart Gate & Customer Portal --}}
            <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow group d-flex flex-column justify-content-between">
                <div>
                    <div class="h-48 overflow-hidden position-relative p-3 d-flex flex-column justify-content-between text-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="px-2 py-1 rounded-2 bg-body fs-xs fw-bold">Digital Platform</span>
                            <span class="w-2.5 h-2.5 rounded-pill bg-emerald-400 animate-pulse"></span>
                        </div>
                        <div>
                            <div class="fs-xs text-primary fw-medium">Sistem Integrasi</div>
                            <div class="fs-5 fw-bold text-white">CSS Smart Gate & Yard System</div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="w-10 h-10 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fw-bold mb-3">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <h3 class="fs-5 fw-bold text-body mb-2">Smart Gate & Customer Portal</h3>
                        <p class="fs-xs text-body-secondary lh-lg">
                            Pencatatan EIR elektronik otomatis di gate, cetak surat jalan instan, pemantauan stok kontainer real-time, dan integrasi data dengan portal pelanggan untuk transparansi penuh.
                        </p>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs fw-semibold text-indigo">
                    <span>Portal Pelanggan 24/7</span>
                    <a href="/login" class="d-flex align-items-center gap-1">Login Akun &rarr;</a>
                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 5. PERJALANAN & MILESTONE (OUR GROWTH STORY)              --}}
    {{-- ========================================================= --}}
    <section class="py-3 bg-dark text-white position-relative isolate overflow-hidden">
        {{-- Background glow --}}
        <div class="position-absolute -top-40 -left-40 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>
        <div class="position-absolute -bottom-40 -right-40 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>

        <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 position-relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-body text-primary fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-timeline"></i>
                    <span>Jejak Langkah & Perkembangan</span>
                </div>
                <h2 class="fs-1 fw-bold text-white">
                    Perjalanan Menuju Keunggulan Logistik
                </h2>
                <p class="fs-6 text-light mt-3 fw-light">
                    Kilas balik dedikasi, investasi fasilitas, dan digitalisasi berkelanjutan yang kami bangun bersama mitra industri.
                </p>
            </div>

            {{-- Timeline Grid --}}
            <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-4 gap-3">
                
                {{-- Milestone 1 --}}
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-inline-block px-3 py-1 rounded-pill bg-primary text-white text-primary fs-xs fw-bold mb-3">
                            2018
                        </div>
                        <h3 class="fs-5 fw-bold text-white mb-2">Pendirian Depo Pertama</h3>
                        <p class="fs-xs text-light fw-light lh-lg">
                            Memulai perintisan fasilitas depo petikemas di Surabaya guna menjawab tingginya kebutuhan penumpukan kontainer dan perputaran kargo di kawasan Jawa Timur.
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-top border-white/10 fs-2xs text-body-secondary">
                        Inisiasi Operasional & Yard Depo
                    </div>
                </div>

                {{-- Milestone 2 --}}
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-inline-block px-3 py-1 rounded-pill bg-success text-white text-success fs-xs fw-bold mb-3">
                            2020
                        </div>
                        <h3 class="fs-5 fw-bold text-white mb-2">Ekspansi Yard & Alat Berat</h3>
                        <p class="fs-xs text-light fw-light lh-lg">
                            Penambahan armada Reach Stacker baru, perluasan area lapangan penumpukan hingga 13 Blok (Blok A s/d M), serta fasilitas reparasi kontainer (M&R) berstandar IICL.
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-top border-white/10 fs-2xs text-body-secondary">
                        Kapasitas Tembus 10.000+ TEUs
                    </div>
                </div>

                {{-- Milestone 3 --}}
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-inline-block px-3 py-1 rounded-pill btn-indigo text-indigo fs-xs fw-bold mb-3">
                            2023
                        </div>
                        <h3 class="fs-5 fw-bold text-white mb-2">Digitalisasi Smart Yard & Gate</h3>
                        <p class="fs-xs text-light fw-light lh-lg">
                            Implementasi sistem manajemen depo real-time, pencatatan EIR elektronik, integrasi modul pergudangan WMS, dan peluncuran portal pelanggan digital terpusat.
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-top border-white/10 fs-2xs text-body-secondary">
                        Modern Smart Gate & AI Assistant
                    </div>
                </div>

                {{-- Milestone 4 --}}
                <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/10 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-inline-block px-3 py-1 rounded-pill btn-amber text-warning fs-xs fw-bold mb-3">
                            2026+
                        </div>
                        <h3 class="fs-5 fw-bold text-white mb-2">Inisiatif Logistik Hijau & Masa Depan</h3>
                        <p class="fs-xs text-light fw-light lh-lg">
                            Mengembangkan program depo ramah lingkungan (Green Logistics), optimasi pergerakan kontainer berbasis AI, serta perluasan kemitraan pelayaran nasional dan global.
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-top border-white/10 fs-2xs text-body-secondary">
                        Sinergi Berkelanjutan Masa Depan
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 6. STANDAR MUTU, K3 & SERTIFIKASI                          --}}
    {{-- ========================================================= --}}
    <section class="py-3 bg-body">
        <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5">
            <div class="text-center max-w-3xl mx-auto mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-emerald text-success fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-certificate"></i>
                    <span>Kepatuhan & Sertifikasi Mutu</span>
                </div>
                <h2 class="fs-1 fw-bold text-body">
                    Komitmen pada Standar Internasional & Keselamatan
                </h2>
                <p class="fs-6 text-body-secondary mt-3 fw-normal">
                    Seluruh proses operasional dan pemeliharaan mengacu pada standar tata kelola mutu, keselamatan kerja, dan perlindungan lingkungan terbaik.
                </p>
            </div>

            <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-4 gap-3">
                
                {{-- Cert 1 --}}
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle text-center d-flex flex-column align-items-center">
                    <div class="w-14 h-14 rounded-4 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-3 fw-bold mb-3 shadow-sm">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <h4 class="fs-6 fw-bold text-body">ISO 9001:2015</h4>
                    <span class="fs-xs fw-semibold text-primary mb-2">Quality Management System</span>
                    <p class="fs-xs text-body-secondary lh-lg">
                        Sistem manajemen mutu layanan operasional depo petikemas dan pergudangan yang konsisten dan terukur.
                    </p>
                </div>

                {{-- Cert 2 --}}
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle text-center d-flex flex-column align-items-center">
                    <div class="w-14 h-14 rounded-4 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-3 fw-bold mb-3 shadow-sm">
                        <i class="fa-solid fa-helmet-safety"></i>
                    </div>
                    <h4 class="fs-6 fw-bold text-body">ISO 45001:2018</h4>
                    <span class="fs-xs fw-semibold text-success mb-2">Occupational Health & Safety (K3)</span>
                    <p class="fs-xs text-body-secondary lh-lg">
                        Penerapan protokol Keselamatan dan Kesehatan Kerja (K3) ketat untuk mencapai target Zero Accident.
                    </p>
                </div>

                {{-- Cert 3 --}}
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle text-center d-flex flex-column align-items-center">
                    <div class="w-14 h-14 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-3 fw-bold mb-3 shadow-sm">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <h4 class="fs-6 fw-bold text-body">ISO 14001:2015</h4>
                    <span class="fs-xs fw-semibold text-indigo mb-2">Environmental Management</span>
                    <p class="fs-xs text-body-secondary lh-lg">
                        Pengelolaan limbah pencucian kontainer dan tata lingkungan depo yang bertanggung jawab dan ramah lingkungan.
                    </p>
                </div>

                {{-- Cert 4 --}}
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle text-center d-flex flex-column align-items-center">
                    <div class="w-14 h-14 rounded-4 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-3 fw-bold mb-3 shadow-sm">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <h4 class="fs-6 fw-bold text-body">IICL Guidelines</h4>
                    <span class="fs-xs fw-semibold text-warning mb-2">Container Inspection & Repair</span>
                    <p class="fs-xs text-body-secondary lh-lg">
                        Standar internasional Institute of International Container Lessors untuk evaluasi kelaikan kontainer kargo.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 7. STRUKTUR MANAJEMEN & TIM OPERASIONAL                   --}}
    {{-- ========================================================= --}}
    <section class="py-3 bg-body-tertiary border-top border-secondary-subtle">
        <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5">
            <div class="text-center max-w-3xl mx-auto mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Kepemimpinan & Profesionalisme</span>
                </div>
                <h2 class="fs-1 fw-bold text-body">
                    Struktur Manajemen & Pengelola Depo
                </h2>
                <p class="fs-6 text-body-secondary mt-3 fw-normal">
                    Dipimpin oleh para profesional berpengalaman dengan dedikasi tinggi dalam manajemen logistik maritim, rantai pasok, dan teknologi pelabuhan.
                </p>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                
                {{-- Team 1: Direktur Operasional --}}
                <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow-sm group">
                    <div class="h-64 bg-body-secondary overflow-hidden position-relative">
                        <img src="{{ asset('images/person/i-kadek-kertha-laksana.jpeg') }}" alt="Direktur Operasional" class="w-100 h-100 object-cover">
                        <div class="position-absolute inset-0"></div>
                        <div class="position-absolute bottom-3 left-3 right-3 text-white">
                            <span class="px-2 py-1 rounded-2 bg-primary text-white fs-2xs fw-bold text-uppercase">Direksi</span>
                            <h4 class="fs-6 fw-bold text-white mt-1">I Kadek Kertha Laksana</h4>
                            <p class="fs-xs text-light">Direktur Utama & Operasional</p>
                        </div>
                    </div>
                    <div class="p-3">
                        <p class="fs-xs text-body-secondary lh-lg">
                            Berpengalaman lebih dari 20 tahun dalam memimpin operasional kepelabuhanan, logistik multimoda, dan manajemen depo petikemas nasional.
                        </p>
                        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>Strategic Operations</span>
                            <span class="text-indigo fw-semibold">Surabaya Head Office</span>
                        </div>
                    </div>
                </div>

                {{-- Team 2: GM Yard & Heavy Equipment --}}
                <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow-sm group">
                    <div class="h-64 bg-dark text-white overflow-hidden position-relative">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="GM Yard & Equipment" class="w-100 h-100 object-cover">
                        <div class="position-absolute inset-0"></div>
                        <div class="position-absolute bottom-3 left-3 right-3 text-white">
                            <span class="px-2 py-1 rounded-2 bg-success text-white fs-2xs fw-bold text-uppercase">Operasional</span>
                            <h4 class="fs-6 fw-bold text-white mt-1">Budi Santoso, S.T.</h4>
                            <p class="fs-xs text-light">General Manager Yard & Gate</p>
                        </div>
                    </div>
                    <div class="p-3">
                        <p class="fs-xs text-body-secondary lh-lg">
                            Membawahi alur operasional gate 24 jam, pemeliharaan armada Reach Stacker, serta optimasi perputaran kontainer di Blok A - M.
                        </p>
                        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>Yard & LOLO Specialist</span>
                            <span class="text-success fw-semibold">24/7 Gate Readiness</span>
                        </div>
                    </div>
                </div>

                {{-- Team 3: Head of IT & Digital Systems --}}
                <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow-sm group">
                    <div class="h-64 bg-dark text-white overflow-hidden position-relative">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Head of IT Systems" class="w-100 h-100 object-cover">
                        <div class="position-absolute inset-0"></div>
                        <div class="position-absolute bottom-3 left-3 right-3 text-white">
                            <span class="px-2 py-1 rounded-2 btn-indigo fs-2xs fw-bold text-uppercase">Teknologi</span>
                            <h4 class="fs-6 fw-bold text-white mt-1">Siti Rahmawati, M.Kom.</h4>
                            <p class="fs-xs text-light">Head of IT & Digital Systems</p>
                        </div>
                    </div>
                    <div class="p-3">
                        <p class="fs-xs text-body-secondary lh-lg">
                            Memimpin arsitektur sistem Smart Gate, integrasi WMS, pelacakan digital EIR, serta infrastruktur keamanan data pelanggan.
                        </p>
                        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>Smart Yard Architect</span>
                            <span class="text-indigo fw-semibold">Digital Logistics</span>
                        </div>
                    </div>
                </div>

                {{-- Team 4: Manager QHSE & Customer Care --}}
                <div class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow-sm group">
                    <div class="h-64 bg-dark text-white overflow-hidden position-relative">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Manager QHSE & Customer Care" class="w-100 h-100 object-cover">
                        <div class="position-absolute inset-0"></div>
                        <div class="position-absolute bottom-3 left-3 right-3 text-white">
                            <span class="px-2 py-1 rounded-2 btn-amber fs-2xs fw-bold text-uppercase">QHSE & Layanan</span>
                            <h4 class="fs-6 fw-bold text-white mt-1">Hendra Wijaya, S.E.</h4>
                            <p class="fs-xs text-light">Manager QHSE & Customer Care</p>
                        </div>
                    </div>
                    <div class="p-3">
                        <p class="fs-xs text-body-secondary lh-lg">
                            Memastikan kepatuhan keselamatan kerja (K3), standar perbaikan IICL, serta kepuasan pelanggan dan penanganan klaim kargo.
                        </p>
                        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                            <span>K3 & Customer Service</span>
                            <span class="text-warning fw-semibold">IICL Certified</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 8. LOKASI STRATEGIS & HUBUNGAN OPERASIONAL                --}}
    {{-- ========================================================= --}}
    <section class="py-3 bg-body">
        <div class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5">
            <div class="rounded-4 text-white p-3 p-sm-5 shadow-lg overflow-hidden position-relative">
                
                {{-- Decorative circles --}}
                <div class="position-absolute top-0 end-0 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>

                <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 align-items-center position-relative z-10">
                    
                    {{-- Left Details --}}
                    <div class="bs-lg-col-span-6 bs-stack-4">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-body text-primary fs-xs fw-bold text-uppercase">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <span>Kantor Pusat & Depo</span>
                        </div>
                        <h3 class="fs-2 fw-bold text-white lh-sm">
                            Lokasi Strategis Surabaya — Akses Prima Jalur Maritim
                        </h3>
                        <p class="fs-sm text-light fw-light lh-lg">
                            Berlokasi di kawasan sentral logistik Surabaya, depo kami memberikan keuntungan kemudahan akses ke jalan tol arteri, pelabuhan peti kemas, serta pusat pergudangan industri.
                        </p>

                        <div class="bs-stack-3 pt-2">
                            <div class="d-flex align-items-start gap-3">
                                <div class="w-8 h-8 rounded-3 bg-body text-primary d-flex align-items-center justify-content-center flex-shrink-0 fs-sm">
                                    <i class="fa-solid fa-building"></i>
                                </div>
                                <div class="fs-xs">
                                    <strong class="text-white d-block fw-semibold">Cipta Sinergi Sejahtera Group</strong>
                                    <span class="text-light">Jalan Jemur Andayani XVIII No. 28, Surabaya, Jawa Timur 60237</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="w-8 h-8 rounded-3 bg-body text-primary d-flex align-items-center justify-content-center flex-shrink-0 fs-sm">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="fs-xs">
                                    <strong class="text-white d-block fw-semibold">Hotline Telepon & CS</strong>
                                    <span class="text-light">(031) 3337 1000 / (031) 293 1000 • WA: +62 812-3456-7890</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="w-8 h-8 rounded-3 bg-body text-primary d-flex align-items-center justify-content-center flex-shrink-0 fs-sm">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="fs-xs">
                                    <strong class="text-white d-block fw-semibold">Email Korespondensi Bisnis</strong>
                                    <span class="text-light">support@css-depo.co.id • info@cssgroup.co.id</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="w-8 h-8 rounded-3 bg-body text-success d-flex align-items-center justify-content-center flex-shrink-0 fs-sm">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div class="fs-xs">
                                    <strong class="text-white d-block fw-semibold">Waktu Operasional Gate Depo</strong>
                                    <span class="text-success fw-bold">24 Jam Non-Stop (Senin s/d Minggu)</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 d-flex flex-wrap gap-3">
                            <a href="https://maps.google.com/?q=Jalan+Jemur+Andayani+XVIII+No.+28+Surabaya" target="_blank" class="px-3 py-2 bg-primary text-white text-body fw-bold fs-xs rounded-3 d-flex align-items-center gap-2 shadow-sm">
                                <i class="fa-solid fa-diamond-turn-right"></i>
                                <span>Buka Petunjuk Arah Google Maps</span>
                            </a>
                            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20PT%20CSS,%20saya%20ingin%20berkonsultasi%20layanan%20depo" target="_blank" class="px-3 py-2 bg-success text-white fw-bold fs-xs rounded-3 d-flex align-items-center gap-2 shadow-sm">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>WhatsApp CS 24 Jam</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right Interactive Map / Visual Hub --}}
                    <div class="bs-lg-col-span-6">
                        <div class="bg-body backdrop-blur-md rounded-4 p-3 border border-white/20">
                            {{-- Interactive map container iframe --}}
                            <div class="w-100 h-80 rounded-3 overflow-hidden shadow-inner position-relative bg-dark text-white">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.3486000000003!2d112.748!3d-7.314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb2100000001%3A0x1000000000000000!2sJl.+Jemur+Andayani+XVIII+No.28%2C+Siwalankerto%2C+Kec.+Wonocolo%2C+Surabaya%2C+Jawa+Timur!5e0!3m2!1sid!2sid!4v1650000000000!5m2!1sid!2sid" 
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade"
                                    class="filter contrast-105">
                                </iframe>
                            </div>
                            <div class="mt-3 d-flex align-items-center justify-content-between fs-2xs text-light px-1">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="w-2 h-2 rounded-pill bg-emerald-400"></span>
                                    Area Depo & Kantor Siap Melayani
                                </span>
                                <span>Surabaya Port Logistics Corridor</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 9. CALL TO ACTION (CTA BANNER)                            --}}
    {{-- ========================================================= --}}
    <section class="py-3 bg-body-tertiary border-top border-secondary-subtle">
        <div class="max-w-5xl mx-auto px-3 px-sm-4 px-lg-5 text-center">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill surface-soft-cyan text-indigo fs-xs fw-bold text-uppercase mb-3">
                <span>Siap Bermitra Bersama PT CSS?</span>
            </div>
            <h2 class="fs-3 fs-1 fw-bold text-body">
                Optimalkan Efisiensi Depo & Logistik Petikemas Anda Sekarang
            </h2>
            <p class="fs-sm fs-6 text-body-secondary mt-3 max-w-2xl mx-auto fw-normal">
                Konsultasikan kebutuhan penumpukan kontainer, kontrak volume khusus, layanan stuffing/stripping, atau integrasi sistem WMS bersama tim kami.
            </p>

            <div class="mt-3 d-flex flex-wrap align-items-center justify-content-center gap-3">
                <a href="/support#hubungi-kami" class="px-3 py-3 bg-[#1b3a82] text-white fw-bold fs-sm rounded-3 shadow-lg shadow-blue-900/20 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Permintaan Kerjasama</span>
                </a>
                <a href="/block" class="px-3 py-3 bg-body text-body fw-bold fs-sm rounded-3 border border-secondary-subtle shadow-sm d-flex align-items-center gap-2">
                    <i class="fa-solid fa-cubes text-indigo"></i>
                    <span>Eksplorasi Denah Blok Depo</span>
                </a>
                <a href="/news" class="px-3 py-3 bg-body text-body fw-bold fs-sm rounded-3 border border-secondary-subtle shadow-sm d-flex align-items-center gap-2">
                    <i class="fa-solid fa-newspaper text-primary"></i>
                    <span>Baca Berita & Pengumuman</span>
                </a>
            </div>
        </div>
    </section>

</div>

<script>
function aboutPage() {
    return {
        init() {
            // Smooth scroll anchor support
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (href !== '#') {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
        }
    };
}
</script>
@endsection
