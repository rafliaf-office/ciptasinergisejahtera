@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-3 pb-3 text-body">

    {{-- 1. Breadcrumb Navigasi & Action Buttons (Sama Rata & Responsive Row/Col) --}}
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        {{-- Kolom Kiri: Breadcrumb --}}
        <div class="d-flex align-items-center gap-2 fs-xs text-body-secondary flex-wrap">
            <span class="">Data Master</span>
            <span class="text-light">/</span>
            <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
            <span class="text-light">/</span>
            <span class="text-body-secondary">Detil</span>
            <span class="text-light">/</span>
            <span class="text-body-secondary fw-semibold">Tracking</span>
        </div>

        {{-- Kolom Kanan: Tombol Aksi --}}
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('super.master_data.container') }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer shadow-sm" title="Kembali">
                <i class="fa-solid fa-arrow-left fs-2xs text-body-secondary"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('super.master_data.container.edit', encrypt_id($item['id'])) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-warning surface-soft-amber border border-warning-subtle rounded-3 cursor-pointer shadow-sm" title="Edit Kontainer & Container Detail">
                <i class="fa-solid fa-pen-to-square fs-2xs"></i>
                <span>Edit Kontainer</span>
            </a>
            <button type="button" onclick="openModal('modal-add-tracking')" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-success surface-soft-emerald border border-success-subtle rounded-3 cursor-pointer shadow-sm">
                <i class="fa-solid fa-plus fs-2xs"></i>
                <span>Tambah Tracking</span>
            </button>
            <button type="button" onclick="openModal('modal-add-log')" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-indigo surface-soft-indigo border border-primary-subtle rounded-3 cursor-pointer shadow-sm">
                <i class="fa-solid fa-plus fs-2xs"></i>
                <span>Tambah Log</span>
            </button>
        </div>
    </div>

    {{-- Feedback Messages --}}
    {{-- 2. Card 1: Detil Kontainer --}}
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4">
        <h2 class="fs-6 fw-bold text-body mb-3">Detil</h2>

        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-y-5 gap-x-8 fs-sm">
            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">No Kontainer:</span>
                <span class="d-block font-monospace fw-bold text-body fs-sm">{{ $item['container_number'] }}</span>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Kode Tipe kontainer:</span>
                <span class="d-block font-monospace fw-bold text-body fs-sm">{{ $item['type_code'] }}</span>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Nama Customer:</span>
                <span class="d-block fw-semibold text-body fs-sm lh-sm">{{ $item['customer'] ?? ($item['customer_name'] ?? '-') }}</span>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Nilai:</span>
                @php
                    $gbColor = $item['grade_badge_color'] ?? 'blue';
                    $gbBadgeClass = match($gbColor) {
                        'emerald' => 'border surface-soft-emerald text-success border-success-subtle',
                        'blue' => 'border surface-soft-cyan text-primary border-info-subtle',
                        'amber' => 'border surface-soft-amber text-warning border-warning-subtle',
                        'rose' => 'border surface-soft-rose text-danger border-danger-subtle',
                        default => 'border bg-body-tertiary text-body-secondary border-secondary-subtle',
                    };
                @endphp
                <div class="d-flex align-items-center gap-2">
                    @php
                        $dispGradeName = $item['container_grade_name'] ?? ($item['grade_name'] ?? ($item['grade'] ?? '-'));
                    @endphp
                    @if(!empty($dispGradeName) && $dispGradeName !== '-')
                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold border {{ $gbBadgeClass }}" @if(!empty($item['grade_criteria'])) title="{{ $item['grade_criteria'] }}" @endif>
                            {{ $dispGradeName }}
                        </span>
                    @else
                        <span class="fs-xs text-body-secondary">-</span>
                    @endif
                </div>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Depot:</span>
                <span class="d-block fw-semibold text-body fs-sm lh-sm">{{ $item['depot'] }}</span>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Kepemilikan:</span>
                <div>
                    @php
                        $catVal = $item['category_name'] ?? ($item['kepemilikan'] ?? 'ICON');
                        $catColor = strtolower(trim($item['category_color'] ?? 'blue'));
                        $catBadgeClass = match($catColor) {
                            'emerald' => 'bg-success text-white shadow-sm',
                            'indigo' => 'btn-indigo text-white shadow-sm',
                            'amber' => 'btn-amber text-white shadow-sm',
                            default => 'bg-primary text-white shadow-sm',
                        };
                        if ($catVal === 'Free Use' || $catVal === 'Sewa') {
                            $catBadgeClass = 'border border-danger-subtle text-danger surface-soft-rose';
                        }
                    @endphp
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold {{ $catBadgeClass }}">
                        {{ $catVal }}
                    </span>
                </div>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Status Kontainer:</span>
                <div>
                    @php
                        $stLower = strtolower(trim($item['status'] ?? ''));
                        $condBadgeClass = 'text-success surface-soft-emerald border border-success-subtle';
                        if (in_array($stLower, ['depot out', 'out', 'tidak aktif'])) {
                            $condBadgeClass = 'text-indigo surface-soft-indigo border border-primary-subtle';
                        } elseif (str_contains($stLower, 'stuffing') || str_contains($stLower, 'stripping') || str_contains($stLower, 'full') || str_contains($stLower, 'empty')) {
                            $condBadgeClass = 'text-warning surface-soft-amber border border-warning-subtle';
                        } elseif (str_contains($stLower, 'repair')) {
                            $condBadgeClass = 'text-danger surface-soft-rose border border-danger-subtle';
                        }
                    @endphp
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold {{ $condBadgeClass }}">
                        {{ $item['status'] }}
                    </span>
                </div>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Tahun manufaktur:</span>
                <span class="d-block fw-semibold text-body fs-sm">{{ $item['tahun_manufaktur'] ?? '08/2024' }}</span>
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Ownership:</span>
                @php
                    $coName = $item['ownership_name'] ?? ($item['container_ownership'] ?? null);
                    $coBadgeClass = match(strtoupper(trim((string)$coName))) {
                        'RENT' => 'border surface-soft-amber text-warning border-warning-subtle',
                        'CUSTOMER' => 'border surface-soft-indigo text-indigo border-primary-subtle',
                        'ICON', 'ICON SENDIRI' => 'border surface-soft-cyan text-primary border-info-subtle',
                        default => 'border bg-body-tertiary text-body-secondary border-secondary-subtle'
                    };
                @endphp
                @if(!empty($coName) && $coName !== '-')
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-bold border {{ $coBadgeClass }}">
                        {{ $coName }}
                    </span>
                @else
                    <span class="d-block fw-semibold text-body-secondary fs-sm">-</span>
                @endif
            </div>

            <div>
                <span class="d-block fs-xs fw-semibold text-body-secondary mb-1">Masa / Total Hari:</span>
                @php
                    $recDateVal = $item['receiving_date'] ?? null;
                    $daysNum = (int)($item['dwell_days_num'] ?? 0);
                    $dwellDaysText = $item['dwell_days'] ?? ($daysNum . ' hari');
                    $daysBadgeClass = 'border border-secondary-subtle text-body-secondary bg-body-tertiary';
                    if ($daysNum >= 10) {
                        $daysBadgeClass = 'border border-danger-subtle text-danger surface-soft-rose';
                    } elseif ($daysNum >= 5) {
                        $daysBadgeClass = 'border border-warning-subtle text-warning surface-soft-amber';
                    }
                    $delDateVal = $item['delivery_date'] ?? null;
                    $dwellTooltip = $recDateVal
                        ? (($delDateVal && strtolower(trim((string)($item['cy'] ?? 'active'))) === 'inactive')
                            ? "Dihitung dari Tgl Receiving: {$recDateVal} s/d Tgl Delivery: {$delDateVal}"
                            : "Dihitung dari Tgl Receiving: {$recDateVal} s/d Hari Ini (Belum Delivery)")
                        : 'Total hari sejak container receiving';
                @endphp
                <span title="{{ $dwellTooltip }}" class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold border font-monospace {{ $daysBadgeClass }}">
                    {{ $dwellDaysText }}
                </span>
            </div>
        </div>
    </div>

    {{-- 3. Card 2: Tracking Kontainer --}}
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4">
        <div class="d-flex align-items-center justify-content-between pb-3">
            <h2 class="fs-6 fw-bold text-body">Tracking Kontainer</h2>
            <button type="button" onclick="openModal('modal-tracking-detail')" class="fs-xs fw-medium text-warning cursor-pointer">
                Lihat Detil
            </button>
        </div>

        <div class="mt-2 d-flex align-items-start gap-3">
            <div class="pt-1 flex-shrink-0">
                <span class="w-3.5 h-3.5 rounded-pill border border-2 border-success-subtle bg-body d-inline-block"></span>
            </div>
            <div>
                <h3 class="fs-sm fw-bold text-success lh-sm">
                    {{ $currentTracking->status ?? $item['status'] }}
                </h3>
                <p class="fs-xs text-body-secondary mt-1">
                    {{ $currentTracking->description ?? 'Kontainer sudah diambil dari depo .' }}
                </p>
                <p class="fs-xs text-body-secondary mt-1">
                    {{ $formattedTrackingDate }}
                </p>
            </div>
        </div>
    </div>

    {{-- 4. Card 3: Log Kontainer --}}
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3 p-md-4 bs-stack-3">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <h2 class="fs-6 fw-bold text-body">Log Kontainer</h2>
                <span class="px-2 py-1 rounded-2 surface-soft-amber text-warning border border-warning-subtle fs-xs fw-semibold font-monospace">
                    {{ $item['container_number'] }} ({{ $totalContainerLogs }})
                </span>
            </div>

            {{-- Live Search Filter --}}
            <div class="position-relative w-100 w-64">
                <i class="fa-solid fa-magnifying-glass position-absolute left-3 top-2.5 fs-xs text-body-secondary"></i>
                <input autocomplete="off" type="text" id="log-search-input" onkeyup="filterLogsLive(this.value)" placeholder="Cari status, user, voyage..." class="w-100 ps-3 pe-3 py-2 fs-xs bg-body-tertiary border border-secondary-subtle rounded-3">
            </div>
        </div>

        {{-- Tabel Log Kontainer --}}
        <div class="table-responsive -mx-5 mx-sm-0">
            <table class="w-100 text-start border-collapse fs-xs text-nowrap">
                <thead>
                    <tr class="border border-y border-secondary-subtle text-body-secondary fw-semibold bg-body-tertiary">
                        <th class="py-2 px-3 w-12 text-center">No</th>
                        <th class="py-2 px-3 text-nowrap">Tanggal</th>
                        <th class="py-2 px-3 text-nowrap">Status</th>
                        <th class="py-2 px-3 text-nowrap">User</th>
                        <th class="py-2 px-3 text-nowrap">Catatan</th>
                        <th class="py-2 px-3 text-nowrap">Depot</th>
                        <th class="py-2 px-3 text-nowrap">Vendor</th>
                        <th class="py-2 px-3 text-nowrap">Voyage</th>
                        <th class="py-2 px-3 text-nowrap">No Release</th>
                    </tr>
                </thead>
                <tbody id="log-table-body" class="bs-divide-y text-body-secondary">
                    {{-- Diisi secara dinamis oleh JavaScript Pagination Engine --}}
                </tbody>
            </table>
        </div>

        {{-- Pagination & Footer Info --}}
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 pt-3 border-top border-secondary-subtle fs-xs text-body-secondary">
            <div id="pagination-info">
                Menampilkan <span id="page-start" class="fw-semibold text-body-secondary">1</span> sampai <span id="page-end" class="fw-semibold text-body-secondary">10</span> dari <span id="page-total" class="fw-semibold text-body-secondary">{{ $totalContainerLogs }}</span> jumlah data
            </div>

            <div class="d-flex align-items-center gap-3 align-self-end self-auto">
                {{-- Pagination Buttons Container --}}
                <div id="pagination-buttons" class="d-flex align-items-center gap-1">
                    {{-- Tombol halaman di-render oleh JS --}}
                </div>

                {{-- Per Page Dropdown --}}
                <div class="position-relative">
                    <select id="per-page-select" onchange="changePerPage(this.value)" class="ps-2 pe-3 py-1 bg-body border border-secondary-subtle rounded-2 fs-xs text-body-secondary cursor-pointer appearance-none">
                        <option value="10" selected>10 / halaman</option>
                        <option value="25">25 / halaman</option>
                        <option value="50">50 / halaman</option>
                        <option value="100">100 / halaman</option>
                    </select>
                    <i class="fa-solid fa-chevron-down position-absolute right-2 top-2 fs-2xs text-body-secondary pe-none"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Version Footer --}}
    <div class="fs-2xs text-body-secondary ps-1">
        v1.14.13
    </div>

</div>

{{-- ========================================================================= --}}
{{-- MODAL 1: Detail Tracking Milestone Journey                               --}}
{{-- ========================================================================= --}}
<div id="modal-tracking-detail" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-lg w-100 p-3 overflow-hidden" id="modal-tracking-box">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
            <div>
                <h3 class="fs-6 fw-bold text-body">Riwayat Tracking Kontainer</h3>
                <p class="fs-xs text-body-secondary mt-1">Rute & status perjalanan {{ $item['container_number'] }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-tracking-detail')" class="w-8 h-8 rounded-3 d-flex align-items-center justify-content-center text-body-secondary cursor-pointer">
                <i class="fa-solid fa-xmark fs-sm"></i>
            </button>
        </div>

        <div class="py-3 max-h-[60vh] overflow-y-auto bs-stack-3 pe-1">
            <div class="position-relative ps-3 bs-stack-4">
                @forelse($trackings as $tr)
                    <div class="position-relative">
                        @if($tr->is_current)
                            <div class="position-absolute -left-6 top-1 w-4 h-4 rounded-pill border border-2 border-success-subtle bg-body shadow-sm"></div>
                        @else
                            <div class="position-absolute -left-6 top-1 w-4 h-4 rounded-pill border border-2 border-secondary-subtle bg-body shadow-sm"></div>
                        @endif

                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-xs fw-bold {{ $tr->is_current ? 'text-success' : 'text-body' }}">
                                    {{ $tr->status }}
                                </span>
                                @if($tr->is_current)
                                    <span class="fs-2xs fw-semibold text-success surface-soft-emerald border border-success-subtle px-2 py-1 rounded-2">Status Saat Ini</span>
                                @endif
                            </div>
                            <p class="fs-xs text-body-secondary mt-1 lh-lg">{{ $tr->description }}</p>
                            <div class="d-flex flex-wrap align-items-center gap-x-3 gap-y-1 fs-2xs text-body-secondary mt-1">
                                <span><i class="fa-regular fa-calendar me-1"></i>{{ $tr->tracked_at ? $tr->tracked_at->format('d/m/Y H:i') : '-' }}</span>
                                @if($tr->depot)
                                    <span><i class="fa-solid fa-location-dot me-1 text-body-secondary"></i>{{ $tr->depot }}</span>
                                @endif
                                @if($tr->user)
                                    <span><i class="fa-solid fa-user me-1 text-body-secondary"></i>{{ $tr->user }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="fs-xs text-body-secondary text-center py-3">Belum ada data milestone tracking yang tersimpan.</p>
                @endforelse
            </div>
        </div>

        <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end">
            <button type="button" onclick="closeModal('modal-tracking-detail')" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- MODAL 2: Tambah Riwayat Log Kontainer ke Database                         --}}
{{-- ========================================================================= --}}
<div id="modal-add-log" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-lg w-100 p-3 overflow-hidden">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
            <div>
                <h3 class="fs-6 fw-bold text-body">Tambah Riwayat Log Kontainer</h3>
                <p class="fs-xs text-body-secondary mt-1">Tersimpan permanen di database untuk kontainer {{ $item['container_number'] }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-add-log')" class="w-8 h-8 rounded-3 d-flex align-items-center justify-content-center text-body-secondary cursor-pointer">
                <i class="fa-solid fa-xmark fs-sm"></i>
            </button>
        </div>

        <form action="{{ route('super.master_data.container.logs.store', encrypt_id($item['id'])) }}" method="POST" class="py-3 bs-stack-3 fs-xs">
            @csrf
            <input type="hidden" name="container_number" value="{{ $item['container_number'] }}">

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Status Aktivitas *</label>
                    <select name="status" required class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                        <option value="Depot Out">Depot Out</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="On Relocated">On Relocated</option>
                        <option value="Arrival Discharge">Arrival Discharge</option>
                        <option value="Arrival POD">Arrival POD</option>
                        <option value="On Ship">On Ship</option>
                        <option value="Masuk Pelabuhan">Masuk Pelabuhan</option>
                        <option value="Gate In">Gate In</option>
                        <option value="Under Repair">Under Repair</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Tanggal & Waktu *</label>
                    <input type="datetime-local" name="tanggal" value="{{ date('Y-m-d\TH:i') }}" required class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">User / Petugas</label>
                    <input type="text" name="user" value="{{ auth()->user()?->name ?? 'Cipta Sinergi Sejahtera (CSS)' }}" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Depot / Lokasi</label>
                    <input type="text" name="depot" value="{{ $item['depot'] }}" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Voyage / Kapal</label>
                    <input type="text" name="voyage" placeholder="Contoh: INTAN DAYA 17 V.210A/26" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">No Release / RO / DO</label>
                    <input type="text" name="no_release" placeholder="Contoh: RO5944123" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
            </div>

            <div>
                <label class="d-block fw-semibold text-body-secondary mb-1">Catatan / Remarks</label>
                <input type="text" name="catatan" placeholder="Contoh: ARRIVAL_DISCHARGE atau catatan inspeksi" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeModal('modal-add-log')" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold btn-amber text-white rounded-3 cursor-pointer shadow-sm">
                    Simpan Log ke Database
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- MODAL 3: Tambah / Perbarui Milestone Tracking di Database                 --}}
{{-- ========================================================================= --}}
<div id="modal-add-tracking" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-lg w-100 p-3 overflow-hidden">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle">
            <div>
                <h3 class="fs-6 fw-bold text-body">Perbarui Tracking Kontainer</h3>
                <p class="fs-xs text-body-secondary mt-1">Simpan event perjalanan baru ke tabel database container_trackings</p>
            </div>
            <button type="button" onclick="closeModal('modal-add-tracking')" class="w-8 h-8 rounded-3 d-flex align-items-center justify-content-center text-body-secondary cursor-pointer">
                <i class="fa-solid fa-xmark fs-sm"></i>
            </button>
        </div>

        <form action="{{ route('super.master_data.container.trackings.store', encrypt_id($item['id'])) }}" method="POST" class="py-3 bs-stack-3 fs-xs">
            @csrf
            <input type="hidden" name="container_number" value="{{ $item['container_number'] }}">

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Status Milestone *</label>
                    <select name="status" required class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs fw-semibold text-body">
                        <option value="Depot Out" selected>Depot Out</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Arrival Discharge">Arrival Discharge</option>
                        <option value="Arrival POD">Arrival POD</option>
                        <option value="On Ship">On Ship</option>
                        <option value="Masuk Pelabuhan">Masuk Pelabuhan</option>
                        <option value="Gate In">Gate In</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Waktu Kejadian *</label>
                    <input type="datetime-local" name="tracked_at" value="{{ date('Y-m-d\TH:i') }}" required class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
            </div>

            <div>
                <label class="d-block fw-semibold text-body-secondary mb-1">Keterangan / Deskripsi Milestone *</label>
                <input type="text" name="description" value="Kontainer sudah diambil dari depo ." required class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Depot / Lokasi</label>
                    <input type="text" name="depot" value="{{ $item['depot'] }}" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Voyage / Pelayaran</label>
                    <input type="text" name="voyage" placeholder="Contoh: INTAN DAYA 17 V.210A/26" class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-xs text-body">
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 pt-1">
                <input type="checkbox" id="is_current_chk" name="is_current" value="1" checked class="border w-4 h-4 text-warning rounded-2 border-secondary-subtle">
                <label for="is_current_chk" class="fs-xs text-body-secondary fw-medium cursor-pointer">
                    Jadikan ini sebagai status tracking terkini (ditampilkan di kartu utama)
                </label>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeModal('modal-add-tracking')" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold btn-amber text-white rounded-3 cursor-pointer shadow-sm">
                    Simpan Tracking ke Database
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- JAVASCRIPT: Client-Side Engine for Filtering, Pagination & Badges        --}}
{{-- ========================================================================= --}}
<script>
    // Data dari Controller Laravel (hanya kontainer yang sedang didetailkan)
    const rawContainerLogs = @json($containerLogs);
    const currentContainerNumber = "{{ $item['container_number'] }}";
    const currentPrefix = "{{ $prefix }}";

    // State aplikasi
    let currentLogMode = 'container';
    let currentLogsData = [...rawContainerLogs];
    let filteredLogs = [...currentLogsData];
    let currentPage = 1;
    let perPage = 10;
    let searchQuery = '';

    // Inisialisasi halaman saat DOM selesai dimuat
    document.addEventListener('DOMContentLoaded', function() {
        renderLogsTable();
    });

    // Live search filter
    function filterLogsLive(query) {
        searchQuery = (query || '').toLowerCase().trim();
        currentPage = 1;
        applyFilterAndRender();
    }

    // Terapkan filter & render
    function applyFilterAndRender() {
        if (!searchQuery) {
            filteredLogs = [...currentLogsData];
        } else {
            filteredLogs = currentLogsData.filter(item => {
                const dateStr = formatDate(item.tanggal).toLowerCase();
                const status = (item.status || '').toLowerCase();
                const user = (item.user || '').toLowerCase();
                const catatan = (item.catatan || '').toLowerCase();
                const depot = (item.depot || '').toLowerCase();
                const voyage = (item.voyage || '').toLowerCase();
                const release = (item.no_release || '').toLowerCase();
                const cNum = (item.container_number || '').toLowerCase();

                return dateStr.includes(searchQuery) ||
                       status.includes(searchQuery) ||
                       user.includes(searchQuery) ||
                       catatan.includes(searchQuery) ||
                       depot.includes(searchQuery) ||
                       voyage.includes(searchQuery) ||
                       release.includes(searchQuery) ||
                       cNum.includes(searchQuery);
            });
        }

        renderLogsTable();
    }

    // Render isi tabel log dan navigasi halaman
    function renderLogsTable() {
        const tbody = document.getElementById('log-table-body');
        if (!tbody) return;

        const totalItems = filteredLogs.length;
        const totalPages = Math.ceil(totalItems / perPage) || 1;

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * perPage;
        const endIndex = Math.min(startIndex + perPage, totalItems);
        const pageItems = filteredLogs.slice(startIndex, endIndex);

        // Update Info Pagination (Menampilkan 1 sampai 10 dari 209 jumlah data)
        document.getElementById('page-start').textContent = totalItems === 0 ? 0 : startIndex + 1;
        document.getElementById('page-end').textContent = endIndex;
        document.getElementById('page-total').textContent = totalItems;

        // Render Baris Tabel
        if (pageItems.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="py-3 text-center text-body-secondary fs-xs">
                        Tidak ada riwayat log yang sesuai dengan filter pencarian.
                    </td>
                </tr>
            `;
        } else {
            let html = '';
            pageItems.forEach((log, index) => {
                const rowNo = startIndex + index + 1;
                const formattedDate = formatDate(log.tanggal);
                const statusBadge = getStatusBadge(log.status);
                const catatan = (!log.catatan || log.catatan === '-') ? '-' : log.catatan;
                const depot = (!log.depot || log.depot === '-') ? '-' : log.depot;
                const vendor = (!log.vendor || log.vendor === '-') ? '-' : log.vendor;
                const voyage = (!log.voyage || log.voyage === '-') ? '-' : log.voyage;
                const noRelease = (!log.no_release || log.no_release === '-') ? '-' : log.no_release;

                html += `
                    <tr class="">
                        <td class="py-2 px-3 text-center fw-medium text-body-secondary">${rowNo}</td>
                        <td class="py-2 px-3 text-nowrap text-body-secondary">${escapeHtml(formattedDate)}</td>
                        <td class="py-2 px-3 text-nowrap">${statusBadge}</td>
                        <td class="py-2 px-3 text-nowrap text-body fw-medium">${escapeHtml(log.user || '-')}</td>
                        <td class="py-2 px-3 text-nowrap font-monospace fs-2xs text-body-secondary">${escapeHtml(catatan)}</td>
                        <td class="py-2 px-3 text-nowrap text-body-secondary">${escapeHtml(depot)}</td>
                        <td class="py-2 px-3 text-nowrap text-body-secondary">${escapeHtml(vendor)}</td>
                        <td class="py-2 px-3 text-nowrap text-body fw-medium">${escapeHtml(voyage)}</td>
                        <td class="py-2 px-3 text-nowrap font-monospace text-body-secondary">${escapeHtml(noRelease)}</td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        renderPaginationButtons(totalPages);
    }

    // Generate badge warna persis sesuai screenshot
    function getStatusBadge(status) {
        const s = (status || '').trim();
        const lower = s.toLowerCase();

        if (lower === 'depot out' || lower === 'gate out') {
            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold text-indigo surface-soft-indigo border border-primary-subtle">Depot Out</span>`;
        } else if (lower === 'tersedia' || lower === 'available') {
            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold text-success surface-soft-emerald border border-success-subtle">Tersedia</span>`;
        } else if (lower === 'stuffing' || lower === 'stripping' || lower.includes('stuffing') || lower.includes('stripping') || lower.includes('full') || lower.includes('load') || lower.includes('empty')) {
            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold text-warning surface-soft-amber border border-warning-subtle">${escapeHtml(s)}</span>`;
        } else if (lower.includes('hapus') || lower.includes('delete') || lower.includes('batal')) {
            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold text-danger surface-soft-rose border border-danger-subtle">${escapeHtml(s)}</span>`;
        } else if (lower.includes('pembaruan') || lower.includes('update') || lower.includes('edit')) {
            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold text-primary surface-soft-cyan border border-info-subtle">${escapeHtml(s)}</span>`;
        } else {
            return `<span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary border border-secondary-subtle">${escapeHtml(s)}</span>`;
        }
    }

    // Format tanggal dd/mm/yyyy hh:ii
    function formatDate(dateInput) {
        if (!dateInput) return '-';
        const d = new Date(dateInput);
        if (isNaN(d.getTime())) return dateInput;

        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');

        return `${day}/${month}/${year} ${hours}:${minutes}`;
    }

    // Render tombol pagination: < 1 2 3 ... 21 >
    function renderPaginationButtons(totalPages) {
        const container = document.getElementById('pagination-buttons');
        if (!container) return;

        let html = '';

        // Tombol Prev <
        const prevDisabled = currentPage === 1;
        html += `
            <button type="button" onclick="goToPage(${currentPage - 1})" ${prevDisabled ? 'disabled' : ''} class="w-7 h-7 d-flex align-items-center justify-content-center rounded-2 border border-secondary-subtle fs-xs text-body-secondary cursor-pointer">
                <i class="fa-solid fa-chevron-left fs-2xs"></i>
            </button>
        `;

        // Logika rentang halaman (misal: 1, 2, 3 ... 21)
        const pages = [];
        if (totalPages <= 7) {
            for (let i = 1; i <= totalPages; i++) pages.push(i);
        } else {
            pages.push(1);
            if (currentPage > 3) pages.push('...');

            let start = Math.max(2, currentPage - 1);
            let end = Math.min(totalPages - 1, currentPage + 1);

            if (currentPage <= 3) {
                start = 2;
                end = 4;
            } else if (currentPage >= totalPages - 2) {
                start = totalPages - 3;
                end = totalPages - 1;
            }

            for (let i = start; i <= end; i++) pages.push(i);

            if (currentPage < totalPages - 2) pages.push('...');
            pages.push(totalPages);
        }

        pages.forEach(p => {
            if (p === '...') {
                html += `<span class="w-6 text-center fs-xs text-body-secondary">...</span>`;
            } else if (p === currentPage) {
                // Aktif dengan border orange persis screenshot
                html += `
                    <button type="button" class="min-w-7 h-7 px-2 d-flex align-items-center justify-content-center rounded-2 border border-warning-subtle fs-xs fw-semibold text-warning bg-body shadow-sm cursor-default">
                        ${p}
                    </button>
                `;
            } else {
                html += `
                    <button type="button" onclick="goToPage(${p})" class="min-w-7 h-7 px-2 d-flex align-items-center justify-content-center rounded-2 border border-secondary-subtle fs-xs text-body-secondary cursor-pointer">
                        ${p}
                    </button>
                `;
            }
        });

        // Tombol Next >
        const nextDisabled = currentPage === totalPages;
        html += `
            <button type="button" onclick="goToPage(${currentPage + 1})" ${nextDisabled ? 'disabled' : ''} class="w-7 h-7 d-flex align-items-center justify-content-center rounded-2 border border-secondary-subtle fs-xs text-body-secondary cursor-pointer">
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
            </button>
        `;

        container.innerHTML = html;
    }

    function goToPage(page) {
        currentPage = page;
        renderLogsTable();
    }

    function changePerPage(val) {
        perPage = parseInt(val, 10) || 10;
        currentPage = 1;
        renderLogsTable();
    }

    // Modal Helpers
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('d-none');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            const inner = modal.querySelector('div');
            if (inner) inner.classList.remove('scale-95');
        }, 10);
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('opacity-0');
        const inner = modal.querySelector('div');
        if (inner) inner.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('d-none');
        }, 200);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }
</script>
@endsection
