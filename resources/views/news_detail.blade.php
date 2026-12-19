@extends('layouts.main')
@section('title', $title ?? ($article->title . ' - PT Cipta Sinergi Sejahtera'))

@section('content')
@php
    $catColors = $article->category_color;
@endphp
<div class="bg-body-tertiary min-vh-100 text-body pb-3">

    {{-- ========================================================= --}}
    {{-- 1. BREADCRUMBS & ARTICLE HEADER                           --}}
    {{-- ========================================================= --}}
    <section class="text-white pt-3 pb-3 px-3 px-sm-4 px-lg-5 position-relative overflow-hidden">
        {{-- Background shapes --}}
        <div class="position-absolute inset-0 -z-10 opacity-20 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="position-absolute -top-32 -right-32 w-80 h-80 bg-primary text-white rounded-pill blur-3xl pe-none"></div>

        <div class="max-w-4xl mx-auto">
            {{-- Breadcrumb --}}
            <nav class="d-flex align-items-center gap-2 fs-xs text-sky-200/80 mb-3 flex-wrap fw-medium">
                <a href="/" class="">Beranda</a>
                <span>/</span>
                <a href="{{ route('news') }}" class="">Berita</a>
                <span>/</span>
                <a href="{{ route('news', ['category' => $article->category]) }}" class="">{{ $article->category }}</a>
                <span>/</span>
                <span class="text-white text-truncate max-w-xs max-w-md">{{ $article->title }}</span>
            </nav>

            {{-- Category & Meta Pill --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold {{ $catColors['pill'] }} shadow">
                    <i class="fa-solid {{ $catColors['icon'] }} fs-2xs"></i>
                    {{ $article->category }}
                </span>

                @if($article->is_featured)
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold btn-amber text-white shadow">
                        <i class="fa-solid fa-star fs-2xs"></i> Berita Utama
                    </span>
                @endif

                <span class="fs-xs text-primary d-flex align-items-center gap-1 fw-medium bg-body px-2 py-1 rounded-pill border border-white/15">
                    <i class="fa-regular fa-clock fs-2xs"></i> {{ $article->read_time ?? '3 min baca' }}
                </span>

                <span class="fs-xs text-primary d-flex align-items-center gap-1 fw-medium bg-body px-2 py-1 rounded-pill border border-white/15">
                    <i class="fa-regular fa-eye fs-2xs"></i> {{ number_format($article->views_count) }} views
                </span>
            </div>

            {{-- Main Title --}}
            <h1 class="fs-3 fs-1 fw-bold text-white lh-sm mb-3">
                {{ $article->title }}
            </h1>

            {{-- Lead Summary --}}
            <p class="fs-sm fs-6 text-light lh-lg fw-light mb-3">
                {{ $article->summary }}
            </p>

            {{-- Author & Date Bar --}}
            <div class="d-flex align-items-center justify-content-between gap-3 pt-3 border-top border-white/15 flex-wrap">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-10 h-10 rounded-pill bg-body text-primary border border-white/20 d-flex align-items-center justify-content-center fw-bold fs-sm">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <div class="fs-xs fw-bold text-white">{{ $article->author_name ?? 'Admin Depo CSS' }}</div>
                        <div class="fs-2xs text-primary d-flex align-items-center gap-1">
                            <i class="fa-regular fa-calendar fs-2xs"></i>
                            Dipublikasikan pada {{ $article->formatted_date }}
                        </div>
                    </div>
                </div>

                {{-- Share quick links --}}
                <div class="d-flex align-items-center gap-2 fs-xs">
                    <span class="text-primary me-1 fs-2xs fw-medium d-none d-sm-inline">Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" class="w-8 h-8 rounded-pill bg-success text-white d-flex align-items-center justify-content-center shadow-sm" title="Bagikan ke WhatsApp">
                        <i class="fa-brands fa-whatsapp fs-sm"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" class="w-8 h-8 rounded-pill bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" title="Bagikan ke LinkedIn">
                        <i class="fa-brands fa-linkedin-in fs-sm"></i>
                    </a>
                    <button type="button" onclick="copyArticleUrl()" class="w-8 h-8 rounded-pill bg-body text-white border border-white/20 d-flex align-items-center justify-content-center shadow-sm cursor-pointer" title="Salin Tautan">
                        <i class="fa-solid fa-link fs-xs"></i>
                    </button>
                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 2. ARTICLE BODY CONTENT & SIDEBAR                         --}}
    {{-- ========================================================= --}}
    <main class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 -mt-8 position-relative z-10">
        <div class="d-grid bs-cols-1 bs-lg-cols-12 gap-3 align-items-start">
            
            {{-- Main Article Content (8 Cols) --}}
            <div class="bs-lg-col-span-8 bg-body rounded-4 p-3 p-sm-5 border border-secondary-subtle shadow-lg bs-stack-5">
                
                {{-- Featured High-Res Thumbnail --}}
                <div class="rounded-4 overflow-hidden shadow border border-secondary-subtle bg-body-tertiary aspect-video position-relative group">
                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-100 h-100 object-cover">
                </div>

                {{-- Article Formatted Content Body --}}
                <div class="article-content prose prose-slate max-w-none text-body-secondary lh-lg fs-sm fs-6 bs-stack-3">
                    {!! $article->content !!}
                </div>

                {{-- Tags Box --}}
                @if(!empty($article->tags_array))
                    <div class="pt-3 border-top border-secondary-subtle">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fs-xs fw-bold text-body-secondary text-uppercase me-1">
                                <i class="fa-solid fa-tags text-indigo me-1"></i> Topik:
                            </span>
                            @foreach($article->tags_array as $tag)
                                <a href="{{ route('news', ['q' => $tag]) }}" class="px-3 py-1 rounded-3 bg-body-tertiary text-body-secondary fs-xs fw-medium border border-secondary-subtle">
                                    #{{ $tag }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Article Bottom Share Bar --}}
                <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div>
                        <span class="fs-xs fw-bold text-body d-block">Apakah artikel ini bermanfaat?</span>
                        <span class="fs-2xs text-body-secondary">Bagikan informasi ini kepada rekan kerja dan mitra logistik Anda.</span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-success text-white fs-xs fw-bold shadow-sm">
                            <i class="fa-brands fa-whatsapp fs-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-primary text-white fs-xs fw-bold shadow-sm">
                            <i class="fa-brands fa-linkedin-in fs-sm"></i>
                            <span>LinkedIn</span>
                        </a>
                        <button type="button" onclick="copyArticleUrl()" id="copy-btn" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body text-body-secondary fs-xs fw-bold border border-secondary-subtle shadow-sm cursor-pointer">
                            <i class="fa-solid fa-link fs-xs"></i>
                            <span id="copy-text">Salin Link</span>
                        </button>
                    </div>
                </div>

                {{-- Back to News Navigation --}}
                <div class="pt-3 d-flex align-items-center justify-content-between">
                    <a href="{{ route('news') }}" class="d-inline-flex align-items-center gap-2 fs-xs fw-bold text-indigo">
                        <i class="fa-solid fa-arrow-left fs-xs"></i>
                        <span>Kembali ke Semua Berita</span>
                    </a>
                </div>

            </div>

            {{-- Sidebar (4 Cols) --}}
            <aside class="bs-lg-col-span-4 bs-stack-4">
                
                {{-- Sidebar Widget: Berita Populer Lainnya --}}
                <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow">
                    <h4 class="fs-sm fw-bold text-body pb-3 mb-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-fire text-warning"></i>
                            <span>Berita Populer Lainnya</span>
                        </span>
                    </h4>

                    <div class="bs-stack-3">
                        @foreach($popularNews as $pop)
                            <a href="{{ route('news.detail', $pop->slug) }}" class="d-flex align-items-start gap-3 group">
                                <div class="w-16 h-12 rounded-3 overflow-hidden bg-body-tertiary flex-shrink-0 border border-secondary-subtle">
                                    <img src="{{ $pop->thumbnail_url }}" alt="{{ $pop->title }}" class="w-100 h-100 object-cover">
                                </div>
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

                {{-- Sidebar Widget: Butuh Bantuan Depo --}}
                <div class="text-white rounded-4 p-3 shadow position-relative overflow-hidden">
                    <span class="fs-2xs fw-bold text-uppercase text-primary">Hubungi Kami</span>
                    <h4 class="fs-6 fw-bold text-white mt-1 mb-2">Butuh Bantuan Operasional Depo?</h4>
                    <p class="fs-xs text-light lh-lg mb-3">
                        Tim Customer Support dan Operasional Gate PT Cipta Sinergi Sejahtera siap membantu kebutuhan logistik Anda 24 jam sehari.
                    </p>
                    <div class="bs-stack-2">
                        <a href="/support" class="w-100 d-flex align-items-center justify-content-center gap-2 px-3 py-2 bg-body text-indigo rounded-3 fs-xs fw-bold shadow-sm">
                            <i class="fa-solid fa-headset"></i>
                            <span>Pusat Bantuan & Tiket</span>
                        </a>
                        <a href="/block" class="w-100 d-flex align-items-center justify-content-center gap-2 px-3 py-2 bg-body text-white rounded-3 fs-xs fw-bold border border-white/20">
                            <i class="fa-solid fa-cubes-stacked"></i>
                            <span>Cek Posisi Petikemas (Blok)</span>
                        </a>
                    </div>
                </div>

            </aside>

        </div>
    </main>

    {{-- ========================================================= --}}
    {{-- 3. RELATED ARTICLES GRID SECTION                          --}}
    {{-- ========================================================= --}}
    @if($relatedArticles->count() > 0)
        <section class="max-w-7xl mx-auto px-3 px-sm-4 px-lg-5 mt-3">
            <div class="border-top border-secondary-subtle pt-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h3 class="fs-4 fw-bold text-body">Artikel Terkait Lainnya</h3>
                        <p class="fs-xs text-body-secondary mt-1">Berita seputar {{ $article->category }} dan info logistik terkait</p>
                    </div>
                    <a href="{{ route('news', ['category' => $article->category]) }}" class="fs-xs fw-bold text-indigo d-flex align-items-center gap-1">
                        <span>Lihat Semua {{ $article->category }}</span>
                        <i class="fa-solid fa-arrow-right fs-2xs"></i>
                    </a>
                </div>

                <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                    @foreach($relatedArticles as $rel)
                        @php
                            $rColors = $rel->category_color;
                        @endphp
                        <article class="bg-body rounded-4 overflow-hidden border border-secondary-subtle shadow-sm d-flex flex-column justify-content-between group">
                            <div>
                                <div class="position-relative aspect-video overflow-hidden bg-body-tertiary">
                                    <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" class="w-100 h-100 object-cover">
                                    <div class="position-absolute top-3 left-3">
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 fs-xs fw-bold {{ $rColors['pill'] }} shadow">
                                            <i class="fa-solid {{ $rColors['icon'] }} fs-2xs"></i>
                                            {{ $rel->category }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-3">
                                    <span class="fs-2xs text-body-secondary fw-medium d-block mb-1">{{ $rel->formatted_date }}</span>
                                    <h4 class="fs-sm fw-bold text-body line-clamp-2 lh-sm mb-2">
                                        <a href="{{ route('news.detail', $rel->slug) }}">
                                            {{ $rel->title }}
                                        </a>
                                    </h4>
                                    <p class="fs-xs text-body-secondary line-clamp-2 lh-lg">
                                        {{ $rel->summary }}
                                    </p>
                                </div>
                            </div>
                            <div class="px-3 pb-3 pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                                <span class="fs-2xs text-body-secondary fw-medium">{{ $rel->read_time ?? '3 min baca' }}</span>
                                <a href="{{ route('news.detail', $rel->slug) }}" class="fs-xs fw-bold text-indigo">
                                    Baca &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

</div>

<script>
    function copyArticleUrl() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const copyText = document.getElementById('copy-text');
            if (copyText) {
                const original = copyText.textContent;
                copyText.textContent = "Tersalin!";
                setTimeout(() => {
                    copyText.textContent = original;
                }, 2500);
            }
            alert("Tautan artikel berhasil disalin ke clipboard!");
        });
    }
</script>

<style>
    /* Styling typography untuk konten artikel */
    .article-content h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        margin-top: 1.75rem;
        margin-bottom: 0.75rem;
    }
    .article-content p {
        margin-bottom: 1.25rem;
        line-height: 1.75;
    }
    .article-content p.lead {
        font-size: 1.1rem;
        font-weight: 500;
        color: #1e293b;
    }
    .article-content blockquote {
        border-left: 4px solid #1b3a82;
        padding-left: 1.25rem;
        font-style: italic;
        color: #334155;
        background: #f8fafc;
        padding: 1rem 1.25rem;
        border-radius: 0 1rem 1rem 0;
        margin: 1.5rem 0;
    }
    .article-content blockquote cite {
        display: block;
        font-size: 0.85rem;
        font-style: normal;
        font-weight: 600;
        color: #1b3a82;
        margin-top: 0.5rem;
    }
    .article-content ul, .article-content ol {
        margin: 1.25rem 0;
        padding-left: 1.5rem;
    }
    .article-content ul {
        list-style-type: disc;
    }
    .article-content ol {
        list-style-type: decimal;
    }
    .article-content li {
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }

    :is(html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .article-content h3 {
        color: #f1f5f9;
    }
    :is(html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .article-content p.lead {
        color: #e2e8f0;
    }
    :is(html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .article-content blockquote {
        background: #162033;
        color: #cbd5e1;
        border-left-color: #60a5fa;
    }
    :is(html.dark, html:has(> head > meta[name="color-scheme"][content="dark"])) .article-content blockquote cite {
        color: #93c5fd;
    }
</style>
@endsection
