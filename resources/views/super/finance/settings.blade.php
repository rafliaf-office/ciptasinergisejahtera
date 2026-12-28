@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Messages -->
    <!-- 1. Header Page Title & Summary -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100">
                <i class="fa-solid fa-sliders fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Pengaturan PPN & Finansial Depo</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success border border-success-subtle">
                        <i class="fa-solid fa-check fs-2xs me-1"></i> Terkonfigurasi
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Konfigurasi tarif PPN, mode perhitungan pajak, NPWP perusahaan, dan rekening bank faktur tagihan.</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" data-href="{{ route('super.finance.invoices') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-arrow-left fs-xs"></i>
                <span>Kembali ke Tagihan</span>
            </button>
        </div>
    </div>

    <!-- 2. Form Pengaturan Finansial & Pajak -->
    <form method="POST" action="{{ route('super.finance.settings_update') }}" class="bs-stack-4">
        @csrf

        <!-- SECTION A: PENGATURAN PAJAK (PPN & PPH) -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm bs-stack-4">
            <div class="border-bottom border-secondary-subtle pb-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-percent fs-sm"></i>
                    </div>
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Konfigurasi Pajak Pertambahan Nilai (PPN)</h2>
                        <p class="fs-xs text-body-secondary">Sesuaikan persentase PPN dan mode pengenaan pada faktur tagihan</p>
                    </div>
                </div>
                <span class="fs-xs fw-semibold text-indigo surface-soft-indigo px-2 py-1 rounded-pill">Regulasi Pajak</span>
            </div>

            <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3 fs-xs">
                <!-- Tarif PPN -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">
                        Persentase Tarif PPN (%) <span class="text-danger">*</span>
                    </label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" name="ppn_rate" value="{{ old('ppn_rate', $settings['ppn_rate'] ?? 11) }}" step="0.1" min="0" max="100" required class="w-28 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-sm fw-bold text-body">
                        <span class="fs-sm fw-bold text-body-secondary">%</span>
                    </div>
                    <p class="fs-2xs text-body-secondary mt-1">Standar UU Harmonisasi Perpajakan: 11% (atau 12%).</p>
                </div>

                <!-- Mode Pengenaan PPN -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">
                        Mode Pengenaan PPN <span class="text-danger">*</span>
                    </label>
                    <select name="ppn_mode" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                        <option value="exclude" {{ ($settings['ppn_mode'] ?? 'exclude') === 'exclude' ? 'selected' : '' }}>
                            Exclude (+ PPN Ditambahkan di Luar Subtotal)
                        </option>
                        <option value="include" {{ ($settings['ppn_mode'] ?? '') === 'include' ? 'selected' : '' }}>
                            Include (Harga Tagihan Sudah Termasuk PPN)
                        </option>
                    </select>
                    <p class="fs-2xs text-body-secondary mt-1">Umumnya depo menggunakan mode Exclude.</p>
                </div>

                <!-- Status Aktif PPN -->
                <div>
                    <label class="d-block fw-bold text-body mb-1">Status PPN Global</label>
                    <div class="d-flex align-items-center gap-3 pt-1">
                        <label class="position-relative d-inline-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="ppn_active" value="1" {{ ($settings['ppn_active'] ?? '1') == '1' ? 'checked' : '' }} class="visually-hidden">
                            <div class="w-11 h-6 bg-body-secondary rounded-pill"></div>
                        </label>
                        <span class="fs-xs fw-semibold text-body-secondary">Terapkan PPN pada Invoice</span>
                    </div>
                    <p class="fs-2xs text-body-secondary mt-1">Nonaktifkan jika ada pembebasan PPN kawasan berikat.</p>
                </div>
            </div>

            <!-- Pengaturan PPh 23 Jasa Handling/Sewa -->
            <div class="pt-3 border-top border-secondary-subtle d-grid bs-cols-1 bs-md-cols-2 gap-3 fs-xs">
                <div>
                    <label class="d-block fw-bold text-body mb-1">Tarif Pemotongan PPh Pasal 23 (%)</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" name="pph23_rate" value="{{ old('pph23_rate', $settings['pph23_rate'] ?? 2) }}" step="0.1" min="0" max="100" class="w-28 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-sm fw-bold text-body">
                        <span class="fs-sm fw-bold text-body-secondary">% (Jasa Sewa / Handling)</span>
                    </div>
                </div>
                <div>
                    <label class="d-block fw-bold text-body mb-1">Status Pemotongan PPh 23</label>
                    <div class="d-flex align-items-center gap-3 pt-1">
                        <label class="position-relative d-inline-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="pph23_active" value="1" {{ ($settings['pph23_active'] ?? '0') == '1' ? 'checked' : '' }} class="visually-hidden">
                            <div class="w-11 h-6 bg-body-secondary rounded-pill"></div>
                        </label>
                        <span class="fs-xs fw-semibold text-body-secondary">Tampilkan rincian PPh 23</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION B: PROFIL WAJIB PAJAK (NPWP) & PERUSAHAAN -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm bs-stack-3">
            <div class="border-bottom border-secondary-subtle pb-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-building-flag fs-sm"></i>
                    </div>
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Identitas Perusahaan & NPWP Depo</h2>
                        <p class="fs-xs text-body-secondary">Data resmi yang dicetak pada kepala surat (KOP) Faktur Tagihan</p>
                    </div>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3 fs-xs">
                <div>
                    <label class="d-block fw-bold text-body mb-1">Nama Resmi Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name'] ?? 'PT CIPTA SINERGI SEJAHTERA') }}" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fw-bold text-body">
                </div>

                <div>
                    <label class="d-block fw-bold text-body mb-1">Nomor Pokok Wajib Pajak (NPWP 16 Digit) <span class="text-danger">*</span></label>
                    <input type="text" name="company_npwp" value="{{ old('company_npwp', $settings['company_npwp'] ?? '01.892.345.6-042.000') }}" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 font-monospace fw-bold text-body">
                </div>

                <div class="bs-md-col-span-2">
                    <label class="d-block fw-bold text-body mb-1">Alamat Kantor & Depo</label>
                    <input type="text" name="company_address" value="{{ old('company_address', $settings['company_address'] ?? 'Jl. Prapat Kurung Selatan No. 12, Tanjung Perak, Surabaya 60165') }}" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 text-body">
                </div>

                <div>
                    <label class="d-block fw-bold text-body mb-1">Nomor Telepon Finance</label>
                    <input type="text" name="company_phone" value="{{ old('company_phone', $settings['company_phone'] ?? '(031) 329-8811 / +62 812-3456-7890') }}" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 text-body">
                </div>

                <div>
                    <label class="d-block fw-bold text-body mb-1">Email Finance / Penagihan</label>
                    <input type="email" name="company_email" value="{{ old('company_email', $settings['company_email'] ?? 'finance@css-depo.co.id') }}" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 text-body">
                </div>
            </div>
        </div>

        <!-- SECTION C: REKENING BANK TUJUAN PEMBAYARAN -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm bs-stack-3">
            <div class="border-bottom border-secondary-subtle pb-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-building-columns fs-sm"></i>
                    </div>
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Rekening Bank Tujuan Transfer Pelanggan</h2>
                        <p class="fs-xs text-body-secondary">Nomor rekening yang otomatis tercetak di footer invoice</p>
                    </div>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-md-cols-3 gap-3 fs-xs">
                <!-- Bank BCA -->
                <div class="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary bs-stack-2">
                    <div class="d-flex align-items-center gap-2 fw-bold text-primary">
                        <i class="fa-solid fa-credit-card"></i>
                        <span>Bank Central Asia (BCA)</span>
                    </div>
                    <div>
                        <label class="d-block fs-2xs text-body-secondary mb-1">Nomor Rekening</label>
                        <input type="text" name="bank_bca_acc" value="{{ old('bank_bca_acc', $settings['bank_bca_acc'] ?? '829-019-8822') }}" class="w-100 bg-body border border-secondary-subtle rounded-3 px-2 py-2 font-monospace fw-bold">
                    </div>
                    <div>
                        <label class="d-block fs-2xs text-body-secondary mb-1">Atas Nama</label>
                        <input type="text" name="bank_bca_name" value="{{ old('bank_bca_name', $settings['bank_bca_name'] ?? 'PT Cipta Sinergi Sejahtera') }}" class="w-100 bg-body border border-secondary-subtle rounded-3 px-2 py-2 fw-semibold">
                    </div>
                </div>

                <!-- Bank Mandiri -->
                <div class="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary bs-stack-2">
                    <div class="d-flex align-items-center gap-2 fw-bold text-warning">
                        <i class="fa-solid fa-credit-card"></i>
                        <span>Bank Mandiri</span>
                    </div>
                    <div>
                        <label class="d-block fs-2xs text-body-secondary mb-1">Nomor Rekening</label>
                        <input type="text" name="bank_mandiri_acc" value="{{ old('bank_mandiri_acc', $settings['bank_mandiri_acc'] ?? '142-00-9928172-1') }}" class="w-100 bg-body border border-secondary-subtle rounded-3 px-2 py-2 font-monospace fw-bold">
                    </div>
                    <div>
                        <label class="d-block fs-2xs text-body-secondary mb-1">Atas Nama</label>
                        <input type="text" name="bank_mandiri_name" value="{{ old('bank_mandiri_name', $settings['bank_mandiri_name'] ?? 'PT Cipta Sinergi Sejahtera') }}" class="w-100 bg-body border border-secondary-subtle rounded-3 px-2 py-2 fw-semibold">
                    </div>
                </div>

                <!-- Bank BNI -->
                <div class="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary bs-stack-2">
                    <div class="d-flex align-items-center gap-2 fw-bold text-success">
                        <i class="fa-solid fa-credit-card"></i>
                        <span>Bank Negara Indonesia (BNI)</span>
                    </div>
                    <div>
                        <label class="d-block fs-2xs text-body-secondary mb-1">Nomor Rekening</label>
                        <input type="text" name="bank_bni_acc" value="{{ old('bank_bni_acc', $settings['bank_bni_acc'] ?? '098-765-4321') }}" class="w-100 bg-body border border-secondary-subtle rounded-3 px-2 py-2 font-monospace fw-bold">
                    </div>
                    <div>
                        <label class="d-block fs-2xs text-body-secondary mb-1">Atas Nama</label>
                        <input type="text" name="bank_bni_name" value="{{ old('bank_bni_name', $settings['bank_bni_name'] ?? 'PT Cipta Sinergi Sejahtera') }}" class="w-100 bg-body border border-secondary-subtle rounded-3 px-2 py-2 fw-semibold">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION D: SYARAT & KETENTUAN INVOICE -->
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm bs-stack-3">
            <div class="border-bottom border-secondary-subtle pb-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-scale-balanced fs-sm"></i>
                    </div>
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Syarat & Ketentuan Standar Faktur</h2>
                        <p class="fs-xs text-body-secondary">Klausul hukum dan petunjuk pembayaran pada footer invoice</p>
                    </div>
                </div>
            </div>

            <div class="fs-xs">
                <textarea name="invoice_terms" rows="4" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 p-3 fs-xs text-body">{{ old('invoice_terms', $settings['invoice_terms'] ?? '') }}</textarea>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="d-flex align-items-center justify-content-end gap-3 pt-2">
            <button type="submit" class="px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow cursor-pointer">
                <i class="fa-solid fa-floppy-disk me-2"></i>
                Simpan Seluruh Pengaturan Finansial
            </button>
        </div>
    </form>

</div>
@endsection
