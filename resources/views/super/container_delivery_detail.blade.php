@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 w-100">
    <!-- Top Header & Breadcrumb -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('super.dashboard') }}" class="">Dashboard</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.master_data.container') }}" class="">Kontainer</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <a href="{{ route('super.container_delivery') }}" class="">Delivery (Gate-Out)</a>
                <i class="fa-solid fa-chevron-right fs-2xs"></i>
                <span class="text-success">Detail {{ $record['container_number'] ?? '-' }}</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 bg-gradient-emerald d-flex align-items-center justify-content-center text-white shadow shadow-emerald-500/20">
                    <i class="fa-solid fa-arrow-right-from-bracket fs-5"></i>
                </div>
                <span>Detail Transaksi Delivery: {{ $record['container_number'] ?? '-' }}</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Data lengkap pencatatan Gate-Out kontainer, surat jalan DO, dan informasi administrasi.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" data-href="{{ route('super.container_delivery') }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.dataset.href) : (window.location.assign(this.dataset.href), false);" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fw-bold fs-xs d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </button>
            <button type="button" data-href="{{ route('super.container_delivery_pdf_preview', $record['id']) }}" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow shadow-indigo-500/20">
                <i class="fa-solid fa-eye"></i>
                <span>Preview EIR PDF</span>
            </button>
            <button type="button" data-href="{{ route('super.container_delivery_pdf', $record['id']) }}" class="border-0 px-3 py-2 rounded-3 bg-danger text-white fw-bold fs-xs d-flex align-items-center gap-2 shadow shadow-rose-500/20">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Export EIR PDF</span>
            </button>
        </div>
    </div>

    <!-- Summary Highlight Strip -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">No. Kontainer</p>
            <p class="fs-5 fw-bold text-body mt-1">{{ $record['container_number'] ?? '-' }}</p>
        </div>
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Size / Tipe</p>
            <p class="fs-5 fw-bold text-success mt-1">{{ $record['size'] ?? '-' }} ({{ $record['type_code'] ?? '-' }})</p>
        </div>
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Status Muatan</p>
            <p class="fs-5 fw-bold text-indigo mt-1">{{ $record['status'] ?? '-' }}</p>
        </div>
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <p class="fs-2xs fw-bold text-uppercase text-body-secondary">Asal Lokasi Yard</p>
            <p class="fs-5 fw-bold text-body mt-1">
                Blok {{ $record['blok'] ?? $record['block'] ?? '-' }} / S{{ $record['slot'] ?? '-' }} R{{ $record['row'] ?? '-' }} T{{ $record['tier'] ?? '-' }}
            </p>
        </div>
    </div>

    <!-- Detail Sections -->
    <div class="d-grid bs-cols-1 bs-lg-cols-2 gap-3">
        <!-- Spesifikasi Kontainer -->
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center gap-2 fw-bold fs-xs text-body">
                <i class="fa-solid fa-box text-success"></i>
                <span>Spesifikasi Fisik & Kondisi</span>
            </div>
            <div class="p-3 bs-stack-3 fs-xs">
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Nomor Kontainer</span>
                    <span class="fw-bold text-body">{{ $record['container_number'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Nomor Seal</span>
                    <span class="fw-bold text-body">{{ $record['seal'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Ukuran / TEUs</span>
                    <span class="fw-bold text-body">{{ $record['size'] ?? '-' }} ({{ $record['teus'] ?? '-' }} TEU)</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Grade Kelayakan</span>
                    <span class="fw-bold text-body">{{ $record['grade'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Tonase / Berat</span>
                    <span class="fw-bold text-body">{{ $record['tonase'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-body-secondary">Group Box</span>
                    <span class="fw-bold text-body">{{ $record['group_box'] ?? 'DRY' }}</span>
                </div>
            </div>
        </div>

        <!-- Customer, Kapal & Dokumen -->
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center gap-2 fw-bold fs-xs text-body">
                <i class="fa-solid fa-building text-indigo"></i>
                <span>Customer, Kapal & Dokumen</span>
            </div>
            <div class="p-3 bs-stack-3 fs-xs">
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Customer / Pemilik</span>
                    <span class="fw-bold text-body text-end">{{ $record['customer'] ?? $record['customer_name'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Kapal / Vessel</span>
                    <span class="fw-bold text-body">{{ $record['vessel'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Nomor DO</span>
                    <span class="fw-bold text-body">{{ $record['do_number'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Nomor RO</span>
                    <span class="fw-bold text-body">{{ $record['ro_number'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">No. Polisi Truk</span>
                    <span class="fw-bold text-body">{{ $record['nomor_polisi'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-body-secondary">Petugas / Staff Gate</span>
                    <span class="fw-bold text-body">{{ $record['staff'] ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Waktu Gate & Koordinat Yard -->
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center gap-2 fw-bold fs-xs text-body">
                <i class="fa-solid fa-clock text-success"></i>
                <span>Waktu Gate-Out & Koordinat Yard</span>
            </div>
            <div class="p-3 bs-stack-3 fs-xs">
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Tanggal Delivery</span>
                    <span class="fw-bold text-body">{{ $record['tanggal'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Jam Gate-Out</span>
                    <span class="fw-bold text-body">{{ $record['jam_out'] ?? $record['jam_in_out'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Shift Operasional</span>
                    <span class="fw-bold text-body">{{ $record['shift'] ?? 'Shift 1' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Tipe Pergerakan</span>
                    <span class="fw-bold text-body">{{ $record['movement_type'] ?? 'Delivery' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-body-secondary">Blok / Slot / Row / Tier</span>
                    <span class="fw-bold text-body">
                        Blok {{ $record['blok'] ?? $record['block'] ?? '-' }} • Slot {{ $record['slot'] ?? '-' }} • Row {{ $record['row'] ?? '-' }} • Tier {{ $record['tier'] ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Penagihan & Keterangan -->
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 bg-body-tertiary border-bottom border-secondary-subtle d-flex align-items-center gap-2 fw-bold fs-xs text-body">
                <i class="fa-solid fa-file-invoice text-warning"></i>
                <span>Administrasi Tagihan & Keterangan</span>
            </div>
            <div class="p-3 bs-stack-3 fs-xs">
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Tanggal Tagihan</span>
                    <span class="fw-bold text-body">{{ $record['tanggal_tagihan'] ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between pb-2 border-bottom border-secondary-subtle">
                    <span class="text-body-secondary">Bulan Tagihan</span>
                    <span class="fw-bold text-body">{{ $record['bulan_tagihan'] ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-body-secondary d-block mb-1">Keterangan / Catatan</span>
                    <p class="p-3 rounded-3 bg-body-tertiary text-body-secondary lh-lg">
                        {{ $record['keterangan'] ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

