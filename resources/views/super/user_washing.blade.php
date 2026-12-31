@extends('layouts.super-main')
@section('title', $title ?? 'Daftar Team Washing | Super Admin - Cipta Sinergi Sejahtera')

@section('super_content')
<div class="bs-stack-4 pb-3">

    {{-- Header Section --}}
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-4 bg-gradient-cyan text-white d-flex align-items-center justify-content-center shadow shadow-cyan-500/20 flex-shrink-0">
                <i class="fa-solid fa-soap fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-uppercase text-indigo mb-1">
                    <span>Pengguna</span>
                    <span class="w-1 h-1 rounded-pill bg-body-secondary"></span>
                    <span class="text-body-secondary fw-normal">Tabel user_washing</span>
                </div>
                <h1 class="fs-3 fw-bold text-body">Daftar Team Washing</h1>
                <p class="fs-xs text-body-secondary mt-1">Kelola daftar pengguna yang tergabung dalam tim pencucian (washing) kontainer di depo.</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="button" onclick="openCreateWashingModal()" class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fs-sm fw-semibold text-white btn-indigo rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Team Washing</span>
            </button>
        </div>
    </div>

    {{-- Flash Alerts --}}
    @if(isset($errors) && $errors->any())
    <div class="p-3 rounded-3 surface-soft-rose border border-danger-subtle text-danger shadow-sm animate-in fade-in">
        <div class="d-flex align-items-start gap-3">
            <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center fw-bold flex-shrink-0 mt-1">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold fs-sm text-danger">Validasi Gagal:</h4>
                <ul class="fs-xs text-danger mt-1 bs-stack-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-danger p-2 rounded-3 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- KPI Summary Cards --}}
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">Total Team Washing</span>
                <div class="w-9 h-9 rounded-3 surface-soft-cyan text-info d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
            </div>
            <p class="fs-3 fw-bold text-body">{{ $stats['total'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Personel terdaftar di `user_washing`</p>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">Akun Aktif</span>
                <div class="w-9 h-9 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
            <p class="fs-3 fw-bold text-success">{{ $stats['active'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Siap ditugaskan washing</p>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">Akun Non-Aktif</span>
                <div class="w-9 h-9 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-user-clock"></i>
                </div>
            </div>
            <p class="fs-3 fw-bold text-warning">{{ $stats['inactive'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Status inactive / banned</p>
        </div>

        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fs-xs fw-bold text-uppercase text-body-secondary">Kandidat Tersedia</span>
                <div class="w-9 h-9 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>
            <p class="fs-3 fw-bold text-indigo">{{ $stats['available_users'] ?? 0 }}</p>
            <p class="fs-xs text-body-secondary mt-1">Pengguna belum masuk tim washing</p>
        </div>
    </div>

    {{-- Filter & Data Table Card --}}
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="p-3 p-sm-4 border-bottom border-secondary-subtle d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
            <form method="GET" action="{{ route('super.user_washing') }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                <div class="position-relative flex-grow-1 min-w-[220px] max-w-sm">
                    <i class="fa-solid fa-magnifying-glass position-absolute left-3.5 top-1/2 fs-xs text-body-secondary"></i>
                    <input autocomplete="off"
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari nama, email, ID, atau role..."
                        class="w-100 ps-3 pe-3 py-2 fs-xs fw-medium bg-body border border-secondary-subtle rounded-3 text-body"
                    >
                </div>

                <select name="status" onchange="this.form.submit()" class="px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body-secondary cursor-pointer">
                    <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="active" {{ ($statusFilter ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ ($statusFilter ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="banned" {{ ($statusFilter ?? '') === 'banned' ? 'selected' : '' }}>Banned</option>
                </select>

                <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 cursor-pointer">
                    Filter
                </button>

                @if(($search ?? '') !== '' || ($statusFilter ?? 'all') !== 'all')
                    <button type="button" data-href="{{ route('super.user_washing') }}" class="border-0 px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                        Reset
                    </button>
                @endif
            </form>

            <div class="fs-xs fw-semibold text-body-secondary">
                Menampilkan <span class="text-body fw-bold">{{ $washingMembers->count() }}</span> data
            </div>
        </div>

        <div class="table-responsive">
            <table class="w-100 bs-divide-y fs-xs text-nowrap">
                <thead class="bg-body-tertiary">
                    <tr>
                        <th class="py-3 ps-3 pe-3 text-start fw-bold text-uppercase text-body-secondary w-16">ID</th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Nama Anggota</th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Email</th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Role / Level</th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Status</th>
                        <th class="px-3 py-3 text-start fw-bold text-uppercase text-body-secondary">Ditambahkan</th>
                        <th class="py-3 ps-3 pe-3 text-end fw-bold text-uppercase text-body-secondary w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y bg-body">
                    @forelse($washingMembers as $item)
                        @php
                            $u = $item->user;
                            $uName = $u?->name ?? ('User #' . $item->user_id);
                            $uEmail = $u?->email ?? '-';
                            $uStatus = strtolower((string) ($u?->status ?? 'active'));
                            $uRole = $u?->getRoleNames()?->first() ?? 'User';
                            $initials = collect(explode(' ', $uName))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'TW';

                            $statusBadge = match ($uStatus) {
                                'active' => 'border surface-soft-emerald text-success border-success-subtle',
                                'banned' => 'border surface-soft-rose text-danger border-danger-subtle',
                                default => 'border surface-soft-amber text-warning border-warning-subtle',
                            };
                        @endphp
                        <tr class="">
                            <td class="py-3 ps-3 pe-3 font-monospace fw-bold text-body-secondary">
                                #{{ $item->user_washing_id }}
                            </td>
                            <td class="px-3 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="w-9 h-9 rounded-3 bg-gradient-cyan text-white fw-bold fs-xs d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="fw-bold text-body fs-sm">{{ $uName }}</p>
                                        <p class="fs-2xs text-body-secondary font-monospace">user_id: {{ $item->user_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-body-secondary fw-medium">
                                {{ $uEmail }}
                            </td>
                            <td class="px-3 py-3">
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                                    {{ $uRole }}
                                </span>
                            </td>
                            <td class="px-3 py-3">
                                <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill fs-2xs fw-bold border {{ $statusBadge }}">
                                    <span class="w-1.5 h-1.5 rounded-pill {{ $uStatus === 'active' ? 'bg-success text-white' : ($uStatus === 'banned' ? 'bg-danger text-white' : 'btn-amber') }}"></span>
                                    {{ ucfirst($uStatus) }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-body-secondary">
                                <div>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</div>
                                @if($item->updated_at && $item->created_at && $item->updated_at->ne($item->created_at))
                                    <div class="fs-2xs text-body-secondary">Diubah: {{ $item->updated_at->format('d/m/Y H:i') }}</div>
                                @endif
                            </td>
                            <td class="py-3 ps-3 pe-3 text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <button
                                        type="button"
                                        onclick="openEditWashingModal({{ $item->user_washing_id }}, {{ $item->user_id }}, @js($uName))"
                                        class="px-2 py-2 rounded-3 surface-soft-amber text-warning border border-warning-subtle fw-semibold fs-xs d-inline-flex align-items-center gap-1 cursor-pointer"
                                        title="Edit Anggota Team Washing"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button
                                        type="button"
                                        onclick="openDeleteWashingModal({{ $item->user_washing_id }}, @js($uName))"
                                        class="px-2 py-2 rounded-3 surface-soft-rose text-danger border border-danger-subtle fw-semibold fs-xs d-inline-flex align-items-center gap-1 cursor-pointer"
                                        title="Hapus Anggota Team Washing"
                                    >
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-3 px-3 text-center">
                                <div class="max-w-sm mx-auto bs-stack-2">
                                    <div class="w-12 h-12 mx-auto rounded-4 bg-body-tertiary text-body-secondary d-flex align-items-center justify-content-center fs-4">
                                        <i class="fa-solid fa-soap"></i>
                                    </div>
                                    <p class="fs-sm fw-bold text-body">Belum ada anggota Team Washing</p>
                                    <p class="fs-xs text-body-secondary">Klik tombol <strong>Tambah Team Washing</strong> untuk memilih pengguna ke dalam tim washing.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ============================================================== --}}
{{-- MODAL: TAMBAH TEAM WASHING                                     --}}
{{-- ============================================================== --}}
<div id="modal-create-washing" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3" onclick="if(event.target === this) closeCreateWashingModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border border-secondary-subtle overflow-hidden animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('super.user_washing_store') }}">
                @csrf
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-9 h-9 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-user-plus fs-sm"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Tambah Team Washing</h3>
                            <p class="fs-2xs text-body-secondary">Simpan pengguna ke tabel `user_washing`</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeCreateWashingModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-3 bs-stack-3">
                    <div>
                        <label for="create-washing-user-id" class="d-block fs-xs fw-bold text-body mb-2">Pilih Pengguna *</label>
                        <select id="create-washing-user-id" name="user_id" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-medium text-body cursor-pointer">
                            <option value="">-- Pilih User --</option>
                            @foreach($allUsers as $u)
                                @php $already = in_array((int)$u->user_id, $assignedUserIds, true); @endphp
                                <option value="{{ $u->user_id }}" {{ $already ? 'disabled' : '' }}>
                                    {{ $u->name }} ({{ $u->email }}){{ $already ? ' - Sudah terdaftar' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="fs-2xs text-body-secondary mt-2">Hanya pengguna yang belum masuk Team Washing yang dapat dipilih.</p>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeCreateWashingModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fs-xs fw-bold shadow-sm cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================== --}}
{{-- MODAL: EDIT TEAM WASHING                                       --}}
{{-- ============================================================== --}}
<div id="modal-edit-washing" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3" onclick="if(event.target === this) closeEditWashingModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border border-secondary-subtle overflow-hidden animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
            <form id="form-edit-washing" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="px-3 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-9 h-9 rounded-3 btn-amber text-white d-flex align-items-center justify-content-center shadow-sm">
                            <i class="fa-solid fa-pen-to-square fs-sm"></i>
                        </div>
                        <div>
                            <h3 class="fs-6 fw-bold text-body">Edit Team Washing</h3>
                            <p id="edit-washing-subtitle" class="fs-2xs text-body-secondary">Perbarui data anggota Team Washing</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeEditWashingModal()" class="w-8 h-8 rounded-3 text-body-secondary d-flex align-items-center justify-content-center cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-3 bs-stack-3">
                    <div>
                        <label for="edit-washing-user-id" class="d-block fs-xs fw-bold text-body mb-2">Pilih Pengguna *</label>
                        <select id="edit-washing-user-id" name="user_id" required class="w-100 px-3 py-2 bg-body border border-secondary-subtle rounded-3 fs-sm fw-medium text-body cursor-pointer">
                            <option value="">-- Pilih User --</option>
                            @foreach($allUsers as $u)
                                @php $already = in_array((int)$u->user_id, $assignedUserIds, true); @endphp
                                <option value="{{ $u->user_id }}" data-assigned="{{ $already ? '1' : '0' }}">
                                    {{ $u->name }} ({{ $u->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeEditWashingModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 btn-amber text-white fs-xs fw-bold shadow-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================== --}}
{{-- MODAL: HAPUS TEAM WASHING                                      --}}
{{-- ============================================================== --}}
<div id="modal-delete-washing" class="position-fixed inset-0 z-top d-none overflow-y-auto app-modal-backdrop backdrop-blur-xs p-3" onclick="if(event.target === this) closeDeleteWashingModal()">
    <div class="d-flex min-vh-100 align-items-center justify-content-center">
        <div class="position-relative bg-body rounded-4 max-w-md w-100 shadow-lg border border-secondary-subtle overflow-hidden animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
            <form id="form-delete-washing" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="p-3 text-center bs-stack-3">
                    <div class="w-12 h-12 mx-auto rounded-4 surface-soft-rose border border-danger-subtle text-danger d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <h3 class="fs-5 fw-bold text-body">Hapus Anggota Team Washing?</h3>
                    <p class="fs-xs text-body-secondary">
                        Anda akan menghapus <strong id="delete-washing-name" class="text-body">anggota ini</strong> dari daftar Team Washing (`user_washing`). Akun pengguna utama tidak ikut terhapus.
                    </p>
                </div>
                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                    <button type="button" onclick="closeDeleteWashingModal()" class="px-3 py-2 rounded-3 bg-body border border-secondary-subtle fs-xs fw-semibold text-body-secondary cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 bg-danger text-white fs-xs fw-bold shadow-sm cursor-pointer">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const washingUpdateBaseUrl = @json(url('/super/user/washing'));

    function openCreateWashingModal() {
        document.getElementById('modal-create-washing')?.classList.remove('d-none');
    }
    function closeCreateWashingModal() {
        document.getElementById('modal-create-washing')?.classList.add('d-none');
    }

    function openEditWashingModal(washingId, userId, userName) {
        const form = document.getElementById('form-edit-washing');
        const select = document.getElementById('edit-washing-user-id');
        const subtitle = document.getElementById('edit-washing-subtitle');

        if (form) form.action = washingUpdateBaseUrl + '/' + encodeURIComponent(washingId);
        if (subtitle) subtitle.innerText = 'ID #' + washingId + ' • ' + (userName || '');
        if (select) {
            Array.from(select.options).forEach((opt) => {
                if (!opt.value) return;
                const isSelf = String(opt.value) === String(userId);
                const isAssigned = opt.getAttribute('data-assigned') === '1';
                opt.disabled = isAssigned && !isSelf;
            });
            select.value = String(userId);
        }

        document.getElementById('modal-edit-washing')?.classList.remove('d-none');
    }
    function closeEditWashingModal() {
        document.getElementById('modal-edit-washing')?.classList.add('d-none');
    }

    function openDeleteWashingModal(washingId, userName) {
        const form = document.getElementById('form-delete-washing');
        const nameEl = document.getElementById('delete-washing-name');
        if (form) form.action = washingUpdateBaseUrl + '/' + encodeURIComponent(washingId);
        if (nameEl) nameEl.innerText = (userName || 'User') + ' (#' + washingId + ')';
        document.getElementById('modal-delete-washing')?.classList.remove('d-none');
    }
    function closeDeleteWashingModal() {
        document.getElementById('modal-delete-washing')?.classList.add('d-none');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCreateWashingModal();
            closeEditWashingModal();
            closeDeleteWashingModal();
        }
    });
</script>
@endsection
