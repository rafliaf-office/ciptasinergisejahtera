@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- Flash Messages -->
    <!-- 1. Header Page Title & Action -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-rose d-flex align-items-center justify-content-center text-white shadow shadow-rose-100">
                <i class="fa-solid fa-money-bill-transfer fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Biaya & Beban Operasional</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-rose text-danger border border-danger-subtle">
                        {{ count($expenses) }} Catatan Beban
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Pencatatan pengeluaran riil operasional depo: BBM solar, servis alat berat, upah buruh TKBM & listrik.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="openExpenseModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Catat Pengeluaran Baru</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.profit_loss') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-body-secondary bg-body-tertiary border border-secondary-subtle rounded-3 shadow-sm">
                <i class="fa-solid fa-chart-pie text-body-secondary"></i>
                <span>Lihat Laporan Laba Rugi</span>
            </button>
        </div>
    </div>

    <!-- 2. KPI Total Pengeluaran -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Total Beban Operasional</span>
            <div class="fs-3 fw-bold text-danger mt-2">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
            <p class="fs-xs text-body-secondary mt-1">Akumulasi seluruh beban pengeluaran periode ini</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Komponen Beban Terbesar</span>
            <div class="fs-6 fw-bold text-body mt-2">Solar & Bahan Bakar Alat Berat</div>
            <p class="fs-xs text-danger fw-semibold mt-1">Konsumsi Reach Stacker & Forklift</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Audit & Dokumentasi</span>
            <div class="fs-6 fw-bold text-indigo mt-2">Kwitansi & PO Terverifikasi</div>
            <p class="fs-xs text-body-secondary mt-1">Digunakan untuk sinkronisasi laporan laba rugi</p>
        </div>
    </div>

    <!-- 3. Tabel Daftar Beban Pengeluaran -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body-tertiary">
            <form method="GET" action="{{ route('super.finance.expenses') }}" class="d-flex align-items-center gap-2">
                <select name="category" onchange="this.form.submit()" class="bg-body border border-secondary-subtle fs-xs fw-medium rounded-3 px-3 py-2 text-body-secondary min-w-[220px]">
                    <option value="all">📑 Semua Kategori Beban</option>
                    <option value="Bahan Bakar & Solar Alat Berat" {{ $categoryFilter === 'Bahan Bakar & Solar Alat Berat' ? 'selected' : '' }}>Bahan Bakar & Solar</option>
                    <option value="Perawatan & Sparepart Reach Stacker" {{ $categoryFilter === 'Perawatan & Sparepart Reach Stacker' ? 'selected' : '' }}>Perawatan Alat Berat</option>
                    <option value="Upah Buruh & Tenaga Kerja Bongkar Muat (TKBM)" {{ $categoryFilter === 'Upah Buruh & Tenaga Kerja Bongkar Muat (TKBM)' ? 'selected' : '' }}>Upah TKBM</option>
                    <option value="Listrik PLN & Genset Reefer Plug" {{ $categoryFilter === 'Listrik PLN & Genset Reefer Plug' ? 'selected' : '' }}>Listrik PLN & Reefer</option>
                    <option value="Operasional & Kebersihan Yard" {{ $categoryFilter === 'Operasional & Kebersihan Yard' ? 'selected' : '' }}>Kebersihan & K3 Yard</option>
                </select>
                @if($categoryFilter !== 'all')
                <a href="{{ route('super.finance.expenses') }}" class="fs-xs text-danger fw-semibold">Reset</a>
                @endif
            </form>

            <span class="fs-xs text-body-secondary">Menampilkan <strong>{{ count($expenses) }}</strong> bukti transaksi pengeluaran</span>
        </div>

        <div class="table-responsive">
            <table class="w-100 text-start border-collapse text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">No. Transaksi</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Kategori Beban</th>
                        <th class="py-3 px-3">Keterangan / Deskripsi</th>
                        <th class="py-3 px-3">Metode Bayar</th>
                        <th class="py-3 px-3">PIC Lapangan</th>
                        <th class="py-3 px-3 text-end">Nominal (IDR)</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fs-xs">
                    @forelse($expenses as $exp)
                    <tr class="">
                        <td class="py-3 px-3 font-monospace fw-bold text-body">
                            {{ $exp['transaction_number'] }}
                        </td>
                        <td class="py-3 px-3 text-body-secondary">
                            {{ date('d/m/Y', strtotime($exp['transaction_date'])) }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-2xs fw-semibold surface-soft-rose text-danger border border-danger-subtle">
                                {{ $exp['category'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-body max-w-xs">
                            <span class="fw-medium d-block">{{ $exp['description'] }}</span>
                            <span class="fs-2xs text-body-secondary">Ref: {{ $exp['reference_number'] }}</span>
                        </td>
                        <td class="py-3 px-3 text-body-secondary">
                            {{ $exp['payment_method'] }}
                        </td>
                        <td class="py-3 px-3 text-body-secondary fw-medium">
                            {{ $exp['pic_name'] }}
                        </td>
                        <td class="py-3 px-3 text-end fw-bold text-danger fs-sm">
                            Rp {{ number_format($exp['amount'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <form method="POST" action="{{ route('super.finance.expense_destroy', $exp['id']) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan pengeluaran ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-body-secondary rounded-3 cursor-pointer" title="Hapus Pengeluaran">
                                    <i class="fa-solid fa-trash fs-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-3 text-center text-body-secondary">Belum ada catatan pengeluaran operasional.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL CATAT PENGELUARAN BARU -->
<div id="expenseModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-lg w-100 p-3 shadow-lg animate-in fade-in zoom-in-95">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-2">
                <div class="w-9 h-9 rounded-3 surface-soft-rose text-danger d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-receipt fs-6"></i>
                </div>
                <div>
                    <h3 class="fs-sm fw-bold text-body">Catat Pengeluaran Operasional</h3>
                    <p class="fs-2xs text-body-secondary">Pencatatan biaya solar, servis, upah, dll.</p>
                </div>
            </div>
            <button type="button" onclick="closeExpenseModal()" class="text-body-secondary">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('super.finance.expense_store') }}" class="bs-stack-3 fs-xs">
            @csrf
            <div>
                <label class="d-block fw-semibold text-body-secondary mb-1">Kategori Pengeluaran <span class="text-danger">*</span></label>
                <select name="category" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-medium">
                    <option value="Bahan Bakar & Solar Alat Berat">Bahan Bakar & Solar Alat Berat</option>
                    <option value="Perawatan & Sparepart Reach Stacker">Perawatan & Sparepart Alat Berat</option>
                    <option value="Upah Buruh & Tenaga Kerja Bongkar Muat (TKBM)">Upah Buruh & Tenaga Kerja (TKBM)</option>
                    <option value="Listrik PLN & Genset Reefer Plug">Listrik PLN & Genset Reefer Plug</option>
                    <option value="Operasional & Kebersihan Yard">Kebersihan, K3 & APD Lapangan</option>
                    <option value="Operasional Kantor & Administrasi">Operasional Kantor & Administrasi</option>
                    <option value="Pajak, Retribusi & Asuransi">Pajak, Retribusi & Asuransi</option>
                </select>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Nominal Biaya (IDR) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" min="1" step="any" placeholder="Contoh: 15000000" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fw-bold text-danger">
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2">
                </div>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2">
                        <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                        <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                        <option value="Cash / Kasir Depo">Cash / Kasir Depo</option>
                        <option value="Giro / Cek">Giro / Cek</option>
                    </select>
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Nomor Referensi / PO</label>
                    <input type="text" name="reference_number" placeholder="Contoh: PO-BBM-0982" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2">
                </div>
            </div>

            <div>
                <label class="d-block fw-semibold text-body-secondary mb-1">Deskripsi / Rincian Beban <span class="text-danger">*</span></label>
                <textarea name="description" rows="2" required placeholder="Jelaskan peruntukan pengeluaran ini..." class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2"></textarea>
            </div>

            <div class="pt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                <button type="button" onclick="closeExpenseModal()" class="px-3 py-2 fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-3 py-2 fw-semibold text-white bg-danger rounded-3 shadow-sm cursor-pointer">
                    Simpan Pengeluaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openExpenseModal() {
        document.getElementById('expenseModal').classList.remove('d-none');
    }
    function closeExpenseModal() {
        document.getElementById('expenseModal').classList.add('d-none');
    }
</script>
@endsection
