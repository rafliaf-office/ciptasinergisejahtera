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
                <span class="text-indigo">Riwayat Gate In / Out</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3 mt-1">
                <i class="fa-solid fa-clock-rotate-left text-indigo"></i>
                <span>Riwayat Transaksi Gate: {{ $customer['name'] }}</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.customer_detail', encrypt_id($customer['id'])) }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fs-sm fw-medium shadow-sm d-flex align-items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrow-left text-body-secondary"></i>
                <span>Kembali</span>
            </button>
            <button type="button" data-href="{{ route('super.container_receiving') }}" class="border-0 px-3 py-2 rounded-3 bg-info text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrow-down-left"></i>
                <span>Gate In (Receiving)</span>
            </button>
            <button type="button" data-href="{{ route('super.container_delivery') }}" class="px-3 py-2 rounded-3 btn-amber text-white fw-medium fs-sm d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrow-up-right"></i>
                <span>Gate Out (Delivery)</span>
            </button>
        </div>
    </div>

    <!-- Alert Success -->
    <!-- Profile Header Hero Mini Banner -->
    <div class="rounded-4 p-3 text-white shadow-lg position-relative overflow-hidden d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-14 h-14 rounded-3 p-1 shadow flex-shrink-0">
                <div class="w-100 h-100 app-modal-backdrop rounded-[10px] d-flex align-items-center justify-content-center fs-4 fw-bold text-indigo">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="px-2 py-1 rounded-2 bg-primary text-white text-primary fs-xs font-monospace fw-semibold">{{ $customer['customer_code'] }}</span>
                    <span class="px-2 py-1 rounded-2 bg-body text-light fs-xs">{{ $customer['contract_number'] ?? 'CTR-2026' }}</span>
                </div>
                <h2 class="fs-4 fw-bold text-white mt-1">{{ $customer['name'] }}</h2>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 bg-body backdrop-blur-md px-3 py-2 rounded-3 border border-white/10 fs-xs">
            <div class="text-center px-2">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Total Inbound</span>
                <span class="fs-5 fw-bold text-info">{{ count($receivingLogs) }}</span>
            </div>
            <div class="text-center px-2 border-start border-white/10">
                <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Total Outbound</span>
                <span class="fs-5 fw-bold text-warning">{{ count($deliveryLogs) }}</span>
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
           class="border-0 d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap bg-body-tertiary text-body-secondary">
            <i class="fa-solid fa-ship text-success"></i>
            <span>Master Data Kapal & Armada</span>
            <span class="px-2 py-1 fs-xs rounded-pill surface-soft-emerald text-success fw-bold">{{ $stats['total_vessels'] ?? 0 }}</span>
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
           class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 fw-semibold fs-sm text-nowrap btn-indigo text-white shadow shadow-purple-500/20">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Riwayat Gate In / Out</span>
            <span class="px-2 py-1 fs-xs rounded-pill bg-body text-white fw-bold">{{ count($receivingLogs) + count($deliveryLogs) }}</span>
        </button>
    </div>

    <!-- 1. GATE IN / RECEIVING LOGS -->
    <div class="bs-stack-3">
        <div class="d-flex align-items-center justify-content-between">
            <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-down-left text-info"></i>
                <span>Log Penerimaan Kontainer (Gate In / Receiving)</span>
            </h3>
            <span class="px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-cyan text-info">
                {{ count($receivingLogs) }} Transaksi Inbound
            </span>
        </div>

        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="w-100 text-start border-collapse fs-sm text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                            <th class="py-3 px-3">No</th>
                            <th class="py-3 px-3">No Kontainer & Seal</th>
                            <th class="py-3 px-3">Size & Grade</th>
                            <th class="py-3 px-3">Posisi Yard Masuk</th>
                            <th class="py-3 px-3">Waktu Gate In</th>
                            <th class="py-3 px-3">Truk & Driver</th>
                            <th class="py-3 px-3">No. RO / DO</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @forelse($receivingLogs as $index => $r)
                        <tr class="">
                            <td class="py-3 px-3 text-body-secondary font-monospace fs-xs">{{ $index + 1 }}</td>
                            <td class="py-3 px-3">
                                <span class="fw-bold font-monospace text-body">{{ $r['container_number'] }}</span>
                                <span class="d-block fs-2xs text-body-secondary font-monospace">Seal: {{ $r['seal'] ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-3 fs-xs fw-medium text-body-secondary">
                                {{ $r['size'] ?? '20ft' }} | {{ $r['grade'] ?? 'Grade A' }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-1 rounded-2 bg-body-tertiary font-monospace fs-xs fw-bold text-body-secondary">
                                    {{ $r['blok'] ?? 'A' }}-{{ $r['row'] ?? '01' }}-{{ $r['tier'] ?? '1' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 fs-xs font-monospace text-body-secondary">
                                {{ $r['jam_in_out'] ?? date('Y-m-d H:i') }}
                            </td>
                            <td class="py-3 px-3 fs-xs text-body-secondary">
                                <span class="fw-bold font-monospace d-block">{{ $r['nomor_polisi'] ?? 'B 9000 DEP' }}</span>
                                <span class="text-body-secondary">{{ $r['driver_name'] ?? 'Driver Depo' }}</span>
                            </td>
                            <td class="py-3 px-3 fs-xs font-monospace text-primary">
                                {{ $r['ro_number'] ?? ($r['do_number'] ?? '-') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-3 text-body-secondary fs-xs">
                                Belum ada riwayat transaksi receiving (Gate In) untuk customer ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 2. GATE OUT / DELIVERY LOGS -->
    <div class="bs-stack-3 pt-3 border-top border-secondary-subtle">
        <div class="d-flex align-items-center justify-content-between">
            <h3 class="fs-6 fw-bold text-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-arrow-up-right text-warning"></i>
                <span>Log Pengeluaran Kontainer (Gate Out / Delivery)</span>
            </h3>
            <span class="px-3 py-1 rounded-pill fs-xs fw-bold surface-soft-amber text-warning">
                {{ count($deliveryLogs) }} Transaksi Outbound
            </span>
        </div>

        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="w-100 text-start border-collapse fs-sm text-nowrap">
                    <thead>
                        <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                            <th class="py-3 px-3">No</th>
                            <th class="py-3 px-3">No Kontainer & Seal</th>
                            <th class="py-3 px-3">Size & Type</th>
                            <th class="py-3 px-3">Status Keluar</th>
                            <th class="py-3 px-3">Waktu Gate Out</th>
                            <th class="py-3 px-3">Truk & Driver</th>
                            <th class="py-3 px-3">No. DO / SP2</th>
                        </tr>
                    </thead>
                    <tbody class="bs-divide-y">
                        @forelse($deliveryLogs as $index => $d)
                        <tr class="">
                            <td class="py-3 px-3 text-body-secondary font-monospace fs-xs">{{ $index + 1 }}</td>
                            <td class="py-3 px-3">
                                <span class="fw-bold font-monospace text-body">{{ $d['container_number'] }}</span>
                                <span class="d-block fs-2xs text-body-secondary font-monospace">Seal: {{ $d['seal'] ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-3 fs-xs fw-medium text-body-secondary">
                                {{ $d['size'] ?? '20ft' }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle">
                                    {{ $d['status'] ?? 'Out' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 fs-xs font-monospace text-body-secondary">
                                {{ $d['jam_in_out'] ?? date('Y-m-d H:i') }}
                            </td>
                            <td class="py-3 px-3 fs-xs text-body-secondary">
                                <span class="fw-bold font-monospace d-block">{{ $d['nomor_polisi'] ?? 'B 9000 DEP' }}</span>
                                <span class="text-body-secondary">{{ $d['driver_name'] ?? 'Driver Depo' }}</span>
                            </td>
                            <td class="py-3 px-3 fs-xs font-monospace text-success">
                                {{ $d['do_number'] ?? ($d['ro_number'] ?? '-') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-3 text-body-secondary fs-xs">
                                Belum ada riwayat transaksi delivery (Gate Out) untuk customer ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
