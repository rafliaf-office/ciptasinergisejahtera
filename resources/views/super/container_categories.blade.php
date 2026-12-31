@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3">
    <!-- Top Header & Breadcrumb -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-indigo">Kategori & Grade</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-500/20">
                    <i class="fa-solid fa-tags fs-5"></i>
                </div>
                <span>Master Kategori & Grade Kontainer</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Pengelolaan master data kategori peruntukan (Local, Freeuse, Export) dan standar grade kelayakan kontainer.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="openModal('modalAddCategory')" class="px-3 py-2 rounded-3 btn-indigo text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Kategori</span>
            </button>
            <button type="button" onclick="openModal('modalAddGrade')" class="px-3 py-2 rounded-3 bg-success text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow shadow-emerald-500/20">
                <i class="fa-solid fa-award fs-xs"></i>
                <span>Tambah Grade</span>
            </button>
        </div>
    </div>

    <!-- Flash Alert Messages -->
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border-danger-subtle text-danger fs-sm shadow-sm">
        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
            <i class="fa-solid fa-triangle-exclamation text-danger"></i>
            <span>Terdapat beberapa kesalahan input:</span>
        </div>
        <ul class="bs-stack-1 fs-xs ms-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- 4 KPI Stat Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <!-- 1. Total Kategori -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Kategori Kontainer</span>
                    <span class="fs-3 fw-bold text-body mt-1 d-block">{{ $stats['total_categories'] }}</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Kategori Aktif</span>
                <span class="d-inline-flex align-items-center gap-1 fw-bold text-success">
                    <span class="w-2 h-2 rounded-pill bg-success text-white"></span>
                    {{ $stats['active_categories'] }} dari {{ $stats['total_categories'] }}
                </span>
            </div>
        </div>

        <!-- 2. Grade Standar -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Grade Kelayakan</span>
                    <span class="fs-3 fw-bold text-body mt-1 d-block">{{ $stats['total_grades'] }}</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-award"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Tingkat Mutu Standar</span>
                <span class="fw-bold text-success">Grade A - C</span>
            </div>
        </div>

        <!-- 3. Customer Matrix Configured -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Pelanggan Terhubung</span>
                    <span class="fs-3 fw-bold text-body mt-1 d-block">{{ count($customers) }}</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-building-user"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Konfigurasi Khusus</span>
                <span class="fw-bold text-indigo">{{ $stats['configured_customers'] }} Pelanggan</span>
            </div>
        </div>

        <!-- 4. Operational Readiness -->
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-xs fw-semibold text-body-secondary text-uppercase d-block">Kesiapan Depo</span>
                    <span class="fs-3 fw-bold text-success mt-1 d-block">100%</span>
                </div>
                <div class="w-12 h-12 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                <span class="text-body-secondary">Integrasi Gate & Yard</span>
                <span class="fw-bold text-body-secondary">Tersinkronisasi</span>
            </div>
        </div>
    </div>

    <!-- Main Content Container with Tabs -->
    <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
        
        <!-- Tab Headers -->
        <div class="border-bottom border-secondary-subtle px-3 pt-3 bg-body-tertiary">
            <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-4 -mb-px">
                <!-- Tab 1 Button -->
                <button type="button" onclick="switchTab('tab-categories')" id="btn-tab-categories" class="border tab-btn d-flex align-items-center gap-2 py-3 px-3 border-b-2 fw-bold fs-sm border-primary-subtle text-indigo">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Kategori Kontainer</span>
                    <span class="px-2 py-1 rounded-pill fs-xs surface-soft-indigo text-indigo fw-bold">{{ $categories->count() }}</span>
                </button>

                <!-- Tab 2 Button -->
                <button type="button" onclick="switchTab('tab-grades')" id="btn-tab-grades" class="tab-btn d-flex align-items-center gap-2 py-3 px-3 border-b-2 fw-bold fs-sm border-transparent text-body-secondary">
                    <i class="fa-solid fa-award"></i>
                    <span>Grade Kelayakan</span>
                    <span class="px-2 py-1 rounded-pill fs-xs bg-body-tertiary text-body-secondary fw-bold">{{ $grades->count() }}</span>
                </button>

                <!-- Tab 3 Button -->
                <button type="button" onclick="switchTab('tab-customer-matrix')" id="btn-tab-customer-matrix" class="tab-btn d-flex align-items-center gap-2 py-3 px-3 border-b-2 fw-bold fs-sm border-transparent text-body-secondary">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Konfigurasi Pelanggan</span>
                    <span class="px-2 py-1 rounded-pill fs-xs bg-body-tertiary text-body-secondary fw-bold">{{ count($customers) }}</span>
                </button>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TAB 1: KATEGORI KONTAINER (LOCAL, FREEUSE, EXPORT) -->
        <!-- ===================================================================== -->
        <div id="tab-categories" class="tab-pane p-3 bs-stack-4">
            <!-- Header description & Quick visual cards -->
            <div>
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-3">
                    <div>
                        <h2 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                            <span>Daftar Kategori Kontainer Operasional</span>
                            <span class="fs-xs px-2 py-1 rounded-pill surface-soft-cyan text-primary fw-medium">General Master</span>
                        </h2>
                        <p class="fs-xs text-body-secondary mt-1">Klasifikasi tipe peruntukan kontainer yang berlaku di sistem gate dan yard depo.</p>
                    </div>
                    <button type="button" onclick="openModal('modalAddCategory')" class="px-3 py-2 rounded-3 surface-soft-indigo text-indigo fw-semibold fs-xs d-flex align-items-center gap-2 w-fit">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Kategori Baru</span>
                    </button>
                </div>

                <!-- Visual Grid Cards -->
                <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                    @foreach($categories as $cat)
                    @php
                        $colorClass = match($cat->color ?? 'blue') {
                            'emerald' => 'border-success-subtle text-success badge-emerald',
                            'indigo' => 'border-primary-subtle text-indigo badge-indigo',
                            'amber' => 'border-warning-subtle text-warning badge-amber',
                            'rose' => 'border-danger-subtle text-danger badge-rose',
                            default => 'border-info-subtle text-primary badge-blue',
                        };

                        $iconClass = match(strtoupper($cat->code)) {
                            'LOCAL' => 'fa-truck-moving',
                            'FREEUSE' => 'fa-arrows-spin',
                            'EXPORT' => 'fa-earth-americas',
                            'ICON' => 'fa-ship',
                            'PELANGGAN' => 'fa-user-check',
                            'BGR' => 'fa-warehouse',
                            default => 'fa-box',
                        };
                    @endphp
                    <div class=" {{ $colorClass }} rounded-4 p-3 border shadow-sm d-flex flex-column justify-content-between position-relative overflow-hidden group">
                        <div class="bs-stack-3">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="w-11 h-11 rounded-3 bg-body shadow-sm d-flex align-items-center justify-content-center fs-5">
                                    <i class="fa-solid {{ $iconClass }}"></i>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body text-body-secondary border-secondary-subtle">
                                        <i class="fa-solid fa-boxes-stacked fs-2xs text-indigo"></i>
                                        {{ number_format($cat->containers_count ?? 0) }} Unit
                                    </span>
                                    @if($cat->is_active)
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success">
                                        <span class="w-1.5 h-1.5 rounded-pill bg-success text-white"></span>
                                        Aktif
                                    </span>
                                    @else
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary">
                                        Nonaktif
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="font-monospace fs-xs fw-bold text-uppercase px-2 py-1 rounded-2 bg-body shadow-sm">{{ $cat->code }}</span>
                                    <span class="fs-xs text-body-secondary fw-medium">Urutan #{{ $cat->sort_order }}</span>
                                </div>
                                <h3 class="fs-5 fw-bold text-body mt-1">{{ $cat->name }}</h3>
                                <p class="fs-xs text-body-secondary mt-1 lh-lg">{{ $cat->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
                            </div>
                        </div>

                        <!-- Card Actions -->
                        <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                            <form action="{{ route('super.container_category_toggle', $cat->category_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="fw-semibold {{ $cat->is_active ? 'text-body-secondary' : 'text-success' }} ">
                                    <i class="fa-solid {{ $cat->is_active ? 'fa-pause' : 'fa-play' }} fs-2xs me-1"></i>
                                    {{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <div class="d-flex align-items-center gap-2">
                                <button type="button" onclick='editCategory(@json($cat))' class="px-2 py-1 rounded-3 bg-body text-body-secondary fw-semibold shadow-sm border-secondary-subtle">
                                    <i class="fa-solid fa-pen-to-square fs-2xs me-1 text-primary"></i>
                                    Edit
                                </button>
                                <button type="button" onclick="confirmDeleteCategory('{{ $cat->category_id }}', '{{ $cat->name }}')" class="px-2 py-1 rounded-3 bg-body text-danger fw-semibold shadow-sm border-secondary-subtle">
                                    <i class="fa-solid fa-trash fs-2xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Table View -->
            <div class="pt-3">
                <h3 class="fs-sm fw-bold text-body mb-3">Tabel Rincian Master Kategori</h3>
                <div class="table-responsive rounded-3 border-secondary-subtle">
                    <table class="w-100 text-start fs-xs text-nowrap">
                        <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase border-bottom border-secondary-subtle">
                            <tr>
                                <th class="py-3 px-3 w-12 text-center">#</th>
                                <th class="py-3 px-3">Kode Kategori</th>
                                <th class="py-3 px-3">Nama Kategori</th>
                                <th class="py-3 px-3">Tipe</th>
                                <th class="py-3 px-3 text-center">Total Kontainer</th>
                                <th class="py-3 px-3">Deskripsi</th>
                                <th class="py-3 px-3 text-center">Urutan</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bs-divide-y">
                            @forelse($categories as $index => $cat)
                            <tr class="">
                                <td class="py-3 px-3 text-center fw-medium text-body-secondary">{{ $index + 1 }}</td>
                                <td class="py-3 px-3 font-monospace fw-bold text-indigo">{{ $cat->code }}</td>
                                <td class="py-3 px-3 fw-bold text-body">{{ $cat->name }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary text-uppercase">{{ $cat->type }}</span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-bold {{ ($cat->containers_count ?? 0) > 0 ? 'surface-soft-indigo text-indigo border-primary-subtle' : 'bg-body-tertiary text-body-secondary' }}">
                                        {{ number_format($cat->containers_count ?? 0) }} Unit
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-body-secondary max-w-md">{{ $cat->description ?: '-' }}</td>
                                <td class="py-3 px-3 text-center fw-bold text-body-secondary">{{ $cat->sort_order }}</td>
                                <td class="py-3 px-3 text-center">
                                    @if($cat->is_active)
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success">
                                        <span class="w-1.5 h-1.5 rounded-pill bg-success text-white"></span>
                                        Aktif
                                    </span>
                                    @else
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary">
                                        Nonaktif
                                    </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <button type="button" onclick='editCategory(@json($cat))' class="p-2 text-primary rounded-3" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" onclick="confirmDeleteCategory('{{ $cat->category_id }}', '{{ $cat->name }}')" class="p-2 text-danger rounded-3" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-3 text-center text-body-secondary fs-xs">Belum ada data kategori kontainer.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TAB 2: GRADE KONTAINER (GRADE A PREMIUM, GRADE A BIASA, GRADE B, C) -->
        <!-- ===================================================================== -->
        <div id="tab-grades" class="tab-pane p-3 bs-stack-4 d-none">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-2">
                <div>
                    <h2 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                        <span>Standar Grade Kelayakan Fisik & Muatan</span>
                        <span class="fs-xs px-2 py-1 rounded-pill surface-soft-emerald text-success fw-medium">Quality Matrix</span>
                    </h2>
                    <p class="fs-xs text-body-secondary mt-1">Klasifikasi grade kualitas kontainer berdasarkan standar inspeksi fisik depo.</p>
                </div>
                <button type="button" onclick="openModal('modalAddGrade')" class="px-3 py-2 rounded-3 bg-success text-white fw-semibold fs-xs d-flex align-items-center gap-2 w-fit shadow-sm">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Grade Baru</span>
                </button>
            </div>

            <!-- Grade Visual Cards -->
            <div class="d-grid bs-cols-1 bs-md-cols-2 bs-lg-cols-4 gap-3">
                @foreach($grades as $grade)
                @php
                    $gradeTheme = match($grade->badge_color ?? 'blue') {
                        'emerald' => [
                            'bg' => 'border-success-subtle',
                            'badge' => 'border surface-soft-emerald text-success border-success-subtle',
                            'icon' => 'fa-star text-success',
                            'rating' => '⭐⭐⭐⭐⭐'
                        ],
                        'blue' => [
                            'bg' => 'border-info-subtle',
                            'badge' => 'border surface-soft-cyan text-primary border-info-subtle',
                            'icon' => 'fa-shield-halved text-primary',
                            'rating' => '⭐⭐⭐⭐'
                        ],
                        'amber' => [
                            'bg' => 'border-warning-subtle',
                            'badge' => 'border surface-soft-amber text-warning border-warning-subtle',
                            'icon' => 'fa-circle-check text-warning',
                            'rating' => '⭐⭐⭐'
                        ],
                        'rose' => [
                            'bg' => 'border-danger-subtle',
                            'badge' => 'border surface-soft-rose text-danger border-danger-subtle',
                            'icon' => 'fa-triangle-exclamation text-danger',
                            'rating' => '⭐⭐'
                        ],
                        default => [
                            'bg' => 'border-secondary-subtle',
                            'badge' => 'border bg-body-tertiary text-body border-secondary-subtle',
                            'icon' => 'fa-box text-body-secondary',
                            'rating' => '⭐'
                        ],
                    };
                @endphp
                <div class=" {{ $gradeTheme['bg'] }} rounded-4 p-3 border shadow-sm d-flex flex-column justify-content-between">
                    <div class="bs-stack-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-3 fs-xs fw-bold border {{ $gradeTheme['badge'] }}">
                                <i class="fa-solid {{ $gradeTheme['icon'] }}"></i>
                                {{ $grade->name }}
                            </span>
                            <span class="fs-xs" title="Rating Kualitas">{{ $gradeTheme['rating'] }}</span>
                        </div>

                        <div>
                            <span class="fs-2xs font-monospace fw-bold text-uppercase text-body-secondary d-block">{{ $grade->code }}</span>
                            <h4 class="fs-sm fw-bold text-body mt-1">Kriteria Fisik:</h4>
                            <p class="fs-xs text-body-secondary mt-1 lh-lg bg-body p-2 rounded-3 border-secondary-subtle">
                                {{ $grade->criteria ?: 'Standar operasional reguler.' }}
                            </p>
                        </div>

                        <div>
                            <h4 class="fs-xs fw-bold text-body-secondary">Rekomendasi Muatan:</h4>
                            <p class="fs-xs text-body-secondary mt-1 lh-lg">{{ $grade->description ?: '-' }}</p>
                        </div>
                    </div>

                    <!-- Grade Card Actions -->
                    <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs">
                        <form action="{{ route('super.container_grade_toggle', $grade->grade_id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="fw-semibold {{ $grade->is_active ? 'text-body-secondary' : 'text-success' }} ">
                                <i class="fa-solid {{ $grade->is_active ? 'fa-pause' : 'fa-play' }} fs-2xs me-1"></i>
                                {{ $grade->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        <div class="d-flex align-items-center gap-2">
                            <button type="button" onclick='editGrade(@json($grade))' class="p-2 rounded-3 bg-body text-primary fw-semibold shadow-sm border-secondary-subtle" title="Edit Grade">
                                <i class="fa-solid fa-pen-to-square fs-xs"></i>
                            </button>
                            <button type="button" onclick="confirmDeleteGrade('{{ $grade->grade_id }}', '{{ $grade->name }}')" class="p-2 rounded-3 bg-body text-danger fw-semibold shadow-sm border-secondary-subtle" title="Hapus Grade">
                                <i class="fa-solid fa-trash fs-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Grade Table View -->
            <div class="pt-3">
                <h3 class="fs-sm fw-bold text-body mb-3">Tabel Rincian Master Grade</h3>
                <div class="table-responsive rounded-3 border-secondary-subtle">
                    <table class="w-100 text-start fs-xs text-nowrap">
                        <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase border-bottom border-secondary-subtle">
                            <tr>
                                <th class="py-3 px-3 w-12 text-center">#</th>
                                <th class="py-3 px-3">Kode Grade</th>
                                <th class="py-3 px-3">Nama Grade</th>
                                <th class="py-3 px-3">Kriteria Fisik</th>
                                <th class="py-3 px-3">Deskripsi & Peruntukan</th>
                                <th class="py-3 px-3 text-center">Urutan</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bs-divide-y">
                            @forelse($grades as $index => $grade)
                            <tr class="">
                                <td class="py-3 px-3 text-center fw-medium text-body-secondary">{{ $index + 1 }}</td>
                                <td class="py-3 px-3 font-monospace fw-bold text-success">{{ $grade->code }}</td>
                                <td class="py-3 px-3 fw-bold text-body">{{ $grade->name }}</td>
                                <td class="py-3 px-3 text-body-secondary max-w-xs">{{ $grade->criteria ?: '-' }}</td>
                                <td class="py-3 px-3 text-body-secondary max-w-sm">{{ $grade->description ?: '-' }}</td>
                                <td class="py-3 px-3 text-center fw-bold text-body-secondary">{{ $grade->sort_order }}</td>
                                <td class="py-3 px-3 text-center">
                                    @if($grade->is_active)
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success">
                                        <span class="w-1.5 h-1.5 rounded-pill bg-success text-white"></span>
                                        Aktif
                                    </span>
                                    @else
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary">
                                        Nonaktif
                                    </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <button type="button" onclick='editGrade(@json($grade))' class="p-2 text-primary rounded-3" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" onclick="confirmDeleteGrade('{{ $grade->grade_id }}', '{{ $grade->name }}')" class="p-2 text-danger rounded-3" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-3 text-center text-body-secondary fs-xs">Belum ada data grade kontainer.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TAB 3: MATRIKS KONFIGURASI PER CUSTOMER -->
        <!-- ===================================================================== -->
        <div id="tab-customer-matrix" class="tab-pane p-3 bs-stack-4 d-none">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                <div>
                    <h2 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                        <span>Konfigurasi Kategori & Grade Pelanggan</span>
                        <span class="fs-xs px-2 py-1 rounded-pill surface-soft-indigo text-indigo fw-medium">Customer Matrix</span>
                    </h2>
                    <p class="fs-xs text-body-secondary mt-1">Penetapan tarif Lift-On/Lift-Off, masa free time, dan penamaan kategori khusus untuk masing-masing customer.</p>
                </div>
            </div>

            <!-- Customer Selection Card -->
            <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                @foreach($customers as $c)
                @php
                    $cId = $c['id'] ?? $c['customer_id'];
                    $cCats = $customerCategories->where('customer_id', $cId);
                    $cGrds = $customerGrades->where('customer_id', $cId);
                @endphp
                <div class="bg-body-tertiary border-secondary-subtle rounded-4 p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="font-monospace fs-xs fw-bold px-2 py-1 rounded-2 bg-body text-indigo border-secondary-subtle">{{ $c['customer_code'] }}</span>
                            <span class="fs-xs text-body-secondary fw-medium">{{ $cCats->count() }} Kategori Kustom</span>
                        </div>
                        <h4 class="fs-6 fw-bold text-body mt-2">{{ $c['name'] }}</h4>
                        <p class="fs-xs text-body-secondary mt-1">{{ $c['city'] ?? 'Surabaya' }} • {{ $c['contract_number'] ?? 'Contract Active' }}</p>
                    </div>

                    <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                        <span class="fs-xs text-body-secondary">{{ $cGrds->count() }} Grade Diatur</span>
                        <a href="{{ route('super.customer_categories', $cId) }}" class="px-3 py-2 rounded-3 btn-indigo text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow-sm">
                            <span>Kelola Konfigurasi</span>
                            <i class="fa-solid fa-arrow-right fs-2xs"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODALS -->
<!-- ========================================================================= -->

<!-- 1. Modal Tambah Kategori -->
<div id="modalAddCategory" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-lg w-100 border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fw-bold">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3 class="fw-bold fs-6 text-body">Tambah Kategori Kontainer</h3>
            </div>
            <button type="button" onclick="closeModal('modalAddCategory')" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="{{ route('super.container_category_store') }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kode Kategori <span class="text-danger">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: LOCAL, FREEUSE, EXPORT, TRANSIT" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Local, Freeuse, Export" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Warna Badge</label>
                    <select name="color" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                        <option value="blue">Biru (Blue)</option>
                        <option value="emerald">Hijau (Emerald)</option>
                        <option value="indigo">Ungu / Indigo</option>
                        <option value="amber">Kuning (Amber)</option>
                        <option value="rose">Merah (Rose)</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Urutan Tampilan</label>
                    <input type="number" name="sort_order" value="1" min="1" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Deskripsi Kategori</label>
                <textarea name="description" rows="3" placeholder="Jelaskan peruntukan kategori ini dalam kegiatan operasional depo..." class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeModal('modalAddCategory')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-500/20">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal Edit Kategori -->
<div id="modalEditCategory" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-lg w-100 border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fw-bold">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 class="fw-bold fs-6 text-body">Edit Kategori Kontainer</h3>
            </div>
            <button type="button" onclick="closeModal('modalEditCategory')" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form id="formEditCategory" method="POST" class="p-3 bs-stack-3">
            @csrf
            @method('PUT')
            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kode Kategori <span class="text-danger">*</span></label>
                <input type="text" id="edit_cat_code" name="code" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" id="edit_cat_name" name="name" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Warna Badge</label>
                    <select id="edit_cat_color" name="color" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                        <option value="blue">Biru (Blue)</option>
                        <option value="emerald">Hijau (Emerald)</option>
                        <option value="indigo">Ungu / Indigo</option>
                        <option value="amber">Kuning (Amber)</option>
                        <option value="rose">Merah (Rose)</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Urutan Tampilan</label>
                    <input type="number" id="edit_cat_sort_order" name="sort_order" min="1" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Deskripsi Kategori</label>
                <textarea id="edit_cat_description" name="description" rows="3" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeModal('modalEditCategory')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-primary text-white fw-bold fs-xs shadow shadow-blue-500/20">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal Tambah Grade -->
<div id="modalAddGrade" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-lg w-100 border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold">
                    <i class="fa-solid fa-award"></i>
                </div>
                <h3 class="fw-bold fs-6 text-body">Tambah Grade Kelayakan Kontainer</h3>
            </div>
            <button type="button" onclick="closeModal('modalAddGrade')" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="{{ route('super.container_grade_store') }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kode Grade <span class="text-danger">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: GRADE_A_PREMIUM, GRADE_A, GRADE_B, GRADE_C" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Nama Grade <span class="text-danger">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Grade A Premium, Grade A Biasa, Grade B, Grade C" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Warna Badge</label>
                    <select name="badge_color" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                        <option value="emerald">Hijau (Emerald / Grade A)</option>
                        <option value="blue">Biru (Blue / Grade A Biasa)</option>
                        <option value="amber">Kuning (Amber / Grade B)</option>
                        <option value="rose">Merah (Rose / Grade C)</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Urutan</label>
                    <input type="number" name="sort_order" value="1" min="1" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kriteria Fisik</label>
                <textarea name="criteria" rows="2" placeholder="Kondisi dinding, lantai, kebocoran, pintu, karet segel..." class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Deskripsi & Rekomendasi Muatan</label>
                <textarea name="description" rows="2" placeholder="Contoh: Cocok untuk kargo makanan, farmasi, atau muatan umum..." class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeModal('modalAddGrade')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-success text-white fw-bold fs-xs shadow shadow-emerald-500/20">
                    Simpan Grade
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. Modal Edit Grade -->
<div id="modalEditGrade" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-lg w-100 border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <div class="d-flex align-items-center gap-2">
                <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fw-bold">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 class="fw-bold fs-6 text-body">Edit Grade Kelayakan</h3>
            </div>
            <button type="button" onclick="closeModal('modalEditGrade')" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form id="formEditGrade" method="POST" class="p-3 bs-stack-3">
            @csrf
            @method('PUT')
            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kode Grade <span class="text-danger">*</span></label>
                <input type="text" id="edit_grade_code" name="code" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Nama Grade <span class="text-danger">*</span></label>
                <input type="text" id="edit_grade_name" name="name" required class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Warna Badge</label>
                    <select id="edit_grade_badge_color" name="badge_color" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                        <option value="emerald">Hijau (Emerald / Grade A)</option>
                        <option value="blue">Biru (Blue / Grade A Biasa)</option>
                        <option value="amber">Kuning (Amber / Grade B)</option>
                        <option value="rose">Merah (Rose / Grade C)</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Urutan</label>
                    <input type="number" id="edit_grade_sort_order" name="sort_order" min="1" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kriteria Fisik</label>
                <textarea id="edit_grade_criteria" name="criteria" rows="2" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Deskripsi & Rekomendasi Muatan</label>
                <textarea id="edit_grade_description" name="description" rows="2" class="w-100 px-3 py-2 rounded-3 border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeModal('modalEditGrade')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-success text-white fw-bold fs-xs shadow shadow-emerald-500/20">
                    Perbarui Grade
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 5. Modal Konfirmasi Hapus Kategori -->
<div id="modalDeleteCategory" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-sm w-100 border-secondary-subtle shadow-lg overflow-hidden p-3 text-center bs-stack-3">
        <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <div>
            <h3 class="fw-bold fs-5 text-body">Hapus Kategori?</h3>
            <p class="fs-xs text-body-secondary mt-1">
                Apakah Anda yakin ingin menghapus kategori <span id="del_cat_name" class="fw-bold text-body"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>
        <form id="formDeleteCategory" method="POST" class="d-flex align-items-center justify-content-center gap-2 pt-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('modalDeleteCategory')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-semibold fs-xs w-100">
                Batal
            </button>
            <button type="submit" class="px-3 py-2 rounded-3 bg-danger text-white fw-bold fs-xs shadow shadow-rose-500/20 w-100">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

<!-- 6. Modal Konfirmasi Hapus Grade -->
<div id="modalDeleteGrade" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-sm w-100 border-secondary-subtle shadow-lg overflow-hidden p-3 text-center bs-stack-3">
        <div class="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <div>
            <h3 class="fw-bold fs-5 text-body">Hapus Grade?</h3>
            <p class="fs-xs text-body-secondary mt-1">
                Apakah Anda yakin ingin menghapus grade <span id="del_grade_name" class="fw-bold text-body"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>
        <form id="formDeleteGrade" method="POST" class="d-flex align-items-center justify-content-center gap-2 pt-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('modalDeleteGrade')" class="px-3 py-2 rounded-3 border-secondary-subtle text-body-secondary fw-semibold fs-xs w-100">
                Batal
            </button>
            <button type="submit" class="px-3 py-2 rounded-3 bg-danger text-white fw-bold fs-xs shadow shadow-rose-500/20 w-100">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('d-none');
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('d-none');
        }
    }

    function switchTab(tabId) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border', 'border-primary-subtle', 'text-indigo', 'bs-noop');
            btn.classList.add('border-transparent', 'text-body-secondary', 'bs-noop');
        });

        const activePane = document.getElementById(tabId);
        const activeBtn = document.getElementById('btn-' + tabId);

        if (activePane) activePane.classList.remove('d-none');
        if (activeBtn) {
            activeBtn.classList.add('border', 'border-primary-subtle', 'text-indigo', 'bs-noop');
            activeBtn.classList.remove('border-transparent', 'text-body-secondary', 'bs-noop');
        }
    }

    function editCategory(cat) {
        document.getElementById('edit_cat_code').value = cat.code || '';
        document.getElementById('edit_cat_name').value = cat.name || '';
        document.getElementById('edit_cat_color').value = cat.color || 'blue';
        document.getElementById('edit_cat_sort_order').value = cat.sort_order || 1;
        document.getElementById('edit_cat_description').value = cat.description || '';

        const form = document.getElementById('formEditCategory');
        form.action = '/super/container/categories/' + cat.category_id;

        openModal('modalEditCategory');
    }

    function confirmDeleteCategory(id, name) {
        document.getElementById('del_cat_name').textContent = name;
        const form = document.getElementById('formDeleteCategory');
        form.action = '/super/container/categories/' + id;
        openModal('modalDeleteCategory');
    }

    function editGrade(grade) {
        document.getElementById('edit_grade_code').value = grade.code || '';
        document.getElementById('edit_grade_name').value = grade.name || '';
        document.getElementById('edit_grade_badge_color').value = grade.badge_color || 'emerald';
        document.getElementById('edit_grade_sort_order').value = grade.sort_order || 1;
        document.getElementById('edit_grade_criteria').value = grade.criteria || '';
        document.getElementById('edit_grade_description').value = grade.description || '';

        const form = document.getElementById('formEditGrade');
        form.action = '/super/container/grades/' + grade.grade_id;

        openModal('modalEditGrade');
    }

    function confirmDeleteGrade(id, name) {
        document.getElementById('del_grade_name').textContent = name;
        const form = document.getElementById('formDeleteGrade');
        form.action = '/super/container/grades/' + id;
        openModal('modalDeleteGrade');
    }
</script>
@endsection
