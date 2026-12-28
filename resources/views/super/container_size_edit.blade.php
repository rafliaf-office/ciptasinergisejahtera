@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3 max-w-4xl mx-auto">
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
                <span class="text-indigo">Edit {{ $type->code }}</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-3">
                <div class="w-10 h-10 rounded-3 btn-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-500/20">
                    <i class="fa-solid fa-pen-to-square fs-5"></i>
                </div>
                <span>Edit Spesifikasi Tipe Kontainer</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">
                Perbarui parameter teknis dan keterangan operasional untuk <strong>{{ $type->code }}</strong>.
            </p>
        </div>

        <a href="{{ route('super.container_sizes') }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fw-bold fs-xs d-flex align-items-center gap-2 shadow-sm align-self-start self-auto">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if ($errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger fs-xs">
        <p class="fw-bold mb-1">Terjadi kesalahan validasi:</p>
        <ul class="bs-stack-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Edit Form Card -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <form action="{{ route('super.container_type_update', $type->type_id) }}" method="POST" class="p-3 p-md-5 bs-stack-4 fs-xs">
            @csrf
            @method('PUT')

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Kode Tipe Kontainer <span class="text-danger">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $type->code) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body fw-bold text-uppercase">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Kategori Ukuran <span class="text-danger">*</span></label>
                    @php $selCat = old('size_category', $type->size_category); @endphp
                    <select name="size_category" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body fw-semibold">
                        <option value="20ft" {{ $selCat === '20ft' ? 'selected' : '' }}>20 Feet (20ft)</option>
                        <option value="40ft" {{ $selCat === '40ft' ? 'selected' : '' }}>40 Feet (40ft)</option>
                        <option value="45ft" {{ $selCat === '45ft' ? 'selected' : '' }}>45 Feet (45ft)</option>
                        <option value="21ft" {{ $selCat === '21ft' ? 'selected' : '' }}>21 Feet (Domestik)</option>
                        <option value="custom" {{ $selCat === 'custom' ? 'selected' : '' }}>Custom / Khusus</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-2">Nama Lengkap Tipe <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $type->name) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body fw-medium">
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Kode ISO Type</label>
                    <input type="text" name="iso_type_code" value="{{ old('iso_type_code', $type->iso_type_code) }}" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body fw-semibold">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Faktor TEU <span class="text-danger">*</span></label>
                    <input type="number" step="0.05" name="teus" value="{{ old('teus', $type->teus) }}" required class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body fw-bold">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Warna Badge</label>
                    @php $selColor = old('badge_color', $type->badge_color); @endphp
                    <select name="badge_color" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body fw-medium">
                        <option value="blue" {{ $selColor === 'blue' ? 'selected' : '' }}>Blue (Biru Standar)</option>
                        <option value="indigo" {{ $selColor === 'indigo' ? 'selected' : '' }}>Indigo (Ungu Biru)</option>
                        <option value="cyan" {{ $selColor === 'cyan' ? 'selected' : '' }}>Cyan (Biru Muda / Reefer)</option>
                        <option value="emerald" {{ $selColor === 'emerald' ? 'selected' : '' }}>Emerald (Hijau ISO Tank)</option>
                        <option value="amber" {{ $selColor === 'amber' ? 'selected' : '' }}>Amber (Kuning Open Top)</option>
                        <option value="rose" {{ $selColor === 'rose' ? 'selected' : '' }}>Rose (Merah Flat Rack)</option>
                        <option value="purple" {{ $selColor === 'purple' ? 'selected' : '' }}>Purple (45ft Ekstra)</option>
                    </select>
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Dimensi Luar (P x L x T)</label>
                    <input type="text" name="external_dimensions" value="{{ old('external_dimensions', $type->external_dimensions) }}" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Dimensi Dalam (Internal)</label>
                    <input type="text" name="internal_dimensions" value="{{ old('internal_dimensions', $type->internal_dimensions) }}" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">
                </div>
            </div>

            <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Kapasitas Kubikasi</label>
                    <input type="text" name="cubic_capacity_cbm" value="{{ old('cubic_capacity_cbm', $type->cubic_capacity_cbm) }}" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Max Payload</label>
                    <input type="text" name="max_payload" value="{{ old('max_payload', $type->max_payload) }}" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">
                </div>
                <div>
                    <label class="fw-bold text-body-secondary d-block mb-2">Tare Weight</label>
                    <input type="text" name="tare_weight" value="{{ old('tare_weight', $type->tare_weight) }}" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">
                </div>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-2">Karakteristik & Peruntukan Muatan</label>
                <textarea name="cargo_suitability" rows="3" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">{{ old('cargo_suitability', $type->cargo_suitability) }}</textarea>
            </div>

            <div>
                <label class="fw-bold text-body-secondary d-block mb-2">Panduan Handling & Keselamatan Yard</label>
                <textarea name="handling_notes" rows="3" class="w-100 px-3 py-2 rounded-3 border border-secondary-subtle bg-body-tertiary text-body">{{ old('handling_notes', $type->handling_notes) }}</textarea>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3">
                <a href="{{ route('super.container_sizes') }}" class="px-3 py-2 rounded-3 border border-secondary-subtle text-body-secondary fw-bold">
                    Batal
                </a>
                <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold shadow shadow-indigo-500/20">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

