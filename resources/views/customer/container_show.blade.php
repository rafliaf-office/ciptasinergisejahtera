@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
@php
    $detail = $container->detail;
    $sizeModel = $detail?->sizeRelation;
    $gradeModel = $detail?->gradeRelation;
    $catModel = $detail?->category;
    $ownModel = $detail?->ownership;
@endphp

<div class="bs-stack-4">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-11 h-11 rounded-3 surface-soft-cyan border border-info-subtle d-flex align-items-center justify-content-center text-primary shadow-sm flex-shrink-0">
                <i class="fa-solid fa-box fs-5"></i>
            </div>
            <div>
                <h1 class="fs-3 fw-bold text-body font-monospace">{{ $container->container_number }}</h1>
                <p class="fs-sm text-body-secondary">Spesifikasi kontainer &amp; riwayat aktivitas Gate-In / Gate-Out.</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('customer.container_edit', $container->container_id) }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-warning surface-soft-amber border border-warning-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-pen-to-square fs-xs"></i>
                <span>Edit Container</span>
            </a>
            <a href="{{ route('customer.containers') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-arrow-left fs-xs"></i>
                <span>Kembali ke Master Container</span>
            </a>
        </div>
    </div>

    <!-- Spec Card -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm p-3">
        <h2 class="fs-sm fw-bold text-body text-uppercase mb-3 pb-2 border-bottom border-secondary-subtle">Informasi Spesifikasi Kontainer</h2>
        <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 fs-sm">
            <div>
                <span class="fs-xs text-body-secondary d-block">Customer</span>
                <span class="fw-bold text-body">{{ $customer->name }}</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Ukuran / Tipe</span>
                <span class="fw-bold text-body">{{ $sizeModel?->code ?? $container->size }} ({{ $sizeModel?->name ?? '-' }})</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Grade Kelayakan</span>
                <span class="fw-bold text-body">{{ $gradeModel?->container_grade_name ?? ($gradeModel?->name ?? '-') }}</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Kondisi / Status CY</span>
                <span class="fw-bold text-body text-uppercase">{{ $container->condition ?? '-' }} ({{ $container->cy ?? '-' }})</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Kategori</span>
                <span class="fw-semibold text-body">{{ $catModel?->name ?? '-' }}</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Kepemilikan (Ownership)</span>
                <span class="fw-semibold text-body">{{ trim(($ownModel?->ownership_name ?? '') . (!empty($ownModel?->ownership_name_2) ? ' (' . $ownModel->ownership_name_2 . ')' : '')) ?: '-' }}</span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Lokasi Yard</span>
                <span class="fw-semibold text-body">
                    {{ $detail?->yard ?? 'Yard Depo CSS' }}
                    @if($detail?->block || $detail?->slot || $detail?->row || $detail?->tier)
                        ({{ collect([$detail?->block ? 'Blok '.$detail->block : null, $detail?->slot ? 'Slot '.$detail->slot : null, $detail?->row ? 'Row '.$detail->row : null, $detail?->tier ? 'Tier '.$detail->tier : null])->filter()->implode(', ') }})
                    @endif
                </span>
            </div>
            <div>
                <span class="fs-xs text-body-secondary d-block">Catatan</span>
                <span class="fw-medium text-body-secondary">{{ $detail?->note ?: '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Movement History -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
            <h2 class="fs-sm fw-bold text-body">Riwayat Receiving &amp; Delivery</h2>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-semibold font-monospace">{{ $movements->count() }} Transaksi</span>
        </div>
        <div class="table-responsive">
            <table class="w-100 bs-divide-y fs-sm text-nowrap">
                <thead class="bg-body-tertiary fs-xs fw-bold text-body-secondary text-uppercase">
                    <tr>
                        <th class="py-3 px-3 text-start">Movement</th>
                        <th class="py-3 px-3 text-start">Tanggal Shift &amp; Jam</th>
                        <th class="py-3 px-3 text-start">Shift</th>
                        <th class="py-3 px-3 text-start">Vessel</th>
                        <th class="py-3 px-3 text-start">Nomor Polisi</th>
                        <th class="py-3 px-3 text-start">Seal</th>
                        <th class="py-3 px-3 text-start">Catatan</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y bg-body">
                    @forelse($movements as $m)
                        <tr class="">
                            <td class="py-3 px-3 text-nowrap">
                                @if(($m->movement_type ?? 'Receiving') === 'Delivery')
                                    <span class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-amber text-warning">Delivery</span>
                                @else
                                    <span class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-emerald text-success">Receiving</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-nowrap font-monospace fs-xs text-body">
                                {{ $m->tanggal_shift ? \Carbon\Carbon::parse($m->tanggal_shift)->format('Y-m-d') : '-' }}
                                <span class="text-primary d-block">{{ $m->jam_in_out ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-3 text-nowrap fs-xs text-body-secondary">{{ $m->shift ?? '-' }}</td>
                            <td class="py-3 px-3 text-nowrap fs-xs fw-semibold text-body">{{ $m->vessel ?? '-' }}</td>
                            <td class="py-3 px-3 text-nowrap font-monospace fs-xs text-body">{{ $m->nomor_polisi ?? '-' }}</td>
                            <td class="py-3 px-3 text-nowrap font-monospace fs-xs text-body-secondary">{{ $m->seal ?? '-' }}</td>
                            <td class="py-3 px-3 fs-xs text-body-secondary">{{ $m->note ?: ($m->keterangan ?: '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-3 text-center fs-xs text-body-secondary">Belum ada riwayat transaksi Gate-In / Gate-Out untuk kontainer ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
