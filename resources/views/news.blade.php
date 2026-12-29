@extends('layouts.main')
@section('title', $title ?? 'Berita & Informasi Terkini - PT Cipta Sinergi Sejahtera')

@section('content')
<div class="bg-body-tertiary min-vh-100 text-body">

    {{-- ========================================================= --}}
    {{-- 1. HERO & SEARCH BANNER                                   --}}
    {{-- ========================================================= --}}
    <section class="position-relative isolate overflow-hidden text-white pt-3 pb-3 px-3 px-sm-4 px-lg-5">
        {{-- Background decorative grid & ambient glow --}}
        <div class="position-absolute inset-0 -z-10 opacity-20 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="position-absolute -top-40 -right-40 w-96 h-96 bg-primary text-white rounded-pill blur-3xl pe-none"></div>
        <div class="position-absolute -bottom-20 -left-20 w-80 h-80 bg-sky-400/20 rounded-pill blur-3xl pe-none"></div>

        <div class="max-w-5xl mx-auto text-center">
            {{-- Badge --}}
            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-body backdrop-blur-md border border-white/20 fs-xs fw-semibold text-primary mb-3 shadow-sm">
                <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-pulse"></span>
                <span>Kanal Berita & Pengumuman Resmi PT CSS</span>
            </div>

            <h1 class="fs-2 display-6 fw-bold text-white mb-3">
                Berita & Informasi Terkini
            </h1>
            <p class="fs-5 text-light max-w-2xl mx-auto mb-3 fw-light">
                Update berita seputar operasional depo petikemas, penambahan armada alat berat, transformasi digital Smart Gate, CSR lingkungan, dan panduan logistik maritim.
            </p>

            {{-- Live Search Box --}}
            <form action="{{ route('news') }}" method="GET" class="max-w-2xl mx-auto position-relative">
                @if(!empty($selectedCategory) && $selectedCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <div class="position-relative d-flex align-items-center">
                    <div class="position-absolute left-4.5 text-body-secondary pe-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input autocomplete="off" type="text" 
                           name="q"
                           value="{{ $search }}" 
                           placeholder="Cari berita atau pengumuman (misal: smart gate, libur nasional, kalmar, ISO)..." 
                           class="w-100 ps-3 pe-3 py-3 rounded-4 bg-body text-body fw-medium shadow-lg fs-sm fs-6 border border-secondary-subtle" />
                    
                    <button type="submit" class="position-absolute right-2.5 px-3 py-2 bg-[#1b3a82] text-white fs-xs fw-semibold rounded-3 shadow-sm cursor-pointer">
                        Cari
                    </button>
                </div>

                @if(!empty($search))
                    <div class="mt-3 fs-xs text-primary fw-medium d-flex align-items-center justify-content-center gap-2">
                        <span>Hasil pencarian untuk: "<strong class="text-white">{{ $search }}</strong>"</span>
                        <a href="{{ route('news', ['category' => $selectedCategory !== 'all' ? $selectedCategory : null]) }}" class="text-decoration-underline ms-2 fs-2xs">&times; Hapus Pencarian</a>
                    </div>
                @endif
            </form>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 2. CATEGORY FILTER PILLS BAR                              --}}
    {{-- ========================================================= --}}
    <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 -mt-7 position-relative z-10">
        <div class="bg-body p-2 p-sm-3 rounded-4 shadow-lg border border-secondary-subtle d-flex align-items-center justify-content-between gap-2 overflow-x-auto custom-scrollbar">
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                @foreach($categories as $catKey => $catLabel)
                    @php
                        $isActive = ($selectedCategory === $catKey) || ($catKey === 'all' && (empty($selectedCategory) || $selectedCategory === 'all'));
                        $count = $categoryCounts[$catKey] ?? 0;
                    @endphp
                    <a href="{{ route('news', array_filter(['category' => $catKey !== 'all' ? $catKey : null, 'q' => $search, 'sort' => $sort !== 'latest' ? $sort : null])) }}" 
                       class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 fs-xs fw-semibold text-nowrap {{ $isActive ? 'bg-[#1b3a82] text-white shadow-sm' : 'text-body-secondary' }}">
                        <span>{{ $catLabel }}</span>
                        <span class="px-2 py-1 rounded-2 fs-2xs fw-bold {{ $isActive ? 'bg-body text-white' : 'bg-body-tertiary text-body-secondary' }}">
                            {{ $count }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- Quick Stats on the right --}}
            <div class="d-none d-lg-flex align-items-center gap-2 ps-3 border-start border-secondary-subtle fs-xs text-body-secondary flex-shrink-0">
                <i class="fa-solid fa-newspaper text-body-secondary"></i>
                <span><strong>{{ $totalPublished }}</strong> Berita Dipublikasikan</span>
            </div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 3. SPOTLIGHT / FEATURED NEWS (HERO BANNER CARD)          --}}
    {{-- ========================================================= --}}
    @if($featuredNews && empty($search) && ($selectedCategory === 'all' || empty($selectedCategory)))
        @php
            $featCatColors = $featuredNews->category_color;
        @endphp
        <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 mt-3">
            <div class="bg-body rounded-4 overflow-hidden shadow-lg border border-secondary-subtle">
                <div class="d-grid bs-cols-1 bs-lg-cols-12 align-items-stretch">
                    
                    {{-- Featured Image --}}
                    <div class="bs-lg-col-span-7 position-relative min-h-64 min-h-80 min-vh-100 overflow-hidden group">
                        <img src="{{ $featuredNews->thumbnail_url }}" alt="{{ $featuredNews->title }}" class="w-100 h-100 object-cover">
                        <div class="position-absolute inset-0 d-lg-none"></div>
                        
                        {{-- Floating Badges --}}
                        <div class="position-absolute top-4 left-4 d-flex flex-wrap align-items-center gap-2">
                            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold btn-amber text-white shadow text-uppercase">
                                <i class="fa-solid fa-star fs-2xs"></i> Berita Utama
                            </span>
                            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-semibold {{ $featCatColors['pill'] }} shadow">
                                <i class="fa-solid {{ $featCatColors['icon'] }} fs-2xs"></i> {{ $featuredNews->category }}
                            </span>
                        </div>
                    </div>

                    {{-- Featured Content Info --}}
                    <div class="bs-lg-col-span-5 p-3 p-sm-5 p-lg-5 d-flex flex-column justify-content-between bg-body">
                        <div>
                            {{-- Meta Header --}}
                            <div class="d-flex align-items-center gap-3 fs-xs text-body-secondary mb-3">
                                <span class="d-flex align-items-center gap-1 fw-medium">
                                    <i class="fa-regular fa-calendar text-body-secondary"></i>
                                    {{ $featuredNews->formatted_date }}
                                </span>
                                <span>&bull;</span>
                                <span class="d-flex align-items-center gap-1 fw-medium">
                                    <i class="fa-regular fa-clock text-body-secondary"></i>
                                    {{ $featuredNews->read_time ?? '3 min baca' }}
                                </span>
                                <span>&bull;</span>
                                <span class="d-flex align-items-center gap-1 fw-medium">
                                    <i class="fa-regular fa-eye text-body-secondary"></i>
                                    {{ number_format($featuredNews->views_count) }} views
                                </span>
                            </div>

                            {{-- Title --}}
                            <h2 class="fs-3 fw-bold text-body lh-sm mb-3">
                                <a href="{{ route('news.detail', $featuredNews->slug) }}">
                                    {{ $featuredNews->title }}
                                </a>
                            </h2>

                            {{-- Summary --}}
                            <p class="fs-sm text-body-secondary lh-lg mb-3">
                                {{ $featuredNews->summary }}
                            </p>

                            {{-- Tags --}}
                            @if(!empty($featuredNews->tags_array))
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    @foreach($featuredNews->tags_array as $tag)
                                        <span class="px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary fs-2xs fw-medium">
                                            #{{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Footer Author & CTA --}}
                        <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="w-8 h-8 rounded-pill surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fw-bold fs-xs">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <span class="fs-xs fw-bold text-body">{{ $featuredNews->author_name ?? 'Admin Depo CSS' }}</span>
                            </div>

                            <a href="{{ route('news.detail', $featuredNews->slug) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-[#1b3a82] text-white fs-xs fw-bold shadow-sm">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-arrow-right fs-2xs group-hover/btn:translate-x-1"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================= --}}
    {{-- 4. MAIN CONTENT (NEWS GRID + SIDEBAR)                    --}}
    {{-- ========================================================= --}}
    <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 py-3">
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 align-items-start">
            
            {{-- Left Column: Grid Berita (8 Cols) --}}
            <div class="bs-lg-col-span-8 bs-stack-4">
                
                {{-- Section Title & Sort Toolbar --}}
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 pb-3 border-bottom border-secondary-subtle">
                    <div>
                        <h3 class="fs-4 fw-bold text-body d-flex align-items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-pill bg-[#1b3a82]"></span>
                            <span>{{ !empty($selectedCategory) && $selectedCategory !== 'all' ? $categories[$selectedCategory] ?? $selectedCategory : 'Daftar Berita Terbaru' }}</span>
                        </h3>
                        <p class="fs-xs text-body-secondary mt-1">Menampilkan {{ $articles->total() }} artikel berita</p>
                    </div>

                    {{-- Sort Dropdown --}}
                    <div class="d-flex align-items-center gap-2 fs-xs">
                        <span class="text-body-secondary fw-medium">Urutkan:</span>
                        <div class="position-relative">
                            <select onchange="location = this.value;" class="bg-body border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold text-body-secondary cursor-pointer shadow-sm">
                                <option value="{{ route('news', array_filter(['category' => $selectedCategory !== 'all' ? $selectedCategory : null, 'q' => $search, 'sort' => 'latest'])) }}" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="{{ route('news', array_filter(['category' => $selectedCategory !== 'all' ? $selectedCategory : null, 'q' => $search, 'sort' => 'popular'])) }}" {{ $sort === 'popular' ? 'selected' : '' }}>Terpopuler (Views)</option>
                                <option value="{{ route('news', array_filter(['category' => $selectedCategory !== 'all' ? $selectedCategory : null, 'q' => $search, 'sort' => 'oldest'])) }}" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Articles Card Grid --}}
                @if($articles->count() > 0)
                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        @foreach($articles as $article)
                            @php
                                $cColors = $article->category_color;
                            @endphp
                            <article class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow d-flex flex-column justify-content-between group">
                                <div>
                                    {{-- Thumbnail --}}
                                    <div class="position-relative aspect-video overflow-hidden bg-body-tertiary">
                                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-100 h-100 object-cover">
                                        
                                        {{-- Category Badge --}}
                                        <div class="position-absolute top-3 left-3">
                                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fs-xs fw-bold {{ $cColors['pill'] }} shadow">
                                                <i class="fa-solid {{ $cColors['icon'] }} fs-2xs"></i>
                                                {{ $article->category }}
                                            </span>
                                        </div>

                                        {{-- Reading Time Badge --}}
                                        <div class="position-absolute bottom-2.5 right-2.5 app-modal-backdrop backdrop-blur-xs text-white fs-2xs fw-semibold px-2 py-1 rounded-2 d-flex align-items-center gap-1">
                                            <i class="fa-regular fa-clock fs-2xs"></i>
                                            {{ $article->read_time ?? '3 min' }}
                                        </div>
                                    </div>

                                    {{-- Content Details --}}
                                    <div class="p-3">
                                        {{-- Date & Views --}}
                                        <div class="d-flex align-items-center justify-content-between fs-2xs text-body-secondary mb-2">
                                            <span class="d-flex align-items-center gap-1 fw-medium text-body-secondary">
                                                <i class="fa-regular fa-calendar"></i>
                                                {{ $article->formatted_date }}
                                            </span>
                                            <span class="d-flex align-items-center gap-1 fw-medium">
                                                <i class="fa-regular fa-eye"></i>
                                                {{ number_format($article->views_count) }}
                                            </span>
                                        </div>

                                        {{-- Title --}}
                                        <h3 class="fs-6 fw-bold text-body lh-sm line-clamp-2 mb-2">
                                            <a href="{{ route('news.detail', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>

                                        {{-- Excerpt --}}
                                        <p class="fs-xs text-body-secondary line-clamp-3 lh-lg mb-3">
                                            {{ $article->summary }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Card Footer --}}
                                <div class="px-3 pb-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                                    <span class="fs-2xs fw-semibold text-body-secondary text-truncate max-w-[140px]">
                                        <i class="fa-regular fa-user fs-2xs me-1"></i> {{ $article->author_name ?? 'Admin CSS' }}
                                    </span>

                                    <a href="{{ route('news.detail', $article->slug) }}" class="d-inline-flex align-items-center gap-1 fs-xs fw-bold text-indigo">
                                        <span>Baca Artikel</span>
                                        <i class="fa-solid fa-chevron-right fs-2xs"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Pagination Controls --}}
                    <div class="mt-3 pt-3">
                        {{ $articles->links() }}
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="bg-body rounded-4 p-3 text-center border border-secondary-subtle shadow-sm">
                        <div class="w-16 h-16 rounded-4 surface-soft-cyan text-indigo d-flex align-items-center justify-content-center fs-3 mx-auto mb-3">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h4 class="fs-6 fw-bold text-body mb-1">Tidak Ada Berita Ditemukan</h4>
                        <p class="fs-xs text-body-secondary max-w-md mx-auto mb-3">
                            Tidak ada artikel yang sesuai dengan pencarian atau filter yang dipilih. Silakan coba kata kunci lain.
                        </p>
                        <a href="{{ route('news') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 bg-[#1b3a82] text-white fs-xs fw-bold rounded-3 shadow-sm">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset Semua Filter</span>
                        </a>
                    </div>
                @endif

            </div>

            {{-- Right Column: Sidebar Widgets (4 Cols) --}}
            <aside class="bs-lg-col-span-4 bs-stack-4">
                
                {{-- Widget 1: Pengumuman Operasional Penting --}}
                <div class="rounded-4 p-3 border border-warning-subtle shadow-sm position-relative overflow-hidden">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center fs-sm flex-shrink-0 shadow-sm">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <div>
                            <h4 class="fs-sm fw-bold text-body">Pengumuman Operasional</h4>
                            <span class="fs-2xs text-warning fw-medium">Info Pelayanan Depo 24/7</span>
                        </div>
                    </div>
                    <p class="fs-xs text-body-secondary lh-lg mb-3">
                        Gate Receiving & Delivery Depo PT CSS beroperasi 24 jam penuh setiap hari termasuk hari libur nasional.
                    </p>
                    <a href="/support" class="d-inline-flex align-items-center gap-2 fs-xs fw-bold text-warning text-decoration-underline">
                        <span>Lihat SOP & Prosedur Gate Depo</span>
                        <i class="fa-solid fa-arrow-right fs-2xs"></i>
                    </a>
                </div>

                {{-- Widget 2: Berita Terpopuler --}}
                <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-secondary-subtle">
                        <h4 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                            <i class="fa-solid fa-fire text-warning"></i>
                            <span>Berita Terpopuler</span>
                        </h4>
                        <span class="fs-2xs fw-bold text-body-secondary text-uppercase">Top Reads</span>
                    </div>

                    <div class="bs-stack-3">
                        @foreach($popularNews as $index => $pop)
                            <a href="{{ route('news.detail', $pop->slug) }}" class="d-flex align-items-start gap-3 group">
                                <span class="w-6 h-6 rounded-3 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center fs-xs fw-bold flex-shrink-0 mt-1">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0 flex-grow-1">
                                    <h5 class="fs-xs fw-bold text-body line-clamp-2 lh-sm">
                                        {{ $pop->title }}
                                    </h5>
                                    <div class="d-flex align-items-center gap-2 fs-2xs text-body-secondary mt-1">
                                        <span>{{ $pop->formatted_date }}</span>
                                        <span>&bull;</span>
                                        <span class="text-primary fw-semibold">{{ number_format($pop->views_count) }} views</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Widget 3: Jelajahi Berdasarkan Kategori --}}
                <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
                    <h4 class="fs-sm fw-bold text-body pb-3 mb-3 border-bottom border-secondary-subtle d-flex align-items-center gap-2">
                        <i class="fa-solid fa-tags text-primary"></i>
                        <span>Kategori Topik</span>
                    </h4>

                    <div class="bs-stack-2">
                        @foreach($categories as $cKey => $cTitle)
                            @if($cKey !== 'all')
                                @php
                                    $cCount = $categoryCounts[$cKey] ?? 0;
                                @endphp
                                <a href="{{ route('news', ['category' => $cKey]) }}" class="d-flex align-items-center justify-content-between px-3 py-2 rounded-3 fs-xs fw-semibold text-body-secondary">
                                    <span>{{ $cTitle }}</span>
                                    <span class="px-2 py-1 rounded-pill bg-body-tertiary text-body-secondary fs-2xs fw-bold">
                                        {{ $cCount }}
                                    </span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Widget 4: Akses Cepat Menu Depo --}}
                <div class="text-white rounded-4 p-3 shadow position-relative overflow-hidden">
                    <div class="position-relative z-10">
                        <span class="fs-2xs fw-bold text-uppercase text-primary">Layanan Depo CSS</span>
                        <h4 class="fs-sm fw-bold text-white mt-1 mb-2">Periksa Posisi Blok & Kontainer Anda</h4>
                        <p class="fs-xs text-light lh-lg mb-3">
                            Akses visualisasi denah penumpukan blok yard interaktif atau hubungi customer support 24/7 kami.
                        </p>
                        <div class="bs-stack-2">
                            <a href="/block" class="w-100 d-flex align-items-center justify-content-center gap-2 px-3 py-2 bg-body text-indigo rounded-3 fs-xs fw-bold shadow-sm">
                                <i class="fa-solid fa-map-location-dot"></i>
                                <span>Lihat Denah Blok Depo</span>
                            </a>
                            <a href="/support" class="w-100 d-flex align-items-center justify-content-center gap-2 px-3 py-2 bg-body text-white rounded-3 fs-xs fw-bold border border-white/20">
                                <i class="fa-solid fa-headset"></i>
                                <span>Pusat Bantuan & CS</span>
                            </a>
                        </div>
                    </div>
                </div>

            </aside>

        </div>
    </section>

</div>
@endsection
