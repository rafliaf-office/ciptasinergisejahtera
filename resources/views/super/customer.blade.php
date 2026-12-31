@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4">

    {{-- Notifikasi Sukses / Error --}}
    <!-- 1. Header Page Title & Primary Actions -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm">
                    <i class="fa-solid fa-users fs-5"></i>
                </div>
                <div>
                    <h1 class="fs-3 fw-bold text-body">Manajemen Customer & Shipping Lines</h1>
                    <p class="fs-sm text-body-secondary mt-1">Kelola data mitra pelayaran, kontak PIC, master armada kapal, dan stok kontainer per customer.</p>
                </div>
            </div>
        </div>
        
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.contract') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-file-contract text-indigo"></i>
                <span>Kelola Kontrak & Tarif</span>
            </button>
            <button type="button" data-href="{{ route('super.customer_create') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Customer</span>
            </button>
        </div>
    </div>

    <!-- Tab Switcher: Daftar Customer | Sampah -->
    <div id="super-trash-switcher-anchor"
        data-module="customer"
        data-module-label="Customer"
        data-active-label="Daftar Customer"
        data-active-icon="fa-solid fa-users"
        data-active-target="customer-active-section"
        data-csrf="{{ csrf_token() }}"></div>

    <div id="customer-active-section" class="bs-stack-4">
    <!-- 2. KPI Summary Metrics Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 bs-xl-cols-3 gap-3">
        
        <!-- Card 1: Total Customer -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Total Customer</span>
                <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-users fs-sm"></i>
                </div>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold text-body">{{ $kpi['total_customers'] ?? count($customers) }}</span>
                <span class="fs-xs fw-medium text-body-secondary">Mitra Pelayaran</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <span>Status Aktif: <strong class="text-success">{{ $kpi['active_customers'] ?? count($customers) }}</strong></span>
                <span>•</span>
                <span>Terdaftar</span>
            </div>
        </div>

        <!-- Card 2: Customer Aktif -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Mitra Aktif Operasional</span>
                <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-building-circle-check fs-sm"></i>
                </div>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold text-success">{{ $kpi['active_customers'] ?? count($customers) }}</span>
                <span class="fs-xs fw-medium text-body-secondary">Shipping Lines</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <span>Tingkat Keaktifan: <strong class="text-body">100%</strong></span>
                <span>•</span>
                <span class="text-success fw-semibold">Siap Pelayanan</span>
            </div>
        </div>

        <!-- Card 3: Total Armada Kapal -->
        <div class="bg-body rounded-3 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-xs fw-semibold text-uppercase text-body-secondary">Total Armada Kapal</span>
                <div class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-ship fs-sm"></i>
                </div>
            </div>
            <div class="mt-3 d-flex align-items-baseline gap-2">
                <span class="fs-2 fw-bold text-primary">{{ $kpi['total_vessels'] ?? 16 }}</span>
                <span class="fs-xs fw-medium text-body-secondary">Vessels Terdaftar</span>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between fs-xs text-body-secondary">
                <span>Feeder & Mother Vessel</span>
                <span>•</span>
                <span class="text-primary fw-medium">Multi Rute</span>
            </div>
        </div>

    </div>

    <!-- 3. Filter, Search & Toolbar -->
    <div class="bg-body p-3 rounded-3 border border-secondary-subtle shadow-sm d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
        <!-- Search Input -->
        <div class="position-relative w-100 w-96">
            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                <i class="fa-solid fa-magnifying-glass fs-sm"></i>
            </div>
            <input autocomplete="off" type="text" id="table-search" placeholder="Cari nama perusahaan, kode, PIC, kota..." 
                class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400">
        </div>

        <!-- Filter Status & Refresh -->
        <div class="d-flex align-items-center gap-3 w-100 w-md-auto">
            <select id="filter-status" onchange="filterCustomerTable()" class="px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body-secondary">
                <option value="">Semua Status</option>
                <option value="aktif">Status: Aktif</option>
                <option value="nonaktif">Status: Nonaktif</option>
            </select>

            <button type="button" onclick="resetFilters()" class="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body-tertiary rounded-3 cursor-pointer" title="Reset Filter">
                <i class="fa-solid fa-rotate-right"></i>
            </button>
        </div>
    </div>

    <!-- 4. Main Customer Table Card -->
    <div class="bg-body rounded-3 shadow-sm border border-secondary-subtle overflow-hidden">
        <div class="table-responsive">
            <table class="w-100 text-start border-collapse text-nowrap" id="customer-table">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-xs fw-semibold text-uppercase text-body-secondary">
                        <th class="px-3 py-3">Customer & Perusahaan</th>
                        <th class="px-3 py-3">Kontak & PIC</th>
                        <th class="px-3 py-3">Master Data Terhubung</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fs-sm text-body-secondary" id="customer-tbody">
                    @forelse ($customers as $cust)
                    @php
                        // Ambil inisial nama
                        $words = explode(' ', str_replace(['PT ', 'PT.', 'pt '], '', $cust['name'] ?? ''));
                        $initials = '';
                        foreach (array_slice($words, 0, 2) as $w) {
                            $initials .= strtoupper(substr($w, 0, 1));
                        }
                        if ($initials === '') $initials = 'CS';

                        // Warna avatar berdasarkan inisial
                        $colors = [
                            'border surface-soft-indigo text-indigo border-primary-subtle',
                            'border surface-soft-cyan text-primary border-info-subtle',
                            'border surface-soft-emerald text-success border-success-subtle',
                            'border surface-soft-amber text-warning border-warning-subtle',
                            'border surface-soft-indigo text-indigo border-primary-subtle',
                            'border surface-soft-rose text-danger border-danger-subtle',
                        ];
                        $colorClass = $colors[abs(crc32($cust['name'] ?? '')) % count($colors)];
                    @endphp
                    <tr class="customer-row"
                        data-name="{{ strtolower($cust['name'] ?? '') }}"
                        data-code="{{ strtolower($cust['customer_code'] ?? '') }}"
                        data-pic="{{ strtolower($cust['pic_name'] ?? '') }}"
                        data-city="{{ strtolower($cust['city'] ?? '') }}"
                        data-email="{{ strtolower($cust['email'] ?? '') }}"
                        data-status="{{ strtolower($cust['status'] ?? '') }}">
                        
                        <!-- Col 1: Customer & Code -->
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="w-10 h-10 rounded-3 {{ $colorClass }} fw-bold d-flex align-items-center justify-content-center fs-sm border shadow-sm flex-shrink-0">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <a href="{{ route('super.customer_detail', encrypt_id($cust['id'])) }}" class="fw-bold text-body d-block">
                                        {{ $cust['name'] }}
                                    </a>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs font-monospace fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                            {{ $cust['customer_code'] ?? ('CUST-' . $cust['id']) }}
                                        </span>
                                        <span class="fs-xs text-body-secondary">•</span>
                                        <span class="fs-xs text-body-secondary">{{ $cust['city'] ?? 'Surabaya' }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Col 2: Kontak & PIC -->
                        <td class="px-3 py-3">
                            <div class="bs-stack-1">
                                <span class="d-block fw-medium text-body fs-xs d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-user-tie text-body-secondary fs-2xs"></i>
                                    {{ $cust['pic_name'] ?? 'PIC Operasional' }}
                                </span>
                                <span class="d-block fs-xs text-body-secondary font-monospace">{{ $cust['email'] ?? '-' }}</span>
                                <div class="d-flex align-items-center gap-2 pt-1">
                                    <span class="fs-2xs text-indigo fw-medium">{{ $cust['phone'] ?? '-' }}</span>
                                    @if(!empty($cust['has_login']) || !empty($cust['user_id']))
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-semibold surface-soft-emerald text-success border border-success-subtle" title="Akses Login Portal Aktif">
                                            <i class="fa-solid fa-key fs-2xs"></i> Portal Aktif
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fs-2xs fw-medium bg-body-tertiary text-body-secondary border border-secondary-subtle" title="Belum memiliki akses login portal">
                                            <i class="fa-solid fa-lock fs-2xs"></i> Tanpa Login
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Col 3: Master Data Terhubung (Kontainer & Kapal) -->
                        <td class="px-3 py-3">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <button type="button" data-href="{{ route('super.customer_containers', encrypt_id($cust['id'])) }}" class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle" title="Master Kontainer Milik Customer">
                                    <i class="fa-solid fa-boxes-stacked fs-2xs"></i>
                                    <span>{{ $cust['containers_count'] ?? 0 }} Kontainer</span>
                                </button>
                                <button type="button" data-href="{{ route('super.customer_vessels', encrypt_id($cust['id'])) }}" class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle" title="Master Armada Kapal Milik Customer">
                                    <i class="fa-solid fa-ship fs-2xs"></i>
                                    <span>{{ $cust['vessels_count'] ?? 0 }} Kapal</span>
                                </button>
                            </div>
                        </td>

                        <!-- Col 5: Status -->
                        <td class="px-3 py-3">
                            @if(strtolower($cust['status'] ?? 'aktif') === 'aktif')
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-success text-white me-2 animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-secondary me-2"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <!-- Col 6: Aksi -->
                        <td class="px-3 py-3 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <!-- Tombol Detail (Paspor & Master Data) -->
                                <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($cust['id'])) }}" class="border-0 bg-transparent p-2 text-indigo rounded-3" title="Lihat Detail & Master Data Kontainer / Kapal">
                                    <i class="fa-solid fa-eye fs-sm"></i>
                                </button>

                                <!-- Tombol Edit -->
                                <button type="button" data-href="{{ route('super.customer_edit', encrypt_id($cust['id'])) }}" class="border-0 bg-transparent p-2 text-warning rounded-3" title="Edit Data Customer">
                                    <i class="fa-solid fa-pen-to-square fs-sm"></i>
                                </button>

                                <!-- Tombol Hapus -->
                                <button type="button" onclick="openDeleteModal('{{ encrypt_id($cust['id']) }}', '{{ addslashes($cust['name']) }}', '{{ $cust['customer_code'] ?? ('CUST-' . $cust['id']) }}')" class="p-2 text-danger rounded-3 cursor-pointer" title="Hapus Customer">
                                    <i class="fa-solid fa-trash-can fs-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-3 py-3 text-center text-body-secondary">
                            <div class="w-12 h-12 rounded-pill bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center mx-auto mb-3 fs-4">
                                <i class="fa-solid fa-users-slash"></i>
                            </div>
                            <h4 class="fw-bold text-body fs-6">Belum Ada Data Customer</h4>
                            <p class="fs-xs text-body-secondary mt-1 max-w-sm mx-auto">Silakan tambahkan customer atau shipping line pertama Anda untuk mulai mengelola kontainer dan kapal mereka.</p>
                            <button type="button" data-href="{{ route('super.customer_create') }}" class="d-inline-flex align-items-center gap-2 mt-3 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3">
                                <i class="fa-solid fa-plus"></i> Tambah Customer Sekarang
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel (Total Data Counter) -->
        <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
            <span id="showing-count" class="fs-xs text-body-secondary fw-medium">
                Menampilkan <strong class="text-body">{{ count($customers) }}</strong> dari <strong class="text-body">{{ count($customers) }}</strong> mitra customer
            </span>
            <div class="d-flex align-items-center gap-2 fs-xs text-body-secondary">
                <span>Klik baris customer atau tombol <strong>Detail</strong> untuk membuka Master Data Kontainer & Kapal mereka.</span>
            </div>
        </div>
    </div>
    </div>

</div>

<!-- Modal Konfirmasi Hapus Customer -->
<div id="delete-modal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center p-3 app-modal-backdrop backdrop-blur-xs d-none opacity-0">
    <div class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg border border-secondary-subtle" id="delete-modal-content">
        <div class="w-12 h-12 rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4 mb-3">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="fs-5 fw-bold text-body">Pindahkan Customer ke Sampah?</h3>
        <p class="fs-sm text-body-secondary mt-1 lh-lg">
            Data customer <strong id="delete-modal-name" class="text-body fw-semibold"></strong> (<span id="delete-modal-code" class="font-monospace text-body-secondary"></span>) akan dipindahkan ke tab <strong>Sampah</strong>.
        </p>
        <div class="p-3 surface-soft-amber rounded-3 border border-warning-subtle text-warning fs-xs mt-3 d-flex align-items-start gap-2">
            <i class="fa-solid fa-circle-info text-warning mt-1 flex-shrink-0"></i>
            <span>Data dapat dipulihkan dalam 30 hari sebelum terhapus permanen secara otomatis.</span>
        </div>

        <form id="delete-form" method="POST" action="" class="mt-3 d-flex align-items-center justify-content-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()" class="px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-3 py-2 fs-sm fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                Ya, Hapus Customer
            </button>
        </form>
    </div>
</div>

<script>
    // Pencarian Interaktif
    const searchInput = document.getElementById('table-search');
    const statusFilter = document.getElementById('filter-status');
    const rows = document.querySelectorAll('.customer-row');
    const showingCount = document.getElementById('showing-count');

    function filterCustomerTable() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const status = statusFilter ? statusFilter.value.toLowerCase().trim() : '';
        let visible = 0;

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const code = row.dataset.code || '';
            const pic = row.dataset.pic || '';
            const city = row.dataset.city || '';
            const email = row.dataset.email || '';
            const rowStatus = row.dataset.status || '';

            const matchQuery = !query || name.includes(query) || code.includes(query) || pic.includes(query) || city.includes(query) || email.includes(query);
            const matchStatus = !status || rowStatus === status;

            if (matchQuery && matchStatus) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (showingCount) {
            showingCount.innerHTML = `Menampilkan <strong class="text-body">${visible}</strong> dari <strong class="text-body">${rows.length}</strong> mitra customer`;
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterCustomerTable);
    }

    function resetFilters() {
        if (searchInput) searchInput.value = '';
        if (statusFilter) statusFilter.value = '';
        filterCustomerTable();
    }

    // Modal Konfirmasi Hapus
    function openDeleteModal(id, name, code) {
        const modal = document.getElementById('delete-modal');
        const content = document.getElementById('delete-modal-content');
        const nameEl = document.getElementById('delete-modal-name');
        const codeEl = document.getElementById('delete-modal-code');
        const form = document.getElementById('delete-form');

        nameEl.textContent = name;
        codeEl.textContent = code;
        form.action = `/super/customer/${id}`;

        modal.classList.remove('d-none');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    function closeDeleteModal() {
        const modal = document.getElementById('delete-modal');
        const content = document.getElementById('delete-modal-content');

        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');

        setTimeout(() => {
            modal.classList.add('d-none');
        }, 200);
    }
</script>
@endsection