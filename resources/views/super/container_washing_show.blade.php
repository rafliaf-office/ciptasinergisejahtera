@extends('layouts.super-main')
@section('title', $title ?? 'Detail Container Washing | Super Admin - Cipta Sinergi Sejahtera')

@section('super_content')
@php
    $c = $washing->container;
    $cNum = $c?->container_number ?? ('Container #' . $washing->container_id);
    $cSize = $c?->detail?->sizeRelation?->code ?? ($c?->size ?? '-');
    $cCust = $c?->customer?->name ?? ($c?->customer_name ?? '-');
    $cCond = $c?->condition ?? ($c?->status ?? '-');

    $pic = $washing->picWashing?->user;
    $picName = $pic?->name ?? ('Team #' . $washing->pic_washing_id);
    $picEmail = $pic?->email ?? '-';
    $picInitials = collect(explode(' ', $picName))
        ->filter()
        ->take(2)
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->implode('') ?: 'PW';

    $tw = strtolower((string) ($washing->type_washing ?? ''));
    $tc = strtolower((string) ($washing->type_cleaning ?? ''));
    $twIsChassis = $tw === 'on chassis';
    $tcIsCuci = $tc === 'cuci';

    $twLabel = $twIsChassis ? 'On Chassis' : 'On Container Yard';
    $tcLabel = $tcIsCuci ? 'Cuci' : ($tc !== '' ? ucfirst($tc) : '-');

    $allFiles = $washing->files ?? collect();
    $beforeFiles = $allFiles->where('stage', 'before')->values();
    $afterFiles = $allFiles->where('stage', 'after')->values();
    $boxFiles = $allFiles->where('stage', 'box')->values();

    $formatBytes = function ($bytes) {
        $b = (int) $bytes;
        if ($b >= 1048576) {
            return number_format($b / 1048576, 2) . ' MB';
        }
        if ($b >= 1024) {
            return number_format($b / 1024, 1) . ' KB';
        }
        return $b . ' B';
    };
@endphp

<div class="bs-stack-4 pb-3">

    {{-- Flash Alerts --}}
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger shadow-sm animate-in fade-in">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fw-bold flex-shrink-0 mt-1">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold fs-sm text-danger">Validasi Gagal:</h4>
                <ul class="fs-xs text-danger mt-1 bs-stack-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-danger p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- Header Section --}}
    <div class="w-100 d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-4 bg-gradient-cyan text-white d-flex align-items-center justify-content-center shadow shadow-cyan-500/20 flex-shrink-0">
                <i class="fa-solid fa-soap fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-uppercase text-indigo mb-1">
                    <span>Kontainer</span>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <a href="{{ route('super.container_washing') }}" class="text-body-secondary fw-normal">Container Washing</a>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <span class="text-body-secondary fw-normal">Detail #{{ $washing->container_washing_id }}</span>
                </div>
                <h1 class="fs-3 fw-bold text-body">Detail Container Washing: <span class="font-monospace text-indigo">{{ $cNum }}</span></h1>
                <p class="fs-xs text-body-secondary mt-1">Informasi lengkap riwayat washing &amp; cleaning kontainer beserta dokumentasi file before/after.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
            <a href="{{ route('super.container_washing') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-arrow-left fs-xs"></i>
                <span>Kembali</span>
            </a>
            <button type="button" onclick="openUploadDetailModal('before')" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-info surface-soft-cyan border border-info-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-cloud-arrow-up fs-xs"></i>
                <span>Upload File / Gambar</span>
            </button>
            <a href="{{ route('super.container_washing_edit', $washing->container_washing_id) }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-xs fw-semibold text-warning surface-soft-amber border border-warning-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-pen-to-square fs-xs"></i>
                <span>Edit Data</span>
            </a>
        </div>
    </div>

    {{-- Detail Cards --}}
    <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">

        {{-- Card 1: Informasi Washing & Cleaning --}}
        <div class="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="fs-sm fw-bold text-body">Informasi Washing &amp; Cleaning</h2>
                    <p class="fs-2xs text-body-secondary mt-1">Detail pelaksanaan washing pada tabel container_washing</p>
                </div>
                <span class="px-2 py-1 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle font-monospace fs-xs fw-bold">
                    #{{ $washing->container_washing_id }}
                </span>
            </div>

            <div class="p-3 d-grid bs-cols-1 bs-sm-cols-2 gap-3 fs-sm">
                <div>
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">Nomor Kontainer</p>
                    <p class="font-monospace fw-bold fs-6 text-indigo">{{ $cNum }}</p>
                </div>

                <div>
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">Tanggal &amp; Waktu Washing</p>
                    <p class="fw-bold text-body">
                        {{ $washing->washing_date ? $washing->washing_date->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>

                <div>
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-2">Tipe Washing</p>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold border {{ $twIsChassis ? 'border surface-soft-cyan text-primary border-info-subtle' : 'border surface-soft-emerald text-success border-success-subtle' }}">
                        <i class="fa-solid {{ $twIsChassis ? 'fa-truck-moving' : 'fa-warehouse' }} fs-2xs"></i>
                        <span>{{ $twLabel }}</span>
                    </span>
                </div>

                <div>
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-2">Tipe Cleaning</p>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fs-xs fw-bold border {{ $tcIsCuci ? 'border surface-soft-cyan text-info border-info-subtle' : 'border surface-soft-amber text-warning border-warning-subtle' }}">
                        <i class="fa-solid {{ $tcIsCuci ? 'fa-droplet' : 'fa-broom' }} fs-2xs"></i>
                        <span>{{ $tcLabel }}</span>
                    </span>
                </div>

                <div>
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">Ukuran &amp; Customer</p>
                    <p class="fw-semibold text-body">{{ $cSize }} &bull; {{ $cCust }}</p>
                </div>

                <div>
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">Status / Kondisi Kontainer</p>
                    <p class="fw-semibold text-body">{{ $cCond }}</p>
                </div>

                <div class="pt-3 border-top border-secondary-subtle">
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">Waktu Input</p>
                    <p class="fs-xs fw-semibold text-body-secondary">
                        {{ $washing->created_at ? $washing->created_at->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>

                <div class="pt-3 border-top border-secondary-subtle">
                    <p class="fs-2xs fw-bold text-uppercase text-body-secondary mb-1">Terakhir Diperbarui</p>
                    <p class="fs-xs fw-semibold text-body-secondary">
                        {{ $washing->updated_at ? $washing->updated_at->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Card 2: PIC Team Washing --}}
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden d-flex flex-column justify-content-between">
            <div>
                <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                    <h2 class="fs-sm fw-bold text-body">PIC Team Washing</h2>
                    <p class="fs-2xs text-body-secondary mt-1">Penanggung jawab pencucian kontainer</p>
                </div>

                <div class="p-3 bs-stack-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-12 h-12 rounded-4 bg-gradient-cyan text-white fw-bold fs-6 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            {{ $picInitials }}
                        </div>
                        <div class="min-w-0">
                            <p class="fw-bold fs-6 text-body text-truncate">{{ $picName }}</p>
                            <p class="fs-xs text-body-secondary text-truncate">{{ $picEmail }}</p>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle bs-stack-2 fs-xs">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-body-secondary fw-medium">ID User Washing</span>
                            <span class="font-monospace fw-bold text-info">#{{ $washing->pic_washing_id }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-body-secondary fw-medium">ID Kontainer</span>
                            <span class="font-monospace fw-bold text-indigo">#{{ $washing->container_id }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-body-secondary fw-medium">Total File Dokumentasi</span>
                            <span class="fw-bold text-body">{{ $allFiles->count() }} file</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                <a href="{{ route('super.container_washing') }}" class="fs-xs fw-semibold text-body-secondary">
                    &larr; Daftar Washing
                </a>
                <a href="{{ route('super.container_washing_edit', $washing->container_washing_id) }}" class="fs-xs fw-bold text-warning">
                    Ubah Data &rarr;
                </a>
            </div>
        </div>

    </div>

    {{-- Dokumentasi File & Gambar Washing (Before & After) --}}
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <div>
                <h2 class="fs-6 fw-bold text-body">Dokumentasi File Gambar &amp; PDF (Before &amp; After)</h2>
                <p class="fs-xs text-body-secondary mt-1">Tersimpan pada folder project <code class="font-monospace fs-2xs bg-body-tertiary text-body px-2 py-1 rounded-2">public/uploads/container_washing/{{ $washing->container_washing_id }}</code> &amp; tabel <code class="font-monospace fs-2xs bg-body-tertiary text-body px-2 py-1 rounded-2">container_washing_file</code></p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" onclick="triggerDirectUpload('before')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-amber text-warning border border-warning-subtle fs-xs fw-bold cursor-pointer">
                    <i class="fa-solid fa-cloud-arrow-up fs-2xs"></i>
                    <span>+ Upload Before</span>
                </button>
                <button type="button" onclick="triggerDirectUpload('after')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-emerald text-success border border-success-subtle fs-xs fw-bold cursor-pointer">
                    <i class="fa-solid fa-cloud-arrow-up fs-2xs"></i>
                    <span>+ Upload After</span>
                </button>
                <button type="button" onclick="triggerDirectUpload('box')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 surface-soft-indigo text-indigo border border-primary-subtle fs-xs fw-bold cursor-pointer">
                    <i class="fa-solid fa-box fs-2xs"></i>
                    <span>+ Upload Fisik Box</span>
                </button>
            </div>
        </div>

        <div class="p-3 d-grid bs-cols-1 bs-lg-cols-2 gap-3">

            {{-- Kolom Before --}}
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning border border-warning-subtle">BEFORE</span>
                        <span class="fs-xs fw-bold text-body-secondary">Sebelum Pencucian</span>
                    </div>
                    <span class="fs-xs fw-semibold text-body-secondary">{{ $beforeFiles->count() }} file</span>
                </div>

                @if($beforeFiles->isEmpty())
                    <div class="p-3 rounded-3 border border-dashed border-secondary-subtle bg-body-tertiary text-center bs-stack-2">
                        <i class="fa-regular fa-images fs-3 text-body-secondary"></i>
                        <p class="fs-xs fw-semibold text-body-secondary">Belum ada file Before Washing</p>
                        <button type="button" onclick="triggerDirectUpload('before')" class="fs-xs fw-bold text-info cursor-pointer">
                            + Upload File Before Sekarang
                        </button>
                    </div>
                @else
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        @foreach($beforeFiles as $file)
                            @php
                                $isPdf = str_contains(strtolower((string) $file->mime_type), 'pdf') || str_ends_with(strtolower((string) $file->file_path), '.pdf');
                                $fileUrl = asset($file->file_path);
                            @endphp
                            <div class="group rounded-3 border border-secondary-subtle bg-body overflow-hidden shadow-sm d-flex flex-column justify-content-between">
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="d-block bg-body-tertiary h-36 overflow-hidden position-relative d-flex align-items-center justify-content-center">
                                    @if($isPdf)
                                        <div class="text-center p-3">
                                            <i class="fa-solid fa-file-pdf fs-1 text-danger mb-2"></i>
                                            <p class="fs-2xs fw-bold text-body-secondary text-uppercase">Dokumen PDF</p>
                                        </div>
                                    @else
                                        <img src="{{ $fileUrl }}" alt="{{ $file->original_name }}" class="w-100 h-100 object-cover">
                                    @endif
                                    <span class="position-absolute top-2 right-2 px-2 py-1 rounded-2 app-modal-backdrop text-white fs-2xs fw-semibold">
                                        {{ $isPdf ? 'PDF' : 'IMG' }}
                                    </span>
                                </a>
                                <div class="p-3 bs-stack-2">
                                    <div>
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="fs-xs fw-bold text-body line-clamp-1" title="{{ $file->original_name }}">
                                            {{ $file->original_name }}
                                        </a>
                                        <p class="fs-2xs text-body-secondary mt-1">
                                            {{ $formatBytes($file->file_size) }} &bull; {{ $file->created_at ? $file->created_at->format('d/m/Y H:i') : '-' }}
                                        </p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary-subtle">
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="fs-2xs fw-semibold text-indigo d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-up-right-from-square fs-2xs"></i>
                                            <span>Lihat / Unduh</span>
                                        </a>
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="openEditDetailFileModal({{ $file->container_washing_file_id }}, @js($file->stage), @js($file->original_name))" class="fs-2xs fw-semibold text-warning d-inline-flex align-items-center gap-1 cursor-pointer">
                                                <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                                                <span>Edit</span>
                                            </button>
                                            <form method="POST" action="{{ route('super.container_washing_file_destroy', $file->container_washing_file_id) }}" onsubmit="return confirm('Hapus file ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="fs-2xs fw-semibold text-danger d-inline-flex align-items-center gap-1 cursor-pointer">
                                                    <i class="fa-solid fa-trash-can fs-2xs"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Kolom After --}}
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success border border-success-subtle">AFTER</span>
                        <span class="fs-xs fw-bold text-body-secondary">Sesudah Pencucian</span>
                    </div>
                    <span class="fs-xs fw-semibold text-body-secondary">{{ $afterFiles->count() }} file</span>
                </div>

                @if($afterFiles->isEmpty())
                    <div class="p-3 rounded-3 border border-dashed border-secondary-subtle bg-body-tertiary text-center bs-stack-2">
                        <i class="fa-regular fa-images fs-3 text-body-secondary"></i>
                        <p class="fs-xs fw-semibold text-body-secondary">Belum ada file After Washing</p>
                        <button type="button" onclick="triggerDirectUpload('after')" class="fs-xs fw-bold text-success cursor-pointer">
                            + Upload File After Sekarang
                        </button>
                    </div>
                @else
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        @foreach($afterFiles as $file)
                            @php
                                $isPdf = str_contains(strtolower((string) $file->mime_type), 'pdf') || str_ends_with(strtolower((string) $file->file_path), '.pdf');
                                $fileUrl = asset($file->file_path);
                            @endphp
                            <div class="group rounded-3 border border-secondary-subtle bg-body overflow-hidden shadow-sm d-flex flex-column justify-content-between">
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="d-block bg-body-tertiary h-36 overflow-hidden position-relative d-flex align-items-center justify-content-center">
                                    @if($isPdf)
                                        <div class="text-center p-3">
                                            <i class="fa-solid fa-file-pdf fs-1 text-danger mb-2"></i>
                                            <p class="fs-2xs fw-bold text-body-secondary text-uppercase">Dokumen PDF</p>
                                        </div>
                                    @else
                                        <img src="{{ $fileUrl }}" alt="{{ $file->original_name }}" class="w-100 h-100 object-cover">
                                    @endif
                                    <span class="position-absolute top-2 right-2 px-2 py-1 rounded-2 app-modal-backdrop text-white fs-2xs fw-semibold">
                                        {{ $isPdf ? 'PDF' : 'IMG' }}
                                    </span>
                                </a>
                                <div class="p-3 bs-stack-2">
                                    <div>
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="fs-xs fw-bold text-body line-clamp-1" title="{{ $file->original_name }}">
                                            {{ $file->original_name }}
                                        </a>
                                        <p class="fs-2xs text-body-secondary mt-1">
                                            {{ $formatBytes($file->file_size) }} &bull; {{ $file->created_at ? $file->created_at->format('d/m/Y H:i') : '-' }}
                                        </p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary-subtle">
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="fs-2xs fw-semibold text-indigo d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-up-right-from-square fs-2xs"></i>
                                            <span>Lihat / Unduh</span>
                                        </a>
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="openEditDetailFileModal({{ $file->container_washing_file_id }}, @js($file->stage), @js($file->original_name))" class="fs-2xs fw-semibold text-warning d-inline-flex align-items-center gap-1 cursor-pointer">
                                                <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                                                <span>Edit</span>
                                            </button>
                                            <form method="POST" action="{{ route('super.container_washing_file_destroy', $file->container_washing_file_id) }}" onsubmit="return confirm('Hapus file ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="fs-2xs fw-semibold text-danger d-inline-flex align-items-center gap-1 cursor-pointer">
                                                    <i class="fa-solid fa-trash-can fs-2xs"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        {{-- Bagian Fisik Box Container --}}
        <div class="px-3 pb-3">
            <div class="bs-stack-3">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">FISIK BOX</span>
                        <span class="fs-xs fw-bold text-body-secondary">Dokumentasi Fisik Box Container</span>
                    </div>
                    <span class="fs-xs fw-semibold text-body-secondary">{{ $boxFiles->count() }} file</span>
                </div>

                @if($boxFiles->isEmpty())
                    <div class="p-3 rounded-3 border border-dashed border-secondary-subtle bg-body-tertiary text-center bs-stack-2">
                        <i class="fa-solid fa-box fs-3 text-body-secondary"></i>
                        <p class="fs-xs fw-semibold text-body-secondary">Belum ada file Dokumentasi Fisik Box Container</p>
                        <button type="button" onclick="triggerDirectUpload('box')" class="fs-xs fw-bold text-indigo cursor-pointer">
                            + Upload File Fisik Box Sekarang
                        </button>
                    </div>
                @else
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                        @foreach($boxFiles as $file)
                            @php
                                $isPdf = str_contains(strtolower((string) $file->mime_type), 'pdf') || str_ends_with(strtolower((string) $file->file_path), '.pdf');
                                $fileUrl = asset($file->file_path);
                            @endphp
                            <div class="group rounded-3 border border-secondary-subtle bg-body overflow-hidden shadow-sm d-flex flex-column justify-content-between">
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="d-block bg-body-tertiary h-36 overflow-hidden position-relative d-flex align-items-center justify-content-center">
                                    @if($isPdf)
                                        <div class="text-center p-3">
                                            <i class="fa-solid fa-file-pdf fs-1 text-danger mb-2"></i>
                                            <p class="fs-2xs fw-bold text-body-secondary text-uppercase">Dokumen PDF</p>
                                        </div>
                                    @else
                                        <img src="{{ $fileUrl }}" alt="{{ $file->original_name }}" class="w-100 h-100 object-cover">
                                    @endif
                                    <span class="position-absolute top-2 right-2 px-2 py-1 rounded-2 app-modal-backdrop text-white fs-2xs fw-semibold">
                                        {{ $isPdf ? 'PDF' : 'IMG' }}
                                    </span>
                                </a>
                                <div class="p-3 bs-stack-2">
                                    <div>
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="fs-xs fw-bold text-body line-clamp-1" title="{{ $file->original_name }}">
                                            {{ $file->original_name }}
                                        </a>
                                        <p class="fs-2xs text-body-secondary mt-1">
                                            {{ $formatBytes($file->file_size) }} &bull; {{ $file->created_at ? $file->created_at->format('d/m/Y H:i') : '-' }}
                                        </p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary-subtle">
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="fs-2xs fw-semibold text-indigo d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-up-right-from-square fs-2xs"></i>
                                            <span>Lihat / Unduh</span>
                                        </a>
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="openEditDetailFileModal({{ $file->container_washing_file_id }}, @js($file->stage), @js($file->original_name))" class="fs-2xs fw-semibold text-warning d-inline-flex align-items-center gap-1 cursor-pointer">
                                                <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                                                <span>Edit</span>
                                            </button>
                                            <form method="POST" action="{{ route('super.container_washing_file_destroy', $file->container_washing_file_id) }}" onsubmit="return confirm('Hapus file ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="fs-2xs fw-semibold text-danger d-inline-flex align-items-center gap-1 cursor-pointer">
                                                    <i class="fa-solid fa-trash-can fs-2xs"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ============================================================== --}}
{{-- MODAL: UPLOAD FILE GAMBAR / PDF DI PAGE DETAIL                 --}}
{{-- ============================================================== --}}
<div id="modal-upload-detail" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3" onclick="if(event.target === this) closeUploadDetailModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-lg w-100 shadow-lg border border-secondary-subtle overflow-hidden animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('super.container_washing_file_store', $washing->container_washing_id) }}" enctype="multipart/form-data">
                @csrf
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-9 h-9 rounded-3 bg-info text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-cloud-arrow-up fs-sm"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Upload File Gambar / PDF</h3>
                            <p class="fs-2xs text-body-secondary">ID #{{ $washing->container_washing_id }} &bull; {{ $cNum }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeUploadDetailModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-3 bs-stack-3">
                    <div>
                        <label for="detail-upload-stage" class="d-block fs-xs fw-bold text-body mb-2">Stage Dokumentasi *</label>
                        <select id="detail-upload-stage" name="stage" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-semibold text-body cursor-pointer">
                            <option value="before">Before Washing (Fisik Box Sebelum Pencucian)</option>
                            <option value="after">After Washing (Fisik Box Sesudah Pencucian)</option>
                            <option value="box">Fisik Box Container (Dokumentasi Kondisi Box)</option>
                        </select>
                    </div>

                    <div>
                        <label for="detail-upload-files" class="d-block fs-xs fw-bold text-body mb-2">Pilih File Gambar atau PDF *</label>
                        <input
                            type="file"
                            id="detail-upload-files"
                            name="files[]"
                            multiple
                            required
                            accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                            class="w-100 px-3 py-2 bg-body-tertiary border border-dashed border-secondary-subtle rounded-3 fs-xs fw-medium text-body-secondary cursor-pointer"
                        >
                        <p class="mt-2 fs-2xs text-body-secondary">Mendukung multi-file: <strong>JPG, JPEG, PNG, WEBP, GIF, PDF</strong> (maks. 10 MB per file).</p>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2 rounded-bottom-4">
                    <button type="button" onclick="closeUploadDetailModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-info text-white fs-xs fw-bold shadow-sm cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up fs-xs"></i>
                        <span>Upload &amp; Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================== --}}
{{-- MODAL: EDIT FILE DOKUMENTASI (container_washing_file)          --}}
{{-- ============================================================== --}}
<div id="modal-edit-detail-file" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3" onclick="if(event.target === this) closeEditDetailFileModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-lg w-100 shadow-lg border border-secondary-subtle overflow-visible animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
            <form id="form-edit-detail-file" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary rounded-top-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-9 h-9 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-pen-to-square fs-sm"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Edit File Dokumentasi</h3>
                            <p id="detail-edit-file-subtitle" class="fs-2xs text-body-secondary">Perbarui stage, nama file, atau ganti file</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeEditDetailFileModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-3 bs-stack-3">
                    {{-- Autofill Container Washing ID (Pemindahan File) --}}
                    <div class="position-relative">
                        <label for="detail-edit-file-cw-search" class="d-block fs-xs fw-bold text-body mb-2">Container Washing (Pindah ke ID / Kontainer) *</label>
                        <input type="hidden" id="detail-edit-file-cw-id" name="container_washing_id" value="{{ (int) $washing->container_washing_id }}" required>
                        <div class="position-relative">
                            <i class="fa-solid fa-soap position-absolute left-3.5 top-1/2 fs-xs text-body-secondary"></i>
                            <input
                                type="text"
                                id="detail-edit-file-cw-search"
                                autocomplete="off"
                                placeholder="Ketik ID washing, nomor kontainer, atau PIC..."
                                class="w-100 ps-3 pe-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace fw-semibold text-body"
                            >
                            <i class="fa-solid fa-chevron-down position-absolute right-3 top-1/2 fs-xs text-body-secondary pe-none"></i>
                        </div>
                        <div id="detail-edit-file-cw-dropdown" class="d-none position-absolute start-0 end-0 mt-1 max-h-52 overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-50 bs-divide-y"></div>
                        <p id="detail-edit-file-cw-info" class="d-none mt-2 fs-2xs fw-semibold text-success surface-soft-emerald border border-success-subtle px-2 py-1 rounded-3"></p>
                    </div>

                    <div>
                        <label for="detail-edit-file-stage" class="d-block fs-xs fw-bold text-body mb-2">Stage Dokumentasi *</label>
                        <select id="detail-edit-file-stage" name="stage" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-semibold text-body cursor-pointer">
                            <option value="before">Before Washing (Fisik Box Sebelum Pencucian)</option>
                            <option value="after">After Washing (Fisik Box Sesudah Pencucian)</option>
                            <option value="box">Fisik Box Container (Dokumentasi Kondisi Box)</option>
                        </select>
                    </div>

                    <div>
                        <label for="detail-edit-file-name" class="d-block fs-xs fw-bold text-body mb-2">Nama File</label>
                        <input
                            type="text"
                            id="detail-edit-file-name"
                            name="original_name"
                            maxlength="255"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-medium text-body"
                        >
                    </div>

                    <div>
                        <label for="detail-edit-file-replacement" class="d-block fs-xs fw-bold text-body mb-2">Ganti File Gambar / PDF (Opsional)</label>
                        <input
                            type="file"
                            id="detail-edit-file-replacement"
                            name="file"
                            accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
                            class="w-100 px-3 py-2 bg-body-tertiary border border-dashed border-secondary-subtle rounded-3 fs-xs fw-medium text-body-secondary cursor-pointer"
                        >
                        <p class="mt-2 fs-2xs text-body-secondary">Kosongkan jika hanya ingin mengubah stage atau nama file.</p>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2 rounded-bottom-4">
                    <button type="button" onclick="closeEditDetailFileModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 btn-amber text-white fs-xs fw-bold shadow-sm cursor-pointer">
                        <i class="fa-solid fa-floppy-disk fs-xs"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Hidden Direct Upload Form (Before / After tanpa modal) --}}
<form id="form-direct-upload" method="POST" action="{{ route('super.container_washing_file_store', $washing->container_washing_id) }}" enctype="multipart/form-data" class="d-none">
    @csrf
    <input type="hidden" id="direct-upload-stage" name="stage" value="before">
    <input
        type="file"
        id="direct-upload-files"
        name="files[]"
        multiple
        accept="image/jpeg,image/png,image/webp,image/gif,application/pdf,.jpg,.jpeg,.png,.webp,.gif,.pdf"
    >
</form>

<script>
    function triggerDirectUpload(stage) {
        const stageInput = document.getElementById('direct-upload-stage');
        const fileInput = document.getElementById('direct-upload-files');
        if (!stageInput || !fileInput) return;
        stageInput.value = (stage === 'after' || stage === 'box') ? stage : 'before';
        fileInput.value = '';
        fileInput.click();
    }

    document.getElementById('direct-upload-files')?.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            document.getElementById('form-direct-upload')?.submit();
        }
    });

    function openUploadDetailModal(defaultStage) {
        const stageSelect = document.getElementById('detail-upload-stage');
        const fileInput = document.getElementById('detail-upload-files');
        if (stageSelect && (defaultStage === 'before' || defaultStage === 'after')) {
            stageSelect.value = defaultStage;
        }
        if (fileInput) fileInput.value = '';
        document.getElementById('modal-upload-detail')?.classList.remove('d-none');
    }

    function closeUploadDetailModal() {
        document.getElementById('modal-upload-detail')?.classList.add('d-none');
    }

    const washingFilesBaseUrl = @json(url('/super/container/washing/files'));
    const dbWashings = @json($washingOptions ?? []);
    const currentWashingId = {{ (int) $washing->container_washing_id }};

    function escapeHtmlStr(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function initDetailWashingAutofill() {
        const inputEl = document.getElementById('detail-edit-file-cw-search');
        const hiddenEl = document.getElementById('detail-edit-file-cw-id');
        const dropdownEl = document.getElementById('detail-edit-file-cw-dropdown');
        const infoEl = document.getElementById('detail-edit-file-cw-info');
        if (!inputEl || !hiddenEl || !dropdownEl) return null;

        function formatDisplay(w) {
            return `#${w.container_washing_id} • ${w.container_number}`;
        }

        function setSelected(item) {
            if (!item) {
                hiddenEl.value = '';
                if (infoEl) {
                    infoEl.classList.add('d-none');
                    infoEl.innerText = '';
                }
                return;
            }
            hiddenEl.value = String(item.container_washing_id);
            inputEl.value = formatDisplay(item);
            if (infoEl) {
                infoEl.innerText = `Terpilih: Washing #${item.container_washing_id} • ${item.container_number} (CID #${item.container_id}) • ${item.pic_name} • ${item.washing_date_display}`;
                infoEl.classList.remove('d-none');
            }
            dropdownEl.classList.add('d-none');
        }

        function renderOptions(query) {
            const q = String(query || '').trim().toLowerCase();
            const matches = dbWashings.filter((w) => {
                if (!q) return true;
                return `#${w.container_washing_id} ${w.container_washing_id} ${w.container_number} ${w.size} ${w.customer} ${w.pic_name} ${w.washing_date_display}`.toLowerCase().includes(q);
            }).slice(0, 40);

            dropdownEl.innerHTML = '';
            if (matches.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'px-3 py-2 fs-xs text-body-secondary text-center';
                empty.innerText = 'Data Container Washing tidak ditemukan.';
                dropdownEl.appendChild(empty);
            } else {
                matches.forEach((w) => {
                    const row = document.createElement('button');
                    row.type = 'button';
                    row.className = 'w-100 text-start px-3 py-2 d-flex align-items-center justify-content-between gap-2 cursor-pointer';
                    row.innerHTML = `
                        <div>
                            <div class="font-monospace fw-bold fs-xs text-body">#${w.container_washing_id} • ${escapeHtmlStr(w.container_number)}</div>
                            <div class="fs-2xs text-body-secondary">${escapeHtmlStr(w.pic_name)} • ${escapeHtmlStr(w.washing_date_display)}</div>
                        </div>
                        <span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-indigo text-indigo">${escapeHtmlStr(w.size)}</span>
                    `;
                    row.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        setSelected(w);
                    });
                    dropdownEl.appendChild(row);
                });
            }
            dropdownEl.classList.remove('d-none');
        }

        inputEl.addEventListener('focus', () => renderOptions(inputEl.value));
        inputEl.addEventListener('input', () => {
            const val = inputEl.value.trim().toLowerCase();
            const exact = dbWashings.find((w) =>
                formatDisplay(w).toLowerCase() === val || String(w.container_washing_id) === val
            );
            if (exact) {
                hiddenEl.value = String(exact.container_washing_id);
                if (infoEl) {
                    infoEl.innerText = `Terpilih: Washing #${exact.container_washing_id} • ${exact.container_number} (CID #${exact.container_id}) • ${exact.pic_name} • ${exact.washing_date_display}`;
                    infoEl.classList.remove('d-none');
                }
            } else {
                hiddenEl.value = '';
                if (infoEl) infoEl.classList.add('d-none');
            }
            renderOptions(inputEl.value);
        });
        inputEl.addEventListener('blur', () => {
            setTimeout(() => dropdownEl.classList.add('d-none'), 150);
        });

        return { setSelected };
    }

    const detailEditWashingCtrl = initDetailWashingAutofill();

    function openEditDetailFileModal(fileId, stage, originalName) {
        const form = document.getElementById('form-edit-detail-file');
        const subtitle = document.getElementById('detail-edit-file-subtitle');
        const stageSelect = document.getElementById('detail-edit-file-stage');
        const nameInput = document.getElementById('detail-edit-file-name');
        const fileInput = document.getElementById('detail-edit-file-replacement');

        if (form) form.action = washingFilesBaseUrl + '/' + encodeURIComponent(fileId);
        if (subtitle) subtitle.innerText = 'File #' + fileId + ' • {{ $cNum }}';
        if (stageSelect) stageSelect.value = stage || 'before';
        if (nameInput) nameInput.value = originalName || '';
        if (fileInput) fileInput.value = '';

        const foundW = dbWashings.find((w) => Number(w.container_washing_id) === Number(currentWashingId));
        if (detailEditWashingCtrl) detailEditWashingCtrl.setSelected(foundW || null);

        document.getElementById('modal-edit-detail-file')?.classList.remove('d-none');
    }

    function closeEditDetailFileModal() {
        document.getElementById('modal-edit-detail-file')?.classList.add('d-none');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeUploadDetailModal();
            closeEditDetailFileModal();
        }
    });
</script>
@endsection
