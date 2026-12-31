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
                <span class="text-success">Master Kapal & Armada</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-ship text-success"></i>
                <span>Master Kapal & Armada: {{ $customer['name'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrow-left text-body-secondary"></i>
                <span>Kembali</span>
            </button>
            <button type="button" onclick="openAddVesselModal()" class="px-3 py-2 rounded-3 bg-success text-white fw-semibold fs-sm d-flex align-items-center gap-2 shadow shadow-emerald-500/20 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Daftarkan Kapal Baru</span>
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <!-- Profile Header Hero Mini Banner -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 border border-success-subtle">
        <div class="d-flex align-items-center gap-3">
            <div class="w-16 h-16 rounded-4 bg-gradient-emerald p-1 shadow-lg flex-shrink-0">
                <div class="w-100 h-100 app-modal-backdrop rounded-[14px] d-flex align-items-center justify-content-center fs-3 fw-bold text-success">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="px-2 py-1 rounded-2 bg-success text-white text-success border border-success-subtle fs-xs font-monospace fw-semibold">
                        <i class="fa-solid fa-id-badge me-1"></i>{{ $customer['customer_code'] }}
                    </span>
                    <span class="px-2 py-1 rounded-2 bg-body text-light border border-white/10 fs-xs">
                        <i class="fa-solid fa-file-contract me-1 text-warning"></i>{{ $customer['contract_number'] ?? 'CTR-REG-2026' }}
                    </span>
                </div>
                <h2 class="fs-3 fw-bold text-white mt-1">{{ $customer['name'] }}</h2>
                <p class="fs-xs text-light d-flex flex-wrap align-items-center gap-x-3 gap-y-1 mt-1">
                    <span><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $customer['city'] ?? 'Surabaya' }}</span>
                    <span>•</span>
                    <span><i class="fa-solid fa-user-tie text-primary me-1"></i> {{ $customer['pic_name'] ?? 'PIC Operasional' }}</span>
                </p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 bg-body backdrop-blur-md px-3 py-3 rounded-3 border border-white/10 fs-xs">
            <div class="text-center px-3">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Total Armada</span>
                <span class="fs-3 fw-bold text-success">{{ count($vessels) }}</span>
            </div>
            <div class="text-center px-3 border-start border-white/10">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Aktif Berlayar</span>
                <span class="fs-3 fw-bold text-success">{{ collect($vessels)->filter(fn($v) => str_contains(strtolower($v['status'] ?? ''), 'active') || str_contains(strtolower($v['status'] ?? ''), 'sailing'))->count() }}</span>
            </div>
            <div class="text-center px-3 border-start border-white/10">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Sandar / Docking</span>
                <span class="fs-3 fw-bold text-warning">{{ collect($vessels)->filter(fn($v) => str_contains(strtolower($v['status'] ?? ''), 'dock') || str_contains(strtolower($v['status'] ?? ''), 'maint'))->count() }}</span>
            </div>
        </div>
    </div>

    <!-- DEDICATED SUB-PAGE DIRECT NAVIGATION LINKS (NO TABS) -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 border-bottom border-secondary-subtle">
        <button type="button" data-href="{{ route('super.customer_detail', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Ringkasan Overview</span>
        </button>
        
        <button type="button" data-href="{{ route('super.customer_containers', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-boxes-stacked text-primary"></i>
            <span>Master Data Kontainer</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-bold">{{ $stats['total_containers'] ?? 0 }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_vessels', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-success text-white shadow shadow-emerald-500/20">
            <i class="fa-solid fa-ship"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill bg-body text-white fw-bold">{{ count($vessels) }}</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_categories', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-tags text-indigo"></i>
            <span>Kategori & Grade</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_profile', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-file-contract text-warning"></i>
            <span>Profil & Dokumen Kontrak</span>
        </button>

        <button type="button" data-href="{{ route('super.customer_gate_history', $customer['id']) }}" 
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
            <span>Riwayat Gate In / Out</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-bold">{{ ($stats['total_receiving'] ?? 0) + ($stats['total_delivery'] ?? 0) }}</span>
        </button>
    </div>

    <!-- Search Bar & Toolbar -->
    <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <form method="GET" action="{{ route('super.customer_vessels', $customer['id']) }}" class="d-flex flex-wrap align-items-center gap-3 w-100 w-md-auto">
            <div class="position-relative flex-grow-1 w-80">
                <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 text-body-secondary fs-sm"></i>
                <input autocomplete="off" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Nama Kapal, Call Sign, IMO, Rute..." class="w-100 ps-3 pe-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
            </div>

            <button type="submit" class="px-3 py-2 rounded-3 bg-dark text-white fs-sm fw-medium cursor-pointer">
                Cari Kapal
            </button>
            @if(!empty($search))
            <button type="button" data-href="{{ route('super.customer_vessels', $customer['id']) }}" class="border-0 px-3 py-2 rounded-3 surface-soft-rose text-danger fs-sm fw-medium">
                Reset
            </button>
            @endif
        </form>

        <div class="fs-xs text-body-secondary fw-medium d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 surface-soft-emerald text-success fw-semibold border border-success-subtle">
                <i class="fa-solid fa-database fs-2xs"></i> Database Vessel
            </span>
            <span>Terdaftar <strong class="text-body fw-bold">{{ count($vessels) }}</strong> armada kapal</span>
        </div>
    </div>

    <!-- Table Master Kapal & Armada -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="w-100 text-start border-collapse fs-sm text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3 text-center w-12">No</th>
                        <th class="py-3 px-3">Nama Kapal & Agen</th>
                        <th class="py-3 px-3">Call Sign & IMO</th>
                        <th class="py-3 px-3">Bendera & Tipe Kapal</th>
                        <th class="py-3 px-3">Kapasitas & Tonase</th>
                        <th class="py-3 px-3">Dimensi (LOA/Beam/Draft)</th>
                        <th class="py-3 px-3">Status & Tahun</th>
                        <th class="py-3 px-3">Rute / Trayek Sandar</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y">
                    @forelse($vessels as $index => $v)
                    @php
                        $vesselJson = htmlspecialchars(json_encode($v), ENT_QUOTES, 'UTF-8');
                        $statusRaw = strtolower($v['status'] ?? 'active');
                        $isSailing = str_contains($statusRaw, 'active') || str_contains($statusRaw, 'sailing');
                        $isDocked = str_contains($statusRaw, 'dock');
                        $isMaint = str_contains($statusRaw, 'maint') || str_contains($statusRaw, 'repair');
                    @endphp
                    <tr class="">
                        <!-- No -->
                        <td class="py-3 px-3 text-center text-body-secondary font-monospace fs-xs">{{ $index + 1 }}</td>
                        
                        <!-- Nama Kapal & Agen -->
                        <td class="py-3 px-3">
                            <div class="fw-bold text-body d-flex align-items-center gap-2">
                                <i class="fa-solid fa-ship text-success fs-sm"></i>
                                <span>{{ $v['vessel_name'] }}</span>
                            </div>
                            <div class="fs-xs text-body-secondary mt-1 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-building fs-2xs text-body-secondary"></i>
                                <span>{{ $v['shipping_agent'] ?? ($customer['name'] . ' Agency') }}</span>
                            </div>
                        </td>

                        <!-- Call Sign & IMO -->
                        <td class="py-3 px-3 font-monospace fs-xs">
                            <div class="fw-bold text-body-secondary d-flex align-items-center gap-1">
                                <i class="fa-solid fa-tower-broadcast fs-2xs text-primary"></i>
                                <span>{{ $v['call_sign'] ?? '-' }}</span>
                            </div>
                            <div class="text-body-secondary fs-2xs mt-1">{{ $v['imo_number'] ?? '-' }}</div>
                        </td>

                        <!-- Bendera & Tipe Kapal -->
                        <td class="py-3 px-3 fs-xs">
                            <span class="fw-semibold text-body-secondary d-block">{{ $v['flag'] ?? 'Indonesia 🇮🇩' }}</span>
                            <span class="text-body-secondary fs-2xs">{{ $v['vessel_type'] ?? 'Container Ship' }}</span>
                        </td>

                        <!-- Kapasitas & Tonase -->
                        <td class="py-3 px-3 fs-xs">
                            <div class="fw-bold text-primary d-flex align-items-center gap-1">
                                <i class="fa-solid fa-boxes-stacked fs-2xs"></i>
                                <span>{{ $v['capacity_teus'] ?? '-' }}</span>
                            </div>
                            @if(!empty($v['grt']) || !empty($v['dwt']))
                            <div class="text-body-secondary fs-2xs mt-1">
                                {{ $v['grt'] ?? '-' }} / {{ $v['dwt'] ?? '-' }}
                            </div>
                            @endif
                        </td>

                        <!-- Dimensi (LOA x Beam / Draft) -->
                        <td class="py-3 px-3 fs-xs font-monospace text-body-secondary">
                            @if(!empty($v['loa']) || !empty($v['beam']) || !empty($v['draft']))
                                <div class="fw-semibold">{{ $v['loa'] ?? '-' }} x {{ $v['beam'] ?? '-' }}</div>
                                <div class="text-body-secondary fs-2xs">Draft: {{ $v['draft'] ?? '-' }}</div>
                            @else
                                <span class="text-body-secondary">-</span>
                            @endif
                        </td>

                        <!-- Status & Tahun -->
                        <td class="py-3 px-3 fs-xs">
                            @if($isSailing)
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-success text-white animate-pulse"></span>
                                    {{ $v['status'] ?? 'Active / Sailing' }}
                                </span>
                            @elseif($isDocked)
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill bg-primary text-white"></span>
                                    {{ $v['status'] ?? 'Docked' }}
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-amber text-warning border border-warning-subtle">
                                    <span class="w-1.5 h-1.5 rounded-pill btn-amber"></span>
                                    {{ $v['status'] ?? 'Under Maint.' }}
                                </span>
                            @endif
                            <span class="d-block fs-2xs text-body-secondary mt-1 font-monospace">Built: {{ $v['built_year'] ?? '2020' }}</span>
                        </td>

                        <!-- Rute / Trayek Sandar -->
                        <td class="py-3 px-3 fs-xs text-body-secondary max-w-xs">
                            <div class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-route text-success fs-xs mt-1 flex-shrink-0"></i>
                                <span class="line-clamp-2">{{ $v['route_service'] ?? 'Domestik' }}</span>
                            </div>
                        </td>

                        <!-- Aksi -->
                        <td class="py-3 px-3 text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <button type="button" data-href="{{ route('super.customer_vessel_detail', [encrypt_id($customer['id']), encrypt_id($v['id'] ?? $v['vessel_id'])]) }}" class="border-0 w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-xs" title="Lihat Spesifikasi Lengkap (Halaman Detail)">
                                    <i class="fa-solid fa-circle-info"></i>
                                </button>
                                <button type="button" data-href="{{ route('super.customer_vessel_edit', [encrypt_id($customer['id']), encrypt_id($v['id'] ?? $v['vessel_id'])]) }}" class="border-0 w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-xs" title="Edit Data Kapal (Halaman Edit)">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" onclick="openDeleteVesselModal('{{ $v['id'] ?? $v['vessel_id'] }}', '{{ addslashes($v['vessel_name']) }}', '{{ addslashes($v['call_sign'] ?? '-') }}')" class="w-8 h-8 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-xs cursor-pointer" title="Hapus Kapal">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-3 text-body-secondary">
                            <div class="d-flex flex-column align-items-center justify-content-center">
                                <div class="w-16 h-16 rounded-4 surface-soft-emerald d-flex align-items-center justify-content-center text-success fs-3 mb-3 shadow-inner">
                                    <i class="fa-solid fa-ship"></i>
                                </div>
                                <h4 class="fw-bold text-body-secondary fs-6">Belum Ada Kapal Terdaftar</h4>
                                <p class="fs-xs text-body-secondary max-w-sm mt-1">Customer {{ $customer['name'] }} belum memiliki armada kapal yang terdaftar di database.</p>
                                <button type="button" onclick="openAddVesselModal()" class="mt-3 px-3 py-2 rounded-3 bg-success text-white fw-semibold fs-xs shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Daftarkan Kapal Baru</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 1. MODAL TAMBAH KAPAL CUSTOMER                                            -->
<!-- ========================================================================= -->
<div id="modalAddVessel" class="position-fixed inset-0 z-50 app-modal-backdrop backdrop-blur-sm d-none d-flex align-items-center justify-content-center p-3 overflow-y-auto">
    <div class="bg-body rounded-4 max-w-2xl w-100 p-3 shadow-lg border border-secondary-subtle bs-stack-4 my-3">
        <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-5 shadow-sm">
                    <i class="fa-solid fa-ship"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-body fs-6">Daftarkan Armada Kapal Baru</h3>
                    <p class="fs-xs text-body-secondary">Customer: <strong class="text-success fw-semibold">{{ $customer['name'] }}</strong></p>
                </div>
            </div>
            <button type="button" onclick="closeAddVesselModal()" class="text-body-secondary cursor-pointer">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <form action="{{ route('super.customer_vessel_store', $customer['id']) }}" method="POST" class="bs-stack-3">
            @csrf
            
            <!-- Section 1: Identitas Kapal -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Nama Kapal (Vessel Name) *</label>
                    <input type="text" name="vessel_name" placeholder="Contoh: KM Meratus Flores" required class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Call Sign</label>
                    <input type="text" name="call_sign" placeholder="Contoh: PKMF2" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Nomor IMO</label>
                    <input type="text" name="imo_number" placeholder="Contoh: IMO 9418291" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Bendera Negara (Flag)</label>
                    <select name="flag" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                        <option value="Indonesia 🇮🇩" selected>Indonesia 🇮🇩</option>
                        <option value="Singapore 🇸🇬">Singapore 🇸🇬</option>
                        <option value="Panama 🇵🇦">Panama 🇵🇦</option>
                        <option value="Liberia 🇱🇷">Liberia 🇱🇷</option>
                        <option value="Marshall Islands 🇲🇭">Marshall Islands 🇲🇭</option>
                        <option value="Hong Kong 🇭🇰">Hong Kong 🇭🇰</option>
                    </select>
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Tipe Kapal</label>
                    <select name="vessel_type" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                        <option value="Container Ship (Feeder)" selected>Container Ship (Feeder)</option>
                        <option value="Fully Cellular Containership">Fully Cellular Containership</option>
                        <option value="General Cargo / Box">General Cargo / Box</option>
                        <option value="Ro-Ro Container">Ro-Ro Container</option>
                        <option value="Bulk Carrier">Bulk Carrier</option>
                    </select>
                </div>
            </div>

            <!-- Section 2: Kapasitas & Tonase -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Kapasitas (TEUs)</label>
                    <input type="text" name="capacity_teus" placeholder="Contoh: 1,200 TEUs" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Gross Tonnage (GRT)</label>
                    <input type="text" name="grt" placeholder="Contoh: 9,850 GT" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Deadweight (DWT)</label>
                    <input type="text" name="dwt" placeholder="Contoh: 14,200 DWT" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>
            </div>

            <!-- Section 3: Dimensi & Tahun -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Panjang (LOA)</label>
                    <input type="text" name="loa" placeholder="Cth: 148.5 m" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Lebar (Beam)</label>
                    <input type="text" name="beam" placeholder="Cth: 23.2 m" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Draft Max</label>
                    <input type="text" name="draft" placeholder="Cth: 8.5 m" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Tahun Buat</label>
                    <input type="text" name="built_year" value="{{ date('Y') }}" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm font-monospace">
                </div>
            </div>

            <!-- Section 4: Operasional & Rute -->
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Rute / Trayek Sandar (Service Route)</label>
                    <input type="text" name="route_service" placeholder="Contoh: Tanjung Perak - Tanjung Priok - Belawan" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>

                <div>
                    <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Agen Pelayaran / Operator</label>
                    <input type="text" name="shipping_agent" value="{{ $customer['name'] }} Agency" placeholder="Nama agen/operator" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                </div>
            </div>

            <div>
                <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Status Operasional</label>
                <select name="status" class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm">
                    <option value="Active / Sailing" selected>Active / Sailing (Aktif Berlayar)</option>
                    <option value="Docked / Berthing">Docked / Berthing (Sandar di Dermaga)</option>
                    <option value="Under Maintenance">Under Maintenance (Docking / Perbaikan)</option>
                    <option value="Inactive">Inactive / Lay-up (Tidak Aktif)</option>
                </select>
            </div>

            <div>
                <label class="d-block fs-xs fw-semibold text-body-secondary mb-2">Catatan Khusus Operasional</label>
                <textarea name="notes" rows="2" placeholder="Catatan operasional kapal, jadwal docking, spesifikasi khusus..." class="w-100 px-3 py-2 rounded-3 bg-body-tertiary border border-secondary-subtle fs-sm"></textarea>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                <button type="button" onclick="closeAddVesselModal()" class="px-3 py-2 rounded-3 bg-body-tertiary text-body-secondary fs-sm fw-medium cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 rounded-3 bg-success text-white fs-sm fw-semibold shadow shadow-emerald-500/20 d-flex align-items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-ship"></i>
                    <span>Daftarkan Kapal</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 2. MODAL DELETE VESSEL (PRESISI & AMAN TANPA OVERFLOW / LAYER ISSUE)          -->
<!-- ========================================================================= -->
<div id="modalDeleteVessel" class="position-fixed inset-0 z-[9999] app-modal-backdrop backdrop-blur-sm d-none d-flex align-items-center justify-content-center p-3 p-sm-4 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="position-relative w-100 max-w-md bg-body rounded-4 shadow-lg border border-secondary-subtle overflow-hidden my-auto" onclick="event.stopPropagation()">
        
        <!-- Top Danger Color Indicator -->
        <div class="h-1.5 w-100 bg-gradient-rose"></div>

        <div class="p-3 p-sm-5 bs-stack-4">
            <!-- Icon Alert & Header -->
            <div class="text-center">
                <div class="w-16 h-16 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto shadow-inner">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 id="deleteModalTitle" class="fs-5 fw-bold text-body mt-3">
                    Konfirmasi Hapus Armada Kapal
                </h3>
                <p class="fs-xs text-body-secondary mt-1">
                    Customer: <strong class="text-body-secondary fw-semibold">{{ $customer['name'] }}</strong>
                </p>
            </div>

            <!-- Target Vessel Preview Box -->
            <div class="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle text-center bs-stack-1">
                <div class="fs-2xs fw-semibold text-body-secondary text-uppercase">Armada yang akan dihapus:</div>
                <div id="delete_vessel_name_display" class="fw-bold text-body fs-sm d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-ship text-danger"></i>
                    <span>-</span>
                </div>
                <div id="delete_vessel_info_display" class="fs-xs text-body-secondary font-monospace">-</div>
            </div>

            <!-- Warning Box Callout -->
            <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger fs-xs d-flex align-items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-danger fs-6 mt-1 flex-shrink-0"></i>
                <div class="bs-stack-1 lh-lg">
                    <strong class="fw-bold d-block">Peringatan: Tindakan ini permanen!</strong>
                    <span>Armada kapal ini akan dihapus dari basis data customer di sistem. Tindakan ini tidak dapat dibatalkan.</span>
                </div>
            </div>

            <!-- Modal Action Buttons -->
            <form id="formDeleteVesselAction" action="" method="POST" class="pt-2">
                @csrf
                <div class="d-flex flex-column-reverse flex-sm-row align-items-center gap-3">
                    <button type="button" onclick="closeDeleteVesselModal()" class="w-100 w-50 py-2 px-3 rounded-3 bg-body-tertiary text-body-secondary fs-sm fw-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="w-100 w-50 py-2 px-3 rounded-3 bg-danger text-white fs-sm fw-semibold shadow shadow-rose-600/30 d-flex align-items-center justify-content-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Ya, Hapus Kapal</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddVesselModal() {
    const modal = document.getElementById('modalAddVessel');
    modal.classList.remove('d-none');
    document.body.classList.add('overflow-hidden');
}

function closeAddVesselModal() {
    const modal = document.getElementById('modalAddVessel');
    modal.classList.add('d-none');
    document.body.classList.remove('overflow-hidden');
}

function openDeleteVesselModal(id, name, callSign) {
    const modal = document.getElementById('modalDeleteVessel');
    const form = document.getElementById('formDeleteVesselAction');
    const nameDisplay = document.getElementById('delete_vessel_name_display');
    const infoDisplay = document.getElementById('delete_vessel_info_display');

    if (form) {
        form.action = "{{ url('/super/customer/' . $customer['id'] . '/vessel') }}/" + id + "/delete";
    }
    if (nameDisplay) {
        nameDisplay.innerHTML = '<i class="fa-solid fa-ship text-danger"></i> <span>' + name + '</span>';
    }
    if (infoDisplay) {
        infoDisplay.textContent = 'Call Sign: ' + (callSign || '-');
    }

    modal.classList.remove('d-none');
    document.body.classList.add('overflow-hidden');
}

function closeDeleteVesselModal() {
    const modal = document.getElementById('modalDeleteVessel');
    modal.classList.add('d-none');
    document.body.classList.remove('overflow-hidden');
}

// Close when clicking backdrop
document.getElementById('modalDeleteVessel')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteVesselModal();
    }
});

document.getElementById('modalAddVessel')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddVesselModal();
    }
});

// Close with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteVesselModal();
        closeAddVesselModal();
    }
});
</script>
@endsection
