@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Message Notification -->
    <!-- 1. Header & Navigation Toolbar -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100 flex-shrink-0">
                <i class="fa-solid fa-folder-tree fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="fs-3 fw-bold text-body">Pusat Arsip & Dokumen Depo</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                        <i class="fa-solid fa-shield-check fs-2xs me-2 text-success"></i> Repositori Terverifikasi
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Kelola berkas operasional depo: EIR, Surat Jalan, Manifest Kapal, Invoice Billing, Sertifikat CSC, dan Kontrak Mitra.</p>
            </div>
        </div>

        <!-- Action Controls -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- View Mode Switcher (Grid vs List) -->
            <div class="d-flex align-items-center p-1 bg-body-tertiary rounded-3">
                <button type="button" onclick="switchDocView('grid')" id="doc-tab-grid" class="doc-view-btn px-3 py-2 rounded-3 fs-xs fw-semibold {{ $viewMode == 'd-grid' ? 'bg-body text-indigo shadow-sm' : 'text-body-secondary' }}" title="Tampilan Kartu (Grid)">
                    <i class="fa-solid fa-grip me-1"></i> Grid
                </button>
                <button type="button" onclick="switchDocView('list')" id="doc-tab-list" class="doc-view-btn px-3 py-2 rounded-3 fs-xs fw-semibold {{ $viewMode == 'list' ? 'bg-body text-indigo shadow-sm' : 'text-body-secondary' }}" title="Tampilan Tabel (List)">
                    <i class="fa-solid fa-table-list me-1"></i> Tabel
                </button>
            </div>

            <!-- Tombol Upload Dokumen -->
            <button type="button" onclick="openUploadDocModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200 cursor-pointer">
                <i class="fa-solid fa-cloud-arrow-up fs-sm"></i>
                <span>Upload Dokumen</span>
            </button>
        </div>
    </div>

    <!-- 2. Ringkasan Metrik Dokumen -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 gap-sm-3">
        <!-- Metric 1: Total Dokumen -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Berkas</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-file-invoice"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-body">{{ $totalDocuments }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Dokumen</span>
            </div>
            <div class="mt-1 fs-2xs text-indigo fw-medium text-truncate">
                Tersimpan di Cloud Storage
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-indigo"></div>
        </div>

        <!-- Metric 2: Storage Terpakai -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Storage Terpakai</span>
                <span class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-hard-drive"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-primary">{{ $totalStorageStr }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Ukuran</span>
            </div>
            <div class="mt-1 fs-2xs text-primary fw-medium text-truncate">
                Dari 100 GB Kuota Depo
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-primary text-white"></div>
        </div>

        <!-- Metric 3: Dokumen Bulan Ini -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Bulan Ini</span>
                <span class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-success">{{ $thisMonthCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Arsip Baru</span>
            </div>
            <div class="mt-1 fs-2xs text-success fw-medium text-truncate">
                Periode {{ date('F Y') }}
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-success text-white"></div>
        </div>

        <!-- Metric 4: Menunggu Review -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Perlu Verifikasi</span>
                <span class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-warning">{{ $pendingReviewCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Menunggu</span>
            </div>
            <div class="mt-1 fs-2xs text-warning fw-medium text-truncate">
                Damage Report / Survey
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-amber"></div>
        </div>
    </div>

    <!-- 3. Kategori Folder Tabs Bar -->
    <div class="bg-body p-2 p-sm-3 rounded-4 border border-secondary-subtle shadow-sm overflow-x-auto custom-scrollbar">
        <div class="d-flex align-items-center gap-2 gap-sm-2 min-w-max">
            <button type="button" data-href="{{ route('super.document', ['category' => 'all', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'all' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Semua Dokumen</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'all' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['all'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'eir', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'eir' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-receipt"></i>
                <span>EIR (Gate In/Out)</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'eir' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['eir'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'do', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'do' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-truck-ramp-box"></i>
                <span>Surat Jalan / DO</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'do' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['do'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'manifest', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'manifest' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-ship"></i>
                <span>Manifest Kapal</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'manifest' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['manifest'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'invoice', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'invoice' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Faktur & Invoice</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'invoice' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['invoice'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'csc', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'csc' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-certificate"></i>
                <span>Sertifikat CSC</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'csc' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['csc'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'survey', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'survey' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-wrench"></i>
                <span>Damage Report</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'survey' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['survey'] ?? 0 }}</span>
            </button>

            <button type="button" data-href="{{ route('super.document', ['category' => 'contract', 'file_type' => $selectedFileType, 'customer' => $selectedCustomer, 'view' => $viewMode, 'search' => $searchQuery]) }}"
               class="px-3 py-2 rounded-3 fs-xs fw-bold d-flex align-items-center gap-2 {{ $selectedCategory == 'contract' ? 'btn-indigo text-white shadow-sm' : 'text-body-secondary' }}">
                <i class="fa-solid fa-handshake"></i>
                <span>Kontrak & MoU</span>
                <span class="px-2 py-1 rounded-pill fs-2xs {{ $selectedCategory == 'contract' ? 'bg-body text-white' : 'bg-body-secondary text-body-secondary' }}">{{ $categoryCounts['contract'] ?? 0 }}</span>
            </button>
        </div>
    </div>

    <!-- 4. Filter Toolbar & Search Bar -->
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <form method="GET" action="{{ route('super.document') }}" id="docFilterForm" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <input type="hidden" name="category" value="{{ $selectedCategory }}">
            <input type="hidden" name="view" id="activeDocViewInput" value="{{ $viewMode }}">

            <!-- Live Search Bar -->
            <div class="position-relative flex-grow-1 min-w-[220px]">
                <div class="pe-none position-absolute inset-y-0 start-0 d-flex align-items-center ps-3 text-body-secondary">
                    <i class="fa-solid fa-magnifying-glass fs-xs"></i>
                </div>
                <input autocomplete="off" type="search" name="search" value="{{ $searchQuery }}" placeholder="Cari judul berkas, no. EIR/DO, tag, atau mitra..."
                       class="w-100 ps-3 pe-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
            </div>

            <!-- Filter Format Berkas -->
            <div class="position-relative">
                <select name="file_type" onchange="document.getElementById('docFilterForm').submit()" class="appearance-none bg-body-tertiary border border-secondary-subtle text-body-secondary fs-xs fw-medium rounded-3 ps-3 pe-3 py-2 cursor-pointer">
                    <option value="all" {{ $selectedFileType == 'all' ? 'selected' : '' }}>📄 Semua Format</option>
                    <option value="pdf" {{ $selectedFileType == 'pdf' ? 'selected' : '' }}>📕 PDF Document</option>
                    <option value="xlsx" {{ $selectedFileType == 'xlsx' ? 'selected' : '' }}>📊 Excel (XLSX)</option>
                    <option value="docx" {{ $selectedFileType == 'docx' ? 'selected' : '' }}>📝 Word (DOCX)</option>
                    <option value="png" {{ $selectedFileType == 'png' ? 'selected' : '' }}>🖼️ Gambar (PNG/JPG)</option>
                </select>
                <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center px-2 text-body-secondary">
                    <i class="fa-solid fa-chevron-down fs-xs"></i>
                </div>
            </div>

            <!-- Filter Customer -->
            <div class="position-relative">
                <select name="customer" onchange="document.getElementById('docFilterForm').submit()" class="appearance-none bg-body-tertiary border border-secondary-subtle text-body-secondary fs-xs fw-medium rounded-3 ps-3 pe-3 py-2 cursor-pointer max-w-[180px] text-truncate">
                    <option value="all" {{ $selectedCustomer == 'all' ? 'selected' : '' }}>🏢 Semua Mitra</option>
                    @foreach($customersList as $cName)
                        <option value="{{ $cName }}" {{ $selectedCustomer == $cName ? 'selected' : '' }}>{{ $cName }}</option>
                    @endforeach
                </select>
                <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center px-2 text-body-secondary">
                    <i class="fa-solid fa-chevron-down fs-xs"></i>
                </div>
            </div>

            <button type="submit" class="px-3 py-2 fs-xs fw-bold text-body-secondary bg-body-tertiary rounded-3">
                Filter
            </button>

            @if($searchQuery || $selectedCategory != 'all' || $selectedFileType != 'all' || $selectedCustomer != 'all')
                <button type="button" data-href="{{ route('super.document') }}" class="border-0 bg-transparent px-3 py-2 fs-xs fw-semibold text-danger rounded-3">
                    Reset Filter
                </button>
            @endif
        </form>

        <div class="fs-xs text-body-secondary fw-medium flex-shrink-0">
            Ditemukan <span class="fw-bold text-body">{{ count($filteredDocs) }}</span> dokumen
        </div>
    </div>

    <!-- 5. VIEW CONTAINER (GRID OR LIST) -->

    <!-- A. GRID / CARD VIEW -->
    <div id="doc-view-grid" class="doc-view-container {{ $viewMode == 'd-grid' ? 'd-grid' : 'd-none' }} bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3 gap-sm-4">
        @forelse($filteredDocs as $doc)
            @php
                $ext = $doc['file_type'] ?? 'pdf';
                $iconClass = match($ext) {
                    'pdf' => 'fa-file-pdf text-danger',
                    'xlsx' => 'fa-file-excel text-success',
                    'docx' => 'fa-file-word text-primary',
                    'png' => 'fa-file-image text-indigo',
                    default => 'fa-file-lines text-body-secondary',
                };
                $badgeBg = match($ext) {
                    'pdf' => 'border surface-soft-rose text-danger border-danger-subtle',
                    'xlsx' => 'border surface-soft-emerald text-success border-success-subtle',
                    'docx' => 'border surface-soft-cyan text-primary border-info-subtle',
                    'png' => 'border surface-soft-indigo text-indigo border-primary-subtle',
                    default => 'border bg-body-tertiary text-body-secondary border-secondary-subtle',
                };
            @endphp
            <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 d-flex flex-column justify-content-between group position-relative overflow-hidden">
                
                <!-- Card Top: File Type & Actions -->
                <div>
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="w-10 h-10 rounded-3 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-center fs-4 flex-shrink-0">
                                <i class="fa-solid {{ $iconClass }}"></i>
                            </div>
                            <div>
                                <span class="d-inline-block fs-2xs fw-bold text-uppercase px-2 py-1 rounded-2 border {{ $badgeBg }}">
                                    {{ strtoupper($ext) }}
                                </span>
                                <span class="fs-2xs text-body-secondary d-block mt-1">{{ $doc['file_size'] }}</span>
                            </div>
                        </div>

                        <!-- Dropdown Menu / Status Badge -->
                        <div>
                            @if(($doc['status'] ?? '') == 'verified')
                                <span class="d-inline-flex align-items-center fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success border border-success-subtle">
                                    <i class="fa-solid fa-circle-check me-1 text-success"></i> Valid
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-amber text-warning border border-warning-subtle">
                                    <i class="fa-solid fa-clock me-1 text-warning"></i> Review
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Doc Number & Title -->
                    <div class="bs-stack-1">
                        <span class="fs-2xs font-monospace fw-semibold text-indigo d-block">
                            {{ $doc['doc_number'] }}
                        </span>
                        <h2 class="fs-sm fw-bold text-body lh-sm line-clamp-2 cursor-pointer" onclick="showDocPreviewModal({{ json_encode($doc) }})">
                            {{ $doc['title'] }}
                        </h2>
                    </div>

                    <!-- Customer & Category Meta -->
                    <div class="mt-3 pt-3 border-top border-secondary-subtle bs-stack-2 fs-xs text-body-secondary">
                        <div class="d-flex align-items-center gap-2 text-truncate">
                            <i class="fa-solid fa-building text-body-secondary w-4 text-center"></i>
                            <span class="fw-medium text-body-secondary text-truncate">{{ $doc['customer'] }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-truncate">
                            <i class="fa-regular fa-calendar text-body-secondary w-4 text-center"></i>
                            <span>{{ date('d M Y', strtotime($doc['upload_date'])) }} ({{ $doc['uploaded_by'] ?? 'Admin' }})</span>
                        </div>
                    </div>

                    <!-- Tags -->
                    @if(!empty($doc['tags']))
                        <div class="d-flex flex-wrap gap-1 mt-3">
                            @foreach($doc['tags'] as $t)
                                <span class="fs-2xs fw-medium bg-body-tertiary text-body-secondary px-2 py-1 rounded-2">#{{ $t }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Card Bottom Action Toolbar -->
                <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                    <button type="button" onclick="showDocPreviewModal({{ json_encode($doc) }})" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                        <i class="fa-regular fa-eye"></i>
                        <span>Detail</span>
                    </button>

                    <div class="d-flex align-items-center gap-2">
                        <button type="button" onclick="openEditDocModal({{ json_encode($doc) }})" class="p-2 text-body-secondary rounded-3" title="Edit Metadata Dokumen">
                            <i class="fa-solid fa-pen-to-square fs-xs"></i>
                        </button>
                        <button type="button" data-href="{{ route('super.document_download', $doc['id']) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm" title="Unduh Berkas">
                            <i class="fa-solid fa-download fs-xs"></i>
                            <span>Unduh</span>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bs-sm-col-span-2 bs-lg-col-span-3 text-center py-3 bg-body rounded-4 border border-dashed border-secondary-subtle p-3">
                <i class="fa-solid fa-folder-open display-6 text-light mb-3 d-block"></i>
                <h3 class="fs-6 fw-bold text-body">Tidak ada dokumen yang ditemukan</h3>
                <p class="fs-xs text-body-secondary mt-1 max-w-sm mx-auto">Tidak ada berkas yang sesuai dengan kriteria filter atau pencarian Anda. Silakan coba filter lain atau unggah dokumen baru.</p>
                <button type="button" onclick="openUploadDocModal()" class="mt-3 d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Dokumen Sekarang
                </button>
            </div>
        @endforelse
    </div>

    <!-- B. TABLE / LIST VIEW -->
    <div id="doc-view-list" class="doc-view-container {{ $viewMode == 'list' ? 'd-block' : 'd-none' }} bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="w-100 text-start border-collapse fs-xs text-nowrap">
                <thead>
                    <tr class="border-bottom border-secondary-subtle bg-body-tertiary fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">Dokumen & Referensi</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Mitra / Customer</th>
                        <th class="py-3 px-3">Format & Ukuran</th>
                        <th class="py-3 px-3">Tanggal Upload</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @forelse($filteredDocs as $ldoc)
                        @php
                            $lext = $ldoc['file_type'] ?? 'pdf';
                            $liconClass = match($lext) {
                                'pdf' => 'fa-file-pdf text-danger',
                                'xlsx' => 'fa-file-excel text-success',
                                'docx' => 'fa-file-word text-primary',
                                'png' => 'fa-file-image text-indigo',
                                default => 'fa-file-lines text-body-secondary',
                            };
                        @endphp
                        <tr class="group">
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="w-8 h-8 rounded-3 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-center fs-sm flex-shrink-0">
                                        <i class="fa-solid {{ $liconClass }}"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold text-body cursor-pointer line-clamp-1" onclick="showDocPreviewModal({{ json_encode($ldoc) }})">
                                            {{ $ldoc['title'] }}
                                        </h3>
                                        <span class="font-monospace fs-2xs text-indigo">{{ $ldoc['doc_number'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 fw-medium text-body-secondary">
                                {{ $ldoc['category_name'] ?? ucfirst($ldoc['category']) }}
                            </td>
                            <td class="py-3 px-3 fw-semibold text-body">
                                {{ $ldoc['customer'] }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="fw-bold text-uppercase fs-2xs px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary">{{ $lext }}</span>
                                <span class="text-body-secondary ms-1">({{ $ldoc['file_size'] }})</span>
                            </td>
                            <td class="py-3 px-3 text-body-secondary">
                                <div>{{ date('d M Y', strtotime($ldoc['upload_date'])) }}</div>
                                <div class="fs-2xs text-body-secondary">{{ $ldoc['uploaded_by'] ?? 'Admin' }}</div>
                            </td>
                            <td class="py-3 px-3 text-center">
                                @if(($ldoc['status'] ?? '') == 'verified')
                                    <span class="d-inline-flex align-items-center fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success border border-success-subtle">
                                        Valid
                                    </span>
                                @else
                                    <span class="d-inline-flex align-items-center fs-2xs fw-bold px-2 py-1 rounded-pill surface-soft-amber text-warning border border-warning-subtle">
                                        Review
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <button type="button" onclick="showDocPreviewModal({{ json_encode($ldoc) }})" class="p-2 text-body-secondary rounded-3" title="Lihat Detail">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                    <button type="button" onclick="openEditDocModal({{ json_encode($ldoc) }})" class="p-2 text-body-secondary rounded-3" title="Edit Metadata">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button type="button" data-href="{{ route('super.document_download', $ldoc['id']) }}" class="border-0 bg-transparent p-2 text-indigo rounded-3" title="Download Berkas">
                                        <i class="fa-solid fa-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-3 text-center text-body-secondary">
                                Tidak ada data berkas yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- MODALS DOKUMEN SECTION                                                    -->
<!-- ========================================================================= -->

<!-- 1. Modal Upload Dokumen Baru -->
<div id="uploadDocModal" class="position-fixed inset-0 z-50 d-none overflow-y-auto" aria-labelledby="modal-upload-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeUploadDocModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-xl w-100 border border-secondary-subtle">
            <!-- Modal Header -->
            <div class="btn-indigo px-3 py-3 d-flex align-items-center justify-content-between text-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                        <i class="fa-solid fa-cloud-arrow-up fs-6"></i>
                    </div>
                    <div>
                        <h3 class="fs-6 fw-bold leading-6" id="modal-upload-title">Upload Dokumen Operasional</h3>
                        <p class="fs-xs text-indigo">Unggah berkas EIR, Surat Jalan, Manifest, atau Sertifikat CSC.</p>
                    </div>
                </div>
                <button type="button" onclick="closeUploadDocModal()" class="text-white p-2 rounded-3">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('super.document_upload') }}" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-3">
                @csrf

                <!-- File Drag & Drop Zone -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">Berkas Dokumen (PDF, XLSX, DOCX, PNG) <span class="text-danger">*</span></label>
                    <div class="position-relative border border-2 border-dashed border-secondary-subtle rounded-4 p-3 text-center bg-body-tertiary cursor-pointer group">
                        <input type="file" name="file_upload" id="file_upload_input" onchange="handleFileSelected(this)" class="position-absolute inset-0 w-100 h-100 opacity-0 cursor-pointer">
                        <div id="upload-placeholder" class="bs-stack-2">
                            <i class="fa-solid fa-cloud-arrow-up fs-2 text-indigo"></i>
                            <p class="fs-xs fw-bold text-body-secondary">Tarik & Lepaskan Berkas ke Sini atau <span class="text-indigo text-decoration-underline">Pilih File</span></p>
                            <p class="fs-2xs text-body-secondary">Mendukung PDF, Excel, Word, atau Gambar (Maks. 20MB)</p>
                        </div>
                        <div id="file-info-preview" class="d-none text-start bg-body p-3 rounded-3 border border-primary-subtle">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-file-check text-indigo fs-5"></i>
                                    <div>
                                        <p class="fs-xs fw-bold text-body" id="selected-file-name">filename.pdf</p>
                                        <p class="fs-2xs text-body-secondary" id="selected-file-size">1.2 MB</p>
                                    </div>
                                </div>
                                <span class="fs-xs fw-semibold text-success">Siap Diunggah</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Judul Dokumen -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Judul Dokumen <span class="text-danger">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: EIR Gate-In 45 Unit Container (KM Meratus Jayapura)" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                </div>

                <!-- No Dokumen & Kategori -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Nomor Dokumen / Referensi</label>
                        <input type="text" name="doc_number" placeholder="Contoh: EIR/2026/09/MRT-0881" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Kategori Dokumen <span class="text-danger">*</span></label>
                        <select name="category" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="eir">🧾 Equipment Interchange Receipt (EIR)</option>
                            <option value="do">📑 Surat Jalan / Delivery Order (DO)</option>
                            <option value="manifest">🚢 Manifest & Bay Plan Kapal</option>
                            <option value="invoice">💳 Faktur & Invoice Billing</option>
                            <option value="csc">🛡️ Sertifikat CSC & Kelayakan Box</option>
                            <option value="survey">🔍 Laporan Survey & Damage Report</option>
                            <option value="contract">🤝 Kontrak Kerjasama & Legal</option>
                        </select>
                    </div>
                </div>

                <!-- Customer Terkait & Tags -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Customer / Shipping Line</label>
                        <select name="customer" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="Semua Pelanggan">Semua Pelanggan / Internal Depo</option>
                            @foreach($customersList as $cName)
                                <option value="{{ $cName }}">{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Tags / Label (Pisahkan koma)</label>
                        <input type="text" name="tags" placeholder="Contoh: Gate-In, Inbound, Meratus" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <!-- Catatan / Deskripsi -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Catatan Dokumen</label>
                    <textarea name="notes" rows="2" placeholder="Informasi tambahan mengenai berkas atau instruksi verifikasi..." class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3"></textarea>
                </div>

                <!-- Form Action Buttons -->
                <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                    <button type="button" onclick="closeUploadDocModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200">
                        Upload & Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. Modal Preview & Detail Dokumen -->
<div id="docPreviewModal" class="position-fixed inset-0 z-50 d-none overflow-y-auto" aria-labelledby="modal-preview-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeDocPreviewModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-xl w-100 border border-secondary-subtle">
            <!-- Modal Header -->
            <div class="bg-dark text-white px-3 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center text-white fs-6">
                        <i id="preview-file-icon" class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div class="min-w-0">
                        <span id="preview-category-badge" class="fs-2xs fw-bold text-uppercase btn-indigo text-indigo border border-primary-subtle px-2 py-1 rounded-2">
                            EIR
                        </span>
                        <h3 class="fs-6 fw-bold lh-sm mt-1 text-truncate" id="preview-title">Nama Dokumen</h3>
                    </div>
                </div>
                <button type="button" onclick="closeDocPreviewModal()" class="text-white p-2 rounded-3">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>

            <!-- Detail Information -->
            <div class="p-3 bs-stack-3">
                <!-- Metadata Card -->
                <div class="d-grid bs-cols-2 gap-3 bg-body-tertiary p-3 rounded-4 border border-secondary-subtle">
                    <div>
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">NOMOR DOKUMEN</span>
                        <div class="fs-xs font-monospace fw-bold text-indigo mt-1" id="preview-doc-number">
                            EIR/2026/09/MRT-0881
                        </div>
                    </div>
                    <div>
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">UKURAN & TIPE BERKAS</span>
                        <div class="fs-xs fw-bold text-body mt-1" id="preview-file-size">
                            2.4 MB (PDF Document)
                        </div>
                    </div>
                </div>

                <!-- Info List -->
                <div class="bs-stack-2 fs-xs text-body-secondary">
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-building"></i></span>
                        <span class="fw-semibold text-body-secondary w-28">Customer / Mitra:</span>
                        <span class="fw-bold text-body" id="preview-customer">PT Meratus Line</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-regular fa-calendar text-indigo"></i></span>
                        <span class="fw-semibold text-body-secondary w-28">Tanggal Upload:</span>
                        <span class="fw-bold text-body" id="preview-upload-date">21 Sep 2026</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-user text-success"></i></span>
                        <span class="fw-semibold text-body-secondary w-28">Pengunggah:</span>
                        <span class="fw-bold text-body" id="preview-uploaded-by">Budi Santoso</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-file-signature text-warning"></i></span>
                        <span class="fw-semibold text-body-secondary w-28">Nama File Asli:</span>
                        <span class="font-monospace text-body text-truncate" id="preview-file-name">EIR_MRT_0881.pdf</span>
                    </div>
                </div>

                <!-- Tags Container -->
                <div id="preview-tags-container" class="d-flex flex-wrap gap-2 pt-1"></div>

                <!-- Catatan / Keterangan -->
                <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle">
                    <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block mb-1">CATATAN BERKAS</span>
                    <p class="fs-xs text-body-secondary lh-lg" id="preview-notes">
                        Telah diverifikasi kondisi fisik dan seal intact.
                    </p>
                </div>

                <!-- Modal Action Buttons -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary-subtle">
                    <!-- Delete Form -->
                    <form id="deleteDocForm" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas dokumen ini dari sistem?');">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-danger surface-soft-rose rounded-3">
                            <i class="fa-solid fa-trash me-2"></i> Hapus Berkas
                        </button>
                    </form>

                    <div class="d-flex align-items-center gap-2">
                        <button type="button" onclick="openEditDocModalFromPreview()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                            <i class="fa-solid fa-pen-to-square me-2"></i> Edit Info
                        </button>
                        <button type="button" id="preview-download-btn" data-href="#" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 shadow-sm">
                            <i class="fa-solid fa-download"></i> Unduh File
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Modal Edit Metadata Dokumen -->
<div id="editDocModal" class="position-fixed inset-0 z-50 d-none overflow-y-auto" aria-labelledby="modal-edit-doc-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeEditDocModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-xl w-100 border border-secondary-subtle">
            <div class="bg-dark text-white px-3 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                        <i class="fa-solid fa-pen-to-square fs-6"></i>
                    </div>
                    <div>
                        <h3 class="fs-6 fw-bold leading-6">Edit Informasi Dokumen</h3>
                        <p class="fs-xs text-body-secondary">Perbarui judul, nomor referensi, atau status verifikasi.</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditDocModal()" class="text-white p-2 rounded-3">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>

            <form id="editDocForm" method="POST" class="p-3 bs-stack-3">
                @csrf
                <input type="hidden" name="_method" value="PUT">

                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Judul Dokumen <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="edit_doc_title" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Nomor Dokumen / Referensi</label>
                        <input type="text" name="doc_number" id="edit_doc_number" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Kategori Dokumen <span class="text-danger">*</span></label>
                        <select name="category" id="edit_doc_category" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="eir">🧾 Equipment Interchange Receipt (EIR)</option>
                            <option value="do">📑 Surat Jalan / Delivery Order (DO)</option>
                            <option value="manifest">🚢 Manifest & Bay Plan Kapal</option>
                            <option value="invoice">💳 Faktur & Invoice Billing</option>
                            <option value="csc">🛡️ Sertifikat CSC & Kelayakan Box</option>
                            <option value="survey">🔍 Laporan Survey & Damage Report</option>
                            <option value="contract">🤝 Kontrak Kerjasama & Legal</option>
                        </select>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Customer Terkait</label>
                        <select name="customer" id="edit_doc_customer" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="Semua Pelanggan">Semua Pelanggan / Internal Depo</option>
                            @foreach($customersList as $cName)
                                <option value="{{ $cName }}">{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Status Verifikasi</label>
                        <select name="status" id="edit_doc_status" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="verified">Valid / Terverifikasi</option>
                            <option value="pending_review">Menunggu Review</option>
                            <option value="archived">Diarsipkan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Tags (Pisahkan koma)</label>
                    <input type="text" name="tags" id="edit_doc_tags" placeholder="Contoh: EIR, Inbound, Meratus" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Catatan Berkas</label>
                    <textarea name="notes" id="edit_doc_notes" rows="2" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3"></textarea>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                    <button type="button" onclick="closeEditDocModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript Interactivity -->
<script>
    let currentSelectedDoc = null;

    // --- Switch Grid / List View ---
    function switchDocView(viewMode) {
        document.querySelectorAll('.doc-view-container').forEach(el => {
            el.classList.add('d-none');
            el.classList.remove('grid', 'block');
        });

        document.querySelectorAll('.doc-view-btn').forEach(btn => {
            btn.classList.remove('bg-white', 'text-indigo', 'shadow-sm');
            btn.classList.add('text-body-secondary');
        });

        const targetEl = document.getElementById('doc-view-' + viewMode);
        const targetBtn = document.getElementById('doc-tab-' + viewMode);

        if (targetEl) {
            targetEl.classList.remove('d-none');
            targetEl.classList.add(viewMode === 'grid' ? 'grid' : 'block');
        }

        if (targetBtn) {
            targetBtn.classList.remove('text-body-secondary');
            targetBtn.classList.add('bg-white', 'text-indigo', 'shadow-sm');
        }

        const activeInput = document.getElementById('activeDocViewInput');
        if (activeInput) activeInput.value = viewMode;
    }

    // --- Upload Modal ---
    function openUploadDocModal() {
        document.getElementById('uploadDocModal').classList.remove('d-none');
    }

    function closeUploadDocModal() {
        document.getElementById('uploadDocModal').classList.add('d-none');
    }

    function handleFileSelected(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('upload-placeholder').classList.add('d-none');
            document.getElementById('file-info-preview').classList.remove('d-none');
            document.getElementById('selected-file-name').innerText = file.name;
            
            // Format size
            let sizeStr = (file.size / 1024).toFixed(1) + ' KB';
            if (file.size > 1024 * 1024) {
                sizeStr = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
            }
            document.getElementById('selected-file-size').innerText = sizeStr;
        }
    }

    // --- Preview / Detail Modal ---
    function showDocPreviewModal(doc) {
        currentSelectedDoc = doc;

        document.getElementById('preview-title').innerText = doc.title || 'Dokumen';
        document.getElementById('preview-doc-number').innerText = doc.doc_number || '-';
        document.getElementById('preview-category-badge').innerText = (doc.category || 'DOC').toUpperCase();
        document.getElementById('preview-customer').innerText = doc.customer || 'Semua Pelanggan';
        document.getElementById('preview-file-size').innerText = (doc.file_size || '1 MB') + ' (' + (doc.file_type || 'PDF').toUpperCase() + ')';
        document.getElementById('preview-upload-date').innerText = (doc.upload_date || '') + ' ' + (doc.upload_time || '');
        document.getElementById('preview-uploaded-by').innerText = doc.uploaded_by || 'Admin';
        document.getElementById('preview-file-name').innerText = doc.file_name || '-';
        document.getElementById('preview-notes').innerText = doc.notes || 'Tidak ada catatan tambahan.';

        // Setup Tags
        const tagsContainer = document.getElementById('preview-tags-container');
        tagsContainer.innerHTML = '';
        if (doc.tags && Array.isArray(doc.tags)) {
            doc.tags.forEach(t => {
                const tagBadge = document.createElement('span');
                tagBadge.className = 'fs-2xs fw-semibold surface-soft-indigo text-indigo px-2 py-1 rounded-pill border border-primary-subtle';
                tagBadge.innerText = '#' + t;
                tagsContainer.appendChild(tagBadge);
            });
        }

        // Setup file icon
        const iconEl = document.getElementById('preview-file-icon');
        const iconMap = {
            'pdf': 'fa-file-pdf text-danger',
            'xlsx': 'fa-file-excel text-success',
            'docx': 'fa-file-word text-primary',
            'png': 'fa-file-image text-indigo'
        };
        iconEl.className = 'fa-solid ' + (iconMap[doc.file_type] || 'fa-file-lines text-light');

        // Setup Download button URL
        const downloadBtn = document.getElementById('preview-download-btn');
        downloadBtn.dataset.href = '/super/document/' + encodeURIComponent(doc.id) + '/download';

        // Setup delete action
        const deleteForm = document.getElementById('deleteDocForm');
        deleteForm.action = '/super/document/' + encodeURIComponent(doc.id) + '/delete';

        document.getElementById('docPreviewModal').classList.remove('d-none');
    }

    function closeDocPreviewModal() {
        document.getElementById('docPreviewModal').classList.add('d-none');
    }

    // --- Edit Modal ---
    function openEditDocModal(doc) {
        currentSelectedDoc = doc;
        document.getElementById('edit_doc_title').value = doc.title || '';
        document.getElementById('edit_doc_number').value = doc.doc_number || '';
        document.getElementById('edit_doc_category').value = doc.category || 'eir';
        document.getElementById('edit_doc_customer').value = doc.customer || 'Semua Pelanggan';
        document.getElementById('edit_doc_status').value = doc.status || 'verified';
        document.getElementById('edit_doc_tags').value = (doc.tags && Array.isArray(doc.tags)) ? doc.tags.join(', ') : '';
        document.getElementById('edit_doc_notes').value = doc.notes || '';

        const form = document.getElementById('editDocForm');
        form.action = '/super/document/' + encodeURIComponent(doc.id) + '/update';

        document.getElementById('editDocModal').classList.remove('d-none');
    }

    function openEditDocModalFromPreview() {
        if (!currentSelectedDoc) return;
        closeDocPreviewModal();
        openEditDocModal(currentSelectedDoc);
    }

    function closeEditDocModal() {
        document.getElementById('editDocModal').classList.add('d-none');
    }

    // Close on Escape
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeUploadDocModal();
            closeDocPreviewModal();
            closeEditDocModal();
        }
    });
</script>
@endsection
