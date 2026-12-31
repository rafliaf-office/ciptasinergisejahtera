@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Message Notification -->
    @if(isset($errors) && $errors->any())
        <div class="p-3 surface-soft-rose border border-danger-subtle rounded-4 text-danger shadow-sm">
            <div class="d-flex align-items-center gap-3 mb-1">
                <div class="w-8 h-8 rounded-3 surface-soft-rose d-flex align-items-center justify-content-center text-danger flex-shrink-0">
                    <i class="fa-solid fa-triangle-exclamation fs-6"></i>
                </div>
                <h4 class="fs-sm fw-bold">Terjadi Kesalahan Input</h4>
            </div>
            <ul class="fs-xs text-danger ms-3 bs-stack-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. Header & Navigation Toolbar -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100 flex-shrink-0">
                <i class="fa-solid fa-newspaper fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="fs-3 fw-bold text-body">Manajemen Berita & Informasi</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                        <i class="fa-solid fa-globe fs-2xs me-2 text-primary"></i> Portal Publik PT CSS
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Kelola artikel berita, pengumuman operasional, teknologi depo, CSR, dan panduan layanan untuk ditampilkan di website.</p>
            </div>
        </div>

        <!-- Action Controls -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('news') }}" data-target="_blank" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3">
                <i class="fa-solid fa-arrow-up-right-from-square fs-xs text-body-secondary"></i>
                <span>Lihat Halaman Publik</span>
            </button>

            <button type="button" onclick="openCreateNewsModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200 cursor-pointer">
                <i class="fa-solid fa-plus fs-sm"></i>
                <span>Tambah Berita Baru</span>
            </button>
        </div>
    </div>

    <!-- 2. Ringkasan Metrik KPI Berita -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 gap-sm-3">
        <!-- Metric 1: Total Berita -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Berita</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-newspaper"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-body">{{ $kpi['total'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Artikel</span>
            </div>
            <div class="mt-1 fs-2xs text-indigo fw-medium text-truncate">
                Semua artikel terdaftar
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-indigo"></div>
        </div>

        <!-- Metric 2: Published -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Dipublikasikan</span>
                <span class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-success">{{ $kpi['published'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Tayang Aktif</span>
            </div>
            <div class="mt-1 fs-2xs text-success fw-medium text-truncate">
                Dapat diakses publik
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-success text-white"></div>
        </div>

        <!-- Metric 3: Draft -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Draft / Disimpan</span>
                <span class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-pen-ruler"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-warning">{{ $kpi['draft'] }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Draft</span>
            </div>
            <div class="mt-1 fs-2xs text-warning fw-medium text-truncate">
                Belum dipublikasikan
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-amber"></div>
        </div>

        <!-- Metric 4: Total Views -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Pembaca</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-eye"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-indigo">{{ number_format($kpi['total_views']) }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Views</span>
            </div>
            <div class="mt-1 fs-2xs text-indigo fw-medium text-truncate">
                {{ $kpi['featured'] }} Artikel Utama (Featured)
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-indigo"></div>
        </div>
    </div>

    <!-- 3. Filter & Search Bar -->
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <form action="{{ route('super.news') }}" method="GET" class="d-grid bs-cols-1 bs-md-cols-12 gap-3 align-items-center">
            <!-- Search Box -->
            <div class="bs-md-col-span-5 position-relative">
                <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-xs"></i>
                <input autocomplete="off" type="text" name="q" value="{{ $search }}" placeholder="Cari judul berita, tag, atau isi artikel..." class="w-100 ps-3 pe-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
            </div>

            <!-- Category Filter -->
            <div class="bs-md-col-span-3">
                <select name="category" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body-secondary">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $catKey => $catLabel)
                        <option value="{{ $catKey }}" {{ $selectedCategory === $catKey ? 'selected' : '' }}>{{ $catLabel }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="bs-md-col-span-2">
                <select name="status" onchange="this.form.submit()" class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body-secondary">
                    <option value="all" {{ empty($selectedStatus) || $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="published" {{ $selectedStatus === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                    <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ $selectedStatus === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                </select>
            </div>

            <!-- Submit / Reset Buttons -->
            <div class="bs-md-col-span-2 d-flex align-items-center gap-2">
                <button type="submit" class="flex-grow-1 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-filter fs-2xs"></i>
                    <span>Filter</span>
                </button>
                @if(!empty($search) || (!empty($selectedCategory) && $selectedCategory !== 'all') || (!empty($selectedStatus) && $selectedStatus !== 'all'))
                    <a href="{{ route('super.news') }}" class="px-2 py-2 fs-xs fw-medium text-body-secondary bg-body-tertiary rounded-3" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4. Daftar Tabel Berita -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="w-100 text-start fs-xs border-collapse text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">Artikel Berita</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Penulis & Tanggal</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-center">Utama (Featured)</th>
                        <th class="py-3 px-3 text-center">Views</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fw-medium text-body-secondary">
                    @forelse($newsList as $item)
                        @php
                            $catColors = $item->category_color;
                        @endphp
                        <tr class="group">
                            <!-- Title & Image -->
                            <td class="py-3 px-3 max-w-sm">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="w-16 h-12 rounded-3 overflow-hidden bg-body-tertiary flex-shrink-0 border border-secondary-subtle position-relative shadow-sm">
                                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-100 h-100 object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('news.detail', $item->slug) }}" target="_blank" class="fs-xs fw-bold text-body line-clamp-2" title="{{ $item->title }}">
                                            {{ $item->title }}
                                        </a>
                                        <p class="fs-2xs text-body-secondary line-clamp-1 mt-1">{{ $item->summary }}</p>
                                        <span class="fs-2xs text-body-secondary font-monospace">/news/{{ $item->slug }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="py-3 px-3 text-nowrap">
                                <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-2xs fw-semibold border {{ $catColors['bg'] }}">
                                    <i class="fa-solid {{ $catColors['icon'] }} fs-2xs"></i>
                                    {{ $item->category }}
                                </span>
                            </td>

                            <!-- Author & Date -->
                            <td class="py-3 px-3 text-nowrap">
                                <div class="d-flex flex-column">
                                    <span class="fs-xs fw-bold text-body">{{ $item->author_name ?? 'Admin CSS' }}</span>
                                    <span class="fs-2xs text-body-secondary d-flex align-items-center gap-1 mt-1">
                                        <i class="fa-regular fa-calendar fs-2xs text-body-secondary"></i>
                                        {{ $item->formatted_date }}
                                    </span>
                                </div>
                            </td>

                            <!-- Status Toggle -->
                            <td class="py-3 px-3 text-nowrap text-center">
                                <form action="{{ route('super.news_toggle_status', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold cursor-pointer {{ $item->status === 'published' ? 'surface-soft-emerald text-success border border-success-subtle' : ($item->status === 'draft' ? 'surface-soft-amber text-warning border border-warning-subtle' : 'bg-body-tertiary text-body-secondary') }}" title="Klik untuk beralih status">
                                        <span class="w-1.5 h-1.5 rounded-pill {{ $item->status === 'published' ? 'bg-success text-white' : ($item->status === 'draft' ? 'btn-amber' : 'bg-secondary') }}"></span>
                                        {{ ucfirst($item->status) }}
                                    </button>
                                </form>
                            </td>

                            <!-- Featured Toggle -->
                            <td class="py-3 px-3 text-nowrap text-center">
                                <form action="{{ route('super.news_toggle_featured', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-3 cursor-pointer {{ $item->is_featured ? 'text-warning surface-soft-amber' : 'text-light' }}" title="{{ $item->is_featured ? 'Berita Utama (Klik untuk batal)' : 'Bukan Berita Utama (Klik untuk jadikan utama)' }}">
                                        <i class="fa-solid fa-star fs-sm"></i>
                                    </button>
                                </form>
                            </td>

                            <!-- Views Count -->
                            <td class="py-3 px-3 text-nowrap text-center">
                                <span class="d-inline-flex align-items-center gap-1 fs-xs fw-semibold text-body-secondary bg-body-tertiary px-2 py-1 rounded-2 border border-secondary-subtle">
                                    <i class="fa-regular fa-eye text-body-secondary fs-2xs"></i>
                                    {{ number_format($item->views_count) }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-3 text-nowrap text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <!-- Preview Link -->
                                    <button type="button" data-href="{{ route('news.detail', $item->slug) }}" data-target="_blank" class="w-8 h-8 rounded-3 bg-body-tertiary text-body-secondary border border-secondary-subtle d-flex align-items-center justify-content-center" title="Lihat di Web">
                                        <i class="fa-solid fa-arrow-up-right-from-square fs-xs"></i>
                                    </button>

                                    <!-- Edit Button -->
                                    <button type="button" onclick="openEditNewsModal({{ json_encode($item) }})" class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center cursor-pointer" title="Edit Berita">
                                        <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <button type="button" onclick="confirmDeleteNews({{ $item->id }}, '{{ addslashes($item->title) }}')" class="w-8 h-8 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center cursor-pointer" title="Hapus Berita">
                                        <i class="fa-solid fa-trash-can fs-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-3 px-3 text-center">
                                <div class="w-16 h-16 rounded-4 bg-body-tertiary d-flex align-items-center justify-content-center text-body-secondary mx-auto mb-3">
                                    <i class="fa-solid fa-newspaper fs-3"></i>
                                </div>
                                <h3 class="fs-sm fw-bold text-body mb-1">Tidak Ada Berita Ditemukan</h3>
                                <p class="fs-xs text-body-secondary max-w-sm mx-auto mb-3">Belum ada artikel berita yang cocok dengan kriteria pencarian Anda.</p>
                                <button type="button" onclick="openCreateNewsModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 cursor-pointer">
                                    <i class="fa-solid fa-plus fs-xs"></i>
                                    <span>Tulis Berita Pertama</span>
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($newsList->hasPages())
            <div class="px-3 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between">
                {{ $newsList->links() }}
            </div>
        @endif
    </div>

</div>

<!-- ======================================================================= -->
<!-- MODAL TAMBAH / EDIT BERITA                                              -->
<!-- ======================================================================= -->
<div id="news-modal" class="position-fixed inset-0 z-50 overflow-y-auto d-none" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-end justify-content-center min-vh-100 pt-3 px-3 pb-3 text-center d-sm-block p-sm-0">
        <!-- Backdrop -->
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeNewsModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <!-- Modal Panel -->
        <div class="position-relative d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-4xl w-100 border border-secondary-subtle">
            <form id="news-form" method="POST" action="{{ route('super.news_store') }}" enctype="multipart/form-data">
                @csrf
                <div id="form-method-container"></div>

                <!-- Modal Header -->
                <div class="px-3 py-3 text-white d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white border border-white/20">
                            <i id="modal-header-icon" class="fa-solid fa-plus fs-6"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-white" id="modal-title">Tambah Berita & Informasi Baru</h3>
                            <p class="fs-xs text-indigo" id="modal-subtitle">Tulis artikel lengkap untuk dipublikasikan di portal web</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeNewsModal()" class="w-8 h-8 rounded-3 bg-body text-white d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-xmark fs-sm"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-3 py-3 bs-stack-4 max-h-[75vh] overflow-y-auto custom-scrollbar">
                    
                    <!-- Row 1: Title & Slug -->
                    <div class="bs-stack-3">
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                Judul Berita <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="news-title-input" name="title" required placeholder="Contoh: Penerapan Smart Gate 2.0 di Terminal Depo Surabaya" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 fw-medium text-body">
                        </div>

                        <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Slug URL (Otomatis/Kustom)
                                </label>
                                <div class="d-flex align-items-center">
                                    <span class="px-3 py-2 fs-xs text-body-secondary bg-body-tertiary border border-r-0 border-secondary-subtle rounded-l-xl font-monospace">/news/</span>
                                    <input type="text" id="news-slug-input" name="slug" placeholder="penerapan-smart-gate-20" class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-r-xl font-monospace text-body-secondary">
                                </div>
                            </div>

                            <div>
                                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                    Kategori Berita <span class="text-danger">*</span>
                                </label>
                                <select id="news-category-input" name="category" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 text-body">
                                    <option value="Operasional">Operasional Depo</option>
                                    <option value="Pengumuman">Pengumuman Resmi</option>
                                    <option value="Teknologi">Teknologi & Sistem</option>
                                    <option value="CSR & Acara">CSR & Acara</option>
                                    <option value="Panduan">Panduan & SOP</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Excerpt / Ringkasan -->
                    <div>
                        <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                            Ringkasan Singkat / Excerpt <span class="text-danger">*</span>
                            <span class="fs-2xs fw-normal text-body-secondary text-lowercase">(Tampil pada kartu pratinjau berita)</span>
                        </label>
                        <textarea id="news-summary-input" name="summary" rows="2" required placeholder="Ringkasan 1-2 kalimat mengenai pokok berita..." class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body"></textarea>
                    </div>

                    <!-- Row 3: Konten Lengkap -->
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase">
                                Isi Artikel Lengkap (HTML / Teks) <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex align-items-center gap-1 fs-xs">
                                <button type="button" onclick="insertTag('h3')" class="px-2 py-1 bg-body-tertiary rounded-2 text-body-secondary font-monospace fs-2xs">+H3</button>
                                <button type="button" onclick="insertTag('p')" class="px-2 py-1 bg-body-tertiary rounded-2 text-body-secondary font-monospace fs-2xs">+P</button>
                                <button type="button" onclick="insertTag('ul')" class="px-2 py-1 bg-body-tertiary rounded-2 text-body-secondary font-monospace fs-2xs">+List</button>
                                <button type="button" onclick="insertTag('blockquote')" class="px-2 py-1 bg-body-tertiary rounded-2 text-body-secondary font-monospace fs-2xs">+Kutipan</button>
                            </div>
                        </div>
                        <textarea id="news-content-input" name="content" rows="9" required placeholder="Tuliskan isi artikel lengkap di sini (mendukung format paragraf <p>, subjudul <h3>, daftar <ul><li>, dan kutipan <blockquote>)..." class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 font-monospace text-body lh-lg"></textarea>
                    </div>

                    <!-- Row 4: Foto Sampul & Thumbnail -->
                    <div class="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle bs-stack-3">
                        <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase">
                            Foto Sampul / Thumbnail Artikel
                        </label>
                        <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3 align-items-center">
                            <!-- File Upload -->
                            <div>
                                <label class="d-block fs-2xs fw-medium text-body-secondary mb-1">Upload Berkas Gambar (Maks 5MB)</label>
                                <input type="file" name="thumbnail_file" id="news-file-input" accept="image/*" class="w-100 fs-xs text-body-secondary cursor-pointer">
                            </div>

                            <!-- Image URL Alternative -->
                            <div>
                                <label class="d-block fs-2xs fw-medium text-body-secondary mb-1">Atau Gunakan Tautan Gambar Eksternal (URL)</label>
                                <input type="url" name="thumbnail_url" id="news-url-input" placeholder="https://images.unsplash.com/..." class="w-100 px-3 py-2 fs-xs bg-body border border-secondary-subtle rounded-3 text-body-secondary">
                            </div>
                        </div>

                        <!-- Live Thumbnail Preview -->
                        <div id="thumb-preview-container" class="d-none align-items-center gap-3 pt-2 border-top border-secondary-subtle">
                            <div class="w-20 h-14 rounded-3 overflow-hidden bg-body-secondary border border-secondary-subtle flex-shrink-0">
                                <img id="thumb-preview-img" src="" class="w-100 h-100 object-cover">
                            </div>
                            <div class="fs-xs text-body-secondary">
                                <span class="fw-semibold text-body">Pratinjau Gambar Sampul Terpilih</span>
                                <p class="fs-2xs text-body-secondary">Gambar akan disesuaikan dengan rasio 16:9 saat tayang.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: Metadata (Author, Tags, Reading Time, Status, Featured) -->
                    <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                Nama Penulis / Divisi
                            </label>
                            <input type="text" id="news-author-input" name="author_name" value="{{ auth()->user()?->name ?? 'Admin Depo CSS' }}" placeholder="Humas PT CSS" class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body">
                        </div>

                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                Tags (Pisahkan Koma)
                            </label>
                            <input type="text" id="news-tags-input" name="tags" placeholder="Smart Gate, Depo, Logistik" class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body">
                        </div>

                        <div>
                            <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-2">
                                Estimasi Waktu Baca
                            </label>
                            <input type="text" id="news-readtime-input" name="read_time" placeholder="3 min baca" class="w-100 px-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3 text-body">
                        </div>
                    </div>

                    <!-- Row 6: Status Publikasi & Featured Star -->
                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3 p-3 surface-soft-indigo rounded-4 border border-primary-subtle">
                        <div>
                            <label class="d-block fs-xs fw-bold text-body text-uppercase mb-2">
                                Status Publikasi <span class="text-danger">*</span>
                            </label>
                            <select id="news-status-input" name="status" required class="w-100 px-3 py-2 fs-xs fw-semibold bg-body border border-primary-subtle rounded-3 text-indigo">
                                <option value="published">🚀 Langsung Publikasikan (Published)</option>
                                <option value="draft">📝 Simpan Sebagai Konsep (Draft)</option>
                                <option value="archived">📦 Arsipkan (Archived)</option>
                            </select>
                        </div>

                        <div class="d-flex align-items-center gap-3 pt-3">
                            <label class="position-relative d-inline-flex align-items-center cursor-pointer">
                                <input type="checkbox" id="news-featured-input" name="is_featured" value="1" class="visually-hidden">
                                <div class="w-11 h-6 bg-body-secondary rounded-pill"></div>
                            </label>
                            <div>
                                <span class="fs-xs fw-bold text-body">Jadikan Berita Utama (Featured)</span>
                                <p class="fs-2xs text-body-secondary">Akan ditampilkan di spotlight banner paling atas</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                    <button type="button" onclick="closeNewsModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="modal-submit-btn" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow shadow-indigo-200 cursor-pointer">
                        <i class="fa-solid fa-paper-plane fs-xs"></i>
                        <span>Simpan & Publikasikan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================================= -->
<!-- MODAL DELETE CONFIRMATION                                               -->
<!-- ======================================================================= -->
<div id="delete-news-modal" class="position-fixed inset-0 z-50 overflow-y-auto d-none">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeDeleteNewsModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="position-relative d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-md w-100 border border-secondary-subtle p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-12 h-12 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                    <i class="fa-solid fa-trash-can"></i>
                </div>
                <div>
                    <h3 class="fs-6 fw-bold text-body">Hapus Artikel Berita?</h3>
                    <p class="fs-xs text-body-secondary mt-1">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            </div>

            <p class="fs-xs text-body-secondary mt-3 p-3 surface-soft-rose rounded-3 border border-danger-subtle">
                Anda akan menghapus artikel: <br>
                <strong class="text-danger fw-semibold" id="delete-news-title"></strong>
            </p>

            <form id="delete-news-form" method="POST" action="" class="mt-3 d-flex align-items-center justify-content-end gap-2">
                @csrf
                <button type="button" onclick="closeDeleteNewsModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white bg-danger rounded-3 shadow-sm shadow-red-200 cursor-pointer">
                    Ya, Hapus Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const newsModal = document.getElementById('news-modal');
    const newsForm = document.getElementById('news-form');
    const modalTitle = document.getElementById('modal-title');
    const modalSubtitle = document.getElementById('modal-subtitle');
    const modalHeaderIcon = document.getElementById('modal-header-icon');
    const modalSubmitBtn = document.getElementById('modal-submit-btn');
    const formMethodContainer = document.getElementById('form-method-container');

    const titleInput = document.getElementById('news-title-input');
    const slugInput = document.getElementById('news-slug-input');
    const categoryInput = document.getElementById('news-category-input');
    const summaryInput = document.getElementById('news-summary-input');
    const contentInput = document.getElementById('news-content-input');
    const urlInput = document.getElementById('news-url-input');
    const fileInput = document.getElementById('news-file-input');
    const authorInput = document.getElementById('news-author-input');
    const tagsInput = document.getElementById('news-tags-input');
    const readtimeInput = document.getElementById('news-readtime-input');
    const statusInput = document.getElementById('news-status-input');
    const featuredInput = document.getElementById('news-featured-input');

    const thumbPreviewContainer = document.getElementById('thumb-preview-container');
    const thumbPreviewImg = document.getElementById('thumb-preview-img');

    // Auto generate slug from title when typing title (only if slug is untouched)
    let slugTouched = false;
    titleInput.addEventListener('input', function() {
        if (!slugTouched) {
            slugInput.value = generateSlug(this.value);
        }
    });
    slugInput.addEventListener('input', function() {
        slugTouched = true;
    });

    function generateSlug(text) {
        return text.toString().toLowerCase().trim()
            .replace(/&/g, '-and-')
            .replace(/[\s\W-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    // Image preview from URL
    urlInput.addEventListener('input', function() {
        if (this.value.trim().length > 0) {
            thumbPreviewImg.src = this.value;
            thumbPreviewContainer.classList.remove('d-none');
            thumbPreviewContainer.classList.add('flex');
        } else {
            thumbPreviewContainer.classList.add('d-none');
            thumbPreviewContainer.classList.remove('flex');
        }
    });

    // Image preview from file
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                thumbPreviewImg.src = e.target.result;
                thumbPreviewContainer.classList.remove('d-none');
                thumbPreviewContainer.classList.add('flex');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    function openCreateNewsModal() {
        slugTouched = false;
        newsForm.reset();
        newsForm.action = "{{ route('super.news_store') }}";
        formMethodContainer.innerHTML = '';

        modalTitle.textContent = "Tambah Berita & Informasi Baru";
        modalSubtitle.textContent = "Tulis artikel lengkap untuk dipublikasikan di portal web";
        modalHeaderIcon.className = "fa-solid fa-plus fs-6";
        modalSubmitBtn.innerHTML = '<i class="fa-solid fa-paper-plane fs-xs"></i><span>Simpan & Publikasikan</span>';

        thumbPreviewContainer.classList.add('d-none');
        thumbPreviewContainer.classList.remove('flex');
        thumbPreviewImg.src = "";

        newsModal.classList.remove('d-none');
    }

    function openEditNewsModal(item) {
        slugTouched = true;
        newsForm.reset();
        newsForm.action = "/super/news/" + item.id + "/update";
        formMethodContainer.innerHTML = '';

        modalTitle.textContent = "Edit Artikel Berita";
        modalSubtitle.textContent = "Perbarui isi berita atau sesuaikan status publikasi";
        modalHeaderIcon.className = "fa-solid fa-pen-to-square fs-6";
        modalSubmitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk fs-xs"></i><span>Simpan Perubahan</span>';

        titleInput.value = item.title || '';
        slugInput.value = item.slug || '';
        categoryInput.value = item.category || 'Operasional';
        summaryInput.value = item.summary || '';
        contentInput.value = item.content || '';
        authorInput.value = item.author_name || '';
        tagsInput.value = item.tags || '';
        readtimeInput.value = item.read_time || '';
        statusInput.value = item.status || 'published';
        featuredInput.checked = !!item.is_featured;

        if (item.thumbnail) {
            urlInput.value = item.thumbnail.startsWith('http') ? item.thumbnail : '';
            thumbPreviewImg.src = item.thumbnail_url || item.thumbnail;
            thumbPreviewContainer.classList.remove('d-none');
            thumbPreviewContainer.classList.add('flex');
        } else {
            urlInput.value = '';
            thumbPreviewContainer.classList.add('d-none');
            thumbPreviewContainer.classList.remove('flex');
        }

        newsModal.classList.remove('d-none');
    }

    function closeNewsModal() {
        newsModal.classList.add('d-none');
    }

    // Quick tag insertion helper for textarea
    function insertTag(tagName) {
        const textarea = contentInput;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        let replacement = "";

        if (tagName === 'h3') {
            replacement = selectedText ? `<h3>${selectedText}</h3>` : `<h3>Subjudul Bagian</h3>\n`;
        } else if (tagName === 'p') {
            replacement = selectedText ? `<p>${selectedText}</p>` : `<p>Tulis paragraf di sini...</p>\n`;
        } else if (tagName === 'ul') {
            replacement = `<ul>\n    <li>Poin 1</li>\n    <li>Poin 2</li>\n</ul>\n`;
        } else if (tagName === 'blockquote') {
            replacement = `<blockquote>\n    "${selectedText || 'Kutipan penting di sini...'}"\n    <cite>— Sumber Kutipan</cite>\n</blockquote>\n`;
        }

        textarea.setRangeText(replacement, start, end, 'end');
        textarea.focus();
    }

    // Delete Confirmation
    const deleteNewsModal = document.getElementById('delete-news-modal');
    const deleteNewsForm = document.getElementById('delete-news-form');
    const deleteNewsTitle = document.getElementById('delete-news-title');

    function confirmDeleteNews(id, title) {
        deleteNewsTitle.textContent = title;
        deleteNewsForm.action = "/super/news/" + id + "/delete";
        deleteNewsModal.classList.remove('d-none');
    }

    function closeDeleteNewsModal() {
        deleteNewsModal.classList.add('d-none');
    }
</script>
@endsection
