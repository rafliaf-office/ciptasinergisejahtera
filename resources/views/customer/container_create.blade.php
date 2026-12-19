@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
<div class="bs-stack-4 pb-3 w-100">

    <!-- Header & Breadcrumb -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('customer.dashboard') }}" class="">
                    <i class="fa-solid fa-house fs-xs me-1"></i> Dashboard
                </a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <a href="{{ route('customer.containers') }}" class="">Master Container</a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-primary fw-bold">Tambah Container</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-box-open text-primary"></i>
                <span>Tambah Container Baru</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">Daftarkan unit kontainer baru ke Master Data Container perusahaan Anda.</p>
        </div>

        <a href="{{ route('customer.containers') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold rounded-3 bg-body border border-secondary-subtle text-body-secondary shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Master Container</span>
        </a>
    </div>

    @if($errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger fs-sm shadow-sm">
        <div class="d-flex align-items-start gap-3">
            <div class="w-8 h-8 rounded-3 bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                <i class="fa-solid fa-triangle-exclamation fs-sm"></i>
            </div>
            <div class="flex-grow-1">
                <p class="fw-bold text-danger mb-1">Terdapat kesalahan pengisian data:</p>
                <ul class="fs-xs text-danger bs-stack-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    @if(empty($customer))
        <div class="p-3 rounded-3 surface-soft-amber border border-warning-subtle text-warning d-flex align-items-center gap-3">
            <i class="fa-solid fa-triangle-exclamation fs-5 text-warning"></i>
            <span class="fs-sm fw-medium">Akun Anda belum terhubung dengan data Customer. Silakan hubungi administrator depo.</span>
        </div>
    @else
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="bg-gradient-indigo px-3 py-3 text-white d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-boxes-stacked fs-6"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold fs-6">Form Pendaftaran Container</h2>
                        <p class="fs-xs text-primary">Customer: {{ $customer->name }} ({{ $customer->customer_code ?? '-' }})</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('customer.container_store') }}" method="POST" class="p-3 p-sm-5 bs-stack-4">
                @csrf

                <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                    <div>
                        <label for="cust-container-number" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Nomor Kontainer <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="cust-container-number" name="container_number" required
                            value="{{ old('container_number') }}" placeholder="Contoh: ICCU1234567"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase fw-bold text-body placeholder-gray-400">
                        <p class="fs-2xs text-body-secondary mt-1">Huruf &amp; angka tanpa spasi (otomatis huruf kapital).</p>
                    </div>

                    <div>
                        <label for="cust-container-size" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Ukuran / Tipe ISO <span class="text-danger">*</span>
                        </label>
                        <select id="cust-container-size" name="container_size_id" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium cursor-pointer">
                            @foreach($sizes as $sz)
                                <option value="{{ $sz->container_size_id }}" {{ old('container_size_id') == $sz->container_size_id ? 'selected' : '' }}>
                                    {{ $sz->code }} - {{ $sz->name }} ({{ $sz->teus }} TEUs)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cust-container-grade" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Grade Kelayakan <span class="text-danger">*</span>
                        </label>
                        <select id="cust-container-grade" name="container_grade_id" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium cursor-pointer">
                            @foreach($grades as $gr)
                                <option value="{{ $gr->container_grade_id }}" {{ old('container_grade_id') == $gr->container_grade_id ? 'selected' : '' }}>
                                    {{ $gr->container_grade_name ?? $gr->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cust-container-condition" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kondisi Awal <span class="text-danger">*</span>
                        </label>
                        <select id="cust-container-condition" name="condition" required
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium cursor-pointer">
                            <option value="available" {{ old('condition', 'available') === 'available' ? 'selected' : '' }}>Available (Siap Pakai)</option>
                            <option value="stuffing" {{ old('condition') === 'stuffing' ? 'selected' : '' }}>Stuffing</option>
                            <option value="stripping" {{ old('condition') === 'stripping' ? 'selected' : '' }}>Stripping</option>
                            <option value="depot out" {{ old('condition') === 'depot out' ? 'selected' : '' }}>Depot Out</option>
                        </select>
                    </div>

                    <div>
                        <label for="cust-container-category" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kategori Kontainer
                        </label>
                        <select id="cust-container-category" name="container_category_id"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium cursor-pointer">
                            <option value="">-- Otomatis sesuai Customer --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->container_category_id }}" {{ old('container_category_id') == $cat->container_category_id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->code ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cust-container-ownership" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                            Kepemilikan (Ownership)
                        </label>
                        <select id="cust-container-ownership" name="container_ownership_id"
                            class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body fw-medium cursor-pointer">
                            <option value="">-- Otomatis sesuai Customer --</option>
                            @foreach($ownerships as $own)
                                <option value="{{ $own->container_ownership_id }}" {{ old('container_ownership_id') == $own->container_ownership_id ? 'selected' : '' }}>
                                    {{ $own->ownership_name }}{{ !empty($own->ownership_name_2) ? ' (' . $own->ownership_name_2 . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="cust-container-note" class="d-block fs-xs fw-bold text-body-secondary mb-2">
                        Catatan / Keterangan Kontainer
                    </label>
                    <textarea id="cust-container-note" name="note" rows="3" placeholder="Tambahkan catatan kondisi atau keterangan kontainer (opsional)..."
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm text-body placeholder-gray-400">{{ old('note') }}</textarea>
                </div>

                <div class="pt-3 border-top border-secondary-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                    <a href="{{ route('customer.containers') }}" class="w-100 w-sm-auto px-3 py-2 fs-sm fw-medium text-body-secondary bg-body border border-secondary-subtle rounded-3 text-center">
                        <i class="fa-solid fa-arrow-left me-2"></i> Batal &amp; Kembali
                    </a>

                    <button type="submit" class="w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-primary rounded-3 shadow-sm cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Container</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
