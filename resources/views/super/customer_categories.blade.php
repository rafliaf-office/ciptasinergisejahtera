@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary">
                <a href="{{ route('super.customer') }}" class="">Master Customer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.customer_detail', $customer['id']) }}" class="">{{ $customer['name'] }}</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-indigo">Kategori & Grade</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-tags text-indigo"></i>
                <span>Kategori & Grade: {{ $customer['name'] }}</span>
            </h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('super.customer_sync_categories', $customer['id']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fw-semibold fs-xs d-flex align-items-center gap-2">
                    <i class="fa-solid fa-rotate text-indigo"></i>
                    <span>Sinkronkan Standar Depo</span>
                </button>
            </form>
            <button type="button" onclick="openCustModal('modalAddCustCategory')" class="px-3 py-2 rounded-3 btn-indigo text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kategori Kustom</span>
            </button>
            <button type="button" onclick="openCustModal('modalAddCustGrade')" class="px-3 py-2 rounded-3 bg-success text-white fw-semibold fs-xs d-flex align-items-center gap-2 shadow shadow-emerald-500/20">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Grade Kustom</span>
            </button>
        </div>
    </div>

    <!-- Alert Success -->
    <!-- Profile Header Hero Mini Banner -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-14 h-14 rounded-3 bg-gradient-indigo p-1 shadow flex-shrink-0">
                <div class="w-100 h-100 app-modal-backdrop rounded-[10px] d-flex align-items-center justify-content-center fs-4 fw-bold text-indigo">
                    {{ strtoupper(substr($customer['name'], 3, 2)) ?: 'CS' }}
                </div>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="px-2 py-1 rounded-2 btn-indigo text-indigo fs-xs font-monospace fw-semibold">{{ $customer['customer_code'] }}</span>
                    <span class="px-2 py-1 rounded-2 bg-body text-light fs-xs">{{ $customer['contract_number'] ?? 'CTR-2026' }}</span>
                </div>
                <h2 class="fs-4 fw-bold text-white mt-1">{{ $customer['name'] }}</h2>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 bg-body backdrop-blur-md px-3 py-2 rounded-3 border border-white/10 fs-xs">
            <div class="text-center px-2">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Kategori Diatur</span>
                <span class="fs-5 fw-bold text-indigo">{{ $stats['configured_categories'] ?? 0 }}</span>
            </div>
            <div class="text-center px-2 border-start border-white/10">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Grade Diatur</span>
                <span class="fs-5 fw-bold text-success">{{ $stats['configured_grades'] ?? 0 }}</span>
            </div>
        </div>
    </div>

    <!-- DEDICATED SUB-PAGE DIRECT NAVIGATION LINKS -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 border-bottom border-secondary-subtle">
        <a href="{{ route('super.customer_detail', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Ringkasan Overview</span>
        </a>
        
        <a href="{{ route('super.customer_containers', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-boxes-stacked text-primary"></i>
            <span>Master Data Kontainer</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-bold">{{ $stats['total_containers'] ?? 0 }}</span>
        </a>

        <a href="{{ route('super.customer_vessels', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-ship text-success"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-bold">{{ $stats['total_vessels'] ?? 0 }}</span>
        </a>

        <a href="{{ route('super.customer_categories', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap btn-indigo text-white shadow shadow-indigo-500/20">
            <i class="fa-solid fa-tags"></i>
            <span>Kategori & Grade</span>
            <span class="px-2 py-1 fs-xs rounded-pill bg-body text-white fw-bold">{{ ($stats['configured_categories'] ?? 0) + ($stats['configured_grades'] ?? 0) }}</span>
        </a>

        <a href="{{ route('super.customer_profile', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-file-contract text-warning"></i>
            <span>Profil & Dokumen Kontrak</span>
        </a>

        <a href="{{ route('super.customer_gate_history', $customer['id']) }}" 
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
            <span>Riwayat Gate In / Out</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-bold">{{ ($stats['total_receiving'] ?? 0) + ($stats['total_delivery'] ?? 0) }}</span>
        </a>
    </div>

    <!-- 1. Section Kategori Khusus Customer -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <div>
                <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-layer-group text-indigo"></i>
                    <span>Pengaturan Kategori Kontainer & Tarif LoLo</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">Penyesuaian tarif penumpukan, biaya Lift-On/Lift-Off, dan free time untuk kategori kontainer pelanggan ini.</p>
            </div>
            <button type="button" onclick="openCustModal('modalAddCustCategory')" class="px-3 py-2 rounded-3 surface-soft-indigo text-indigo fw-semibold fs-xs d-flex align-items-center gap-2">
                <i class="fa-solid fa-plus fs-2xs"></i>
                <span>Tambah Kategori</span>
            </button>
        </div>

        <div class="table-responsive rounded-3 border border-secondary-subtle">
            <table class="w-100 text-start fs-xs text-nowrap">
                <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase border-bottom border-secondary-subtle">
                    <tr>
                        <th class="py-3 px-3 w-10 text-center">#</th>
                        <th class="py-3 px-3">Kategori Dasar</th>
                        <th class="py-3 px-3">Nama / Kode Kustom</th>
                        <th class="py-3 px-3 text-end">Tarif LoLo 20ft</th>
                        <th class="py-3 px-3 text-end">Tarif LoLo 40ft</th>
                        <th class="py-3 px-3 text-center">Free Time</th>
                        <th class="py-3 px-3">Catatan Operasional</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @forelse($customerCategories as $index => $cc)
                    <tr class="">
                        <td class="py-3 px-3 text-center fw-medium text-body-secondary">{{ $index + 1 }}</td>
                        <td class="py-3 px-3">
                            <span class="fw-bold text-body">{{ $cc->category ? $cc->category->name : 'Kustom Mandiri' }}</span>
                            <span class="fs-2xs font-monospace d-block text-body-secondary">{{ $cc->category ? $cc->category->code : '-' }}</span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="fw-bold text-indigo">{{ $cc->custom_name ?: ($cc->category ? $cc->category->name : '-') }}</span>
                            <span class="fs-2xs font-monospace d-block text-body-secondary">{{ $cc->custom_code ?: '-' }}</span>
                        </td>
                        <td class="py-3 px-3 text-end font-monospace fw-bold text-body-secondary">
                            Rp {{ number_format($cc->rate_lolo_20ft ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-end font-monospace fw-bold text-body-secondary">
                            Rp {{ number_format($cc->rate_lolo_40ft ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-cyan text-primary">
                                {{ $cc->free_time_days ?? 7 }} Hari
                            </span>
                        </td>
                        <td class="py-3 px-3 text-body-secondary max-w-xs">{{ $cc->notes ?: '-' }}</td>
                        <td class="py-3 px-3 text-center">
                            @if($cc->is_active)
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
                                <form action="{{ route('super.customer_category_destroy', [$customer['id'], $cc->id]) }}" method="POST" onsubmit="return confirm('Hapus konfigurasi kategori ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-danger rounded-3" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-3 text-center text-body-secondary fs-xs">
                            Belum ada konfigurasi kategori khusus untuk pelanggan ini. 
                            <form action="{{ route('super.customer_sync_categories', $customer['id']) }}" method="POST" class="d-inline ms-2">
                                @csrf
                                <button type="submit" class="text-indigo fw-bold">Klik di sini untuk menyinkronkan standar depo</button>
                            </form>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Section Grade Khusus Customer -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <div>
                <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-award text-success"></i>
                    <span>Standar Grade Kelayakan Khusus Pelanggan</span>
                </h3>
                <p class="fs-xs text-body-secondary mt-1">Kriteria penerimaan grade kontainer yang disepakati sesuai kontrak kerja sama.</p>
            </div>
            <button type="button" onclick="openCustModal('modalAddCustGrade')" class="px-3 py-2 rounded-3 surface-soft-emerald text-success fw-semibold fs-xs d-flex align-items-center gap-2">
                <i class="fa-solid fa-plus fs-2xs"></i>
                <span>Tambah Grade</span>
            </button>
        </div>

        <div class="table-responsive rounded-3 border border-secondary-subtle">
            <table class="w-100 text-start fs-xs text-nowrap">
                <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase border-bottom border-secondary-subtle">
                    <tr>
                        <th class="py-3 px-3 w-10 text-center">#</th>
                        <th class="py-3 px-3">Grade Dasar</th>
                        <th class="py-3 px-3">Nama / Kode Kustom</th>
                        <th class="py-3 px-3">Kriteria Khusus</th>
                        <th class="py-3 px-3">Catatan Perjanjian</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @forelse($customerGrades as $index => $cg)
                    <tr class="">
                        <td class="py-3 px-3 text-center fw-medium text-body-secondary">{{ $index + 1 }}</td>
                        <td class="py-3 px-3">
                            <span class="fw-bold text-body">{{ $cg->grade ? $cg->grade->name : 'Kustom' }}</span>
                            <span class="fs-2xs font-monospace d-block text-body-secondary">{{ $cg->grade ? $cg->grade->code : '-' }}</span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="fw-bold text-success">{{ $cg->custom_name ?: ($cg->grade ? $cg->grade->name : '-') }}</span>
                            <span class="fs-2xs font-monospace d-block text-body-secondary">{{ $cg->custom_code ?: '-' }}</span>
                        </td>
                        <td class="py-3 px-3 text-body-secondary max-w-xs">{{ $cg->criteria ?: ($cg->grade ? $cg->grade->criteria : '-') }}</td>
                        <td class="py-3 px-3 text-body-secondary max-w-xs">{{ $cg->notes ?: '-' }}</td>
                        <td class="py-3 px-3 text-center">
                            @if($cg->is_active)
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
                            <form action="{{ route('super.customer_grade_destroy', [$customer['id'], $cg->id]) }}" method="POST" onsubmit="return confirm('Hapus konfigurasi grade ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-danger rounded-3" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-3 text-center text-body-secondary fs-xs">
                            Belum ada konfigurasi grade khusus untuk pelanggan ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modals for Customer Specific -->
<!-- 1. Modal Tambah Kategori Customer -->
<div id="modalAddCustCategory" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-lg w-100 border border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <h3 class="fw-bold fs-6 text-body">Tambah Kategori Pelanggan</h3>
            <button type="button" onclick="closeCustModal('modalAddCustCategory')" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="{{ route('super.customer_category_store', $customer['id']) }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Pilih Master Kategori</label>
                <select name="category_id" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
                    <option value="">-- Kategori Kustom Mandiri --</option>
                    @foreach($generalCategories as $gcat)
                    <option value="{{ $gcat->category_id }}">{{ $gcat->name }} ({{ $gcat->code }})</option>
                    @endforeach
                </select>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kode Kustom (Opsional)</label>
                    <input type="text" name="custom_code" placeholder="Contoh: MRTS-LOC" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Nama Kustom (Opsional)</label>
                    <input type="text" name="custom_name" placeholder="Contoh: Local Regular" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Tarif LoLo 20ft (Rp)</label>
                    <input type="number" name="rate_lolo_20ft" value="150000" min="0" step="5000" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Tarif LoLo 40ft (Rp)</label>
                    <input type="number" name="rate_lolo_40ft" value="250000" min="0" step="5000" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Free Time (Hari)</label>
                <input type="number" name="free_time_days" value="7" min="0" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Catatan Operasional</label>
                <textarea name="notes" rows="2" placeholder="Catatan perjanjian khusus..." class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeCustModal('modalAddCustCategory')" class="px-3 py-2 rounded-3 border border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-500/20">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal Tambah Grade Customer -->
<div id="modalAddCustGrade" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none">
    <div class="bg-body rounded-4 max-w-lg w-100 border border-secondary-subtle shadow-lg overflow-hidden animate-in fade-in zoom-in-95">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between bg-body-tertiary">
            <h3 class="fw-bold fs-6 text-body">Tambah Grade Pelanggan</h3>
            <button type="button" onclick="closeCustModal('modalAddCustGrade')" class="text-body-secondary p-2 rounded-3">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="{{ route('super.customer_grade_store', $customer['id']) }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Pilih Master Grade</label>
                <select name="grade_id" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
                    <option value="">-- Grade Kustom Mandiri --</option>
                    @foreach($generalGrades as $ggrd)
                    <option value="{{ $ggrd->grade_id }}">{{ $ggrd->name }} ({{ $ggrd->code }})</option>
                    @endforeach
                </select>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kode Kustom (Opsional)</label>
                    <input type="text" name="custom_code" placeholder="Contoh: MRTS-GRD-A" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body font-monospace fs-sm text-uppercase">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Nama Kustom (Opsional)</label>
                    <input type="text" name="custom_name" placeholder="Contoh: Grade A Clean Cargo" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Kriteria Khusus</label>
                <textarea name="criteria" rows="2" placeholder="Kriteria inspeksi fisik khusus yang diminta..." class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div>
                <label class="d-block fs-xs fw-bold text-body-secondary text-uppercase mb-1">Catatan</label>
                <textarea name="notes" rows="2" placeholder="Catatan operasional..." class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body text-body fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeCustModal('modalAddCustGrade')" class="px-3 py-2 rounded-3 border border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-success text-white fw-bold fs-xs shadow shadow-emerald-500/20">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCustModal(id) {
        const m = document.getElementById(id);
        if (m) m.classList.remove('d-none');
    }
    function closeCustModal(id) {
        const m = document.getElementById(id);
        if (m) m.classList.add('d-none');
    }
</script>
@endsection
