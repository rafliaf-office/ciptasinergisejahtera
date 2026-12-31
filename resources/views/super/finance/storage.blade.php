@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header Page Title & Summary -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-blue-100">
                <i class="fa-solid fa-boxes-stacked fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="fs-3 fw-bold text-body">Tagihan Storage Kontainer (Yard)</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-cyan text-primary border border-info-subtle">
                        {{ count($storageRows) }} Kontainer Tertagih
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Perhitungan otomatis tarif penumpukan harian dikurangi masa bebas (Free Storage Days).</p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="openStorageCalcModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-primary surface-soft-cyan border border-info-subtle rounded-3 shadow-sm cursor-pointer">
                <i class="fa-solid fa-calculator text-primary"></i>
                <span>Kalkulator Simulasi Storage</span>
            </button>
            <button type="button" data-href="{{ route('super.finance.invoices') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm">
                <i class="fa-solid fa-file-invoice fs-xs"></i>
                <span>Lihat Semua Invoice</span>
            </button>
        </div>
    </div>

    <!-- 2. KPI Summary Cards -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Potensi Pendapatan Storage</span>
            <div class="fs-3 fw-bold text-body mt-2">Rp {{ number_format($totalStorageUnbilled, 0, ',', '.') }}</div>
            <p class="fs-xs text-primary fw-semibold mt-1">Estimasi akumulasi penumpukan belum ditagih</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Standar Free Days Depo</span>
            <div class="fs-3 fw-bold text-indigo mt-2">5 - 7 Hari</div>
            <p class="fs-xs text-body-secondary mt-1">Masa bebas penumpukan sesuai kontrak pelanggan</p>
        </div>

        <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
            <span class="fs-xs fw-bold text-body-secondary text-uppercase">Tarif Dasar Storage Harian</span>
            <div class="fs-xs fw-medium text-body-secondary mt-2 bs-stack-1">
                <div class="d-flex justify-content-between"><span>20ft GP:</span> <strong class="text-body">Rp 25.000 / hari</strong></div>
                <div class="d-flex justify-content-between"><span>40ft HC:</span> <strong class="text-body">Rp 45.000 / hari</strong></div>
                <div class="d-flex justify-content-between"><span>40ft Reefer:</span> <strong class="text-body">Rp 75.000 / hari</strong></div>
            </div>
        </div>
    </div>

    <!-- 3. Filter & Master Table Storage Billing -->
    <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
        <div class="p-3 border-bottom border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3 bg-body-tertiary">
            <form method="GET" action="{{ route('super.finance.storage') }}" class="d-flex align-items-center gap-2">
                <select name="customer" onchange="this.form.submit()" class="bg-body border border-secondary-subtle fs-xs fw-medium rounded-3 px-3 py-2 text-body-secondary min-w-[200px]">
                    <option value="all">🏢 Semua Pelanggan</option>
                    @foreach($customers as $c)
                        <option value="{{ $c['name'] }}" {{ $selectedCustomer === $c['name'] ? 'selected' : '' }}>{{ $c['name'] }}</option>
                    @endforeach
                </select>
                @if($selectedCustomer !== 'all')
                <a href="{{ route('super.finance.storage') }}" class="fs-xs text-danger fw-semibold">Reset</a>
                @endif
            </form>

            <span class="fs-xs text-body-secondary">Menampilkan <strong>{{ count($storageRows) }}</strong> kontainer aktif di lapangan</span>
        </div>

        <div class="table-responsive">
            <table class="w-100 text-start border-collapse text-nowrap">
                <thead>
                    <tr class="bg-body-tertiary border-bottom border-secondary-subtle fs-2xs fw-bold text-body-secondary text-uppercase">
                        <th class="py-3 px-3">No. Kontainer</th>
                        <th class="py-3 px-3">Pelanggan</th>
                        <th class="py-3 px-3">Size & Lokasi</th>
                        <th class="py-3 px-3">Tgl In / Out</th>
                        <th class="py-3 px-3 text-center">Total Inap</th>
                        <th class="py-3 px-3 text-center">Free Days</th>
                        <th class="py-3 px-3 text-center">Hari Tagih</th>
                        <th class="py-3 px-3 text-end">Tarif / Hari</th>
                        <th class="py-3 px-3 text-end">Total Tagihan (IDR)</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bs-divide-y fs-xs">
                    @forelse($storageRows as $row)
                    <tr class="">
                        <td class="py-3 px-3 fw-bold text-body">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-cube text-primary"></i>
                                <span>{{ $row['container_number'] }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-3 fw-medium text-body">
                            {{ $row['customer_name'] }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary">
                                {{ $row['size'] }}
                            </span>
                            <span class="fs-2xs text-body-secondary d-block mt-1">{{ $row['yard_slot'] }}</span>
                        </td>
                        <td class="py-3 px-3 text-body-secondary">
                            <div>In: {{ date('d/m/Y', strtotime($row['date_in'])) }}</div>
                            <div class="fs-2xs text-body-secondary">Out: {{ date('d/m/Y', strtotime($row['date_out'])) }}</div>
                        </td>
                        <td class="py-3 px-3 text-center fw-semibold text-body-secondary">
                            {{ $row['total_days'] }} Hari
                        </td>
                        <td class="py-3 px-3 text-center text-success fw-bold">
                            {{ $row['free_days'] }} Hari
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-bold surface-soft-indigo text-indigo border border-primary-subtle">
                                {{ $row['billable_days'] }} Hari
                            </span>
                        </td>
                        <td class="py-3 px-3 text-end text-body-secondary">
                            Rp {{ number_format($row['daily_rate'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-end fw-bold text-body fs-sm">
                            Rp {{ number_format($row['total_fee'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <button type="button" onclick="generateInvoiceFromStorage({{ json_encode($row) }})" class="d-inline-flex align-items-center gap-2 px-2 py-1 fs-xs fw-semibold text-indigo surface-soft-indigo rounded-3 cursor-pointer" title="Buat Invoice dari Baris Ini">
                                <i class="fa-solid fa-file-invoice fs-xs"></i>
                                <span>Tagihkan</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="py-3 text-center text-body-secondary">Tidak ada data penumpukan kontainer ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL SIMULASI KALKULATOR STORAGE -->
<div id="storageCalcModal" class="position-fixed inset-0 z-50 d-flex align-items-center justify-content-center app-modal-backdrop p-3 d-none backdrop-blur-xs">
    <div class="bg-body rounded-4 max-w-md w-100 p-3 shadow-lg animate-in fade-in zoom-in-95">
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary-subtle mb-3">
            <div class="d-flex align-items-center gap-2">
                <div class="w-9 h-9 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-calculator fs-6"></i>
                </div>
                <div>
                    <h3 class="fs-sm fw-bold text-body">Simulasi Hitung Storage</h3>
                    <p class="fs-2xs text-body-secondary">Kalkulator tarif penumpukan harian</p>
                </div>
            </div>
            <button type="button" onclick="closeStorageCalcModal()" class="text-body-secondary">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="bs-stack-3 fs-xs">
            <div>
                <label class="d-block fw-semibold text-body-secondary mb-1">Ukuran / Jenis Kontainer</label>
                <select id="calcSize" onchange="updateCalcRate()" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 fw-medium">
                    <option value="25000">20ft GP (Rp 25.000 / hari)</option>
                    <option value="45000" selected>40ft HC (Rp 45.000 / hari)</option>
                    <option value="55000">45ft High Cube (Rp 55.000 / hari)</option>
                    <option value="75000">40ft Reefer Pit (Rp 75.000 / hari)</option>
                </select>
            </div>

            <div class="d-grid bs-cols-2 gap-3">
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Total Hari Inap</label>
                    <input type="number" id="calcTotalDays" value="15" min="1" oninput="runStorageCalc()" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 text-center fw-bold">
                </div>
                <div>
                    <label class="d-block fw-semibold text-body-secondary mb-1">Masa Bebas (Free Days)</label>
                    <input type="number" id="calcFreeDays" value="7" min="0" oninput="runStorageCalc()" class="w-100 bg-body-tertiary border border-secondary-subtle rounded-3 px-3 py-2 text-center fw-bold text-success">
                </div>
            </div>

            <div class="p-3 rounded-3 surface-soft-indigo border border-primary-subtle bs-stack-2">
                <div class="d-flex justify-content-between text-body-secondary">
                    <span>Hari Kena Tagihan:</span>
                    <strong id="calcBillableDays" class="text-indigo fw-bold">8 Hari</strong>
                </div>
                <div class="d-flex justify-content-between text-body-secondary">
                    <span>Tarif per Hari:</span>
                    <strong id="calcDailyRateStr" class="text-body fw-bold">Rp 45.000</strong>
                </div>
                <div class="d-flex justify-content-between fs-sm fw-bold text-body pt-2 border-top border-primary-subtle">
                    <span>Total Estimasi Biaya:</span>
                    <strong id="calcTotalFeeStr" class="fs-6 text-indigo">Rp 360.000</strong>
                </div>
            </div>

            <button type="button" onclick="closeStorageCalcModal()" class="w-100 py-2 bg-dark text-white fw-semibold rounded-3 cursor-pointer">
                Tutup Simulasi
            </button>
        </div>
    </div>
</div>

<script>
    function openStorageCalcModal() {
        document.getElementById('storageCalcModal').classList.remove('d-none');
        runStorageCalc();
    }
    function closeStorageCalcModal() {
        document.getElementById('storageCalcModal').classList.add('d-none');
    }

    function updateCalcRate() {
        runStorageCalc();
    }

    function runStorageCalc() {
        const rate = parseFloat(document.getElementById('calcSize')?.value) || 0;
        const total = parseFloat(document.getElementById('calcTotalDays')?.value) || 0;
        const free = parseFloat(document.getElementById('calcFreeDays')?.value) || 0;
        const billable = Math.max(0, total - free);
        const fee = billable * rate;

        document.getElementById('calcBillableDays').textContent = billable + ' Hari';
        document.getElementById('calcDailyRateStr').textContent = 'Rp ' + Number(rate).toLocaleString('id-ID');
        document.getElementById('calcTotalFeeStr').textContent = 'Rp ' + Number(fee).toLocaleString('id-ID');
    }

    function generateInvoiceFromStorage(row) {
        window.location.href = "{{ route('super.finance.invoices') }}";
    }
</script>
@endsection
