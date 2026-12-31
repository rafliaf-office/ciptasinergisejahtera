@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
@php
    $colorMap = [
        'emerald' => 'border surface-soft-emerald text-success border-success-subtle',
        'blue' => 'border surface-soft-cyan text-primary border-info-subtle',
        'amber' => 'border surface-soft-amber text-warning border-warning-subtle',
        'rose' => 'border surface-soft-rose text-danger border-danger-subtle',
        'indigo' => 'border surface-soft-indigo text-indigo border-primary-subtle',
    ];
    $badgeCls = $colorMap[$grade->badge_color ?? 'blue'] ?? $colorMap['blue'];
@endphp

<div class="bs-stack-4 w-100">
    <!-- Header & Breadcrumb -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('customer.dashboard') }}" class="">
                    <i class="fa-solid fa-house fs-xs me-1"></i> Dashboard
                </a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('customer.container_grades') }}" class="">Grade Container</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-primary fw-bold">{{ $grade->container_grade_name }}</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h1 class="fs-3 fw-bold text-body">{{ $grade->container_grade_name }}</h1>
                <span class="px-2 py-1 rounded-pill fs-xs fw-bold font-monospace border {{ $badgeCls }}">
                    {{ $grade->container_grade_code }}
                </span>
            </div>
            <p class="fs-sm text-body-secondary mt-1">Daftar kontainer milik {{ $customer->name }} berdasarkan relasi <code>container_detail.container_grade_id</code>.</p>
        </div>

        <a href="{{ route('customer.container_grades') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm flex-shrink-0">
            <i class="fa-solid fa-arrow-left fs-xs"></i>
            <span>Kembali ke Grade Container</span>
        </a>
    </div>

    <!-- Grade Info Card -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3">
        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 fs-sm">
            <div>
                <span class="fs-xs text-body-secondary d-block">Kode Grade</span>
                <span class="font-monospace fw-bold text-body">{{ $grade->container_grade_code }}</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Nama Grade</span>
                <span class="fw-bold text-body">{{ $grade->container_grade_name }}</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Status</span>
                @if($grade->is_active)
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success mt-1">Aktif</span>
                @else
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary mt-1">Nonaktif</span>
                @endif
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Total Kontainer</span>
                <span class="fw-bold text-primary fs-6">{{ $containers->count() }} Unit</span>
            </div>
            <div class="bs-sm-col-span-2">
                <span class="fs-xs text-body-secondary d-block">Kriteria Kelayakan</span>
                <span class="text-body-secondary fw-medium">{{ $grade->criteria ?: '-' }}</span>
            </div>
            <div class="bs-sm-col-span-2">
                <span class="fs-xs text-body-secondary d-block">Deskripsi</span>
                <span class="text-body-secondary fw-medium">{{ $grade->description ?: '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Containers Table -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fs-sm fw-bold text-body">Daftar Kontainer dengan Grade Ini</h2>
                <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-semibold font-monospace">{{ $containers->count() }}</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="w-100 bs-divide-y fs-sm text-nowrap">
                <thead class="bg-body-tertiary fs-xs fw-bold text-body-secondary text-uppercase">
                    <tr>
                        <th class="py-3 px-3 text-center w-12">No</th>
                        <th class="py-3 px-3 text-start">Nomor Kontainer</th>
                        <th class="py-3 px-3 text-start">Ukuran / TEUs</th>
                        <th class="py-3 px-3 text-start">Kategori</th>
                        <th class="py-3 px-3 text-start">Ownership</th>
                        <th class="py-3 px-3 text-start">Kondisi</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y bg-body">
                    @forelse($containers as $idx => $c)
                        @php
                            $detail = $c->detail;
                            $sizeModel = $detail?->sizeRelation;
                            $catModel = $detail?->category;
                            $ownModel = $detail?->ownership;
                            $sizeCode = $sizeModel?->code ?? ($c->size ?: '20_GP');
                            $teusVal = $sizeModel?->teus ?? ((str_contains($sizeCode, '40') || str_contains($sizeCode, '45')) ? 2.0 : 1.0);
                            $ownName = trim(($ownModel?->ownership_name ?? '') . (!empty($ownModel?->ownership_name_2) ? ' (' . $ownModel->ownership_name_2 . ')' : '')) ?: '-';
                            $cond = strtolower(trim((string) ($c->condition ?? 'available')));
                        @endphp
                        <tr class="">
                            <td class="py-3 px-3 text-center fs-xs fw-semibold text-body-secondary">{{ $idx + 1 }}</td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="font-monospace fw-bold text-body fs-xs">{{ $c->container_number }}</span>
                                <span class="d-block fs-2xs text-body-secondary font-monospace">ID #{{ $c->container_id }}</span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="fs-xs fw-bold text-body">{{ $sizeCode }}</span>
                                <span class="d-block fs-2xs text-body-secondary">{{ $teusVal }} TEUs</span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                                    {{ $catModel?->name ?? ($catModel?->code ?? '-') }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                                    {{ $ownName }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                @if($cond === 'depot out')
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-amber text-warning border border-warning-subtle">Depot Out</span>
                                @else
                                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle text-capitalize">{{ $cond }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-end text-nowrap">
                                <a href="{{ route('customer.container_show', $c->container_id) }}" class="p-2 text-primary rounded-3 d-inline-flex align-items-center" title="Lihat Detail Container">
                                    <i class="fa-solid fa-eye fs-xs"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-3 text-center text-body-secondary">
                                <i class="fa-solid fa-box-open fs-3 mb-2 d-block text-light"></i>
                                <span class="fs-sm fw-semibold text-body-secondary d-block">Belum ada kontainer dengan grade ini</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
