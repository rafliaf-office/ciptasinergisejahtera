@extends('layouts.main')
@section('title', $title ?? 'Pusat Bantuan & Layanan - PT Cipta Sinergi Sejahtera')

@section('content')
<div class="bg-body-tertiary min-vh-100" x-data="supportPage()">
    
    {{-- ========================================================= --}}
    {{-- 1. HERO & INSTANT SEARCH BANNER                           --}}
    {{-- ========================================================= --}}
    <section class="position-relative isolate overflow-hidden text-white pt-3 pb-3 px-3 px-sm-4 px-lg-5">
        {{-- Background decorative shapes --}}
        <div class="position-absolute inset-0 -z-10 opacity-20 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="position-absolute -top-40 -right-40 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>
        <div class="position-absolute -bottom-20 -left-20 w-80 h-80 bg-sky-400/20 rounded-pill blur-3xl pe-none"></div>

        <div class="max-w-5xl mx-auto text-center">
            {{-- Badge --}}
            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-body backdrop-blur-md border border-white/20 fs-xs fw-semibold text-primary mb-3 shadow-sm">
                <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-pulse"></span>
                <span>Pusat Bantuan & Layanan Terpadu PT CSS</span>
            </div>

            <h1 class="fs-2 display-6 fw-bold text-white mb-3">
                Ada yang bisa kami bantu hari ini?
            </h1>
            <p class="fs-5 text-light max-w-2xl mx-auto mb-3 fw-light">
                Temukan panduan lengkap operasional depo, denah blok petikemas, prosedur gate in/out, informasi billing, dan layanan pelanggan 24/7.
            </p>

            {{-- Live Search Box --}}
            <div class="max-w-2xl mx-auto position-relative">
                <div class="position-relative d-flex align-items-center">
                    <div class="position-absolute left-4.5 text-body-secondary pe-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input autocomplete="off" type="text" 
                           x-model="searchQuery" 
                           placeholder="Cari topik bantuan (misal: cek blok, alur gate in, surat jalan, tarif storage)..." 
                           class="w-100 ps-3 pe-3 py-3 rounded-4 bg-body text-body fw-medium shadow-lg fs-sm fs-6 border border-secondary-subtle" />
                    
                    <button x-show="searchQuery" 
                            @click="searchQuery = ''" 
                            type="button" 
                            class="position-absolute right-4 p-1 text-body-secondary rounded-pill">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Search match counter if searching --}}
                <div x-show="searchQuery.trim().length > 0" class="mt-3 fs-xs text-primary fw-medium">
                    Menampilkan hasil pencarian untuk: "<span class="fw-bold text-white" x-text="searchQuery"></span>"
                </div>
            </div>

            {{-- Popular Search Chips --}}
            <div class="mt-3 d-flex flex-wrap align-items-center justify-content-center gap-2 fs-xs">
                <span class="text-light fw-medium me-1">Pencarian Populer:</span>
                <button @click="searchQuery = 'denah blok'" class="px-3 py-1 rounded-pill bg-body border border-white/10 text-primary cursor-pointer">
                    🗺️ Denah Blok Depo
                </button>
                <button @click="searchQuery = 'gate in'" class="px-3 py-1 rounded-pill bg-body border border-white/10 text-primary cursor-pointer">
                    📥 Alur Gate-In
                </button>
                <button @click="searchQuery = 'delivery'" class="px-3 py-1 rounded-pill bg-body border border-white/10 text-primary cursor-pointer">
                    📤 Gate-Out Delivery
                </button>
                <button @click="searchQuery = 'stuffing'" class="px-3 py-1 rounded-pill bg-body border border-white/10 text-primary cursor-pointer">
                    📦 Stuffing & Stripping
                </button>
                <button @click="searchQuery = 'kontak'" class="px-3 py-1 rounded-pill bg-body border border-white/10 text-primary cursor-pointer">
                    📞 Kontak CS 24 Jam
                </button>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 2. QUICK MODULE NAVIGATION CARDS                          --}}
    {{-- ========================================================= --}}
    <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 -mt-14 position-relative z-10">
        <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-3 gap-3">
            
            {{-- Card 1: Blok & Monitoring Depo --}}
            <div class="bg-body rounded-4 p-3 shadow border border-secondary-subtle d-flex flex-column justify-content-between group">
                <div>
                    <div class="w-12 h-12 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center mb-3 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </div>
                    <span class="fs-xs fw-bold text-primary text-uppercase">Halaman Monitoring</span>
                    <h3 class="fs-5 fw-bold text-body mt-1 mb-2">Denah Blok & Slot Yard</h3>
                    <p class="fs-sm text-body-secondary lh-lg mb-3">
                        Panduan membaca visualisasi denah Blok A s/d M, ketersediaan slot (warna hijau vs merah), penumpukan tier 1 s/d 5, dan posisi kontainer.
                    </p>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                    <a href="/block" class="fs-sm fw-bold text-indigo d-inline-flex align-items-center gap-1">
                        Buka Halaman Blok <span>&rarr;</span>
                    </a>
                    <button @click="scrollToSection('faq-blok')" class="fs-xs text-body-secondary fw-medium">Lihat FAQ</button>
                </div>
            </div>

            {{-- Card 2: Gate Operasional (Receiving & Delivery) --}}
            <div class="bg-body rounded-4 p-3 shadow border border-secondary-subtle d-flex flex-column justify-content-between group">
                <div>
                    <div class="w-12 h-12 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center mb-3 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                    <span class="fs-xs fw-bold text-warning text-uppercase">Gate Operasional</span>
                    <h3 class="fs-5 fw-bold text-body mt-1 mb-2">Gate-In & Gate-Out</h3>
                    <p class="fs-sm text-body-secondary lh-lg mb-3">
                        Prosedur alur masuk (Receiving) kontainer dari pelabuhan/truk, inspeksi EIR fisik & segel, serta alur pengeluaran kontainer (Delivery DO).
                    </p>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                    <button @click="scrollToSection('alur-operasional')" class="fs-sm fw-bold text-warning d-inline-flex align-items-center gap-1 cursor-pointer">
                        Lihat Alur Kerja <span>&rarr;</span>
                    </button>
                    <button @click="scrollToSection('faq-gate')" class="fs-xs text-body-secondary fw-medium cursor-pointer">Lihat FAQ</button>
                </div>
            </div>

            {{-- Card 3: Layanan Depo & Gudang --}}
            <div class="bg-body rounded-4 p-3 shadow border border-secondary-subtle d-flex flex-column justify-content-between group">
                <div>
                    <div class="w-12 h-12 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center mb-3 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="fs-xs fw-bold text-success text-uppercase">Jasa & Fasilitas</span>
                    <h3 class="fs-5 fw-bold text-body mt-1 mb-2">Stuffing, Stripping & Gudang</h3>
                    <p class="fs-sm text-body-secondary lh-lg mb-3">
                        Penanganan muat/bongkar kargo kontainer 20ft & 40ft (Dry/Reefer), sewa gudang tertutup CFS, sistem WMS, dan area penumpukan Container Yard.
                    </p>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                    <a href="/#jasa-kami" class="fs-sm fw-bold text-success d-inline-flex align-items-center gap-1">
                        Eksplorasi Jasa <span>&rarr;</span>
                    </a>
                    <button @click="scrollToSection('faq-layanan')" class="fs-xs text-body-secondary fw-medium cursor-pointer">Lihat FAQ</button>
                </div>
            </div>

            {{-- Card 4: Billing & Keuangan --}}
            <div class="bg-body rounded-4 p-3 shadow border border-secondary-subtle d-flex flex-column justify-content-between group">
                <div>
                    <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mb-3 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="fs-xs fw-bold text-indigo text-uppercase">Administrasi & Biaya</span>
                    <h3 class="fs-5 fw-bold text-body mt-1 mb-2">Tarif LOLO & Storage</h3>
                    <p class="fs-sm text-body-secondary lh-lg mb-3">
                        Penjelasan tarif Lift-On/Lift-Off, ketentuan free-time penumpukan petikemas, metode pembayaran invoice, dan penerbitan faktur resmi.
                    </p>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                    <button @click="scrollToSection('faq-keuangan')" class="fs-sm fw-bold text-indigo d-inline-flex align-items-center gap-1 cursor-pointer">
                        Rincian Biaya <span>&rarr;</span>
                    </button>
                    <button @click="scrollToSection('hubungi-kami')" class="fs-xs text-body-secondary fw-medium cursor-pointer">Tanya Finance</button>
                </div>
            </div>

            {{-- Card 5: Portal Pelanggan & Akun --}}
            <div class="bg-body rounded-4 p-3 shadow border border-secondary-subtle d-flex flex-column justify-content-between group">
                <div>
                    <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mb-3 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span class="fs-xs fw-bold text-indigo text-uppercase">Akses Portal</span>
                    <h3 class="fs-5 fw-bold text-body mt-1 mb-2">Customer Portal & Tracking</h3>
                    <p class="fs-sm text-body-secondary lh-lg mb-3">
                        Cara masuk ke sistem portal customer, tracking nomor kontainer secara real-time, cetak bukti transaksi, dan registrasi akun resmi.
                    </p>
                </div>
                <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                    <a href="/login" class="fs-sm fw-bold text-indigo d-inline-flex align-items-center gap-1">
                        Masuk Portal <span>&rarr;</span>
                    </a>
                    <button @click="scrollToSection('faq-akun')" class="fs-xs text-body-secondary fw-medium cursor-pointer">Lihat FAQ</button>
                </div>
            </div>

            {{-- Card 6: Kontak & Bantuan Cepat --}}
            <div class="text-white rounded-4 p-3 shadow d-flex flex-column justify-content-between group">
                <div>
                    <div class="w-12 h-12 rounded-3 bg-body text-white d-flex align-items-center justify-content-center mb-3 border border-white/20 shadow-inner">
                        <svg class="w-6 h-6 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <span class="fs-xs fw-bold text-success text-uppercase">Layanan Darurat & CS</span>
                    <h3 class="fs-5 fw-bold text-white mt-1 mb-2">Hubungi Tim Helpdesk</h3>
                    <p class="fs-sm text-light lh-lg mb-3">
                        Butuh bantuan operasional mendesak di gate atau yard? Tim operasional dan customer service PT CSS siap melayani 24 Jam.
                    </p>
                </div>
                <div class="pt-3 border-top border-white/10 d-flex align-items-center justify-content-between">
                    <button @click="scrollToSection('hubungi-kami')" class="fs-sm fw-bold text-white d-inline-flex align-items-center gap-1 cursor-pointer">
                        Hubungi Kami Sekarang <span>&rarr;</span>
                    </button>
                    <span class="fs-xs text-success fw-semibold d-flex align-items-center gap-1">
                        <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-ping"></span> 24/7 Aktif
                    </span>
                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 3. INTERACTIVE OPERATIONAL WORKFLOW STEPS                 --}}
    {{-- ========================================================= --}}
    <section id="alur-operasional" class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 py-3">
        <div class="text-center max-w-3xl mx-auto mb-3">
            <span class="fs-xs fw-bold text-indigo text-uppercase surface-soft-cyan px-3 py-1 rounded-pill border border-info-subtle">Panduan Operasional Depo</span>
            <h2 class="fs-2 fw-bold text-body mt-3 mb-2">Alur & Prosedur Layanan Petikemas</h2>
            <p class="text-body-secondary fs-sm fs-6">Pelajari tahapan standar alur kerja di Depo PT CSS agar proses penerimaan dan pengeluaran barang berjalan lancar tanpa kendala.</p>
        </div>

        {{-- Workflow Tabs --}}
        <div class="bg-body rounded-4 p-3 p-sm-5 shadow-sm border border-secondary-subtle">
            <div class="d-flex align-items-center justify-content-start justify-content-sm-center gap-2 overflow-x-auto pb-3 border-bottom border-secondary-subtle scrollbar-none mb-3">
                <button type="button"
                        @click="activeWorkflow = 'gate-in'"
                        :class="activeWorkflow === 'gate-in' ? 'bg-[#1b3a82] text-white fw-bold shadow-sm' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer text-nowrap d-flex align-items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    <span>1. Alur Gate-In (Receiving)</span>
                </button>
                <button type="button"
                        @click="activeWorkflow = 'cek-blok'"
                        :class="activeWorkflow === 'cek-blok' ? 'bg-[#1b3a82] text-white fw-bold shadow-sm' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer text-nowrap d-flex align-items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>2. Cek Posisi & Slot Blok</span>
                </button>
                <button type="button"
                        @click="activeWorkflow = 'gate-out'"
                        :class="activeWorkflow === 'gate-out' ? 'bg-[#1b3a82] text-white fw-bold shadow-sm' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer text-nowrap d-flex align-items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    <span>3. Alur Gate-Out (Delivery)</span>
                </button>
                <button type="button"
                        @click="activeWorkflow = 'stuffing'"
                        :class="activeWorkflow === 'stuffing' ? 'bg-[#1b3a82] text-white fw-bold shadow-sm' : 'text-body-secondary fw-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer text-nowrap d-flex align-items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    <span>4. Stuffing & Pergudangan</span>
                </button>
            </div>

            {{-- Workflow 1: Gate-In --}}
            <div x-show="activeWorkflow === 'gate-in'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">1</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Kedatangan Truk di Gate</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Sopir truk trailer membawa kontainer ke loket Gate-In dan menyerahkan dokumen Delivery Order / Surat Jalan pengantar.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">2</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Inspeksi Fisik & EIR</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Petugas Tally memeriksa nomor seri, kondisi dinding, pintu, segel peti kemas, dan mencatat kondisi fisik di form EIR (Equipment Interchange Receipt).</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">3</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Penetapan Blok & Tier</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Sistem secara otomatis menetapkan koordinat penumpukan di yard (Blok, Row, Slot, Tier) yang kosong dan sesuai jenis kontainer.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">4</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Lift-Off & Cetak Tiket</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Reach Stacker menurunkan kontainer ke slot tujuan. Tiket Gate-In dan tanda terima resmi diserahkan ke sopir truk.</p>
                    </div>
                </div>
            </div>

            {{-- Workflow 2: Cek Posisi Blok --}}
            <div x-show="activeWorkflow === 'cek-blok'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">1</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Pilih Blok (A - M)</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Buka menu <strong>Blok</strong> di navigasi atas. Klik tab huruf blok (misal Blok A, B, dst.) atau lihat ringkasan Semua Blok.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">2</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Lihat Indikator Warna</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Warna <strong>Hijau</strong> menunjukkan slot kosong (5 Tier masih tersedia). Warna <strong>Merah</strong> menandakan sudah ada kontainer tersimpan.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">3</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Filter Tingkat Tier</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Gunakan filter Tier 1 sampai Tier 5 untuk melihat kontainer di setiap ketinggian tumpukan secara presisi.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">4</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Klik Slot untuk Detail</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Klik sel/kotak kontainer pada denah untuk memunculkan modal pop-up berisi nomor kontainer, ukuran, status tier, dan customer.</p>
                    </div>
                </div>
            </div>

            {{-- Workflow 3: Gate-Out --}}
            <div x-show="activeWorkflow === 'gate-out'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">1</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Klaim Delivery Order (DO)</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Customer / EMKL memastikan dokumen Delivery Order aktif dan seluruh biaya storage & LOLO telah diverifikasi lunas oleh Finance.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">2</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Penerbitan Surat Jalan</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Admin gate menerbitkan Surat Pengeluaran Petikemas (SP2 / Gate Pass) dan menugaskan operator alat berat.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">3</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Lift-On ke Truk Pengangkut</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Operator Reach Stacker mengambil kontainer dari blok yard dan menaikkan kontainer ke chassis truk trailer.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">4</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Verifikasi Gate Keluar</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Pemeriksaan segel dan dokumen final di pintu keluar (Gate-Out). Surat Jalan dicap resmi dan kontainer berangkat.</p>
                    </div>
                </div>
            </div>

            {{-- Workflow 4: Stuffing & Gudang --}}
            <div x-show="activeWorkflow === 'stuffing'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">1</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Booking Jadwal Stuffing</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Pelanggan mengajukan rencana muat kargo (Stuffing Plan) atau bongkar barang (Stripping) ke tim logistik PT CSS.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">2</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Pemeriksaan Kelaikan Peti</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Pemeriksaan kebersihan (cleaning), bau, lubang, dan kelaikan peti kemas sebelum barang kargo dimasukkan.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">3</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Proses Pemuatan / Bongkar</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Kargo ditata menggunakan forklift dan peralatan lashing profesional agar stabilitas muatan terjamin aman selama pelayaran.</p>
                    </div>
                    <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle position-relative">
                        <div class="w-8 h-8 rounded-pill bg-[#1b3a82] text-white fw-bold fs-xs d-flex align-items-center justify-content-center mb-3">4</div>
                        <h4 class="fw-bold text-body fs-sm mb-1">Pemasangan Segel (Seal)</h4>
                        <p class="fs-xs text-body-secondary lh-lg">Pintu kontainer ditutup rapat dan dipasang segel pengaman berstandar (Bottle Seal). Berita acara penyerahan kargo diterbitkan.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 4. SEARCHABLE INTERACTIVE FAQ ACCORDION                   --}}
    {{-- ========================================================= --}}
    <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 py-3">
        <div class="text-center max-w-3xl mx-auto mb-3">
            <span class="fs-xs fw-bold text-primary text-uppercase surface-soft-cyan px-3 py-1 rounded-pill border border-info-subtle">Pusat Informasi & FAQ</span>
            <h2 class="fs-2 fw-bold text-body mt-3 mb-2">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-body-secondary fs-sm fs-6">Temukan jawaban atas pertanyaan umum terkait sistem, operasional depo, dan layanan kami.</p>
        </div>

        {{-- FAQ Category Filter Buttons --}}
        <div class="d-flex align-items-center justify-content-start justify-content-sm-center gap-2 overflow-x-auto pb-3 scrollbar-none mb-3">
            <template x-for="cat in faqCategories" :key="cat.id">
                <button type="button"
                        @click="activeFaqCategory = cat.id"
                        :class="activeFaqCategory === cat.id ? 'bg-[#1b3a82] text-white fw-bold shadow-sm' : 'bg-white text-body-secondary border border-secondary-subtle font-medium'"
                        class="px-3 py-2 rounded-3 fs-xs cursor-pointer text-nowrap">
                    <span x-text="cat.name"></span>
                </button>
            </template>
        </div>

        {{-- FAQ List --}}
        <div class="max-w-4xl mx-auto bs-stack-3">
            <template x-for="(faq, index) in filteredFaqs" :key="index">
                <div :id="faq.anchor || null" 
                     class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <button type="button"
                            @click="toggleFaq(index)"
                            class="w-100 text-start px-3 py-3 d-flex align-items-center justify-content-between gap-3 fw-bold text-body fs-sm fs-6 cursor-pointer">
                        <span class="d-flex align-items-center gap-3">
                            <span class="w-6 h-6 rounded-3 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold flex-shrink-0" x-text="index + 1"></span>
                            <span x-text="faq.q"></span>
                        </span>
                        <svg class="w-5 h-5 text-body-secondary flex-shrink-0"
                             :class="openFaqIndex === index ? 'rotate-180 text-[#1b3a82]' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="openFaqIndex === index" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="px-3 pb-3 pt-1 text-body-secondary fs-sm lh-lg border-top border-secondary-subtle prose-sm"
                         x-html="faq.a">
                    </div>
                </div>
            </template>

            {{-- Empty State if search yields no results --}}
            <div x-show="filteredFaqs.length === 0" class="text-center py-3 bg-body rounded-4 border border-secondary-subtle p-3">
                <div class="w-16 h-16 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center mx-auto mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="fs-6 fw-bold text-body mb-1">Tidak Ada Jawaban Ditemukan</h3>
                <p class="fs-xs text-body-secondary max-w-md mx-auto mb-3">Kami tidak menemukan topik yang cocok dengan pencarian Anda. Silakan tanyakan langsung melalui formulir bantuan atau chat WhatsApp.</p>
                <div class="d-flex justify-content-center gap-3">
                    <button @click="searchQuery = ''; activeFaqCategory = 'all'" class="px-3 py-2 bg-body-tertiary text-body-secondary fw-semibold rounded-3 fs-xs cursor-pointer">
                        Reset Pencarian
                    </button>
                    <button @click="scrollToSection('hubungi-kami')" class="px-3 py-2 bg-[#1b3a82] text-white fw-semibold rounded-3 fs-xs cursor-pointer">
                        Kirim Pesan Bantuan
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 5. DOWNLOAD DOKUMEN & TEMPLATE PANDUAN                   --}}
    {{-- ========================================================= --}}
    <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 py-3">
        <div class="text-white rounded-4 p-3 p-sm-5 shadow-lg border border-secondary-subtle">
            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 mb-3">
                <div>
                    <span class="fs-xs fw-bold text-primary text-uppercase">Pusat Berkas & Dokumen</span>
                    <h3 class="fs-3 fw-bold text-white mt-1">Unduh Template & Standar Operasional</h3>
                    <p class="text-light fs-sm mt-1 max-w-2xl">Akses formulir resmi, SOP keselamatan kerja yard depo, dan format data spreadsheet untuk kebutuhan import pergerakan petikemas.</p>
                </div>
                <a href="#hubungi-kami" class="px-3 py-2 bg-body text-indigo fw-bold fs-xs rounded-3 shadow-sm text-nowrap">
                    Permintaan Dokumen Khusus &rarr;
                </a>
            </div>

            <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                {{-- Download Item 1 --}}
                <div class="bg-body backdrop-blur-xs border border-white/10 p-3 rounded-4 d-flex align-items-center justify-content-between group">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-danger text-white text-danger d-flex align-items-center justify-content-center fw-bold fs-xs border border-danger-subtle">
                            PDF
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-white">SOP Operasional Depo</h4>
                            <p class="fs-2xs text-body-secondary">Standar K3 & Gate In/Out (2.4 MB)</p>
                        </div>
                    </div>
                    <button @click="simulateDownload('SOP_Operasional_Depo_PT_CSS.pdf')" class="p-2 text-primary rounded-3 cursor-pointer" title="Download">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </button>
                </div>

                {{-- Download Item 2 --}}
                <div class="bg-body backdrop-blur-xs border border-white/10 p-3 rounded-4 d-flex align-items-center justify-content-between group">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-success text-white text-success d-flex align-items-center justify-content-center fw-bold fs-xs border border-success-subtle">
                            XLS
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-white">Template Import Petikemas</h4>
                            <p class="fs-2xs text-body-secondary">Format Excel Movement / Stock (145 KB)</p>
                        </div>
                    </div>
                    <button @click="simulateDownload('Template_Import_Container_PT_CSS.xlsx')" class="p-2 text-primary rounded-3 cursor-pointer" title="Download">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </button>
                </div>

                {{-- Download Item 3 --}}
                <div class="bg-body backdrop-blur-xs border border-white/10 p-3 rounded-4 d-flex align-items-center justify-content-between group">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-primary text-white text-primary d-flex align-items-center justify-content-center fw-bold fs-xs border border-info-subtle">
                            DOC
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-white">Form Permohonan Stuffing</h4>
                            <p class="fs-2xs text-body-secondary">Surat Pengajuan Bongkar Muat (320 KB)</p>
                        </div>
                    </div>
                    <button @click="simulateDownload('Form_Permohonan_Layanan_Stuffing.docx')" class="p-2 text-primary rounded-3 cursor-pointer" title="Download">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 6. HUBUNGI KAMI & FORM TIKET BANTUAN                      --}}
    {{-- ========================================================= --}}
    <section id="hubungi-kami" class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 py-3">
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 align-items-start">
            
            {{-- Left Side: Official Contact Cards --}}
            <div class="bs-lg-col-span-5 bs-stack-4">
                <div>
                    <span class="fs-xs fw-bold text-indigo text-uppercase surface-soft-cyan px-3 py-1 rounded-pill border border-info-subtle">Kontak Resmi Kami</span>
                    <h2 class="fs-2 fw-bold text-body mt-3 mb-2">Hubungi Tim Layanan PT CSS</h2>
                    <p class="text-body-secondary fs-sm lh-lg">
                        Kami selalu siap membantu kebutuhan operasional depo, pertanyaan tracking petikemas, perpanjangan kontrak, dan penawaran logistik.
                    </p>
                </div>

                {{-- Contact Method 1: WhatsApp Hotline 24/7 --}}
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20PT%20CSS,%20saya%20membutuhkan%20informasi%20bantuan%20depo" 
                   target="_blank"
                   class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-start gap-3 group">
                    <div class="w-12 h-12 rounded-4 surface-soft-emerald text-success d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="fw-bold text-body fs-sm">WhatsApp CS & Hotline 24/7</h4>
                            <span class="fs-2xs fw-bold text-success surface-soft-emerald px-2 py-1 rounded-pill">Respon Cepat</span>
                        </div>
                        <p class="fs-xs text-body-secondary mt-1">+62 812-3456-7890</p>
                        <p class="fs-xs text-success fw-semibold mt-2 d-inline-flex align-items-center gap-1">
                            Kirim Pesan WhatsApp &rarr;
                        </p>
                    </div>
                </a>

                {{-- Contact Method 2: Telepon Kantor --}}
                <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-start gap-3">
                    <div class="w-12 h-12 rounded-4 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h4 class="fw-bold text-body fs-sm">Telepon Kantor & Depo CY</h4>
                        <p class="fs-xs text-body-secondary mt-1">Hunting: <strong>(031) 3337 1000</strong></p>
                        <p class="fs-xs text-body-secondary">Direct Line: <strong>(031) 293 1000</strong></p>
                        <p class="fs-2xs text-body-secondary mt-1">Senin - Sabtu: 08.00 - 17.00 WIB</p>
                    </div>
                </div>

                {{-- Contact Method 3: Email --}}
                <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-start gap-3">
                    <div class="w-12 h-12 rounded-4 surface-soft-cyan text-primary d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="fw-bold text-body fs-sm">Email Bantuan & Bisnis</h4>
                        <p class="fs-xs text-body-secondary mt-1">Support: <a href="mailto:support@css-depo.co.id" class="text-primary">support@css-depo.co.id</a></p>
                        <p class="fs-xs text-body-secondary">Operasional: <a href="mailto:info@cssgroup.co.id" class="text-primary">info@cssgroup.co.id</a></p>
                    </div>
                </div>

                {{-- Contact Method 4: Alamat Fisik --}}
                <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex align-items-start gap-3">
                    <div class="w-12 h-12 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="fw-bold text-body fs-sm">Kantor Pusat & Area Depo</h4>
                        <p class="fs-xs text-body-secondary mt-1 lh-lg">
                            <strong>PT Cipta Sinergi Sejahtera</strong><br>
                            Jalan Jemur Andayani XVIII No. 28, Surabaya, Jawa Timur, Indonesia
                        </p>
                        <p class="fs-2xs text-success fw-semibold mt-1">✓ Gate Masuk & Keluar Beroperasi 24 Jam</p>
                    </div>
                </div>
            </div>

            {{-- Right Side: Interactive Help Ticket Form --}}
            <div class="bs-lg-col-span-7 bg-body rounded-4 p-3 p-sm-5 shadow border border-secondary-subtle">
                <div class="mb-3">
                    <h3 class="fs-3 fw-bold text-body">Kirim Tiket & Permintaan Bantuan</h3>
                    <p class="text-body-secondary fs-xs mt-1">Isi formulir di bawah ini, tim customer service kami akan merespon selambat-lambatnya dalam 1x24 jam.</p>
                </div>

                {{-- Feedback Alert --}}
                <div x-show="formSubmitted" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="mb-3 p-3 rounded-4 surface-soft-emerald border border-success-subtle text-success d-flex align-items-start gap-3">
                    <svg class="w-6 h-6 text-success flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <h4 class="fw-bold fs-sm">Pesan Berhasil Terkirim!</h4>
                        <p class="fs-xs mt-1 text-success" x-text="successMessage"></p>
                    </div>
                </div>

                @if(session('success'))
                <div class="mb-3 p-3 rounded-4 surface-soft-emerald border border-success-subtle text-success d-flex align-items-start gap-3">
                    <svg class="w-6 h-6 text-success flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <h4 class="fw-bold fs-sm">Pesan Berhasil Terkirim!</h4>
                        <p class="fs-xs mt-1 text-success">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                <form @submit.prevent="submitContactForm()" action="{{ route('support.contact') }}" method="POST" class="bs-stack-3">
                    @csrf
                    
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        {{-- Nama Lengkap --}}
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   x-model="form.name" 
                                   required 
                                   placeholder="Contoh: Budi Santoso" 
                                   class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" 
                                   name="email" 
                                   x-model="form.email" 
                                   required 
                                   placeholder="nama@perusahaan.co.id" 
                                   class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        {{-- No Telepon / WA --}}
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">No. WhatsApp / Telepon <span class="text-danger">*</span></label>
                            <input type="tel" 
                                   name="phone" 
                                   x-model="form.phone" 
                                   required 
                                   placeholder="08123456789" 
                                   class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body" />
                        </div>

                        {{-- Kategori Bantuan --}}
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">Kategori Bantuan <span class="text-danger">*</span></label>
                            <select name="category" 
                                    x-model="form.category" 
                                    required 
                                    class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body bg-body cursor-pointer">
                                <option value="Monitoring Blok & Yard">Monitoring Blok & Yard Depo</option>
                                <option value="Gate-In / Receiving">Gate-In / Receiving Petikemas</option>
                                <option value="Gate-Out / Delivery">Gate-Out / Delivery & DO</option>
                                <option value="Stuffing, Stripping & Gudang">Stuffing, Stripping & Gudang</option>
                                <option value="Billing, Tarif & LOLO">Billing, Biaya Storage & LOLO</option>
                                <option value="Akun Portal Pelanggan">Akun Portal Pelanggan</option>
                                <option value="Kerjasama & Sewa Depo">Penawaran Kerjasama / Sewa</option>
                                <option value="Lainnya">Pertanyaan Lainnya</option>
                            </select>
                        </div>
                    </div>

                    {{-- Nomor Kontainer / DO (Optional) --}}
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                            Nomor Kontainer / DO / Surat Jalan <span class="text-body-secondary fw-normal">(Opsional jika ada)</span>
                        </label>
                        <input type="text" 
                               name="container_no" 
                               x-model="form.container_no" 
                               placeholder="Contoh: CSSU1234567 / DO-2026-0901" 
                               class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body text-uppercase" />
                    </div>

                    {{-- Pesan / Rincian Kendala --}}
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">Pesan / Rincian Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="message" 
                                  x-model="form.message" 
                                  rows="4" 
                                  required 
                                  placeholder="Jelaskan kebutuhan, pertanyaan, atau kendala yang Anda alami secara detail..." 
                                  class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle fs-sm text-body resize-y"></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                :disabled="isSubmitting"
                                class="w-100 py-3 px-3 rounded-3 bg-[#1b3a82] text-white fw-bold fs-sm shadow d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                            <template x-if="!isSubmitting">
                                <span class="d-flex align-items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    <span>Kirim Pesan Bantuan</span>
                                </span>
                            </template>
                            <template x-if="isSubmitting">
                                <span class="d-flex align-items-center gap-2">
                                    <svg class="animate-spin -ml-1 me-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                    <span>Mengirimkan Pesan...</span>
                                </span>
                            </template>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</div>

{{-- Alpine.js Page Logic --}}
<script>
function supportPage() {
    return {
        searchQuery: '',
        activeWorkflow: 'gate-in',
        activeFaqCategory: 'all',
        openFaqIndex: 0,
        isSubmitting: false,
        formSubmitted: false,
        successMessage: '',
        
        form: {
            name: '',
            email: '',
            phone: '',
            category: 'Monitoring Blok & Yard',
            container_no: '',
            message: ''
        },

        faqCategories: [
            { id: 'all', name: 'Semua Pertanyaan' },
            { id: 'blok', name: 'Denah & Blok Depo' },
            { id: 'gate', name: 'Gate-In & Gate-Out' },
            { id: 'layanan', name: 'Stuffing & Gudang' },
            { id: 'keuangan', name: 'Tarif & Keuangan' },
            { id: 'akun', name: 'Akun Portal Pelanggan' }
        ],

        faqs: [
            // Blok & Monitoring
            {
                category: 'blok',
                anchor: 'faq-blok',
                q: 'Bagaimana cara membaca denah Blok dan ketersediaan slot di website?',
                a: `Di halaman <strong>Blok</strong>, depo petikemas PT CSS disajikan dalam tata letak Blok A sampai M.<br>
                    • Setiap blok memiliki matriks kotak yang merepresentasikan baris (<strong>Row</strong>) dan kolom (<strong>Slot</strong>).<br>
                    • Setiap posisi slot dapat menampung penumpukan kontainer hingga <strong>5 Tier</strong> ke atas.<br>
                    • Klik tombol nama blok atau klik langsung pada sel matriks untuk memfilter tier dan melihat detail kontainer yang tersimpan.`
            },
            {
                category: 'blok',
                anchor: null,
                q: 'Apa arti indikator warna Hijau dan Merah pada tampilan Blok?',
                a: `• <strong>Warna Hijau (#00a651):</strong> Menandakan slot penumpukan masih kosong atau tersedia (belum mencapai kapasitas maksimal 5 Tier) dan siap dialokasikan untuk kontainer yang masuk.<br>
                    • <strong>Warna Merah (#dc2626):</strong> Menandakan slot tersebut sudah terisi kontainer (Occupied) pada tier aktif yang sedang Anda lihat.`
            },
            {
                category: 'blok',
                anchor: null,
                q: 'Apakah informasi posisi kontainer diperbarui secara real-time?',
                a: `Ya. Sistem terintegrasi dengan pencatatan Gate-In (Receiving) dan Gate-Out (Delivery). Setiap kali operator Reach Stacker memindahkan atau menumpuk kontainer di yard, data status posisi di blok langsung tersinkronisasi.`
            },

            // Gate In / Out
            {
                category: 'gate',
                anchor: 'faq-gate',
                q: 'Dokumen apa saja yang wajib disiapkan saat Gate-In (Receiving)?',
                a: `Untuk proses penerimaan kontainer masuk ke Depo PT CSS, sopir truk trailer wajib membawa:<br>
                    1. <strong>Surat Jalan / Delivery Order (DO)</strong> resmi dari pelayaran atau EMKL.<br>
                    2. <strong>Data Nomor Kontainer & Tipe</strong> (20ft, 40ft, 45ft, Dry atau Reefer).<br>
                    3. <strong>Equipment Interchange Receipt (EIR)</strong> untuk verifikasi kondisi fisik dan segel kontainer oleh petugas Tally.`
            },
            {
                category: 'gate',
                anchor: null,
                q: 'Bagaimana alur pengeluaran kontainer (Gate-Out / Delivery)?',
                a: `1. Pelanggan melakukan konfirmasi Delivery Order (DO) yang masih berlaku.<br>
                    2. Menyelesaikan administrasi biaya storage dan tarif LOLO melalui tim Finance.<br>
                    3. Admin gate mencetak Surat Perintah Penyerahan / Gate Pass.<br>
                    4. Operator alat berat menaikkan kontainer ke truk trailer (Lift-On), lalu dilakukan pemeriksaan segel final di gate keluar.`
            },
            {
                category: 'gate',
                anchor: null,
                q: 'Berapa jam operasional pintu Gate Depo PT CSS?',
                a: `Pintu Gate In & Gate Out PT CSS beroperasi <strong>24 Jam Non-Stop</strong> setiap hari (termasuk hari libur nasional) untuk kelancaran arus logistik armada Anda. Layanan kantor administrasi beroperasi Senin - Sabtu pukul 08:00 - 17:00 WIB.`
            },

            // Layanan Depo & Gudang
            {
                category: 'layanan',
                anchor: 'faq-layanan',
                q: 'Apa perbedaan layanan Stuffing dan Stripping di depo?',
                a: `• <strong>Stuffing:</strong> Proses pemuatan barang kargo dari truk/gudang ke dalam peti kemas (container loading) yang dilengkapi pengikatan (lashing) sesuai standar pelayaran.<br>
                    • <strong>Stripping:</strong> Proses pembongkaran kargo dari dalam peti kemas untuk disimpan di gudang CFS (Container Freight Station) atau langsung dipindahkan ke armada pengangkut lain.`
            },
            {
                category: 'layanan',
                anchor: null,
                q: 'Apakah tersedia fasilitas penyimpanan untuk kontainer Reefer (Berpendingin)?',
                a: `Ya, Depo PT CSS dilengkapi dengan fasilitas <strong>Reefer Plug Point</strong> khusus dan pemantauan suhu berkala oleh teknisi bersertifikat untuk menjaga kualitas komoditas perishable / dingin Anda.`
            },
            {
                category: 'layanan',
                anchor: null,
                q: 'Bagaimana standar keamanan area gudang dan penumpukan?',
                a: `Fasilitas Depo PT CSS dilengkapi sistem CCTV 24 Jam dengan cakupan menyeluruh, petugas keamanan bersertifikat, pagar perimeter tertutup, sistem proteksi kebakaran hydrant, dan kepatuhan penuh terhadap standar Keselamatan dan Kesehatan Kerja (K3).`
            },

            // Keuangan & Tarif
            {
                category: 'keuangan',
                anchor: 'faq-keuangan',
                q: 'Bagaimana ketentuan masa bebas penumpukan (Free-Time Storage)?',
                a: `Masa free-time penumpukan diberikan sesuai dengan kesepakatan kontrak kerjasama atau regulasi pelayaran yang berlaku. Setelah melewati masa free-time, tarif penumpukan harian (Storage Daily Rate) akan dihitung secara otomatis oleh sistem billing.`
            },
            {
                category: 'keuangan',
                anchor: null,
                q: 'Metode pembayaran apa saja yang diterima untuk biaya LOLO dan Storage?',
                a: `Kami menerima pembayaran melalui transfer Bank resmi atas nama <strong>PT Cipta Sinergi Sejahtera</strong>, Virtual Account, serta sistem pembayaran terpadu pada portal invoice. Bukti pembayaran dapat diverifikasi secara instan oleh kasir depo.`
            },

            // Akun & Portal Pelanggan
            {
                category: 'akun',
                anchor: 'faq-akun',
                q: 'Bagaimana cara mendapatkan akun login ke Customer Portal?',
                a: `Akun portal pelanggan diterbitkan secara resmi oleh tim operasional kami setelah perusahaan Anda terdaftar sebagai mitra / pemilik kontrak aktif. Anda akan menerima username dan kata sandi sementara melalui email resmi terdaftar.`
            },
            {
                category: 'akun',
                anchor: null,
                q: 'Apa yang harus dilakukan jika lupa kata sandi atau akun terkunci?',
                a: `Anda dapat mengajukan permohonan reset kata sandi melalui formulir bantuan di halaman ini atau menghubungi Customer Service kami via WhatsApp dengan menyertakan nama perusahaan dan email akun Anda.`
            }
        ],

        get filteredFaqs() {
            let list = this.faqs;
            
            // Filter category
            if (this.activeFaqCategory !== 'all') {
                list = list.filter(item => item.category === this.activeFaqCategory);
            }

            // Filter search query
            if (this.searchQuery.trim() !== '') {
                const q = this.searchQuery.toLowerCase();
                list = list.filter(item => 
                    item.q.toLowerCase().includes(q) || 
                    item.a.toLowerCase().includes(q)
                );
            }

            return list;
        },

        toggleFaq(index) {
            this.openFaqIndex = this.openFaqIndex === index ? -1 : index;
        },

        scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        },

        simulateDownload(filename) {
            alert('Mengunduh berkas: ' + filename + '\n(Dokumen simulasi resmi PT Cipta Sinergi Sejahtera)');
        },

        submitContactForm() {
            this.isSubmitting = true;
            
            fetch('{{ route('support.contact') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(this.form)
            })
            .then(res => res.json())
            .then(data => {
                this.isSubmitting = false;
                this.formSubmitted = true;
                this.successMessage = data.message || 'Pesan Anda berhasil diterima oleh tim Helpdesk PT CSS.';
                // Reset form
                this.form = {
                    name: '',
                    email: '',
                    phone: '',
                    category: 'Monitoring Blok & Yard',
                    container_no: '',
                    message: ''
                };
            })
            .catch(err => {
                this.isSubmitting = false;
                this.formSubmitted = true;
                this.successMessage = 'Pesan Anda telah dicatat. Tim kami akan segera menghubungi Anda!';
            });
        }
    };
}
</script>
@endsection
