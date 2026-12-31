@extends('layouts.customer-main')
@section('title', $title)

@section('customer_content')
<div class="bs-stack-4 w-100">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="w-11 h-11 rounded-3 surface-soft-cyan border border-info-subtle d-flex align-items-center justify-content-center text-primary shadow-sm flex-shrink-0">
                <i class="fa-solid fa-award fs-5"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Master Grade Container</h1>
                    @if(!empty($customer))
                        <span class="px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                            {{ $customer->short_name ?: $customer->name }} (ID #{{ $customer->customer_id }})
                        </span>
                    @endif
                </div>
                <p class="fs-sm text-body-secondary mt-1">Data grade kelayakan kontainer dari tabel <code>container_grade</code> khusus untuk perusahaan Anda.</p>
            </div>
        </div>
        @if(!empty($customer))
            <button type="button" onclick="openGradeModal()"
                class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white bg-primary rounded-3 shadow-sm cursor-pointer flex-shrink-0">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Grade</span>
            </button>
        @endif
    </div>

    <!-- Table Card -->
    <div class="bg-body rounded-3 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fs-sm fw-bold text-body">Daftar Grade Container</h2>
                <span class="px-2 py-1 fs-xs rounded-pill surface-soft-cyan text-primary fw-semibold font-monospace">{{ $grades->count() }}</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="w-100 bs-divide-y fs-sm text-nowrap">
                <thead class="bg-body-tertiary fs-xs fw-bold text-body-secondary text-uppercase">
                    <tr>
                        <th class="py-3 px-3 text-center w-12">No</th>
                        <th class="py-3 px-3 text-start">Kode Grade</th>
                        <th class="py-3 px-3 text-start">Nama Grade</th>
                        <th class="py-3 px-3 text-start">Kriteria</th>
                        <th class="py-3 px-3 text-start">Deskripsi</th>
                        <th class="py-3 px-3 text-center">Jumlah Box</th>
                        <th class="py-3 px-3 text-center">Urutan</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y bg-body">
                    @forelse($grades as $idx => $gr)
                        @php
                            $colorMap = [
                                'emerald' => 'border surface-soft-emerald text-success border-success-subtle',
                                'blue' => 'border surface-soft-cyan text-primary border-info-subtle',
                                'amber' => 'border surface-soft-amber text-warning border-warning-subtle',
                                'rose' => 'border surface-soft-rose text-danger border-danger-subtle',
                                'indigo' => 'border surface-soft-indigo text-indigo border-primary-subtle',
                            ];
                            $badgeCls = $colorMap[$gr->badge_color ?? 'blue'] ?? $colorMap['blue'];
                        @endphp
                        <tr class="">
                            <td class="py-3 px-3 text-center fs-xs fw-semibold text-body-secondary">{{ $idx + 1 }}</td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="px-2 py-1 rounded-pill fs-xs fw-bold font-monospace border {{ $badgeCls }}">
                                    {{ $gr->container_grade_code }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-nowrap">
                                <span class="fw-semibold text-body fs-xs">{{ $gr->container_grade_name }}</span>
                            </td>
                            <td class="py-3 px-3 fs-xs text-body-secondary max-w-xs">
                                {{ $gr->criteria ?: '-' }}
                            </td>
                            <td class="py-3 px-3 fs-xs text-body-secondary max-w-xs">
                                {{ $gr->description ?: '-' }}
                            </td>
                            <td class="py-3 px-3 text-nowrap text-center">
                                <a href="{{ route('customer.container_grade_show', $gr->container_grade_id) }}"
                                    class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold font-monospace surface-soft-indigo text-indigo border border-primary-subtle">
                                    {{ (int) ($gradeContainerCounts[$gr->container_grade_id] ?? 0) }} Unit
                                </a>
                            </td>
                            <td class="py-3 px-3 text-nowrap text-center font-monospace fs-xs text-body-secondary">
                                {{ (int) $gr->sort_order }}
                            </td>
                            <td class="py-3 px-3 text-nowrap text-center">
                                @if($gr->is_active)
                                    <span class="px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-emerald text-success">Aktif</span>
                                @else
                                    <span class="px-2 py-1 rounded-pill fs-xs fw-semibold bg-body-tertiary text-body-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-nowrap text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('customer.container_grade_show', $gr->container_grade_id) }}"
                                        class="p-2 text-primary rounded-3 cursor-pointer" title="Lihat Detail Container Grade">
                                        <i class="fa-solid fa-eye fs-xs"></i>
                                    </a>
                                    <button type="button" onclick='openGradeModal(@json($gr))'
                                        class="p-2 text-warning rounded-3 cursor-pointer" title="Edit Grade">
                                        <i class="fa-solid fa-pen-to-square fs-xs"></i>
                                    </button>
                                    <form action="{{ route('customer.container_grade_destroy', $gr->container_grade_id) }}" method="POST" onsubmit="return confirm('Hapus grade {{ $gr->container_grade_name }}?')" class="d-inline">
                                        @csrf
                                        <button type="submit" class="p-2 text-danger rounded-3 cursor-pointer" title="Hapus Grade">
                                            <i class="fa-solid fa-trash-can fs-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-3 text-center text-body-secondary">
                                <i class="fa-solid fa-award fs-3 mb-2 d-block text-light"></i>
                                <span class="fs-sm fw-semibold text-body-secondary d-block">Belum ada grade kontainer untuk customer ini</span>
                                <span class="fs-xs text-body-secondary">Klik tombol "Tambah Grade" untuk menambahkan data.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Grade -->
<div id="gradeModal" class="d-none position-fixed inset-0 z-50 overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center" onclick="if(event.target === this) closeGradeModal()">
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-lg max-w-lg w-100 overflow-hidden">
        <div class="bg-gradient-indigo px-3 py-3 text-white d-flex align-items-center justify-content-between">
            <h3 id="grade-modal-title" class="fw-bold fs-6">Tambah Grade Container</h3>
            <button type="button" onclick="closeGradeModal()" class="text-white p-2 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="grade-form" action="{{ route('customer.container_grade_store') }}" method="POST" class="p-3 bs-stack-3">
            @csrf
            <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kode Grade <span class="text-danger">*</span></label>
                    <input type="text" name="container_grade_code" id="grade-code" required placeholder="Contoh: GRADE_A_PREMIUM"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm font-monospace text-uppercase">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Nama Grade <span class="text-danger">*</span></label>
                    <input type="text" name="container_grade_name" id="grade-name" required placeholder="Contoh: Grade A Premium"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm">
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Warna Badge</label>
                    <select name="badge_color" id="grade-color" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm cursor-pointer">
                        <option value="emerald">Emerald</option>
                        <option value="blue">Blue</option>
                        <option value="amber">Amber</option>
                        <option value="rose">Rose</option>
                        <option value="indigo">Indigo</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Urutan (Sort Order)</label>
                    <input type="number" name="sort_order" id="grade-sort" min="0" value="1"
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm">
                </div>
                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Kriteria Kelayakan</label>
                    <textarea name="criteria" id="grade-criteria" rows="2" placeholder="Standar kebersihan, struktur, dinding, lantai..."
                        class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm"></textarea>
                </div>
                <div class="bs-sm-col-span-2">
                    <label class="d-block fs-xs fw-bold text-body-secondary mb-1">Deskripsi</label>
                    <textarea name="description" id="grade-desc" rows="2" class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm"></textarea>
                </div>
                <div class="bs-sm-col-span-2">
                    <label class="d-inline-flex align-items-center gap-2 fs-xs fw-bold text-body-secondary cursor-pointer">
                        <input type="checkbox" name="is_active" id="grade-active" value="1" checked class="border w-4 h-4 rounded-2 border-secondary-subtle text-primary">
                        <span>Aktif</span>
                    </label>
                </div>
            </div>
            <div class="pt-3 border-top border-secondary-subtle d-flex justify-content-end gap-2">
                <button type="button" onclick="closeGradeModal()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body border border-secondary-subtle rounded-3 cursor-pointer">Batal</button>
                <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white bg-primary rounded-3 cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openGradeModal(data = null) {
    const form = document.getElementById('grade-form');
    const title = document.getElementById('grade-modal-title');
    if (data) {
        form.action = `/customer/container-grades/${data.container_grade_id}/update`;
        title.innerText = 'Edit Grade Container';
        document.getElementById('grade-code').value = data.container_grade_code || '';
        document.getElementById('grade-name').value = data.container_grade_name || '';
        document.getElementById('grade-color').value = data.badge_color || 'blue';
        document.getElementById('grade-sort').value = data.sort_order ?? 1;
        document.getElementById('grade-criteria').value = data.criteria || '';
        document.getElementById('grade-desc').value = data.description || '';
        document.getElementById('grade-active').checked = Boolean(data.is_active);
    } else {
        form.action = `{{ route('customer.container_grade_store') }}`;
        title.innerText = 'Tambah Grade Container';
        form.reset();
        document.getElementById('grade-sort').value = 1;
        document.getElementById('grade-active').checked = true;
    }
    document.getElementById('gradeModal')?.classList.remove('d-none');
}

function closeGradeModal() {
    document.getElementById('gradeModal')?.classList.add('d-none');
}
</script>
@endsection
