@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
<div class="bs-stack-4 w-100">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-11 h-11 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo shadow-sm flex-shrink-0">
                <i class="fa-solid fa-tags fs-5"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Master Kategori Container</h1>
                    @if(!empty($customer))
                        <span class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                            {{ $customer->short_name ?: $customer->name }} (ID #{{ $customer->customer_id }})
                        </span>
                    @endif
                </div>
                <p class="fs-sm text-body-secondary mt-1">Data kategori kontainer dari tabel <code>container_categories</code> khusus untuk perusahaan Anda.</p>
            </div>
        </div>
        @if(!empty($customer))
            <button type="button" onclick="openCategoryModal()"
                class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer flex-shrink-0">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Kategori</span>
            </button>
        @endif
    </div>

    <!-- Table Card -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fs-sm fw-bold text-body">Daftar Kategori Container</h2>
                <span class="px-2 py-1 fs-xs rounded-pill surface-soft-indigo text-indigo fw-semibold font-monospace">{{ $categories->count() }}</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="w-100 bs-divide-y fs-sm text-nowrap">
                <thead class="bg-body-tertiary fs-xs fw-bold text-body-secondary text-uppercase">
                    <tr>
                        <th class="py-3 px-3 text-center w-12">No</th>
                        <th class="py-3 px-3 text-start">Kode Kategori</th>
                        <th class="py-3 px-3 text-start">Nama Kategori</th>
                        <th class="py-3 px-3 text-start">Tipe</th>
                        <th class="py-3 px-3 text-start">Deskripsi</th>
                        <th class="py-3 px-3 text-center">Urutan</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y bg-body">
                    @forelse($categories as $idx => $cat)
                        @php
                            $colorMap = [
                                'blue' => 'border surface-soft-cyan text-primary border-info-subtle',
                                'emerald' => 'border surface-soft-emerald text-success border-success-subtle',
                                'indigo' => 'border surface-soft-indigo text-indigo border-primary-subtle',
                                'amber' => 'border surface-soft-amber text-warning border-warning-subtle',
                                'rose' => 'border surface-soft-rose text-danger border-danger-subtle',
                            ];
                            $badgeCls = $colorMap[$cat->color ?? 'blue'] ?? $colorMap['blue'];
                        @endphp
                        <tr class="">
                            <td class="py-3 px-3 text-center fs-xs fw-semibold text-body-secondary">{{ $idx + 1 }}</td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="px-2 py-1 rounded-pill fs-xs fw-bold font-monospace border {{ $badgeCls }}">
                                    {{ $cat->container_category_code }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="fw-semibold text-body fs-xs">{{ $cat->container_category_name }}</span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary text-uppercase">
                                    {{ $cat->container_category_type ?: 'general' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 fs-xs text-body-secondary max-w-md">
                                {{ $cat->description ?: '-' }}
                            </td>
                            <td class="py-3 px-3 text-nowrap text-center font-monospace fs-xs text-body-secondary">
                                {{ (int) $cat->sort_order }}
                            </td>
                            <td class="py-3 px-3 text-nowrap text-center">
                                @if($cat->is_active)
                                    <span class="px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success">Aktif</span>
                                @else
                                    <span class="px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-nowrap text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <button type="button" onclick='openCategoryModal(@json($cat))'
                                        class="p-2 text-warning rounded-3 cursor-pointer" title="Edit Kategori">
                                        <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                    </button>
                                    <form action="{{ route('customer.container_category_destroy', $cat->container_category_id) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $cat->container_category_name }}?')" class="d-inline">
                                        @csrf
                                        <button type="submit" class="p-2 text-danger rounded-3 cursor-pointer" title="Hapus Kategori">
                                            <i class="fa-solid fa-trash-can fs-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-3 text-center text-body-secondary">
                                <i class="fa-solid fa-tags fs-3 mb-2 d-block text-light"></i>
                                <span class="fs-sm fw-semibold text-body-secondary d-block">Belum ada kategori kontainer untuk customer ini</span>
                                <span class="fs-xs text-body-secondary">Klik tombol "Tambah Kategori" untuk menambahkan data.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Kategori -->
<div id="categoryModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center" onclick="if(event.target === this) closeCategoryModal()">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-lg w-100 overflow-hidden">
        <div class="bg-gradient-indigo px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <h3 id="cat-modal-title" class="fw-bold fs-6">Tambah Kategori Container</h3>
            <button type="button" onclick="closeCategoryModal()" class="text-white p-2 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="category-form" action="{{ route('customer.container_category_store') }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kode Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="container_category_code" id="cat-code" required placeholder="Contoh: LOCAL"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="container_category_name" id="cat-name" required placeholder="Contoh: Local"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Tipe</label>
                    <select name="container_category_type" id="cat-type" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm cursor-pointer">
                        <option value="general">General</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Warna Badge</label>
                    <select name="color" id="cat-color" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm cursor-pointer">
                        <option value="blue">Blue</option>
                        <option value="emerald">Emerald</option>
                        <option value="indigo">Indigo</option>
                        <option value="amber">Amber</option>
                        <option value="rose">Rose</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Urutan (Sort Order)</label>
                    <input type="number" name="sort_order" id="cat-sort" min="0" value="1"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm">
                </div>
                <div class="d-flex align-items-center pt-3">
                    <label class="d-inline-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary cursor-pointer">
                        <input type="checkbox" name="is_active" id="cat-active" value="1" checked class="border w-4 h-4 rounded-2 border-secondary-subtle text-indigo">
                        <span>Aktif</span>
                    </label>
                </div>
                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Deskripsi</label>
                    <textarea name="description" id="cat-desc" rows="3" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm"></textarea>
                </div>
            </div>
            <div class="pt-3 border-top border-secondary-subtle d-flex justify-content-end gap-2">
                <button type="button" onclick="closeCategoryModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">Batal</button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCategoryModal(data = null) {
    const form = document.getElementById('category-form');
    const title = document.getElementById('cat-modal-title');
    if (data) {
        form.action = `/customer/container-categories/${data.container_category_id}/update`;
        title.innerText = 'Edit Kategori Container';
        document.getElementById('cat-code').value = data.container_category_code || '';
        document.getElementById('cat-name').value = data.container_category_name || '';
        document.getElementById('cat-type').value = data.container_category_type || 'general';
        document.getElementById('cat-color').value = data.color || 'blue';
        document.getElementById('cat-sort').value = data.sort_order ?? 1;
        document.getElementById('cat-desc').value = data.description || '';
        document.getElementById('cat-active').checked = Boolean(data.is_active);
    } else {
        form.action = `{{ route('customer.container_category_store') }}`;
        title.innerText = 'Tambah Kategori Container';
        form.reset();
        document.getElementById('cat-sort').value = 1;
        document.getElementById('cat-active').checked = true;
    }
    document.getElementById('categoryModal')?.classList.remove('d-none');
}

function closeCategoryModal() {
    document.getElementById('categoryModal')?.classList.add('d-none');
}
</script>
@endsection
