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
                <a href="{{ route('super.container_sizes') }}" class="">Size & Jenis Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-indigo">Detail {{ $type->code }}</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 d-flex align-items-center justify-content-center text-white shadow shadow-indigo-500/20">
                    <i class="fa-solid {{ $type->icon ?: 'fa-cube' }} fs-5"></i>
                </div>
                <span>Detail Tipe Kontainer: {{ $type->code }}</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                {{ $type->name }} • Kategori: <strong>{{ $type->size_category }}</strong> • ISO: <strong>{{ $type->iso_type_code ?: '-' }}</strong>
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('super.container_sizes') }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="px-3 py-2 rounded-3 bg-body border-secondary-subtle text-body-secondary fw-bold fs-xs d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('super.container_type_edit', $type->type_id) }}" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Spesifikasi</span>
            </a>
        </div>
    </div>

    <!-- Live Stats Strip -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3">
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Unit DB</p>
            <p class="fs-3 fw-bold text-indigo mt-1">{{ number_format((float)($type->live_total ?? 0)) }}</p>
        </div>
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Empty</p>
            <p class="fs-3 fw-bold text-success mt-1">{{ number_format((float)($type->live_empty ?? 0)) }}</p>
        </div>
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Full</p>
            <p class="fs-3 fw-bold text-warning mt-1">{{ number_format((float)($type->live_full ?? 0)) }}</p>
        </div>
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Aktif di Yard</p>
            <p class="fs-3 fw-bold text-primary mt-1">{{ number_format((float)($type->live_active_yard ?? 0)) }}</p>
        </div>
        <div class="bg-body rounded-4 p-3 border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Faktor TEUs</p>
            <p class="fs-3 fw-bold text-body mt-1">{{ $type->teus }}</p>
        </div>
    </div>

    <!-- Main Detail Card with Tabs -->
    <div class="bg-body rounded-4 border-secondary-subtle shadow-sm overflow-hidden">
        <!-- Nav Tabs -->
        <div class="px-3 pt-3 border-bottom border-secondary-subtle d-flex flex-wrap gap-2 bg-body-tertiary">
            <button type="button" onclick="switchDetailPageTab('spec')" id="btn-tab-spec" class="border detail-page-tab-btn px-3 py-2 rounded-top-3 fs-xs fw-bold border-b-2 border-primary-subtle text-indigo bg-body">
                <i class="fa-solid fa-ruler-combined me-2"></i> Spesifikasi & Dimensi
            </button>
            <button type="button" onclick="switchDetailPageTab('cargo')" id="btn-tab-cargo" class="detail-page-tab-btn px-3 py-2 rounded-top-3 fs-xs fw-bold border-b-2 border-transparent text-body-secondary">
                <i class="fa-solid fa-boxes-packing me-2"></i> Peruntukan Muatan
            </button>
            <button type="button" onclick="switchDetailPageTab('handling')" id="btn-tab-handling" class="detail-page-tab-btn px-3 py-2 rounded-top-3 fs-xs fw-bold border-b-2 border-transparent text-body-secondary">
                <i class="fa-solid fa-shield-halved me-2"></i> Panduan Yard & Safety
            </button>
            <button type="button" onclick="switchDetailPageTab('units')" id="btn-tab-units" class="detail-page-tab-btn px-3 py-2 rounded-top-3 fs-xs fw-bold border-b-2 border-transparent text-body-secondary">
                <i class="fa-solid fa-cubes me-2"></i> Unit di Database ({{ number_format((float)($type->live_total ?? 0)) }})
            </button>
        </div>

        <div class="p-3">
            <!-- TAB 1: SPESIFIKASI & DIMENSI -->
            <div id="pane-spec" class="detail-page-pane bs-stack-4">
                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">Kapasitas Kubikasi</span>
                        <span class="fs-5 fw-bold text-indigo mt-1 d-block">{{ $type->cubic_capacity_cbm ?: '-' }}</span>
                    </div>
                    <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">Max Payload</span>
                        <span class="fs-5 fw-bold text-body mt-1 d-block">{{ $type->max_payload ?: '-' }}</span>
                    </div>
                    <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle">
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">Tare Weight</span>
                        <span class="fs-5 fw-bold text-body mt-1 d-block">{{ $type->tare_weight ?: '-' }}</span>
                    </div>
                </div>

                <div class="rounded-4 border-secondary-subtle overflow-hidden">
                    <div class="p-3 bg-body-tertiary fw-bold fs-xs text-body border-bottom border-secondary-subtle d-flex align-items-center gap-2">
                        <i class="fa-solid fa-arrows-to-dot text-indigo"></i>
                        <span>Ukuran Fisik Presisi (Metrik & Imperial)</span>
                    </div>
                    <div class="p-3 d-grid bs-cols-1 bs-md-cols-2 gap-3 fs-xs">
                        <div class="bs-stack-3">
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Dimensi Luar (External)</span>
                                <span class="fw-bold text-body text-end">{{ $type->external_dimensions ?: '-' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Panjang (Length)</span>
                                <span class="fw-bold text-body">{{ $type->length_ft ? $type->length_ft . ' ft' : '-' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-body-secondary">Lebar Luar (Width)</span>
                                <span class="fw-bold text-body">{{ $type->width_ft ? $type->width_ft . ' ft' : '-' }}</span>
                            </div>
                        </div>
                        <div class="bs-stack-3">
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Dimensi Dalam (Internal)</span>
                                <span class="fw-bold text-body text-end">{{ $type->internal_dimensions ?: '-' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom border-secondary-subtle">
                                <span class="text-body-secondary">Tinggi Kontainer (Height)</span>
                                <span class="fw-bold text-body">{{ $type->height_ft ? $type->height_ft . ' ft' : '-' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-body-secondary">Status Tipe</span>
                                @if($type->is_active)
                                    <span class="px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success">Aktif</span>
                                @else
                                    <span class="px-2 py-1 rounded-pill fs-2xs fw-bold bg-body-tertiary text-body-secondary">Nonaktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PERUNTUKAN MUATAN -->
            <div id="pane-cargo" class="detail-page-pane d-none bs-stack-3">
                <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle bs-stack-2">
                    <h4 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-boxes-packing text-indigo"></i>
                        <span>Karakteristik & Jenis Kargo yang Sesuai</span>
                    </h4>
                    <p class="fs-xs text-body-secondary lh-lg">
                        {{ $type->cargo_suitability ?: 'Belum ada keterangan peruntukan muatan untuk tipe kontainer ini.' }}
                    </p>
                </div>

                <div class="p-3 rounded-4 surface-soft-amber border-warning-subtle bs-stack-2">
                    <h4 class="fs-xs fw-bold text-warning d-flex align-items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                        <span>Batasan & Ketentuan Pengangkutan</span>
                    </h4>
                    <ul class="fs-xs text-amber-800/90 bs-stack-1 ms-1">
                        <li>Dilarang melebihi berat muatan payload maksimum yang tertera pada CSC plate.</li>
                        <li>Distribusi beban wajib merata di atas lantai kontainer tanpa titik tumpu terkonsentrasi tunggal.</li>
                        <li>Wajib menggunakan lashing/dunnage bag untuk mencegah pergeseran kargo selama pengiriman.</li>
                    </ul>
                </div>
            </div>

            <!-- TAB 3: PANDUAN HANDLING -->
            <div id="pane-handling" class="detail-page-pane d-none bs-stack-3">
                <div class="p-3 rounded-4 bg-body-tertiary border-secondary-subtle bs-stack-2">
                    <h4 class="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-indigo"></i>
                        <span>Panduan Handling & Keselamatan Yard</span>
                    </h4>
                    <p class="fs-xs text-body-secondary lh-lg">
                        {{ $type->handling_notes ?: 'Belum ada catatan panduan handling khusus untuk tipe kontainer ini.' }}
                    </p>
                </div>
            </div>

            <!-- TAB 4: UNIT DI DATABASE -->
            <div id="pane-units" class="detail-page-pane d-none bs-stack-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="fs-sm fw-bold text-body">Daftar Kontainer Terdaftar di Database</h4>
                        <p class="fs-xs text-body-secondary">Menampilkan maksimal 200 unit kontainer terbaru dengan tipe {{ $type->code }}.</p>
                    </div>
                    <span class="px-3 py-1 rounded-3 surface-soft-indigo text-indigo fw-bold fs-xs">
                        {{ number_format((float)($type->live_total ?? 0)) }} Unit
                    </span>
                </div>

                <div class="rounded-4 border-secondary-subtle table-responsive">
                    <table class="w-100 text-start fs-xs text-nowrap">
                        <thead class="bg-body-tertiary text-body-secondary fw-bold text-uppercase fs-2xs">
                            <tr>
                                <th class="py-3 px-3">No</th>
                                <th class="py-3 px-3">No Kontainer</th>
                                <th class="py-3 px-3">Customer</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3">Lokasi Yard</th>
                                <th class="py-3 px-3">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="bs-divide-y text-body-secondary">
                            @forelse($containers as $idx => $c)
                            <tr class="">
                                <td class="py-2 px-3 text-body-secondary fw-semibold">{{ $idx + 1 }}</td>
                                <td class="py-2 px-3 fw-bold text-body">{{ $c['container_number'] }}</td>
                                <td class="py-2 px-3">{{ $c['customer_name'] }}</td>
                                <td class="py-2 px-3">
                                    <span class="px-2 py-1 rounded-2 bg-body-tertiary fw-semibold fs-2xs">{{ $c['status'] }}</span>
                                </td>
                                <td class="py-2 px-3 fw-medium">Blok {{ $c['block'] }} / R{{ $c['row'] }} / T{{ $c['tier'] }}</td>
                                <td class="py-2 px-3 fw-bold">{{ $c['grade'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-3 text-center text-body-secondary">Belum ada unit kontainer terdaftar untuk tipe ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchDetailPageTab(tabKey) {
        document.querySelectorAll('.detail-page-pane').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.detail-page-tab-btn').forEach(btn => {
            btn.classList.remove('border', 'border-primary-subtle', 'text-indigo', 'bs-noop', 'bg-white', 'bs-noop');
            btn.classList.add('border-transparent', 'text-body-secondary', 'bs-noop');
        });

        const pane = document.getElementById('pane-' + tabKey);
        const btn = document.getElementById('btn-tab-' + tabKey);
        if (pane) pane.classList.remove('d-none');
        if (btn) {
            btn.classList.add('border', 'border-primary-subtle', 'text-indigo', 'bs-noop', 'bg-white', 'bs-noop');
            btn.classList.remove('border-transparent', 'text-body-secondary', 'bs-noop');
        }
    }
</script>
@endsection

