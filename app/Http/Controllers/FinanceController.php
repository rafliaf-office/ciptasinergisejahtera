<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\FinancialTransaction;
use App\Models\FinancialSetting;
use App\Models\Customer;
use App\Models\CustomerContract;
use App\Models\Container;
use App\Models\ContainerReceiving;
use App\Models\ContainerDelivery;
use App\Models\Tariff;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FinanceController extends Controller
{
    /**
     * Helper cek koneksi database
     */
    protected function isDatabaseConnected(): bool
    {
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Ambil Pengaturan Finansial & PPN Aktif
     */
    public function getFinanceSettings(): array
    {
        $default = [
            'ppn_rate' => 11.00,
            'ppn_active' => '1',
            'ppn_mode' => 'exclude', // 'exclude' (ditambahkan) atau 'include' (sudah termasuk)
            'pph23_rate' => 2.00,
            'pph23_active' => '0',
            'company_name' => 'PT. CIPTA SINERGI SEJAHTERA',
            'company_npwp' => '70.202.712.9-609.000',
            'company_address' => 'Jl. Prapat Kurung Selatan No. 12, Tanjung Perak, Surabaya 60165',
            'company_phone' => '(031) 329-8811 / +62 812-3456-7890',
            'company_email' => 'finance@css-depo.co.id',
            'bank_bri_acc' => '0328 - 01 - 001835 - 56 - 1',
            'bank_bri_name' => 'CIPTA SINERGI SEJAHTERA',
            'bank_bca_acc' => '829-019-8822',
            'bank_bca_name' => 'PT Cipta Sinergi Sejahtera',
            'bank_mandiri_acc' => '142-00-9928172-1',
            'bank_mandiri_name' => 'PT Cipta Sinergi Sejahtera',
            'bank_bni_acc' => '098-765-4321',
            'bank_bni_name' => 'PT Cipta Sinergi Sejahtera',
            'director_name' => 'I KADEK KERTHA LAKSANA',
            'director_title' => 'Direktur',
            'invoice_terms' => "1 Skema pembayaran dilakukan dengan metode down-payment (DP) sebesar 50%, 1 minggu/7 hari setelah barang tiba di lokasi.\n2 Pelunasan pembayaran dilakukan maksimal 1 minggu/7 hari sebelum masa sewa berakhir.\n3 Harga belum termasuk pajak sesuai dengan ketentuan yang berlaku, akan ditagihkan disaat pelunasan pembayaran.",
        ];

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_settings')) {
            try {
                $dbSettings = FinancialSetting::all()->pluck('setting_value', 'setting_key')->toArray();
                return array_merge($default, $dbSettings);
            } catch (\Throwable $e) {
                // Fallback
            }
        }

        return array_merge($default, session('finance_settings', []));
    }

    /**
     * Kategori Layanan Tagihan Depo (3 Jenis Invoice Utama: LOLO & Storage Box Container, Storage Outdoor, Storage Indoor)
     */
    public function getInvoiceCategories(): array
    {
        return [
            'lolo_storage_container' => [
                'id' => 'lolo_storage_container',
                'name' => 'LOLO & Storage Box Container',
                'description' => 'Handling Lift-On/Lift-Off & Penumpukan Yard Kontainer (20ft & 40ft)',
                'icon' => 'fa-truck-ramp-box',
                'badge_bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            ],
            'storage_outdoor' => [
                'id' => 'storage_outdoor',
                'name' => 'Storage Outdoor',
                'description' => 'Sewa Area Penumpukan Terbuka / Open Yard Kargo',
                'icon' => 'fa-sun',
                'badge_bg' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            'storage_indoor' => [
                'id' => 'storage_indoor',
                'name' => 'Storage Indoor',
                'description' => 'Sewa Ruang Gudang Tertutup / Indoor Storage',
                'icon' => 'fa-warehouse',
                'badge_bg' => 'bg-purple-50 text-purple-700 border-purple-200',
            ],
            // Alias / Backward Compatibility
            'storage_gudang' => [
                'id' => 'storage_gudang',
                'name' => 'Storage Indoor (Gudang)',
                'description' => 'Sewa Ruang Gudang Tertutup / Indoor Storage',
                'icon' => 'fa-warehouse',
                'badge_bg' => 'bg-purple-50 text-purple-700 border-purple-200',
            ],
            'storage_container' => [
                'id' => 'storage_container',
                'name' => 'Storage Box Container',
                'description' => 'Penumpukan Container Yard Depo (20ft & 40ft)',
                'icon' => 'fa-cubes-stacked',
                'badge_bg' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            'lolo_container' => [
                'id' => 'lolo_container',
                'name' => 'LOLO Container',
                'description' => 'Lift-On / Lift-Off Container (Reach Stacker)',
                'icon' => 'fa-truck-ramp-box',
                'badge_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            'custom' => [
                'id' => 'custom',
                'name' => 'Custom Rules (Paket Terpadu)',
                'description' => 'Kombinasi Layanan Berdasarkan Permintaan/Rules Pelanggan',
                'icon' => 'fa-sliders',
                'badge_bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            ],
        ];
    }

    /**
     * Default Rules General & Custom Customer
     */
    public function getDefaultInvoiceBillingRules(): array
    {
        return [
            'general' => [
                'name' => 'General Invoice Rules (Default Depo)',
                'billing_cycle' => 'monthly',
                'due_days' => 30,
                'tax_rate' => 11.0,
                'tax_mode' => 'exclude',
                'categories' => [
                    'storage_gudang' => [
                        'label' => 'Storage Gudang (Indoor)',
                        'unit' => 'm²/Bulan',
                        'default_rate' => 35000,
                        'free_days' => 0,
                        'description' => 'Sewa ruang penumpukan gudang tertutup',
                        'enabled' => true,
                    ],
                    'storage_outdoor' => [
                        'label' => 'Storage Outdoor (Open Yard)',
                        'unit' => 'm²/Bulan',
                        'default_rate' => 25000,
                        'free_days' => 0,
                        'description' => 'Sewa area terbuka / outdoor open yard',
                        'enabled' => true,
                    ],
                    'storage_container' => [
                        'label' => 'Storage Container (Depo)',
                        'unit' => 'Box/Hari',
                        'rate_20' => 27500,
                        'rate_40' => 55000,
                        'free_days' => 5,
                        'description' => 'Penumpukan kontainer di container yard depo',
                        'enabled' => true,
                    ],
                    'lolo_container' => [
                        'label' => 'LOLO Container (Lift On / Lift Off)',
                        'unit' => 'Lift/Gerakan',
                        'rate_20' => 225000,
                        'rate_40' => 350000,
                        'free_days' => 0,
                        'description' => 'Biaya handling alat berat Lift-On / Lift-Off',
                        'enabled' => true,
                    ],
                ]
            ],
            'customers' => [
                '12' => [
                    'customer_id' => 12,
                    'customer_code' => 'ICON',
                    'customer_name' => 'ICONLINE',
                    'rule_type' => 'custom',
                    'billing_cycle' => 'biweekly',
                    'period_1' => '01 - 15',
                    'period_2' => '16 - 30/31',
                    'due_days' => 14,
                    'tax_rate' => 11.0,
                    'tax_mode' => 'exclude',
                    'active_categories' => ['storage_container', 'lolo_container'],
                    'storage_container' => [
                        'rate_20' => 25000,
                        'rate_40' => 50000,
                        'free_days' => 7,
                        'unit' => 'Box/Hari',
                    ],
                    'lolo_container' => [
                        'rate_20' => 200000,
                        'rate_40' => 325000,
                        'unit' => 'Lift/Gerakan',
                    ],
                    'notes' => 'Khusus ICONLINE: Tagihan LOLO & Storage ditagihkan setiap 2 periode (01-15 dan 16-30) per bulan dengan free storage 7 hari.',
                ],
                '13' => [
                    'customer_id' => 13,
                    'customer_code' => 'SMDR',
                    'customer_name' => 'PT Samudera Indonesia',
                    'rule_type' => 'general',
                    'billing_cycle' => 'monthly',
                    'due_days' => 30,
                    'tax_rate' => 11.0,
                    'tax_mode' => 'exclude',
                    'active_categories' => ['storage_gudang', 'storage_outdoor', 'storage_container', 'lolo_container'],
                    'notes' => 'Mengikuti General Invoice Rules bulanan',
                ],
                '22' => [
                    'customer_id' => 22,
                    'customer_code' => 'BGR',
                    'customer_name' => 'BGR',
                    'rule_type' => 'general',
                    'billing_cycle' => 'monthly',
                    'due_days' => 30,
                    'tax_rate' => 11.0,
                    'tax_mode' => 'exclude',
                    'active_categories' => ['lolo_container', 'storage_container'],
                    'notes' => 'Mengikuti General Invoice Rules',
                ],
                '27' => [
                    'customer_id' => 27,
                    'customer_code' => 'ALGS',
                    'customer_name' => 'ALIGIS EXPRESS INDONESIA',
                    'rule_type' => 'general',
                    'billing_cycle' => 'monthly',
                    'due_days' => 30,
                    'tax_rate' => 11.0,
                    'tax_mode' => 'exclude',
                    'active_categories' => ['storage_outdoor', 'storage_gudang'],
                    'notes' => 'Mengikuti General Invoice Rules',
                ],
            ]
        ];
    }

    /**
     * Ambil Konfigurasi Rules Tagihan dari DB / Fallback Default
     */
    public function getInvoiceBillingRules(): array
    {
        $default = $this->getDefaultInvoiceBillingRules();

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_settings')) {
            try {
                $setting = FinancialSetting::where('setting_key', 'invoice_billing_rules')->first();
                if ($setting && !empty($setting->setting_value)) {
                    $decoded = json_decode($setting->setting_value, true);
                    if (is_array($decoded) && isset($decoded['general'])) {
                        return array_replace_recursive($default, $decoded);
                    }
                } else {
                    FinancialSetting::updateOrCreate(
                        ['setting_key' => 'invoice_billing_rules'],
                        [
                            'setting_value' => json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                            'setting_group' => 'finance',
                            'description' => 'Konfigurasi General & Custom Invoice Billing Rules untuk 4 Kategori (Storage Gudang, Outdoor, Container, LOLO)',
                        ]
                    );
                }
            } catch (\Throwable $e) {}
        }

        return $default;
    }

    /**
     * Ambil Master Data Pelanggan
     */
    public function getCustomersData()
    {
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('customer')) {
            try {
                $custs = Customer::with('user')->get();
                if ($custs->isNotEmpty()) {
                    return $custs->map(function ($c) {
                        return [
                            'id' => $c->customer_id ?? $c->id,
                            'name' => $c->name ?? ($c->user->name ?? 'Customer Depo'),
                            'code' => !empty($c->short_name) ? $c->short_name : ($c->customer_code ?? 'CUST-' . ($c->customer_id ?? $c->id)),
                            'short_name' => $c->short_name ?? '',
                            'pic_name' => $c->pic_name ?? 'PIC Operasional',
                            'phone' => $c->phone ?? '-',
                            'email' => $c->email ?? '-',
                            'address' => $c->address ?? 'Surabaya',
                        ];
                    })->toArray();
                }
            } catch (\Throwable $e) {
                // Fallback
            }
        }

        return [
            ['id' => 1, 'name' => 'PT. AMAN SAMUDERA SEJAHTERA ABADI', 'code' => 'CUST-ASSA01', 'pic_name' => 'Bambang Irawan', 'phone' => '0812-8877-6655', 'email' => 'finance@amansamudera.com', 'address' => 'Jl. Prapat Kurung No. 8, Tanjung Perak, Surabaya'],
            ['id' => 2, 'name' => 'PT Meratus Line', 'code' => 'CUST-MRTS01', 'pic_name' => 'Budi Santoso', 'phone' => '0812-3456-7890', 'email' => 'finance@meratus.com', 'address' => 'Jl. Alun-Alun Priok No. 27, Surabaya'],
            ['id' => 3, 'name' => 'PT Samudera Indonesia', 'code' => 'CUST-SMDR02', 'pic_name' => 'Hendra Wijaya', 'phone' => '0813-9876-5432', 'email' => 'invoicing@samudera.id', 'address' => 'Gedung Samudera Indonesia Lt. 4, Jakarta Pusat'],
            ['id' => 4, 'name' => 'PT Salam Pacific Indonesia Lines (SPIL)', 'code' => 'CUST-SPIL03', 'pic_name' => 'Dewi Lestari', 'phone' => '0811-2233-4455', 'email' => 'ar@spil.co.id', 'address' => 'Jl. Kalianak No. 51, Surabaya'],
            ['id' => 5, 'name' => 'PT Tanto Intim Line', 'code' => 'CUST-TNTO04', 'pic_name' => 'Ferry Gunawan', 'phone' => '0819-8765-4321', 'email' => 'billing@tantoline.com', 'address' => 'Jl. Rajawali No. 112, Surabaya'],
            ['id' => 6, 'name' => 'PT Temas Tbk', 'code' => 'CUST-TMAS05', 'pic_name' => 'Siti Rahma', 'phone' => '0817-6543-2109', 'email' => 'finance@temasline.com', 'address' => 'Jl. Yos Sudarso Kav. 33, Jakarta Utara'],
        ];
    }

    /**
     * Ambil & Pasangkan Siklus Pergerakan Kontainer (1 Prefix Receiving + 1 Delivery) secara Kronologis (FIFO per Container Number)
     * Hanya kontainer yang telah menyelesaikan 1 pasang Receiving (Gate-In) & Delivery (Gate-Out) yang diambil untuk penagihan.
     */
    public function getPairedContainerCycles($customerId = null, ?string $customerName = null): array
    {
        if (!$this->isDatabaseConnected()) {
            return ['paired' => [], 'in_yard' => [], 'months' => []];
        }

        $hasLolo = \Illuminate\Support\Facades\Schema::hasTable('container_lolo');
        $hasRec = \Illuminate\Support\Facades\Schema::hasTable('container_receiving');
        $hasDel = \Illuminate\Support\Facades\Schema::hasTable('container_delivery');

        if (!$hasLolo && (!$hasRec || !$hasDel)) {
            return ['paired' => [], 'in_yard' => [], 'months' => []];
        }

        // Ambil tarif kontrak pelanggan
        $targetCustId = $customerId ?: 12;
        $contract = null;
        if (\Illuminate\Support\Facades\Schema::hasTable('customer_contracts')) {
            $contract = CustomerContract::where('customer_id', $targetCustId)
                ->where('status', '!=', 'terminated')
                ->orderBy('created_at', 'desc')
                ->first();
        }

        $allRules = $this->getInvoiceBillingRules();
        $custRule = $allRules['customers'][(string)$targetCustId] ?? null;
        $cRates = $contract?->rates_data['container'] ?? [];

        $rateLiftOnFull20   = (float)($cRates['lift_on_full_20'] ?? ($cRates['lolo_full_20ft'] ?? ($custRule['lolo_container']['rate_20'] ?? 220000)));
        $rateLiftOffFull20  = (float)($cRates['lift_off_full_20'] ?? ($cRates['lolo_full_20ft'] ?? ($custRule['lolo_container']['rate_20'] ?? 220000)));
        $rateLiftOnFull40   = (float)($cRates['lift_on_full_40'] ?? ($cRates['lolo_full_40ft'] ?? ($custRule['lolo_container']['rate_40'] ?? 320000)));
        $rateLiftOffFull40  = (float)($cRates['lift_off_full_40'] ?? ($cRates['lolo_full_40ft'] ?? ($custRule['lolo_container']['rate_40'] ?? 320000)));

        $rateLiftOnEmpty20  = (float)($cRates['lift_on_empty_20'] ?? ($cRates['lolo_empty_20ft'] ?? 100000));
        $rateLiftOffEmpty20 = (float)($cRates['lift_off_empty_20'] ?? ($cRates['lolo_empty_20ft'] ?? 100000));
        $rateLiftOnEmpty40  = (float)($cRates['lift_on_empty_40'] ?? ($cRates['lolo_empty_40ft'] ?? 160000));
        $rateLiftOffEmpty40 = (float)($cRates['lift_off_empty_40'] ?? ($cRates['lolo_empty_40ft'] ?? 160000));

        $rateStorageFull20  = (float)($cRates['storage_full_20'] ?? ($cRates['storage_20ft'] ?? ($custRule['storage_container']['rate_20'] ?? 20000)));
        $rateStorageFull40  = (float)($cRates['storage_full_40'] ?? ($cRates['storage_40ft'] ?? ($custRule['storage_container']['rate_40'] ?? 40000)));
        $rateStorageEmpty20 = (float)($cRates['storage_empty_20'] ?? ($cRates['storage_20ft'] ?? 10000));
        $rateStorageEmpty40 = (float)($cRates['storage_empty_40'] ?? ($cRates['storage_40ft'] ?? 20000));

        $freeStorageDays = (int)($contract?->free_storage_days ?? 0);
        $taxRate = (float)($custRule['tax_rate'] ?? ($allRules['general']['tax_rate'] ?? 11.0));

        $movements = collect();
        if ($hasLolo) {
            $q = DB::table('container_lolo')
                ->leftJoin('container_lolo_detail as cld', 'cld.lolo_id', '=', 'container_lolo.lolo_id')
                ->leftJoin('container as c', 'c.container_id', '=', 'cld.container_id')
                ->select('container_lolo.*', 'cld.container_id as container_id', 'c.container_number as container_number');
            if ($customerId) {
                $hasCustNameCol = \Illuminate\Support\Facades\Schema::hasColumn('container_lolo', 'customer_name');
                $q->where(function ($sub) use ($customerId, $customerName, $hasCustNameCol) {
                    $sub->where('container_lolo.customer_id', $customerId);
                    if ($hasCustNameCol && !empty($customerName)) {
                        $sub->orWhere('container_lolo.customer_name', 'LIKE', '%' . $customerName . '%');
                    }
                });
            }
            $movements = $q->orderBy('container_lolo.tanggal_shift', 'asc')
                ->orderByRaw("CASE WHEN container_lolo.movement_type = 'Receiving' OR container_lolo.movement_type IS NULL THEN 0 ELSE 1 END ASC")
                ->orderBy('container_lolo.lolo_id', 'asc')
                ->get();
        }

        $parseDateFn = function ($raw) {
            if (empty($raw)) return null;
            $str = trim((string)$raw);
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $str, $m)) {
                return "{$m[1]}-{$m[2]}-{$m[3]}";
            }
            $parts = explode('/', $str);
            if (count($parts) === 3) {
                $p0 = (int)$parts[0];
                $p1 = (int)$parts[1];
                $p2 = (int)$parts[2];
                if ($p2 < 100) $p2 += 2000;
                $mNum = $p0 > 12 ? $p1 : $p0;
                $dNum = $p0 > 12 ? $p0 : $p1;
                return sprintf('%04d-%02d-%02d', $p2, $mNum, $dNum);
            }
            $ts = strtotime($str);
            return $ts ? date('Y-m-d', $ts) : null;
        };

        $recQueue = [];
        $paired = [];
        $cycleCountMap = [];
        $monthsMap = [];

        $indoMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        foreach ($movements as $row) {
            $contNo = strtoupper(trim((string)($row->container_number ?? '')));
            if (empty($contNo)) continue;

            $mType = strtolower(trim((string)($row->movement_type ?? 'receiving')));
            if ($mType === 'receiving' || $mType === 'in' || $mType === '') {
                $recQueue[$contNo][] = $row;
            } elseif ($mType === 'delivery' || $mType === 'out') {
                if (empty($recQueue[$contNo])) {
                    continue; // Hanya tagihkan setelah ada pasangan Receiving sebelumnya
                }

                $delDateStr = $parseDateFn($row->tanggal_shift ?? ($row->tanggal ?? null));
                if (!$delDateStr) continue;

                // Cari Receiving yang tanggalnya <= tanggal Delivery (FIFO)
                $matchedIdx = null;
                foreach ($recQueue[$contNo] as $idx => $candRec) {
                    $candDateStr = $parseDateFn($candRec->tanggal_shift ?? ($candRec->tanggal ?? null));
                    if ($candDateStr && $candDateStr <= $delDateStr) {
                        $matchedIdx = $idx;
                        break;
                    }
                }

                if ($matchedIdx === null) {
                    continue;
                }

                $rec = $recQueue[$contNo][$matchedIdx];
                array_splice($recQueue[$contNo], $matchedIdx, 1);

                $recDateStr = $parseDateFn($rec->tanggal_shift ?? ($rec->tanggal ?? null)) ?: $delDateStr;
                $rCarbon = Carbon::parse($recDateStr)->startOfDay();
                $dCarbon = Carbon::parse($delDateStr)->startOfDay();

                $rawDiffDays = max(0, (int)$rCarbon->diffInDays($dCarbon));
                $dwellDays = max(1, $rawDiffDays); // Minimal 1 hari penumpukan (termasuk in-out di hari yang sama)
                $billableDays = max(0, $dwellDays - $freeStorageDays);
                if ($billableDays === 0 && $freeStorageDays === 0) {
                    $billableDays = 1;
                }

                $cycleCountMap[$contNo] = ($cycleCountMap[$contNo] ?? 0) + 1;
                $cycleNo = $cycleCountMap[$contNo];

                $sizeStr = str_contains((string)($row->size ?? $rec->size ?? '20'), '40') ? '40' : '20';
                $isFullIn = (stripos((string)($rec->status ?? ''), 'full') !== false || stripos((string)($rec->status ?? ''), 'load') !== false);
                $isFullOut = (stripos((string)($row->status ?? ''), 'full') !== false || stripos((string)($row->status ?? ''), 'load') !== false);

                $statusInLabel = $isFullIn ? 'Full' : 'Empty';
                $statusOutLabel = $isFullOut ? 'Full' : 'Empty';
                $sizeStatusKey = ($isFullOut ? 'full_' : 'empty_') . $sizeStr;
                $sizeStatusLabel = "{$sizeStr}' {$statusOutLabel}";

                $rateLiftOff = $isFullIn
                    ? ($sizeStr === '40' ? $rateLiftOffFull40 : $rateLiftOffFull20)
                    : ($sizeStr === '40' ? $rateLiftOffEmpty40 : $rateLiftOffEmpty20);

                $rateLiftOn = $isFullOut
                    ? ($sizeStr === '40' ? $rateLiftOnFull40 : $rateLiftOnFull20)
                    : ($sizeStr === '40' ? $rateLiftOnEmpty40 : $rateLiftOnEmpty20);

                $rateStg = $isFullOut
                    ? ($sizeStr === '40' ? $rateStorageFull40 : $rateStorageFull20)
                    : ($sizeStr === '40' ? $rateStorageEmpty40 : $rateStorageEmpty20);

                $totalLolo = $rateLiftOff + $rateLiftOn;
                $totalStorage = $billableDays * $rateStg;
                $lineSubtotal = $totalLolo + $totalStorage;
                $linePpn = round($lineSubtotal * ($taxRate / 100));
                $lineGrandTotal = $lineSubtotal + $linePpn;

                $delMonth = $dCarbon->format('Y-m');
                $delDay = (int)$dCarbon->format('j');
                $daysInMonth = (int)$dCarbon->daysInMonth;
                $mIndo = $indoMonths[(int)$dCarbon->format('n')] ?? $dCarbon->format('F');
                $yStr = $dCarbon->format('Y');

                $periodHalf = $delDay <= 15 ? 'first_half' : 'second_half';
                $periodLabel = $delDay <= 15
                    ? "Periode 1 (01 - 15 {$mIndo} {$yStr})"
                    : "Periode 2 (16 - {$daysInMonth} {$mIndo} {$yStr})";

                $monthsMap[$delMonth] = "{$mIndo} {$yStr}";

                $recFormatted = $rCarbon->format('d') . ' ' . ($indoMonths[(int)$rCarbon->format('n')] ?? '') . ' ' . $rCarbon->format('Y');
                $delFormatted = $dCarbon->format('d') . ' ' . $mIndo . ' ' . $yStr;
                $teusVal = $sizeStr === '40' ? 2 : 1;
                $statusNorm = $isFullOut ? 'FULL' : 'EMPTY';

                $paired[] = [
                    'pair_id' => ($rec->receiving_id ?? 0) . '-' . ($row->receiving_id ?? 0),
                    'receiving_id' => $rec->receiving_id ?? null,
                    'delivery_id' => $row->receiving_id ?? null,
                    'customer_id' => (int)($row->customer_id ?? $rec->customer_id ?? $targetCustId),
                    'customer_name' => $row->customer_name ?? $rec->customer_name ?? 'ICONLINE',
                    'container_number' => $contNo,
                    'prefix' => substr($contNo, 0, 4),
                    'cycle_number' => $cycleNo,
                    'size' => $sizeStr,
                    'size_label' => $sizeStr . 'ft',
                    'teus' => $teusVal,
                    'status_in' => $statusInLabel,
                    'status_out' => $statusOutLabel,
                    'status_norm' => $statusNorm,
                    'size_status_key' => $sizeStatusKey,
                    'size_status' => $sizeStatusLabel,
                    'size_type_label' => $sizeStatusLabel,
                    'receiving_date' => $recDateStr,
                    'tanggal_receiving' => $recDateStr,
                    'receiving_date_formatted' => $recFormatted,
                    'tanggal_receiving_label' => $recFormatted,
                    'delivery_date' => $delDateStr,
                    'tanggal_delivery' => $delDateStr,
                    'delivery_date_formatted' => $delFormatted,
                    'tanggal_delivery_label' => $delFormatted,
                    'delivery_month' => $delMonth,
                    'delivery_day' => $delDay,
                    'day_delivery' => $delDay,
                    'period_type' => $periodHalf,
                    'period_label' => $periodLabel,
                    'dwell_days' => $dwellDays,
                    'raw_diff_days' => $rawDiffDays,
                    'free_days' => $freeStorageDays,
                    'billable_days' => $billableDays,
                    'rate_lift_off' => $rateLiftOff,
                    'lift_off_fee' => $rateLiftOff,
                    'rate_lift_on' => $rateLiftOn,
                    'lift_on_fee' => $rateLiftOn,
                    'total_lolo' => $totalLolo,
                    'lolo_total' => $totalLolo,
                    'rate_storage' => $rateStg,
                    'storage_rate' => $rateStg,
                    'total_storage' => $totalStorage,
                    'storage_total' => $totalStorage,
                    'subtotal' => $lineSubtotal,
                    'grand_subtotal' => $lineSubtotal,
                    'ppn_amount' => $linePpn,
                    'grand_total' => $lineGrandTotal,
                    'vessel' => ($row->vessel && $row->vessel !== '-') ? $row->vessel : (($rec->vessel && $rec->vessel !== '-') ? $rec->vessel : '-'),
                    'ro_number' => $rec->ro_number ?? '-',
                    'do_number' => $row->do_number ?? '-',
                    'shift_in' => $rec->shift ?? '-',
                    'shift_receiving' => $rec->shift ?? '-',
                    'shift_out' => $row->shift ?? '-',
                    'shift_delivery' => $row->shift ?? '-',
                    'nopol_in' => $rec->nomor_polisi ?? '-',
                    'nopol_out' => $row->nomor_polisi ?? '-',
                ];
            }
        }

        $inYard = [];
        foreach ($recQueue as $contNo => $waitingList) {
            foreach ($waitingList as $w) {
                $inYard[] = [
                    'container_number' => $contNo,
                    'receiving_date' => $parseDateFn($w->tanggal_shift ?? null),
                    'size' => $w->size ?? '20ft',
                    'status' => $w->status ?? 'FULL',
                ];
            }
        }

        ksort($monthsMap);

        return [
            'paired' => $paired,
            'in_yard' => $inYard,
            'in_yard_count' => count($inYard),
            'months' => array_keys($monthsMap),
            'month_labels' => $monthsMap,
            'rates' => [
                'lift_on_full_20' => $rateLiftOnFull20,
                'lift_off_full_20' => $rateLiftOffFull20,
                'lift_on_full_40' => $rateLiftOnFull40,
                'lift_off_full_40' => $rateLiftOffFull40,
                'lift_on_empty_20' => $rateLiftOnEmpty20,
                'lift_off_empty_20' => $rateLiftOffEmpty20,
                'lift_on_empty_40' => $rateLiftOnEmpty40,
                'lift_off_empty_40' => $rateLiftOffEmpty40,
                'storage_full_20' => $rateStorageFull20,
                'storage_full_40' => $rateStorageFull40,
                'storage_empty_20' => $rateStorageEmpty20,
                'storage_empty_40' => $rateStorageEmpty40,
                'free_storage_days' => $freeStorageDays,
                'tax_rate' => $taxRate,
            ],
        ];
    }

    /**
     * Resolusi Tarif LOLO & Storage Box Container untuk Pelanggan
     */
    public function resolveContainerRatesForCustomer($customerId, array $allRules = [], string $ruleType = 'custom'): array
    {
        if (empty($allRules)) {
            $allRules = $this->getInvoiceBillingRules();
        }
        $targetCustId = $customerId ?: 12;
        $contract = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('customer_contracts')) {
            $contract = CustomerContract::where('customer_id', $targetCustId)
                ->where('status', '!=', 'terminated')
                ->orderBy('created_at', 'desc')
                ->first();
        }

        $custRule = ($ruleType === 'custom') ? ($allRules['customers'][(string)$targetCustId] ?? null) : null;
        $genCats = $allRules['general']['categories'] ?? [];
        $cRates = ($ruleType === 'custom' && $contract) ? ($contract->rates_data['container'] ?? []) : [];

        return [
            'lift_on_full_20'   => (float)($cRates['lift_on_full_20'] ?? ($cRates['lolo_full_20ft'] ?? ($custRule['lolo_container']['rate_20'] ?? ($genCats['lolo_container']['rate_20'] ?? 220000)))),
            'lift_off_full_20'  => (float)($cRates['lift_off_full_20'] ?? ($cRates['lolo_full_20ft'] ?? ($custRule['lolo_container']['rate_20'] ?? ($genCats['lolo_container']['rate_20'] ?? 220000)))),
            'lift_on_full_40'   => (float)($cRates['lift_on_full_40'] ?? ($cRates['lolo_full_40ft'] ?? ($custRule['lolo_container']['rate_40'] ?? ($genCats['lolo_container']['rate_40'] ?? 320000)))),
            'lift_off_full_40'  => (float)($cRates['lift_off_full_40'] ?? ($cRates['lolo_full_40ft'] ?? ($custRule['lolo_container']['rate_40'] ?? ($genCats['lolo_container']['rate_40'] ?? 320000)))),
            'lift_on_empty_20'  => (float)($cRates['lift_on_empty_20'] ?? ($cRates['lolo_empty_20ft'] ?? 100000)),
            'lift_off_empty_20' => (float)($cRates['lift_off_empty_20'] ?? ($cRates['lolo_empty_20ft'] ?? 100000)),
            'lift_on_empty_40'  => (float)($cRates['lift_on_empty_40'] ?? ($cRates['lolo_empty_40ft'] ?? 160000)),
            'lift_off_empty_40' => (float)($cRates['lift_off_empty_40'] ?? ($cRates['lolo_empty_40ft'] ?? 160000)),
            'storage_full_20'   => (float)($cRates['storage_full_20'] ?? ($cRates['storage_20ft'] ?? ($custRule['storage_container']['rate_20'] ?? ($genCats['storage_container']['rate_20'] ?? 20000)))),
            'storage_full_40'   => (float)($cRates['storage_full_40'] ?? ($cRates['storage_40ft'] ?? ($custRule['storage_container']['rate_40'] ?? ($genCats['storage_container']['rate_40'] ?? 40000)))),
            'storage_empty_20'  => (float)($cRates['storage_empty_20'] ?? ($cRates['storage_20ft'] ?? 10000)),
            'storage_empty_40'  => (float)($cRates['storage_empty_40'] ?? ($cRates['storage_40ft'] ?? 20000)),
            'free_storage_days' => (int)($contract?->free_storage_days ?? ($custRule['storage_container']['free_days'] ?? 0)),
            'tax_rate'          => (float)($custRule['tax_rate'] ?? ($allRules['general']['tax_rate'] ?? 11.0)),
        ];
    }

    /**
     * Susun Rincian Per Hari (Daily Delivery Breakdown) & Item Faktur dari Pasangan Kontainer Selesai (1 Prefix Rec + Del)
     */
    public function buildDailyDeliveryBreakdown(
        array $pairedCycles,
        string $periodMonth,
        string $periodType = 'first_half',
        array $rates = [],
        $arg5 = null,
        ?string $arg6 = null,
        $arg7 = ['lolo_storage_container']
    ): array {
        if (is_array($arg5)) {
            $selectedCategories = $arg5;
            $customStartDate = $arg6;
            $customEndDate = is_string($arg7) ? $arg7 : null;
        } else {
            $customStartDate = $arg5;
            $customEndDate = $arg6;
            $selectedCategories = is_array($arg7) ? $arg7 : ['lolo_storage_container'];
        }

        $parsedMonth = Carbon::parse($periodMonth . '-01');
        $monthDays = (int)$parsedMonth->daysInMonth;
        $indoMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthIndo = $indoMonths[(int)$parsedMonth->format('n')] ?? $parsedMonth->format('F');
        $yearStr = $parsedMonth->format('Y');

        if ($periodType === 'first_half') {
            $startDay = 1;
            $endDay = 15;
            $startDate = $parsedMonth->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $parsedMonth->copy()->startOfMonth()->addDays(14)->format('Y-m-d');
            $periodLabel = "Periode 01 - 15 {$monthIndo} {$yearStr}";
        } elseif ($periodType === 'second_half') {
            $startDay = 16;
            $endDay = $monthDays;
            $startDate = $parsedMonth->copy()->startOfMonth()->addDays(15)->format('Y-m-d');
            $endDate = $parsedMonth->copy()->endOfMonth()->format('Y-m-d');
            $periodLabel = "Periode 16 - {$monthDays} {$monthIndo} {$yearStr}";
        } elseif ($periodType === 'full_month') {
            $startDay = 1;
            $endDay = $monthDays;
            $startDate = $parsedMonth->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $parsedMonth->copy()->endOfMonth()->format('Y-m-d');
            $periodLabel = "Bulan Penuh 01 - {$monthDays} {$monthIndo} {$yearStr}";
        } else {
            $startDate = $customStartDate ?: $parsedMonth->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $customEndDate ?: $parsedMonth->copy()->endOfMonth()->format('Y-m-d');
            $startDay = (int)date('j', strtotime($startDate));
            $endDay = (int)date('j', strtotime($endDate));
            $periodLabel = date('d/m/Y', strtotime($startDate)) . ' s/d ' . date('d/m/Y', strtotime($endDate));
        }

        $includeLolo = in_array('lolo_container', $selectedCategories) || in_array('lolo_storage_container', $selectedCategories) || in_array('all', $selectedCategories);
        $includeStorage = in_array('storage_container', $selectedCategories) || in_array('lolo_storage_container', $selectedCategories) || in_array('all', $selectedCategories);

        $rateLiftOnFull20   = (float)($rates['lift_on_full_20'] ?? 220000);
        $rateLiftOffFull20  = (float)($rates['lift_off_full_20'] ?? 220000);
        $rateLiftOnFull40   = (float)($rates['lift_on_full_40'] ?? 320000);
        $rateLiftOffFull40  = (float)($rates['lift_off_full_40'] ?? 320000);
        $rateLiftOnEmpty20  = (float)($rates['lift_on_empty_20'] ?? 100000);
        $rateLiftOffEmpty20 = (float)($rates['lift_off_empty_20'] ?? 100000);
        $rateLiftOnEmpty40  = (float)($rates['lift_on_empty_40'] ?? 160000);
        $rateLiftOffEmpty40 = (float)($rates['lift_off_empty_40'] ?? 160000);

        $rateStorageFull20  = (float)($rates['storage_full_20'] ?? 20000);
        $rateStorageFull40  = (float)($rates['storage_full_40'] ?? 40000);
        $rateStorageEmpty20 = (float)($rates['storage_empty_20'] ?? 10000);
        $rateStorageEmpty40 = (float)($rates['storage_empty_40'] ?? 20000);
        $freeStorageDays    = (int)($rates['free_storage_days'] ?? 0);
        $taxRate            = (float)($rates['tax_rate'] ?? 11.0);

        // Filter pasangan kontainer sesuai rentang tanggal delivery periode ini
        $periodCycles = array_values(array_filter($pairedCycles, function ($c) use ($startDate, $endDate) {
            return $c['delivery_date'] >= $startDate && $c['delivery_date'] <= $endDate;
        }));

        $byDay = [];
        foreach ($periodCycles as $c) {
            $d = (int)$c['delivery_day'];
            $byDay[$d][] = $c;
        }
        ksort($byDay);

        $dailyDetails = [];
        $itemsData = [];
        $totalLoloPeriod = 0;
        $totalStoragePeriod = 0;
        $subtotalPeriod = 0;
        $totalTeusPeriod = 0;

        $periodCounts = ['full_20' => 0, 'full_40' => 0, 'empty_20' => 0, 'empty_40' => 0];
        $periodStorageDays = ['full_20' => 0, 'full_40' => 0, 'empty_20' => 0, 'empty_40' => 0];

        // 1. Susun dailyDetails & LOLO items per tanggal delivery
        for ($day = $startDay; $day <= $endDay; $day++) {
            $dels = $byDay[$day] ?? [];
            if (empty($dels)) {
                continue;
            }

            $dayStr = sprintf('%02d', $day) . ' ' . $monthIndo . ' ' . $yearStr;
            $dateIso = sprintf('%s-%02d', $parsedMonth->format('Y-m'), $day);

            $counts = ['full_20' => 0, 'full_40' => 0, 'empty_20' => 0, 'empty_40' => 0];
            $dwellSums = ['full_20' => 0, 'full_40' => 0, 'empty_20' => 0, 'empty_40' => 0];
            $prefixesByCat = ['full_20' => [], 'full_40' => [], 'empty_20' => [], 'empty_40' => []];

            $dayLolo = 0;
            $dayStorage = 0;
            $dayTeus = 0;

            foreach ($dels as $c) {
                $k = $c['size_status_key'];
                $counts[$k] = ($counts[$k] ?? 0) + 1;
                $dwellSums[$k] = ($dwellSums[$k] ?? 0) + (int)$c['billable_days'];
                $periodCounts[$k] = ($periodCounts[$k] ?? 0) + 1;
                $periodStorageDays[$k] = ($periodStorageDays[$k] ?? 0) + (int)$c['billable_days'];
                $prefixesByCat[$k][] = $c['container_number'];
                $dayLolo += (float)$c['total_lolo'];
                $dayStorage += (float)$c['total_storage'];
                $dayTeus += (int)($c['teus'] ?? 1);
                $totalTeusPeriod += (int)($c['teus'] ?? 1);
            }

            $daySub = ($includeLolo ? $dayLolo : 0) + ($includeStorage ? $dayStorage : 0);
            $dayPpn = round($daySub * ($taxRate / 100));

            $dailyDetails[] = [
                'day' => $day,
                'date' => $dateIso,
                'date_ymd' => $dateIso,
                'date_label' => $dayStr,
                'date_formatted' => $dayStr,
                'total_boxes' => count($dels),
                'total_teus' => $dayTeus,
                'counts' => $counts,
                'dwell_sums' => $dwellSums,
                'storage_days' => $dwellSums,
                'lolo_subtotal' => $includeLolo ? $dayLolo : 0,
                'lolo_total' => $includeLolo ? $dayLolo : 0,
                'total_lolo' => $includeLolo ? $dayLolo : 0,
                'storage_subtotal' => $includeStorage ? $dayStorage : 0,
                'storage_total' => $includeStorage ? $dayStorage : 0,
                'total_storage' => $includeStorage ? $dayStorage : 0,
                'subtotal' => $daySub,
                'day_total' => $daySub,
                'ppn' => $dayPpn,
                'ppn_amount' => $dayPpn,
                'grand_total' => $daySub + $dayPpn,
                'containers' => $dels,
            ];

            if ($includeLolo) {
                $loloDefs = [
                    ['key' => 'full_20',  'desc' => "Lift Off (Rec) & Lift On (Del) Full 20' Tanggal {$dayStr}",  'lift_on' => "Lift On Full 20' Tanggal {$dayStr}",  'lift_off' => "Lift Off Full 20' Tanggal {$dayStr}",  'size' => "20' Full",  'qty' => $counts['full_20'],  'p_on' => $rateLiftOnFull20,  'p_off' => $rateLiftOffFull20],
                    ['key' => 'full_40',  'desc' => "Lift Off (Rec) & Lift On (Del) Full 40' Tanggal {$dayStr}",  'lift_on' => "Lift On Full 40' Tanggal {$dayStr}",  'lift_off' => "Lift Off Full 40' Tanggal {$dayStr}",  'size' => "40' Full",  'qty' => $counts['full_40'],  'p_on' => $rateLiftOnFull40,  'p_off' => $rateLiftOffFull40],
                    ['key' => 'empty_20', 'desc' => "Lift Off (Rec) & Lift On (Del) Empty 20' Tanggal {$dayStr}", 'lift_on' => "Lift On Empty 20' Tanggal {$dayStr}", 'lift_off' => "Lift Off Empty 20' Tanggal {$dayStr}", 'size' => "20' Empty", 'qty' => $counts['empty_20'], 'p_on' => $rateLiftOnEmpty20, 'p_off' => $rateLiftOffEmpty20],
                    ['key' => 'empty_40', 'desc' => "Lift Off (Rec) & Lift On (Del) Empty 40' Tanggal {$dayStr}", 'lift_on' => "Lift On Empty 40' Tanggal {$dayStr}", 'lift_off' => "Lift Off Empty 40' Tanggal {$dayStr}", 'size' => "40' Empty", 'qty' => $counts['empty_40'], 'p_on' => $rateLiftOnEmpty40, 'p_off' => $rateLiftOffEmpty40],
                ];

                foreach ($loloDefs as $def) {
                    if ($def['qty'] <= 0) continue;
                    $sampleRef = $prefixesByCat[$def['key']][0] ?? ('LOLO-' . sprintf('%02d', $day));

                    // Lift Off (Receiving)
                    $totalOff = $def['qty'] * $def['p_off'];
                    $itemsData[] = [
                        'item_type' => 'lolo_container',
                        'reference_no' => $sampleRef,
                        'description' => $def['lift_off'] . " ({$def['qty']} Box)",
                        'size_type' => $def['size'],
                        'quantity' => $def['qty'],
                        'unit' => 'Box',
                        'unit_price' => $def['p_off'],
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => $totalOff,
                    ];

                    // Lift On (Delivery)
                    $totalOn = $def['qty'] * $def['p_on'];
                    $itemsData[] = [
                        'item_type' => 'lolo_container',
                        'reference_no' => $sampleRef,
                        'description' => $def['lift_on'] . " ({$def['qty']} Box)",
                        'size_type' => $def['size'],
                        'quantity' => $def['qty'],
                        'unit' => 'Box',
                        'unit_price' => $def['p_on'],
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => $totalOn,
                    ];

                    $totalLoloPeriod += ($totalOff + $totalOn);
                    $subtotalPeriod += ($totalOff + $totalOn);
                }
            }
        }

        // 2. Susun Storage Box Container items per tanggal delivery
        if ($includeStorage) {
            for ($day = $startDay; $day <= $endDay; $day++) {
                $dels = $byDay[$day] ?? [];
                if (empty($dels)) continue;

                $dayStr = sprintf('%02d', $day) . ' ' . $monthIndo . ' ' . $yearStr;
                $counts = ['full_20' => 0, 'full_40' => 0, 'empty_20' => 0, 'empty_40' => 0];
                $dwellSums = ['full_20' => 0, 'full_40' => 0, 'empty_20' => 0, 'empty_40' => 0];
                $prefixesByCat = ['full_20' => [], 'full_40' => [], 'empty_20' => [], 'empty_40' => []];

                foreach ($dels as $c) {
                    $k = $c['size_status_key'];
                    $counts[$k] = ($counts[$k] ?? 0) + 1;
                    $dwellSums[$k] = ($dwellSums[$k] ?? 0) + (int)$c['billable_days'];
                    $prefixesByCat[$k][] = $c['container_number'];
                }

                $stgDefs = [
                    ['key' => 'full_20',  'desc' => "Storage Full 20' Tanggal {$dayStr}",  'size' => "20' Full",  'boxes' => $counts['full_20'],  'days' => $dwellSums['full_20'],  'price' => $rateStorageFull20],
                    ['key' => 'full_40',  'desc' => "Storage Full 40' Tanggal {$dayStr}",  'size' => "40' Full",  'boxes' => $counts['full_40'],  'days' => $dwellSums['full_40'],  'price' => $rateStorageFull40],
                    ['key' => 'empty_20', 'desc' => "Storage Empty 20' Tanggal {$dayStr}", 'size' => "20' Empty", 'boxes' => $counts['empty_20'], 'days' => $dwellSums['empty_20'], 'price' => $rateStorageEmpty20],
                    ['key' => 'empty_40', 'desc' => "Storage Empty 40' Tanggal {$dayStr}", 'size' => "40' Empty", 'boxes' => $counts['empty_40'], 'days' => $dwellSums['empty_40'], 'price' => $rateStorageEmpty40],
                ];

                foreach ($stgDefs as $def) {
                    if ($def['boxes'] <= 0 || $def['days'] <= 0) continue;
                    $sampleRef = $prefixesByCat[$def['key']][0] ?? ('STG-' . sprintf('%02d', $day));
                    $lineTotal = $def['days'] * $def['price'];

                    $itemsData[] = [
                        'item_type' => 'storage_container',
                        'reference_no' => $sampleRef,
                        'description' => $def['desc'] . " ({$def['boxes']} Box · {$def['days']} Hari Storage)",
                        'size_type' => $def['size'],
                        'quantity' => $def['days'],
                        'unit' => 'Box/Hari',
                        'unit_price' => $def['price'],
                        'duration_days' => $def['days'],
                        'free_days' => $freeStorageDays,
                        'billable_days' => $def['days'],
                        'total_price' => $lineTotal,
                    ];

                    $totalStoragePeriod += $lineTotal;
                    $subtotalPeriod += $lineTotal;
                }
            }
        }

        $taxAmount = round($subtotalPeriod * ($taxRate / 100));
        $grandTotal = $subtotalPeriod + $taxAmount;

        return [
            'period_month' => $periodMonth,
            'period_type' => $periodType,
            'period_label' => $periodLabel,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'start_day' => $startDay,
            'end_day' => $endDay,
            'total_boxes' => count($periodCycles),
            'total_teus' => $totalTeusPeriod,
            'total_days_active' => count($dailyDetails),
            'counts' => $periodCounts,
            'storage_days' => $periodStorageDays,
            'total_lolo' => $totalLoloPeriod,
            'total_storage' => $totalStoragePeriod,
            'subtotal' => $subtotalPeriod,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'grand_total' => $grandTotal,
            'daily_details' => $dailyDetails,
            'daily_rows' => $dailyDetails,
            'containers' => $periodCycles,
            'items' => $itemsData,
            'invoice_items' => $itemsData,
        ];
    }

    /**
     * Sinkronisasi & Pembuatan Otomatis Invoice 2 Periode (01-15 & 16-31) untuk Customer ICON
     * Dipanggil otomatis ketika ada data pasangan 1 prefix Receiving + Delivery di database.
     */
    public function syncAutoContainerInvoices(?int $onlyCustomerId = null, ?string $onlyMonth = null): void
    {
        if (!$this->isDatabaseConnected() || !\Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            return;
        }

        try {
            $deletedRefs = session('invoices_deleted_refs', []);
            $iconCustId = 12;
            if ($onlyCustomerId !== null && (int)$onlyCustomerId !== $iconCustId) {
                return;
            }

            $customer = Customer::where('customer_id', $iconCustId)->first();
            $customerName = $customer ? $customer->name : 'ICONLINE';
            $customerCode = $customer ? (!empty($customer->short_name) ? $customer->short_name : ($customer->customer_code ?? 'ICON')) : 'ICON';

            $contract = null;
            if (\Illuminate\Support\Facades\Schema::hasTable('customer_contracts')) {
                $contract = CustomerContract::where('customer_id', $iconCustId)
                    ->where('status', '!=', 'terminated')
                    ->orderBy('created_at', 'desc')
                    ->first();
            }

            $pairedData = $this->getPairedContainerCycles($iconCustId, $customerName);
            $allCycles = $pairedData['paired'] ?? [];
            $rates = $pairedData['rates'] ?? [];
            $months = array_values($pairedData['months'] ?? []);

            if (empty($allCycles) || empty($months)) {
                return;
            }

            $romanMap = [
                1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
                7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
            ];

            foreach ($months as $ym) {
                if ($onlyMonth !== null && $ym !== $onlyMonth) {
                    continue;
                }

                $parsedM = Carbon::parse($ym . '-01');
                $yearNum = $parsedM->format('Y');
                $monthNum = (int)$parsedM->format('n');
                $monthPad = $parsedM->format('m');
                $roman = $romanMap[$monthNum] ?? 'VII';

                $periods = [
                    'first_half' => [
                        'code' => 'P1',
                        'seq' => '0001',
                        'issue_date' => $parsedM->copy()->startOfMonth()->addDays(14)->format('Y-m-d'),
                    ],
                    'second_half' => [
                        'code' => 'P2',
                        'seq' => '0002',
                        'issue_date' => $parsedM->copy()->endOfMonth()->format('Y-m-d'),
                    ],
                ];

                foreach ($periods as $pType => $pMeta) {
                    $jobRef = "JOB/{$yearNum}/{$monthPad}/ICON-{$pMeta['code']}";
                    if (in_array($jobRef, $deletedRefs, true)) {
                        continue;
                    }

                    $breakdown = $this->buildDailyDeliveryBreakdown(
                        $allCycles,
                        $ym,
                        $pType,
                        $rates,
                        null,
                        null,
                        ['lolo_storage_container']
                    );

                    if ($breakdown['total_boxes'] <= 0) {
                        continue;
                    }

                    $existing = Invoice::where('customer_id', $iconCustId)
                        ->where('payment_reference', $jobRef)
                        ->first();

                    $dueDays = 14;
                    $issueDate = $pMeta['issue_date'];
                    $dueDate = Carbon::parse($issueDate)->addDays($dueDays)->format('Y-m-d');
                    $invNumber = $existing
                        ? $existing->invoice_number
                        : "{$pMeta['seq']}/06/INV/CSS/{$roman}/{$yearNum}";

                    $periodLabel = $breakdown['period_label'];
                    $boxCount = $breakdown['total_boxes'];
                    $dayCount = $breakdown['total_days_active'];

                    $notesText = "Auto-Invoice LOLO & Storage Box Container {$customerName} - {$periodLabel} ({$boxCount} Box Selesai 1 Prefix Receiving & Delivery dalam {$dayCount} Hari Delivery).";
                    $termsText = "1. Tagihan diterbitkan otomatis per 2 periode (Tanggal 01-15 & 16-31) berdasarkan kontainer yang telah menyelesaikan 1 siklus Receiving (Gate-In) dan Delivery (Gate-Out).\n2. Pembayaran ditransfer ke rekening resmi Bank BRI 0328 - 01 - 001835 - 56 - 1 a/n CIPTA SINERGI SEJAHTERA selambatnya {$dueDays} hari kalender.\n3. Harga belum termasuk PPN 11% pada rincian dasar dan telah ditambahkan pada Grand Total.";

                    if (!$existing) {
                        DB::beginTransaction();
                        $created = Invoice::create([
                            'invoice_number' => $invNumber,
                            'customer_id' => $iconCustId,
                            'customer_name' => $customerName,
                            'customer_code' => $customerCode,
                            'contract_id' => $contract?->id ?? null,
                            'invoice_type' => 'lolo_storage_container',
                            'issue_date' => $issueDate,
                            'due_date' => $dueDate,
                            'status' => 'unpaid',
                            'subtotal' => $breakdown['subtotal'],
                            'tax_rate' => $breakdown['tax_rate'],
                            'tax_amount' => $breakdown['tax_amount'],
                            'tax_mode' => 'exclude',
                            'discount_amount' => 0,
                            'grand_total' => $breakdown['grand_total'],
                            'paid_amount' => 0,
                            'payment_method' => 'Bank BRI',
                            'payment_reference' => $jobRef,
                            'payment_terms' => "Net {$dueDays} Hari (2 Periode ICON)",
                            'notes' => $notesText,
                            'terms_and_conditions' => $termsText,
                            'created_by' => 'Auto-Invoice Engine (1 Prefix Rec+Del)',
                        ]);

                        foreach ($breakdown['items'] as $itemRow) {
                            $itemRow['invoice_id'] = $created->invoice_id;
                            InvoiceItem::create($itemRow);
                        }
                        DB::commit();
                    } elseif ($existing->status !== 'paid' && (abs((float)$existing->subtotal - (float)$breakdown['subtotal']) > 1 || $existing->items()->count() !== count($breakdown['items']))) {
                        DB::beginTransaction();
                        $existing->update([
                            'invoice_type' => 'lolo_storage_container',
                            'subtotal' => $breakdown['subtotal'],
                            'tax_rate' => $breakdown['tax_rate'],
                            'tax_amount' => $breakdown['tax_amount'],
                            'grand_total' => $breakdown['grand_total'],
                            'notes' => $notesText,
                        ]);
                        InvoiceItem::where('invoice_id', $existing->invoice_id)->delete();
                        foreach ($breakdown['items'] as $itemRow) {
                            $itemRow['invoice_id'] = $existing->invoice_id;
                            InvoiceItem::create($itemRow);
                        }
                        DB::commit();
                    }
                }
            }
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
        }
    }

    /**
     * Ambil Data Seluruh Invoices (Database & Mock Fallback)
     */
    public function getInvoicesData(): array
    {
        // Pastikan invoice otomatis 2 periode (01-15 & 16-31) untuk kontainer selesai Receiving+Delivery selalu tersinkronisasi
        $this->syncAutoContainerInvoices();

        $invoices = [];
        $deleted = session('invoices_deleted_ids', []);
        $updated = session('invoices_updated_data', []);
        $custom = session('invoices_custom_data', []);

        // Pre-load data siklus kontainer ICON untuk melengkapi metadata harian pada masing-masing invoice
        $iconPairedData = $this->getPairedContainerCycles(12, 'ICONLINE');
        $iconAllCycles = $iconPairedData['paired'] ?? [];
        $iconRates = $iconPairedData['rates'] ?? [];

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            try {
                $dbInvoices = Invoice::with(['items', 'customer'])->orderBy('issue_date', 'desc')->orderBy('invoice_id', 'desc')->get();
                if ($dbInvoices->isNotEmpty()) {
                    foreach ($dbInvoices as $inv) {
                        $items = $inv->items->map(fn($it) => [
                            'id' => $it->id,
                            'item_type' => $it->item_type,
                            'reference_no' => $it->reference_no,
                            'description' => $it->description,
                            'size_type' => $it->size_type,
                            'quantity' => (float)$it->quantity,
                            'unit' => $it->unit,
                            'unit_price' => (float)$it->unit_price,
                            'duration_days' => (int)$it->duration_days,
                            'free_days' => (int)$it->free_days,
                            'billable_days' => (int)$it->billable_days,
                            'total_price' => (float)$it->total_price,
                        ])->toArray();

                        $payRef = (string)($inv->payment_reference ?? '');
                        $periodType = null;
                        $periodMonth = null;
                        if (preg_match('#JOB/(\d{4})/(\d{2})/ICON-(P1|P2)#i', $payRef, $m)) {
                            $periodMonth = "{$m[1]}-{$m[2]}";
                            $periodType = strtoupper($m[3]) === 'P1' ? 'first_half' : 'second_half';
                        } elseif ((int)$inv->customer_id === 12) {
                            if (stripos((string)$inv->notes, '01 - 15') !== false) {
                                $periodType = 'first_half';
                            } elseif (stripos((string)$inv->notes, '16 -') !== false) {
                                $periodType = 'second_half';
                            }
                            $periodMonth = $inv->issue_date ? $inv->issue_date->format('Y-m') : '2026-07';
                        }

                        $dailyBreakdown = null;
                        if ((int)$inv->customer_id === 12 && $periodType && $periodMonth) {
                            $dailyBreakdown = $this->buildDailyDeliveryBreakdown(
                                $iconAllCycles,
                                $periodMonth,
                                $periodType,
                                $iconRates,
                                null,
                                null,
                                ['lolo_storage_container']
                            );
                        }

                        $loloTotal = collect($items)->filter(fn($i) => str_contains((string)$i['item_type'], 'lolo'))->sum('total_price');
                        $storageTotal = collect($items)->filter(fn($i) => str_contains((string)$i['item_type'], 'storage'))->sum('total_price');

                        $invoices[] = [
                            'id' => $inv->invoice_id,
                            'invoice_id' => $inv->invoice_id,
                            'invoice_number' => $inv->invoice_number,
                            'customer_id' => $inv->customer_id,
                            'customer_name' => $inv->customer_name ?? ($inv->customer?->name ?? 'Customer Umum'),
                            'customer_code' => $inv->customer_code ?? ($inv->customer?->customer_code ?? 'CUST-00'),
                            'contract_id' => $inv->contract_id,
                            'invoice_type' => $inv->invoice_type,
                            'period_type' => $periodType ?? 'monthly',
                            'period_month' => $periodMonth ?? ($inv->issue_date ? $inv->issue_date->format('Y-m') : date('Y-m')),
                            'period_label' => $dailyBreakdown['period_label'] ?? ($periodType === 'first_half' ? 'Periode 01 - 15' : ($periodType === 'second_half' ? 'Periode 16 - 31' : 'Bulanan')),
                            'total_boxes' => $dailyBreakdown['total_boxes'] ?? collect($items)->where('item_type', 'lolo_container')->sum('quantity') / 2,
                            'total_days_active' => $dailyBreakdown['total_days_active'] ?? 0,
                            'total_lolo' => (float)($dailyBreakdown['total_lolo'] ?? $loloTotal),
                            'total_storage' => (float)($dailyBreakdown['total_storage'] ?? $storageTotal),
                            'has_daily_breakdown' => !empty($dailyBreakdown) && ($dailyBreakdown['total_boxes'] ?? 0) > 0,
                            'issue_date' => $inv->issue_date ? $inv->issue_date->format('Y-m-d') : date('Y-m-d'),
                            'due_date' => $inv->due_date ? $inv->due_date->format('Y-m-d') : date('Y-m-d', strtotime('+30 days')),
                            'status' => $inv->status,
                            'subtotal' => (float)$inv->subtotal,
                            'tax_rate' => (float)$inv->tax_rate,
                            'tax_amount' => (float)$inv->tax_amount,
                            'tax_mode' => $inv->tax_mode,
                            'discount_amount' => (float)$inv->discount_amount,
                            'grand_total' => (float)$inv->grand_total,
                            'paid_amount' => (float)$inv->paid_amount,
                            'paid_at' => $inv->paid_at ? $inv->paid_at->format('Y-m-d H:i') : null,
                            'payment_method' => $inv->payment_method,
                            'payment_reference' => $inv->payment_reference,
                            'payment_terms' => $inv->payment_terms ?? 'Net 30',
                            'notes' => $inv->notes,
                            'terms_and_conditions' => $inv->terms_and_conditions,
                            'created_by' => $inv->created_by ?? 'Super Admin',
                            'items' => $items,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Fallback
            }
        }

        if (empty($invoices)) {
            $defaultList = $this->getDefaultInitialInvoices();
            foreach ($defaultList as $item) {
                $id = (string)$item['id'];
                if (in_array($id, array_map('strval', $deleted))) {
                    continue;
                }
                if (isset($updated[$id])) {
                    $item = array_merge($item, $updated[$id]);
                }
                $invoices[] = $item;
            }

            foreach ($custom as $customItem) {
                $id = (string)($customItem['id'] ?? '');
                if (!in_array($id, array_map('strval', $deleted))) {
                    $invoices[] = $customItem;
                }
            }
        }

        // Hitung status jatuh tempo otomatis
        $now = Carbon::now()->startOfDay();
        foreach ($invoices as &$inv) {
            if ($inv['status'] === 'unpaid') {
                $dueDate = Carbon::parse($inv['due_date'])->startOfDay();
                if ($now->gt($dueDate)) {
                    $inv['status'] = 'overdue';
                    $inv['days_overdue'] = (int)$dueDate->diffInDays($now);
                } else {
                    $inv['days_overdue'] = 0;
                }
            } else {
                $inv['days_overdue'] = 0;
            }
        }

        return $invoices;
    }

    /**
     * Initial Mock Seed Data untuk Tagihan
     */
    protected function getDefaultInitialInvoices(): array
    {
        return [
            [
                'id' => 1,
                'invoice_id' => 1,
                'invoice_number' => '0003/04/INV/CSS/VII/2026',
                'customer_id' => 1,
                'customer_name' => 'PT. AMAN SAMUDERA SEJAHTERA ABADI',
                'customer_code' => 'CUST-ASSA01',
                'contract_id' => 1,
                'invoice_type' => 'warehouse_storage',
                'issue_date' => '2026-07-13',
                'due_date' => '2026-08-13',
                'status' => 'unpaid',
                'subtotal' => 12144000,
                'tax_rate' => 11.00,
                'tax_amount' => 1335840,
                'tax_mode' => 'exclude',
                'discount_amount' => 0,
                'grand_total' => 13479840,
                'paid_amount' => 0,
                'paid_at' => null,
                'payment_method' => 'Bank BRI',
                'payment_reference' => '0328 - 01 - 001835 - 56 - 1',
                'payment_terms' => 'DP 50% & Pelunasan',
                'bank_name' => 'Bank BRI',
                'bank_account' => '0328 - 01 - 001835 - 56 - 1',
                'bank_holder' => 'CIPTA SINERGI SEJAHTERA',
                'director_name' => 'I KADEK KERTHA LAKSANA',
                'director_title' => 'Direktur',
                'notes' => "Mohon transfer ke :\n1. Bank BRI\nNo. Rekening (IDR) : 0328 - 01 - 001835 - 56 - 1\nCIPTA SINERGI SEJAHTERA",
                'terms_and_conditions' => "1 Skema pembayaran dilakukan dengan metode down-payment (DP) sebesar 50%, 1 minggu/7 hari setelah barang tiba di lokasi.\n2 Pelunasan pembayaran dilakukan maksimal 1 minggu/7 hari sebelum masa sewa berakhir.\n3 Harga belum termasuk pajak sesuai dengan ketentuan yang berlaku, akan ditagihkan disaat pelunasan pembayaran.",
                'created_by' => 'Finance Depo',
                'items' => [
                    [
                        'id' => 1,
                        'item_type' => 'warehouse_storage',
                        'reference_no' => 'WRH-OUT-01',
                        'description' => 'Sewa Gudang Outdoor Besi Ulir 37 Pkgng',
                        'size_type' => '37 Pkgng',
                        'quantity' => 225,
                        'unit' => 'Pkgng',
                        'unit_price' => 16000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 3600000,
                    ],
                    [
                        'id' => 2,
                        'item_type' => 'warehouse_storage',
                        'reference_no' => 'WRH-OUT-02',
                        'description' => 'Sewa Gudang Outdoor Pipa HDPE 9 Krat',
                        'size_type' => '9 Krat',
                        'quantity' => 445,
                        'unit' => 'Krat',
                        'unit_price' => 16000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 7120000,
                    ],
                    [
                        'id' => 3,
                        'item_type' => 'warehouse_storage',
                        'reference_no' => 'WRH-OUT-03',
                        'description' => 'Sewa Gudang Outdoor Pipa HDPE 9 Krat',
                        'size_type' => '9 Krat',
                        'quantity' => 89,
                        'unit' => 'Krat',
                        'unit_price' => 16000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 1424000,
                    ],
                ]
            ],
            [
                'id' => 2,
                'invoice_id' => 2,
                'invoice_number' => 'INV/2026/09/0002',
                'customer_id' => 2,
                'customer_name' => 'PT Samudera Indonesia',
                'customer_code' => 'CUST-SMDR02',
                'contract_id' => 2,
                'invoice_type' => 'container_lolo',
                'issue_date' => date('Y-m-d', strtotime('-5 days')),
                'due_date' => date('Y-m-d', strtotime('+9 days')),
                'status' => 'unpaid',
                'subtotal' => 18500000,
                'tax_rate' => 11.00,
                'tax_amount' => 2035000,
                'tax_mode' => 'exclude',
                'discount_amount' => 500000,
                'grand_total' => 20035000,
                'paid_amount' => 0,
                'paid_at' => null,
                'payment_method' => null,
                'payment_reference' => null,
                'payment_terms' => 'Net 14',
                'notes' => 'Tagihan jasa Lift-On dan Lift-Off armada kapal KM Samudera Perkasa Voyage 0442.',
                'terms_and_conditions' => 'Pembayaran jatuh tempo pada tanggal tercantum. Mohon mencantumkan nomor invoice pada slip transfer.',
                'created_by' => 'Super Admin',
                'items' => [
                    [
                        'id' => 201,
                        'item_type' => 'container_lolo',
                        'reference_no' => 'SMDU-LOLO-40',
                        'description' => 'Lift On / Lift Off Container 40ft (Gate-In Receiving & Shifting)',
                        'size_type' => '40ft HC',
                        'quantity' => 38,
                        'unit' => 'Box/Lift',
                        'unit_price' => 250000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 9500000,
                    ],
                    [
                        'id' => 202,
                        'item_type' => 'container_lolo',
                        'reference_no' => 'SMDU-LOLO-20',
                        'description' => 'Lift On / Lift Off Container 20ft (Gate-Out Delivery)',
                        'size_type' => '20ft GP',
                        'quantity' => 60,
                        'unit' => 'Box/Lift',
                        'unit_price' => 150000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 9000000,
                    ],
                ]
            ],
            [
                'id' => 3,
                'invoice_id' => 3,
                'invoice_number' => 'INV/2026/08/0089',
                'customer_id' => 3,
                'customer_name' => 'PT Salam Pacific Indonesia Lines (SPIL)',
                'customer_code' => 'CUST-SPIL03',
                'contract_id' => 3,
                'invoice_type' => 'warehouse_storage',
                'issue_date' => date('Y-m-d', strtotime('-35 days')),
                'due_date' => date('Y-m-d', strtotime('-5 days')),
                'status' => 'overdue',
                'subtotal' => 32000000,
                'tax_rate' => 11.00,
                'tax_amount' => 3520000,
                'tax_mode' => 'exclude',
                'discount_amount' => 0,
                'grand_total' => 35520000,
                'paid_amount' => 0,
                'paid_at' => null,
                'payment_method' => null,
                'payment_reference' => null,
                'payment_terms' => 'Net 30',
                'notes' => 'Tagihan sewa ruang gudang tertutup & handling kargo semen kantong 50kg (Batch SPIL-882).',
                'terms_and_conditions' => 'Peringatan: Tagihan telah melewati batas jatuh tempo. Mohon segera melunasi kewajiban.',
                'created_by' => 'Finance Depo',
                'items' => [
                    [
                        'id' => 301,
                        'item_type' => 'warehouse_storage',
                        'reference_no' => 'GUDANG-BLOK-A2',
                        'description' => 'Sewa Ruang Gudang Tertutup Penyimpanan Semen (450 Ton × 20 Hari)',
                        'size_type' => 'Ton/Hari',
                        'quantity' => 450,
                        'unit' => 'Ton',
                        'unit_price' => 18000,
                        'duration_days' => 20,
                        'free_days' => 0,
                        'billable_days' => 20,
                        'total_price' => 20250000,
                    ],
                    [
                        'id' => 302,
                        'item_type' => 'handling',
                        'reference_no' => 'HDL-TKBM-FORK',
                        'description' => 'Jasa Bongkar Muat (Handling In / Out) Kargo Forklift & Buruh TKBM',
                        'size_type' => 'Ton',
                        'quantity' => 260,
                        'unit' => 'Ton',
                        'unit_price' => 45000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 11750000,
                    ],
                ]
            ],
            [
                'id' => 4,
                'invoice_id' => 4,
                'invoice_number' => 'INV/2026/09/0003',
                'customer_id' => 4,
                'customer_name' => 'PT Tanto Intim Line',
                'customer_code' => 'CUST-TNTO04',
                'contract_id' => 4,
                'invoice_type' => 'all',
                'issue_date' => date('Y-m-d', strtotime('-2 days')),
                'due_date' => date('Y-m-d', strtotime('+28 days')),
                'status' => 'unpaid',
                'subtotal' => 15400000,
                'tax_rate' => 11.00,
                'tax_amount' => 1694000,
                'tax_mode' => 'exclude',
                'discount_amount' => 0,
                'grand_total' => 17094000,
                'paid_amount' => 0,
                'paid_at' => null,
                'payment_method' => null,
                'payment_reference' => null,
                'payment_terms' => 'Net 30',
                'notes' => 'Tagihan paket terpadu: Storage kontainer kosong & jasa bongkar stuffing kelapa sawit.',
                'terms_and_conditions' => 'Sesuai kontrak kerjasama nomor CTR/TNTO/2025/0042.',
                'created_by' => 'Super Admin',
                'items' => [
                    [
                        'id' => 401,
                        'item_type' => 'container_storage',
                        'reference_no' => 'TNTU-0918239',
                        'description' => 'Storage Container 20ft GP Stacking Block C (15 Hari Tagih)',
                        'size_type' => '20ft GP',
                        'quantity' => 16,
                        'unit' => 'Unit/Hari',
                        'unit_price' => 25000,
                        'duration_days' => 20,
                        'free_days' => 5,
                        'billable_days' => 15,
                        'total_price' => 6000000,
                    ],
                    [
                        'id' => 402,
                        'item_type' => 'container_lolo',
                        'reference_no' => 'TNTU-LOLO-01',
                        'description' => 'Lift On & Lift Off 20ft Gate Movements',
                        'size_type' => '20ft GP',
                        'quantity' => 36,
                        'unit' => 'Lift',
                        'unit_price' => 150000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 5400000,
                    ],
                    [
                        'id' => 403,
                        'item_type' => 'handling',
                        'reference_no' => 'TNTU-STUFF-09',
                        'description' => 'Jasa Stuffing & Lashing Komoditas Sawit Curah',
                        'size_type' => 'CBM',
                        'quantity' => 114,
                        'unit' => 'CBM',
                        'unit_price' => 35000,
                        'duration_days' => 0,
                        'free_days' => 0,
                        'billable_days' => 0,
                        'total_price' => 4000000,
                    ],
                ]
            ],
        ];
    }

    /**
     * Ambil Data Beban & Transaksi Pengeluaran Operasional (P&L)
     */
    public function getExpensesData(): array
    {
        $expenses = [];
        $deleted = session('expenses_deleted_ids', []);
        $custom = session('expenses_custom_data', []);

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_transactions')) {
            try {
                $dbExpenses = FinancialTransaction::where('transaction_type', 'expense')->orderBy('transaction_date', 'desc')->get();
                if ($dbExpenses->isNotEmpty()) {
                    foreach ($dbExpenses as $exp) {
                        $expenses[] = [
                            'id' => $exp->id,
                            'transaction_number' => $exp->transaction_number,
                            'transaction_type' => 'expense',
                            'category' => $exp->category,
                            'amount' => (float)$exp->amount,
                            'transaction_date' => $exp->transaction_date ? $exp->transaction_date->format('Y-m-d') : date('Y-m-d'),
                            'payment_method' => $exp->payment_method ?? 'Transfer Bank',
                            'description' => $exp->description,
                            'reference_number' => $exp->reference_number ?? '-',
                            'pic_name' => $exp->pic_name ?? 'Super Admin',
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Fallback
            }
        }

        if (empty($expenses)) {
            $defaultExpenses = [
                [
                    'id' => 1,
                    'transaction_number' => 'EXP/2026/09/001',
                    'transaction_type' => 'expense',
                    'category' => 'Bahan Bakar & Solar Alat Berat',
                    'amount' => 18500000,
                    'transaction_date' => date('Y-m-d', strtotime('-3 days')),
                    'payment_method' => 'Transfer Bank Mandiri',
                    'description' => 'Pembelian Solar Industri 1.250 Liter untuk 2 Unit Reach Stacker Kalmar & Forklift 7 Ton.',
                    'reference_number' => 'PO-BBM-20260918',
                    'pic_name' => 'Ferry Gunawan (Yard Master)',
                ],
                [
                    'id' => 2,
                    'transaction_number' => 'EXP/2026/09/002',
                    'transaction_type' => 'expense',
                    'category' => 'Perawatan & Sparepart Reach Stacker',
                    'amount' => 12400000,
                    'transaction_date' => date('Y-m-d', strtotime('-6 days')),
                    'payment_method' => 'Transfer Bank BCA',
                    'description' => 'Servis berkala hidrolik spreader & penggantian filter oli Reach Stacker Unit RS-01.',
                    'reference_number' => 'WO-MNT-0922',
                    'pic_name' => 'Agus Pratama (Lead Tech)',
                ],
                [
                    'id' => 3,
                    'transaction_number' => 'EXP/2026/09/003',
                    'transaction_type' => 'expense',
                    'category' => 'Upah Buruh & Tenaga Kerja Bongkar Muat (TKBM)',
                    'amount' => 15200000,
                    'transaction_date' => date('Y-m-d', strtotime('-8 days')),
                    'payment_method' => 'Cash / Kasir Depo',
                    'description' => 'Honor lembur tim operasional Gate, Tallyman shift malam, dan regu buruh stripping kargo semen.',
                    'reference_number' => 'PAY-TKBM-W2',
                    'pic_name' => 'Budi Santoso',
                ],
                [
                    'id' => 4,
                    'transaction_number' => 'EXP/2026/09/004',
                    'transaction_type' => 'expense',
                    'category' => 'Listrik PLN & Genset Reefer Plug',
                    'amount' => 9800000,
                    'transaction_date' => date('Y-m-d', strtotime('-12 days')),
                    'payment_method' => 'Autodebet Bank',
                    'description' => 'Tagihan listrik operasional depo & pasokan daya steker monitoring reefer 15 titik colokan.',
                    'reference_number' => 'PLN-DEP-202608',
                    'pic_name' => 'Finance Depo',
                ],
                [
                    'id' => 5,
                    'transaction_number' => 'EXP/2026/09/005',
                    'transaction_type' => 'expense',
                    'category' => 'Operasional & Kebersihan Yard',
                    'amount' => 3500000,
                    'transaction_date' => date('Y-m-d', strtotime('-15 days')),
                    'payment_method' => 'Cash',
                    'description' => 'Pembelian bahan chemical pembersih kontainer, sabun steam, dan kelengkapan K3 APD lapangan.',
                    'reference_number' => 'PO-K3-0910',
                    'pic_name' => 'Slamet Riyadi',
                ],
            ];

            foreach ($defaultExpenses as $item) {
                $id = (string)$item['id'];
                if (!in_array($id, array_map('strval', $deleted))) {
                    $expenses[] = $item;
                }
            }

            foreach ($custom as $customExp) {
                $id = (string)($customExp['id'] ?? '');
                if (!in_array($id, array_map('strval', $deleted))) {
                    $expenses[] = $customExp;
                }
            }
        }

        return $expenses;
    }

    // =========================================================================
    // 1. DASHBOARD KEUANGAN
    // =========================================================================
    public function dashboard(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $invoices = $this->getInvoicesData();
        $expenses = $this->getExpensesData();
        $customers = $this->getCustomersData();

        $totalInvoicesCount = count($invoices);
        $totalPaidAmount = collect($invoices)->where('status', 'paid')->sum('grand_total');
        $totalUnpaidAmount = collect($invoices)->where('status', 'unpaid')->sum('grand_total');
        $totalOverdueAmount = collect($invoices)->where('status', 'overdue')->sum('grand_total');
        $totalOutstanding = $totalUnpaidAmount + $totalOverdueAmount;
        $totalGrossRevenue = collect($invoices)->whereIn('status', ['paid', 'unpaid', 'overdue'])->sum('subtotal');
        $totalExpenses = collect($expenses)->sum('amount');
        $estimatedNetProfit = $totalPaidAmount - $totalExpenses;
        $profitMargin = $totalPaidAmount > 0 ? round(($estimatedNetProfit / $totalPaidAmount) * 100, 1) : 0;

        // Breakdown Pendapatan per Kategori Layanan
        $revenueStorage = 0;
        $revenueLolo = 0;
        $revenueWarehouse = 0;
        $revenueOther = 0;

        foreach ($invoices as $inv) {
            foreach ($inv['items'] as $item) {
                $t = $item['item_type'] ?? '';
                $price = (float)($item['total_price'] ?? 0);
                if (str_contains($t, 'storage') && !str_contains($t, 'warehouse')) {
                    $revenueStorage += $price;
                } elseif (str_contains($t, 'lolo')) {
                    $revenueLolo += $price;
                } elseif (str_contains($t, 'warehouse') || str_contains($t, 'gudang')) {
                    $revenueWarehouse += $price;
                } else {
                    $revenueOther += $price;
                }
            }
        }

        // Recent Invoices (5 Terakhir)
        $recentInvoices = collect($invoices)->sortByDesc('issue_date')->take(6)->values()->all();

        // Tagihan Overdue / Urgent Alert
        $overdueInvoices = collect($invoices)->where('status', 'overdue')->sortByDesc('due_date')->values()->all();

        $data = [
            'title' => 'Dashboard Keuangan & Billing Depo | Super Admin',
            'settings' => $settings,
            'customers' => $customers,
            'metrics' => [
                'total_paid' => $totalPaidAmount,
                'total_outstanding' => $totalOutstanding,
                'total_unpaid' => $totalUnpaidAmount,
                'total_overdue' => $totalOverdueAmount,
                'total_gross_revenue' => $totalGrossRevenue,
                'total_expenses' => $totalExpenses,
                'net_profit' => $estimatedNetProfit,
                'profit_margin' => $profitMargin,
                'invoices_count' => $totalInvoicesCount,
                'overdue_count' => count($overdueInvoices),
            ],
            'revenueBreakdown' => [
                'Storage Kontainer' => $revenueStorage,
                'LoLo (Lift-On / Lift-Off)' => $revenueLolo,
                'Storage Gudang & Kargo' => $revenueWarehouse,
                'Washing, Repair & Lainnya' => $revenueOther,
            ],
            'recentInvoices' => $recentInvoices,
            'overdueInvoices' => $overdueInvoices,
        ];

        return inertia_view('super.finance.dashboard', $data);
    }

    // =========================================================================
    // 2. SEMUA TAGIHAN & INVOICING
    // =========================================================================
    public function invoices(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $allInvoices = $this->getInvoicesData();
        $customers = $this->getCustomersData();

        $statusFilter = $request->query('status', 'all');
        $customerFilter = $request->query('customer', 'all');
        $typeFilter = $request->query('type', 'all');
        $searchQuery = trim($request->query('search', ''));

        $filtered = collect($allInvoices)->filter(function ($inv) use ($statusFilter, $customerFilter, $typeFilter, $searchQuery) {
            if ($statusFilter !== 'all' && $inv['status'] !== $statusFilter) {
                return false;
            }
            if ($customerFilter !== 'all' && !empty($customerFilter)) {
                if (strcasecmp(trim($inv['customer_name'] ?? ''), trim($customerFilter)) !== 0) {
                    return false;
                }
            }
            if ($typeFilter !== 'all' && $inv['invoice_type'] !== $typeFilter) {
                return false;
            }
            if (!empty($searchQuery)) {
                $q = strtolower($searchQuery);
                $haystack = strtolower(($inv['invoice_number'] ?? '') . ' ' . ($inv['customer_name'] ?? '') . ' ' . ($inv['payment_reference'] ?? '') . ' ' . ($inv['notes'] ?? ''));
                if (!str_contains($haystack, $q)) {
                    return false;
                }
            }
            return true;
        })->values()->all();

        $counts = [
            'all' => count($allInvoices),
            'paid' => collect($allInvoices)->where('status', 'paid')->count(),
            'unpaid' => collect($allInvoices)->where('status', 'unpaid')->count(),
            'overdue' => collect($allInvoices)->where('status', 'overdue')->count(),
            'cancelled' => collect($allInvoices)->where('status', 'cancelled')->count(),
        ];

        $billingRules = $this->getInvoiceBillingRules();
        $categories = $this->getInvoiceCategories();

        // Data Siklus 1 Prefix Receiving & Delivery khusus Customer ICON (2 Periode: 01-15 & 16-31)
        $iconCustomerId = 12;
        $iconCustomer = collect($customers)->firstWhere('id', $iconCustomerId)
            ?? collect($customers)->first(fn($c) => stripos($c['name'] ?? '', 'ICON') !== false);
        if ($iconCustomer) {
            $iconCustomerId = (int)$iconCustomer['id'];
        }
        $iconRates = $this->resolveContainerRatesForCustomer($iconCustomerId, $billingRules, 'custom');
        $iconPairedData = $this->getPairedContainerCycles($iconCustomerId, 'ICON');
        $iconMonths = !empty($iconPairedData['months']) ? $iconPairedData['months'] : [date('Y-m')];
        $defaultIconMonth = end($iconMonths) ?: date('Y-m');

        $compactBreakdown = function (array $bd): array {
            unset($bd['daily_details'], $bd['items'], $bd['invoice_items']);
            if (!empty($bd['daily_rows'])) {
                foreach ($bd['daily_rows'] as &$dr) {
                    unset($dr['containers'], $dr['dwell_sums']);
                }
                unset($dr);
            }
            return $bd;
        };

        $iconBreakdownsByMonth = [];
        foreach ($iconMonths as $ym) {
            $iconBreakdownsByMonth[$ym] = [
                'first_half' => $compactBreakdown($this->buildDailyDeliveryBreakdown(
                    $iconPairedData['paired'],
                    $ym,
                    'first_half',
                    $iconRates,
                    ['lolo_container', 'storage_container']
                )),
                'second_half' => $compactBreakdown($this->buildDailyDeliveryBreakdown(
                    $iconPairedData['paired'],
                    $ym,
                    'second_half',
                    $iconRates,
                    ['lolo_container', 'storage_container']
                )),
            ];
        }

        $data = [
            'title' => 'Daftar Tagihan & Invoicing | Keuangan Super Admin',
            'invoices' => $filtered,
            'allInvoices' => $allInvoices,
            'customers' => $customers,
            'settings' => $settings,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
            'customerFilter' => $customerFilter,
            'typeFilter' => $typeFilter,
            'searchQuery' => $searchQuery,
            'billingRules' => $billingRules,
            'categories' => $categories,
            'iconCustomerId' => $iconCustomerId,
            'iconRates' => $iconRates,
            'iconPairedData' => [
                'paired_count' => count($iconPairedData['paired'] ?? []),
                'in_yard_count' => $iconPairedData['in_yard_count'] ?? 0,
            ],
            'iconMonths' => $iconMonths,
            'defaultIconMonth' => $defaultIconMonth,
            'iconBreakdownsByMonth' => $iconBreakdownsByMonth,
        ];

        return inertia_view('super.finance.invoices', $data);
    }

    // =========================================================================
    // 3. TAGIHAN STORAGE KONTAINER
    // =========================================================================
    public function storage(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $customers = $this->getCustomersData();
        $selectedCustomer = $request->query('customer', 'all');

        // Simulasi Kontainer yang Memiliki Periode Penumpukan di Depo
        $storageRows = [
            [
                'id' => 'STG-001',
                'container_number' => 'MRTU-2091823',
                'customer_name' => 'PT Meratus Line',
                'size' => '40ft HC',
                'date_in' => date('Y-m-d', strtotime('-18 days')),
                'date_out' => date('Y-m-d'),
                'total_days' => 18,
                'free_days' => 7,
                'billable_days' => 11,
                'daily_rate' => 45000,
                'total_fee' => 11 * 45000,
                'status' => 'unbilled',
                'yard_slot' => 'Block A1-04-3',
            ],
            [
                'id' => 'STG-002',
                'container_number' => 'MRTU-8819201',
                'customer_name' => 'PT Meratus Line',
                'size' => '20ft GP',
                'date_in' => date('Y-m-d', strtotime('-21 days')),
                'date_out' => date('Y-m-d'),
                'total_days' => 21,
                'free_days' => 7,
                'billable_days' => 14,
                'daily_rate' => 25000,
                'total_fee' => 14 * 25000,
                'status' => 'unbilled',
                'yard_slot' => 'Block B2-01-2',
            ],
            [
                'id' => 'STG-003',
                'container_number' => 'SMDU-9102834',
                'customer_name' => 'PT Samudera Indonesia',
                'size' => '40ft Reefer',
                'date_in' => date('Y-m-d', strtotime('-12 days')),
                'date_out' => date('Y-m-d', strtotime('-1 day')),
                'total_days' => 11,
                'free_days' => 5,
                'billable_days' => 6,
                'daily_rate' => 75000,
                'total_fee' => 6 * 75000,
                'status' => 'unbilled',
                'yard_slot' => 'Block D-Plug-04',
            ],
            [
                'id' => 'STG-004',
                'container_number' => 'SPIL-4491021',
                'customer_name' => 'PT Salam Pacific Indonesia Lines (SPIL)',
                'size' => '20ft GP',
                'date_in' => date('Y-m-d', strtotime('-25 days')),
                'date_out' => date('Y-m-d'),
                'total_days' => 25,
                'free_days' => 5,
                'billable_days' => 20,
                'daily_rate' => 25000,
                'total_fee' => 20 * 25000,
                'status' => 'unbilled',
                'yard_slot' => 'Block B1-03-4',
            ],
            [
                'id' => 'STG-005',
                'container_number' => 'TNTU-0918239',
                'customer_name' => 'PT Tanto Intim Line',
                'size' => '20ft GP',
                'date_in' => date('Y-m-d', strtotime('-15 days')),
                'date_out' => date('Y-m-d'),
                'total_days' => 15,
                'free_days' => 5,
                'billable_days' => 10,
                'daily_rate' => 25000,
                'total_fee' => 10 * 25000,
                'status' => 'unbilled',
                'yard_slot' => 'Block C2-05-1',
            ],
            [
                'id' => 'STG-006',
                'container_number' => 'TMSU-7721098',
                'customer_name' => 'PT Temas Tbk',
                'size' => '45ft High Cube',
                'date_in' => date('Y-m-d', strtotime('-30 days')),
                'date_out' => date('Y-m-d'),
                'total_days' => 30,
                'free_days' => 7,
                'billable_days' => 23,
                'daily_rate' => 55000,
                'total_fee' => 23 * 55000,
                'status' => 'unbilled',
                'yard_slot' => 'Block A3-02-5',
            ],
        ];

        if ($selectedCustomer !== 'all' && !empty($selectedCustomer)) {
            $storageRows = collect($storageRows)->filter(fn($r) => strcasecmp(trim($r['customer_name']), trim($selectedCustomer)) === 0)->values()->all();
        }

        $totalStorageUnbilled = collect($storageRows)->sum('total_fee');

        $data = [
            'title' => 'Tagihan Storage Penumpukan Kontainer | Keuangan Super Admin',
            'storageRows' => $storageRows,
            'customers' => $customers,
            'settings' => $settings,
            'selectedCustomer' => $selectedCustomer,
            'totalStorageUnbilled' => $totalStorageUnbilled,
        ];

        return inertia_view('super.finance.storage', $data);
    }

    // =========================================================================
    // 4. TAGIHAN LOLO KONTAINER (LIFT ON / LIFT OFF)
    // =========================================================================
    public function lolo(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $customers = $this->getCustomersData();
        $selectedCustomer = $request->query('customer', 'all');

        $loloRows = [
            [
                'id' => 'LOLO-101',
                'date' => date('Y-m-d', strtotime('-1 day')),
                'container_number' => 'MRTU-5521092',
                'customer_name' => 'PT Meratus Line',
                'size' => '40ft HC',
                'activity' => 'Gate-In (Lift-Off ke Yard)',
                'rate' => 250000,
                'truck_plate' => 'L 9821 UQ',
                'operator' => 'Kalmar RS-01 (Agus)',
                'status' => 'unbilled',
            ],
            [
                'id' => 'LOLO-102',
                'date' => date('Y-m-d', strtotime('-1 day')),
                'container_number' => 'MRTU-3381920',
                'customer_name' => 'PT Meratus Line',
                'size' => '20ft GP',
                'activity' => 'Gate-Out (Lift-On ke Truk)',
                'rate' => 150000,
                'truck_plate' => 'B 9182 TXY',
                'operator' => 'Kalmar RS-02 (Rian)',
                'status' => 'unbilled',
            ],
            [
                'id' => 'LOLO-103',
                'date' => date('Y-m-d', strtotime('-2 days')),
                'container_number' => 'SMDU-8819204',
                'customer_name' => 'PT Samudera Indonesia',
                'size' => '40ft Reefer',
                'activity' => 'Gate-In (Lift-Off ke Pit Reefer)',
                'rate' => 275000,
                'truck_plate' => 'W 8821 PP',
                'operator' => 'Kalmar RS-01 (Agus)',
                'status' => 'unbilled',
            ],
            [
                'id' => 'LOLO-104',
                'date' => date('Y-m-d', strtotime('-2 days')),
                'container_number' => 'SPIL-9921044',
                'customer_name' => 'PT Salam Pacific Indonesia Lines (SPIL)',
                'size' => '20ft GP',
                'activity' => 'Yard Shifting (Pindah Blok)',
                'rate' => 125000,
                'truck_plate' => 'Yard Tractor #03',
                'operator' => 'Kalmar RS-02 (Rian)',
                'status' => 'unbilled',
            ],
            [
                'id' => 'LOLO-105',
                'date' => date('Y-m-d', strtotime('-3 days')),
                'container_number' => 'TNTU-1120938',
                'customer_name' => 'PT Tanto Intim Line',
                'size' => '40ft HC',
                'activity' => 'Gate-Out (Lift-On ke Truk)',
                'rate' => 250000,
                'truck_plate' => 'L 8472 VX',
                'operator' => 'Kalmar RS-01 (Agus)',
                'status' => 'unbilled',
            ],
            [
                'id' => 'LOLO-106',
                'date' => date('Y-m-d', strtotime('-3 days')),
                'container_number' => 'TMSU-4481920',
                'customer_name' => 'PT Temas Tbk',
                'size' => '20ft GP',
                'activity' => 'Gate-In (Lift-Off ke Yard)',
                'rate' => 150000,
                'truck_plate' => 'B 9044 KK',
                'operator' => 'Kalmar RS-02 (Rian)',
                'status' => 'unbilled',
            ],
        ];

        if ($selectedCustomer !== 'all' && !empty($selectedCustomer)) {
            $loloRows = collect($loloRows)->filter(fn($r) => strcasecmp(trim($r['customer_name']), trim($selectedCustomer)) === 0)->values()->all();
        }

        $totalLoloUnbilled = collect($loloRows)->sum('rate');

        $data = [
            'title' => 'Tagihan Lift-On / Lift-Off (LoLo) Kontainer | Keuangan Super Admin',
            'loloRows' => $loloRows,
            'customers' => $customers,
            'settings' => $settings,
            'selectedCustomer' => $selectedCustomer,
            'totalLoloUnbilled' => $totalLoloUnbilled,
        ];

        return inertia_view('super.finance.lolo', $data);
    }

    // =========================================================================
    // 5. TAGIHAN STORAGE GUDANG & KARGO
    // =========================================================================
    public function warehouse(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $customers = $this->getCustomersData();
        $selectedCustomer = $request->query('customer', 'all');

        $cargoRows = [
            [
                'id' => 'WRH-01',
                'batch_number' => 'KRG/SPIL/2026/089',
                'customer_name' => 'PT Salam Pacific Indonesia Lines (SPIL)',
                'cargo_type' => 'Semen Sak 50kg (Palletized)',
                'warehouse_zone' => 'Gudang A - Section 1',
                'weight_ton' => 350,
                'volume_cbm' => 280,
                'date_in' => date('Y-m-d', strtotime('-15 days')),
                'storage_days' => 15,
                'storage_rate_per_ton' => 18000,
                'handling_in_out_rate' => 45000,
                'storage_fee' => 350 * 18000 * 15,
                'handling_fee' => 350 * 45000,
                'total_fee' => (350 * 18000 * 15) + (350 * 45000),
                'status' => 'unbilled',
            ],
            [
                'id' => 'WRH-02',
                'batch_number' => 'KRG/MRTS/2026/102',
                'customer_name' => 'PT Meratus Line',
                'cargo_type' => 'Biji Kopi Robusta (Jumbo Bag)',
                'warehouse_zone' => 'Gudang B - Section 3',
                'weight_ton' => 120,
                'volume_cbm' => 160,
                'date_in' => date('Y-m-d', strtotime('-8 days')),
                'storage_days' => 8,
                'storage_rate_per_ton' => 18000,
                'handling_in_out_rate' => 45000,
                'storage_fee' => 120 * 18000 * 8,
                'handling_fee' => 120 * 45000,
                'total_fee' => (120 * 18000 * 8) + (120 * 45000),
                'status' => 'unbilled',
            ],
            [
                'id' => 'WRH-03',
                'batch_number' => 'KRG/TNTO/2026/044',
                'customer_name' => 'PT Tanto Intim Line',
                'cargo_type' => 'Pupuk Urea Pertanian (Kemasan 50kg)',
                'warehouse_zone' => 'Gudang A - Section 4',
                'weight_ton' => 200,
                'volume_cbm' => 220,
                'date_in' => date('Y-m-d', strtotime('-10 days')),
                'storage_days' => 10,
                'storage_rate_per_ton' => 18000,
                'handling_in_out_rate' => 45000,
                'storage_fee' => 200 * 18000 * 10,
                'handling_fee' => 200 * 45000,
                'total_fee' => (200 * 18000 * 10) + (200 * 45000),
                'status' => 'unbilled',
            ],
        ];

        if ($selectedCustomer !== 'all' && !empty($selectedCustomer)) {
            $cargoRows = collect($cargoRows)->filter(fn($r) => strcasecmp(trim($r['customer_name']), trim($selectedCustomer)) === 0)->values()->all();
        }

        $totalWarehouseUnbilled = collect($cargoRows)->sum('total_fee');

        $data = [
            'title' => 'Tagihan Storage Gudang & Handling Kargo | Keuangan Super Admin',
            'cargoRows' => $cargoRows,
            'customers' => $customers,
            'settings' => $settings,
            'selectedCustomer' => $selectedCustomer,
            'totalWarehouseUnbilled' => $totalWarehouseUnbilled,
        ];

        return inertia_view('super.finance.warehouse', $data);
    }

    // =========================================================================
    // 6. LAPORAN KEUNTUNGAN & LABA RUGI (P&L)
    // =========================================================================
    public function profit_loss(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $invoices = $this->getInvoicesData();
        $expenses = $this->getExpensesData();

        $selectedPeriod = $request->query('period', 'this_month'); // 'this_month', 'last_month', 'this_year', 'all'

        // Hitung Pendapatan
        $revStorage = 42500000;
        $revLolo = 38000000;
        $revWarehouse = 35500000;
        $revWashing = 9800000;
        $revRepair = 14200000;
        $revReeferMonitoring = 12000000;

        $totalRevenue = $revStorage + $revLolo + $revWarehouse + $revWashing + $revRepair + $revReeferMonitoring;

        // Hitung Beban Pokok Pendapatan (COGS / Direct Costs)
        $cogsBBM = 18500000;
        $cogsTKBM = 15200000;
        $cogsListrikReefer = 9800000;
        $totalCOGS = $cogsBBM + $cogsTKBM + $cogsListrikReefer;

        $grossProfit = $totalRevenue - $totalCOGS;
        $grossMargin = $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 1) : 0;

        // Hitung Beban Operasional (OPEX)
        $opexMaintenance = 12400000;
        $opexOffice = 4500000;
        $opexSecurityCleaning = 3500000;
        $opexInsuranceTaxes = 6200000;
        $totalOPEX = $opexMaintenance + $opexOffice + $opexSecurityCleaning + $opexInsuranceTaxes;

        $operatingProfit = $grossProfit - $totalOPEX;
        $netProfitMargin = $totalRevenue > 0 ? round(($operatingProfit / $totalRevenue) * 100, 1) : 0;

        // Monthly Financial Trend (6 Bulan Terakhir)
        $monthlyTrends = [
            ['month' => 'Apr 2026', 'revenue' => 110000000, 'expense' => 52000000, 'profit' => 58000000],
            ['month' => 'Mei 2026', 'revenue' => 125000000, 'expense' => 58000000, 'profit' => 67000000],
            ['month' => 'Jun 2026', 'revenue' => 138000000, 'expense' => 61000000, 'profit' => 77000000],
            ['month' => 'Jul 2026', 'revenue' => 142000000, 'expense' => 64000000, 'profit' => 78000000],
            ['month' => 'Agu 2026', 'revenue' => 148000000, 'expense' => 66000000, 'profit' => 82000000],
            ['month' => 'Sep 2026', 'revenue' => $totalRevenue, 'expense' => ($totalCOGS + $totalOPEX), 'profit' => $operatingProfit],
        ];

        $data = [
            'title' => 'Laporan Laba Rugi & Keuntungan Depo | Keuangan Super Admin',
            'settings' => $settings,
            'selectedPeriod' => $selectedPeriod,
            'totalRevenue' => $totalRevenue,
            'totalCOGS' => $totalCOGS,
            'grossProfit' => $grossProfit,
            'grossMargin' => $grossMargin,
            'totalOPEX' => $totalOPEX,
            'operatingProfit' => $operatingProfit,
            'netProfitMargin' => $netProfitMargin,
            'revenueBreakdown' => [
                'Storage Yard Kontainer' => $revStorage,
                'Lift-On & Lift-Off (LoLo)' => $revLolo,
                'Storage Gudang & Kargo' => $revWarehouse,
                'Pencucian (Washing Steam)' => $revWashing,
                'Perbaikan Kontainer (Repair)' => $revRepair,
                'Monitoring Listrik Plug Reefer' => $revReeferMonitoring,
            ],
            'cogsBreakdown' => [
                'Bahan Bakar Solar Reach Stacker & Forklift' => $cogsBBM,
                'Upah Buruh & Tenaga Kerja TKBM' => $cogsTKBM,
                'Listrik PLN & Genset Reefer' => $cogsListrikReefer,
            ],
            'opexBreakdown' => [
                'Perawatan & Sparepart Alat Berat' => $opexMaintenance,
                'Pajak, Retribusi & Asuransi Depo' => $opexInsuranceTaxes,
                'Operasional & Perlengkapan Kantor' => $opexOffice,
                'Kebersihan, K3 & Pengamanan Depo' => $opexSecurityCleaning,
            ],
            'monthlyTrends' => $monthlyTrends,
        ];

        return inertia_view('super.finance.profit_loss', $data);
    }

    // =========================================================================
    // 7. BIAYA OPERASIONAL & BEBAN PENGELUARAN
    // =========================================================================
    public function expenses(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $expenses = $this->getExpensesData();
        $categoryFilter = $request->query('category', 'all');

        if ($categoryFilter !== 'all' && !empty($categoryFilter)) {
            $expenses = collect($expenses)->filter(fn($e) => $e['category'] === $categoryFilter)->values()->all();
        }

        $totalExpenses = collect($expenses)->sum('amount');

        $data = [
            'title' => 'Catatan Biaya & Beban Operasional | Keuangan Super Admin',
            'expenses' => $expenses,
            'settings' => $settings,
            'totalExpenses' => $totalExpenses,
            'categoryFilter' => $categoryFilter,
        ];

        return inertia_view('super.finance.expenses', $data);
    }

    public function expense_store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'description' => 'required|string',
        ]);

        $trxNum = 'EXP/' . date('Y/m/') . rand(100, 999);

        $newExp = [
            'id' => time(),
            'transaction_number' => $trxNum,
            'transaction_type' => 'expense',
            'category' => $request->category,
            'amount' => (float)$request->amount,
            'transaction_date' => $request->transaction_date,
            'payment_method' => $request->payment_method ?? 'Transfer Bank',
            'description' => $request->description,
            'reference_number' => $request->reference_number ?? ('REF-' . time()),
            'pic_name' => $request->pic_name ?? (auth()->user()?->name ?? 'Super Admin'),
        ];

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_transactions')) {
            try {
                FinancialTransaction::create($newExp);
            } catch (\Throwable $e) {}
        }

        $custom = session('expenses_custom_data', []);
        array_unshift($custom, $newExp);
        session(['expenses_custom_data' => $custom]);

        return redirect()->route('super.finance.expenses')->with('success', "Pengeluaran '{$request->category}' sebesar Rp " . number_format($request->amount, 0, ',', '.') . " berhasil dicatat ke sistem.");
    }

    public function expense_destroy(Request $request, $id)
    {
        $deleted = session('expenses_deleted_ids', []);
        $deleted[] = (string)$id;
        session(['expenses_deleted_ids' => array_unique($deleted)]);

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_transactions')) {
            try {
                FinancialTransaction::where('id', $id)->delete();
            } catch (\Throwable $e) {}
        }

        return redirect()->route('super.finance.expenses')->with('success', 'Catatan pengeluaran operasional berhasil dihapus.');
    }

    // =========================================================================
    // 8. PENGATURAN PPN & FINANSIAL
    // =========================================================================
    public function settings()
    {
        $settings = $this->getFinanceSettings();

        $data = [
            'title' => 'Pengaturan PPN & Pajak Finansial | Keuangan Super Admin',
            'settings' => $settings,
        ];

        return inertia_view('super.finance.settings', $data);
    }

    public function settings_update(Request $request)
    {
        $request->validate([
            'ppn_rate' => 'required|numeric|min:0|max:100',
            'ppn_mode' => 'required|in:exclude,include',
            'company_name' => 'required|string',
            'company_npwp' => 'required|string',
        ]);

        $fields = [
            'ppn_rate' => (float)$request->input('ppn_rate', 11.00),
            'ppn_active' => $request->has('ppn_active') ? '1' : '0',
            'ppn_mode' => $request->input('ppn_mode', 'exclude'),
            'pph23_rate' => (float)$request->input('pph23_rate', 2.00),
            'pph23_active' => $request->has('pph23_active') ? '1' : '0',
            'company_name' => $request->input('company_name'),
            'company_npwp' => $request->input('company_npwp'),
            'company_address' => $request->input('company_address'),
            'company_phone' => $request->input('company_phone'),
            'company_email' => $request->input('company_email'),
            'bank_bca_acc' => $request->input('bank_bca_acc'),
            'bank_bca_name' => $request->input('bank_bca_name'),
            'bank_mandiri_acc' => $request->input('bank_mandiri_acc'),
            'bank_mandiri_name' => $request->input('bank_mandiri_name'),
            'bank_bni_acc' => $request->input('bank_bni_acc'),
            'bank_bni_name' => $request->input('bank_bni_name'),
            'invoice_terms' => $request->input('invoice_terms'),
        ];

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_settings')) {
            try {
                foreach ($fields as $k => $v) {
                    FinancialSetting::setVal($k, $v, 'finance', 'Setting ' . $k);
                }
            } catch (\Throwable $e) {}
        }

        session(['finance_settings' => $fields]);

        return redirect()->route('super.finance.settings')->with('success', "Pengaturan PPN ({$request->ppn_rate}%) dan profil rekening perusahaan berhasil diperbarui!");
    }

    /**
     * Helper Generate Nomor Faktur Tagihan Otomatis
     * Format: 0003/04/INV/CSS/VII/2026 atau INV/2026/10/ICON-006
     */
    public function generateInvoiceNumber(string $type = 'warehouse_storage', ?string $custCode = null): string
    {
        $catCode = match($type) {
            'container_storage', 'storage_container' => '01',
            'container_lolo', 'lolo_container' => '02',
            'warehouse_storage', 'storage_gudang' => '04',
            'storage_outdoor' => '05',
            'custom', 'all' => '06',
            'handling' => '03',
            default => '04',
        };

        $year = date('Y');
        $month = date('m');
        $allInvoices = $this->getInvoicesData();
        $seq = count($allInvoices) + 1;

        if (!empty($custCode)) {
            $cleanedCode = preg_replace('/[^A-Za-z0-9]/', '', strtoupper($custCode));
            $seqStr = str_pad($seq, 3, '0', STR_PAD_LEFT);
            return "INV/{$year}/{$month}/{$cleanedCode}-{$seqStr}";
        }

        $monthRoman = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ][(int)date('n')];

        $seqStr = str_pad($seq, 4, '0', STR_PAD_LEFT);
        return "{$seqStr}/{$catCode}/INV/CSS/{$monthRoman}/{$year}";
    }

    /**
     * Generate Invoice Otomatis Berdasarkan General atau Custom Customer Rules
     */
    public function invoice_generate(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'rule_type' => 'required|in:general,custom',
            'period_type' => 'required|in:both_periods,first_half,second_half,full_month,custom',
            'period_month' => 'nullable|string',
            'categories' => 'required|array|min:1',
        ]);

        $customerId = $request->input('customer_id');
        $ruleType = $request->input('rule_type', 'general');
        $periodType = $request->input('period_type', 'full_month');
        $periodMonth = $request->input('period_month', date('Y-m'));
        $selectedCategories = $request->input('categories', []);

        // Bersihkan daftar deleted_refs di session jika user men-trigger generate ulang
        session()->forget('invoices_deleted_refs');

        $allRules = $this->getInvoiceBillingRules();
        $generalRule = $allRules['general'];
        $customerRule = $allRules['customers'][(string)$customerId] ?? null;

        // Tentukan aturan yang dipakai (Custom atau General)
        $activeRule = ($ruleType === 'custom' && $customerRule) ? $customerRule : $generalRule;

        // Ambil info Customer
        $customer = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('customer')) {
            $customer = Customer::where('customer_id', $customerId)->first();
        }

        $customerName = $customer ? $customer->name : ($customerRule['customer_name'] ?? 'Pelanggan Depo');
        $customerCode = $customer ? (!empty($customer->short_name) ? $customer->short_name : ($customer->customer_code ?? 'CUST')) : ($customerRule['customer_code'] ?? 'CUST');

        // Cek Kontrak Pelanggan di customer_contracts
        $contract = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('customer_contracts')) {
            $contract = CustomerContract::where('customer_id', $customerId)
                ->where('status', '!=', 'terminated')
                ->orderBy('created_at', 'desc')
                ->first();
        }

        $rates = $this->resolveContainerRatesForCustomer($customerId, $allRules, $ruleType);
        $isIconCustomer = ((int)$customerId === 12 || stripos($customerName, 'ICON') !== false || stripos($customerCode, 'ICON') !== false);
        $isDailyDeliveryBilling = $isIconCustomer || ($ruleType === 'custom') || ($contract && in_array($contract->billing_cycle, ['biweekly', '2 Periode', '2 Periode (01-15 & 16-31)']));

        // Ambil siklus 1 prefix receiving & delivery untuk customer ini
        $pairedData = $this->getPairedContainerCycles($customerId, $customerName);
        if ($isDailyDeliveryBilling && !empty($pairedData['months']) && !in_array($periodMonth, $pairedData['months'])) {
            // Jika bulan yang dipilih tidak memiliki data delivery, otomatis gunakan bulan delivery terbaru yang tersedia
            $periodMonth = end($pairedData['months']);
        }

        // Jika pilih "both_periods" (2 Periode Sekaligus: 01-15 & 16-31), jalankan sinkronisasi 2 periode otomatis
        if ($periodType === 'both_periods') {
            $this->syncAutoContainerInvoices((int)$customerId, $periodMonth);
            $b1 = $this->buildDailyDeliveryBreakdown($pairedData['paired'], $periodMonth, 'first_half', $rates, $selectedCategories);
            $b2 = $this->buildDailyDeliveryBreakdown($pairedData['paired'], $periodMonth, 'second_half', $rates, $selectedCategories);
            $total1 = round($b1['subtotal'] * (1 + ($rates['tax_rate'] / 100)));
            $total2 = round($b2['subtotal'] * (1 + ($rates['tax_rate'] / 100)));

            return redirect()->route('super.finance.invoices')->with(
                'success',
                "2 Invoice Otomatis ({$customerName}) berhasil disinkronkan dari siklus 1 Prefix Receiving & Delivery! " .
                "Periode 1 (01-15): {$b1['total_boxes']} Kontainer (Rp " . number_format($total1, 0, ',', '.') . ") & " .
                "Periode 2 (16-{$b2['end_day']}): {$b2['total_boxes']} Kontainer (Rp " . number_format($total2, 0, ',', '.') . ")."
            );
        }

        // Tentukan Range Tanggal Periode
        $parsedMonth = Carbon::parse($periodMonth . '-01');
        $monthDays = (int)$parsedMonth->daysInMonth;
        $monthName = $parsedMonth->translatedFormat('F Y');
        $yearStr = $parsedMonth->format('Y');

        if ($periodType === 'first_half') {
            $startDate = $parsedMonth->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $parsedMonth->copy()->startOfMonth()->addDays(14)->format('Y-m-d'); // 01 - 15
            $periodLabel = "Periode 01 - 15 {$monthName}";
            $durationDays = 15;
        } elseif ($periodType === 'second_half') {
            $startDate = $parsedMonth->copy()->startOfMonth()->addDays(15)->format('Y-m-d'); // 16 - end
            $endDate = $parsedMonth->copy()->endOfMonth()->format('Y-m-d');
            $periodLabel = "Periode 16 - {$monthDays} {$monthName}";
            $durationDays = $monthDays - 15;
        } elseif ($periodType === 'full_month') {
            $startDate = $parsedMonth->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $parsedMonth->copy()->endOfMonth()->format('Y-m-d');
            $periodLabel = "Bulan Penuh {$monthName}";
            $durationDays = $monthDays;
        } else {
            $startDate = $request->input('custom_start_date', date('Y-m-01'));
            $endDate = $request->input('custom_end_date', date('Y-m-d'));
            $durationDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
            $periodLabel = date('d/m/Y', strtotime($startDate)) . ' s/d ' . date('d/m/Y', strtotime($endDate));
        }

        $itemsData = [];
        $subtotal = 0;
        $breakdown = null;

        if ($isDailyDeliveryBilling && (in_array('lolo_container', $selectedCategories) || in_array('storage_container', $selectedCategories) || in_array('lolo_storage_container', $selectedCategories))) {
            $breakdown = $this->buildDailyDeliveryBreakdown(
                $pairedData['paired'],
                $periodMonth,
                $periodType,
                $rates,
                $selectedCategories,
                $startDate,
                $endDate
            );
            $periodLabel = $breakdown['period_label'];
            $itemsData = array_merge($itemsData, $breakdown['invoice_items']);
            $subtotal += $breakdown['subtotal'];
        } else {
            // 1. KATEGORI: STORAGE CONTAINER (General Batch Standar)
            if (in_array('storage_container', $selectedCategories) || in_array('lolo_storage_container', $selectedCategories)) {
                $stgRule = ($ruleType === 'custom' && isset($customerRule['storage_container'])) 
                    ? $customerRule['storage_container'] 
                    : ($generalRule['categories']['storage_container'] ?? []);

                $freeDays = (int)($stgRule['free_days'] ?? 5);
                $rate20 = (float)($stgRule['rate_20'] ?? 27500);
                $rate40 = (float)($stgRule['rate_40'] ?? 55000);
                $billableDays = max(1, $durationDays - $freeDays);

                $dbContainers20 = 0;
                $dbContainers40 = 0;
                if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('container')) {
                    $dbContainers20 = Container::where('customer_id', $customerId)
                        ->whereHas('detail.sizeRelation', fn($q) => $q->where('size_category', 'like', '%20%')->orWhere('code', 'like', '%20%'))
                        ->count();
                    $dbContainers40 = Container::where('customer_id', $customerId)
                        ->whereHas('detail.sizeRelation', fn($q) => $q->where('size_category', 'like', '%40%')->orWhere('code', 'like', '%40%'))
                        ->count();
                }

                $qty20 = $dbContainers20 > 0 ? min(35, $dbContainers20) : 25;
                $qty40 = $dbContainers40 > 0 ? min(20, $dbContainers40) : 15;

                $totalLine20 = $qty20 * $billableDays * $rate20;
                $totalLine40 = $qty40 * $billableDays * $rate40;

                $itemsData[] = [
                    'item_type' => 'storage_container',
                    'reference_no' => 'STG-20FT-' . strtoupper(substr(md5($periodLabel . '20'), 0, 6)),
                    'description' => "Storage Penumpukan Kontainer 20ft GP - {$periodLabel} ({$qty20} Box × {$billableDays} Hari Tagih)",
                    'size_type' => '20ft GP',
                    'quantity' => $qty20 * $billableDays,
                    'unit' => 'Box/Hari',
                    'unit_price' => $rate20,
                    'duration_days' => $durationDays,
                    'free_days' => $freeDays,
                    'billable_days' => $billableDays,
                    'total_price' => $totalLine20,
                ];
                $subtotal += $totalLine20;

                $itemsData[] = [
                    'item_type' => 'storage_container',
                    'reference_no' => 'STG-40FT-' . strtoupper(substr(md5($periodLabel . '40'), 0, 6)),
                    'description' => "Storage Penumpukan Kontainer 40ft HC - {$periodLabel} ({$qty40} Box × {$billableDays} Hari Tagih)",
                    'size_type' => '40ft HC',
                    'quantity' => $qty40 * $billableDays,
                    'unit' => 'Box/Hari',
                    'unit_price' => $rate40,
                    'duration_days' => $durationDays,
                    'free_days' => $freeDays,
                    'billable_days' => $billableDays,
                    'total_price' => $totalLine40,
                ];
                $subtotal += $totalLine40;
            }

            // 2. KATEGORI: LOLO CONTAINER (General Batch Standar)
            if (in_array('lolo_container', $selectedCategories) || in_array('lolo_storage_container', $selectedCategories)) {
                $loloRule = ($ruleType === 'custom' && isset($customerRule['lolo_container'])) 
                    ? $customerRule['lolo_container'] 
                    : ($generalRule['categories']['lolo_container'] ?? []);

                $rateLolo20 = (float)($loloRule['rate_20'] ?? 225000);
                $rateLolo40 = (float)($loloRule['rate_40'] ?? 350000);

                $recCount = 0;
                $delCount = 0;
                if ($this->isDatabaseConnected()) {
                    if (\Illuminate\Support\Facades\Schema::hasTable('container_lolo')) {
                        $recCount = \Illuminate\Support\Facades\DB::table('container_lolo')
                            ->where('customer_id', $customerId)
                            ->where(function($q) { $q->where('movement_type', 'Receiving')->orWhereNull('movement_type'); })
                            ->count();
                        $delCount = \Illuminate\Support\Facades\DB::table('container_lolo')
                            ->where('customer_id', $customerId)
                            ->where('movement_type', 'Delivery')
                            ->count();
                    } else {
                        if (\Illuminate\Support\Facades\Schema::hasTable('container_receiving')) {
                            $recCount = \Illuminate\Support\Facades\DB::table('container_receiving')->where('customer_id', $customerId)->count();
                        }
                        if (\Illuminate\Support\Facades\Schema::hasTable('container_delivery')) {
                            $delCount = \Illuminate\Support\Facades\DB::table('container_delivery')->where('customer_id', $customerId)->count();
                        }
                    }
                }

                $lifts20 = $recCount > 0 ? min(24, max(5, (int)round($recCount / 30))) : 20;
                $lifts40 = $delCount > 0 ? min(16, max(3, (int)round($delCount / 35))) : 12;

                $totalLolo20 = $lifts20 * $rateLolo20;
                $totalLolo40 = $lifts40 * $rateLolo40;

                $itemsData[] = [
                    'item_type' => 'lolo_container',
                    'reference_no' => 'LOLO-20FT-' . strtoupper(substr(md5($periodLabel . 'L20'), 0, 6)),
                    'description' => "LoLo Lift-On & Lift-Off Kontainer 20ft (Reach Stacker) - {$periodLabel}",
                    'size_type' => '20ft GP',
                    'quantity' => $lifts20,
                    'unit' => 'Lift',
                    'unit_price' => $rateLolo20,
                    'duration_days' => 0,
                    'free_days' => 0,
                    'billable_days' => 0,
                    'total_price' => $totalLolo20,
                ];
                $subtotal += $totalLolo20;

                $itemsData[] = [
                    'item_type' => 'lolo_container',
                    'reference_no' => 'LOLO-40FT-' . strtoupper(substr(md5($periodLabel . 'L40'), 0, 6)),
                    'description' => "LoLo Lift-On & Lift-Off Kontainer 40ft (Reach Stacker) - {$periodLabel}",
                    'size_type' => '40ft HC',
                    'quantity' => $lifts40,
                    'unit' => 'Lift',
                    'unit_price' => $rateLolo40,
                    'duration_days' => 0,
                    'free_days' => 0,
                    'billable_days' => 0,
                    'total_price' => $totalLolo40,
                ];
                $subtotal += $totalLolo40;
            }
        }

        // 3. KATEGORI: STORAGE GUDANG / INDOOR
        if (in_array('storage_gudang', $selectedCategories) || in_array('storage_indoor', $selectedCategories)) {
            $gudangRule = ($ruleType === 'custom' && (isset($customerRule['storage_indoor']) || isset($customerRule['storage_gudang']))) 
                ? ($customerRule['storage_indoor'] ?? $customerRule['storage_gudang']) 
                : ($generalRule['categories']['storage_indoor'] ?? ($generalRule['categories']['storage_gudang'] ?? []));

            $rateGudang = (float)($gudangRule['default_rate'] ?? 35000);
            $area = 300; // 300 m2 standard
            // Jika 2 periode (half month), proporsional
            $factor = ($periodType === 'first_half' || $periodType === 'second_half') ? 0.5 : 1.0;
            $totalGudang = round($area * $rateGudang * $factor);

            $itemsData[] = [
                'item_type' => 'storage_gudang',
                'reference_no' => 'WRH-IN-' . strtoupper(substr(md5($periodLabel . 'WRH'), 0, 6)),
                'description' => "Storage Sewa Ruang Gudang Indoor Tertutup - {$periodLabel} ({$area} m²)",
                'size_type' => 'm²',
                'quantity' => $area,
                'unit' => 'm²',
                'unit_price' => round($rateGudang * $factor),
                'duration_days' => $durationDays,
                'free_days' => 0,
                'billable_days' => $durationDays,
                'total_price' => $totalGudang,
            ];
            $subtotal += $totalGudang;
        }

        // 4. KATEGORI: STORAGE OUTDOOR
        if (in_array('storage_outdoor', $selectedCategories)) {
            $outdoorRule = ($ruleType === 'custom' && isset($customerRule['storage_outdoor'])) 
                ? $customerRule['storage_outdoor'] 
                : ($generalRule['categories']['storage_outdoor'] ?? []);

            $rateOutdoor = (float)($outdoorRule['default_rate'] ?? 25000);
            $areaOut = 200; // 200 m2
            $factor = ($periodType === 'first_half' || $periodType === 'second_half') ? 0.5 : 1.0;
            $totalOutdoor = round($areaOut * $rateOutdoor * $factor);

            $itemsData[] = [
                'item_type' => 'storage_outdoor',
                'reference_no' => 'WRH-OUT-' . strtoupper(substr(md5($periodLabel . 'OUT'), 0, 6)),
                'description' => "Storage Penumpukan Kargo Area Outdoor / Open Yard - {$periodLabel} ({$areaOut} m²)",
                'size_type' => 'm²',
                'quantity' => $areaOut,
                'unit' => 'm²',
                'unit_price' => round($rateOutdoor * $factor),
                'duration_days' => $durationDays,
                'free_days' => 0,
                'billable_days' => $durationDays,
                'total_price' => $totalOutdoor,
            ];
            $subtotal += $totalOutdoor;
        }

        // PPN & Grand Total
        $taxRate = (float)($activeRule['tax_rate'] ?? 11.0);
        $taxMode = $activeRule['tax_mode'] ?? 'exclude';
        if ($taxMode === 'include') {
            $taxAmount = $subtotal - ($subtotal / (1 + ($taxRate / 100)));
            $grandTotal = $subtotal;
        } else {
            $taxAmount = round($subtotal * ($taxRate / 100));
            $grandTotal = $subtotal + $taxAmount;
        }

        // Due date calculation
        $dueDays = (int)($activeRule['due_days'] ?? 30);
        $issueDate = $breakdown ? ($breakdown['end_date'] ?? date('Y-m-d')) : date('Y-m-d');
        $dueDate = Carbon::parse($issueDate)->addDays($dueDays)->format('Y-m-d');

        // Invoice type
        $invType = count($selectedCategories) === 1 ? reset($selectedCategories) : ($ruleType === 'custom' || $isDailyDeliveryBilling ? 'custom' : 'all');

        $pCode = $periodType === 'first_half' ? 'P1' : ($periodType === 'second_half' ? 'P2' : 'FULL');
        $shortCode = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $customerCode), 0, 6));
        $jobRef = 'JOB/' . ($yearStr ?? date('Y')) . '/' . sprintf('%02d', (int)$parsedMonth->format('m')) . '/' . $shortCode . '-' . $pCode;

        // Cek apakah sudah ada invoice dengan payment_reference yang sama agar di-update, bukan duplikat
        $existingInv = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            $existingInv = Invoice::where('customer_id', $customerId)
                ->where('payment_reference', $jobRef)
                ->first();
        }

        // Generate invoice number
        $invNum = $existingInv ? $existingInv->invoice_number : $this->generateInvoiceNumber($invType, $customerCode);

        // Prepare notes
        $boxCountInfo = $breakdown ? " Total {$breakdown['total_boxes']} Box selesai 1 siklus Receiving & Delivery." : '';
        $ruleNote = ($isDailyDeliveryBilling || $ruleType === 'custom')
            ? "Otomatis LOLO & Storage Box Container (1 Prefix Receiving & Delivery) - {$customerName} ({$periodLabel}).{$boxCountInfo}"
            : "General Invoice Rules Depo: Siklus Bulanan ({$periodLabel}).";

        $newInvoice = [
            'invoice_number' => $invNum,
            'customer_id' => $customerId,
            'customer_name' => $customerName,
            'customer_code' => $customerCode,
            'contract_id' => $contract?->id ?? null,
            'invoice_type' => $invType,
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'status' => $existingInv ? $existingInv->status : 'unpaid',
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'tax_mode' => $taxMode,
            'discount_amount' => 0,
            'grand_total' => $grandTotal,
            'paid_amount' => $existingInv ? $existingInv->paid_amount : 0,
            'payment_reference' => $jobRef,
            'payment_terms' => "Net {$dueDays} Hari (" . ($isDailyDeliveryBilling ? '2 Periode: 01-15 & 16-31' : ucfirst($ruleType) . ' Rule') . ")",
            'notes' => "Tagihan {$customerName} - {$periodLabel}. {$ruleNote}",
            'terms_and_conditions' => "1. Pembayaran ditransfer ke rekening resmi PT Cipta Sinergi Sejahtera selambatnya {$dueDays} hari kalender sejak faktur diterbitkan.\n2. Perhitungan biaya mengacu pada aturan " . ($isDailyDeliveryBilling ? 'kontrak khusus pelanggan (1 prefix receiving & delivery dirinci per hari delivery)' : 'standar operasional umum depo') . ".",
            'created_by' => auth()->user()?->name ?? 'Super Admin (Generator)',
        ];

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            try {
                DB::beginTransaction();
                if ($existingInv) {
                    $existingInv->update($newInvoice);
                    InvoiceItem::where('invoice_id', $existingInv->invoice_id)->delete();
                    $dbInv = $existingInv;
                } else {
                    $dbInv = Invoice::create($newInvoice);
                }
                foreach ($itemsData as $it) {
                    $it['invoice_id'] = $dbInv->invoice_id;
                    InvoiceItem::create($it);
                }
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()->route('super.finance.invoices')->with('error', 'Gagal menyimpan invoice: ' . $e->getMessage());
            }
        }

        return redirect()->route('super.finance.invoices')->with('success', "Invoice {$invNum} untuk {$customerName} ({$periodLabel}) berhasil dibuat/diperbarui! Total: Rp " . number_format($grandTotal, 0, ',', '.'));
    }

    /**
     * Simpan / Perbarui Pengaturan General & Custom Customer Invoice Rules
     */
    public function invoice_rules_update(Request $request)
    {
        $action = $request->input('action_type', 'update_general');
        $allRules = $this->getInvoiceBillingRules();

        if ($action === 'update_general') {
            // Update general 4 categories and defaults
            $allRules['general']['billing_cycle'] = $request->input('general_billing_cycle', 'monthly');
            $allRules['general']['due_days'] = (int)$request->input('general_due_days', 30);
            $allRules['general']['tax_rate'] = (float)$request->input('general_tax_rate', 11.0);
            $allRules['general']['tax_mode'] = $request->input('general_tax_mode', 'exclude');

            // 1. Storage Indoor (Gudang)
            $indoorRate = (float)$request->input('rate_storage_indoor', $request->input('rate_storage_gudang', 35000));
            if (isset($allRules['general']['categories']['storage_gudang'])) {
                $allRules['general']['categories']['storage_gudang']['default_rate'] = $indoorRate;
            }
            if (isset($allRules['general']['categories']['storage_indoor'])) {
                $allRules['general']['categories']['storage_indoor']['default_rate'] = $indoorRate;
            }

            // 2. Storage Outdoor
            if (isset($allRules['general']['categories']['storage_outdoor'])) {
                $allRules['general']['categories']['storage_outdoor']['default_rate'] = (float)$request->input('rate_storage_outdoor', 25000);
            }

            // 3. LOLO & Storage Box Container
            if (isset($allRules['general']['categories']['storage_container'])) {
                $allRules['general']['categories']['storage_container']['rate_20'] = (float)$request->input('rate_storage_container_20', 27500);
                $allRules['general']['categories']['storage_container']['rate_40'] = (float)$request->input('rate_storage_container_40', 55000);
                $allRules['general']['categories']['storage_container']['free_days'] = (int)$request->input('free_days_storage_container', 5);
            }

            if (isset($allRules['general']['categories']['lolo_container'])) {
                $allRules['general']['categories']['lolo_container']['rate_20'] = (float)$request->input('rate_lolo_20', 225000);
                $allRules['general']['categories']['lolo_container']['rate_40'] = (float)$request->input('rate_lolo_40', 350000);
            }

            $msg = 'Pengaturan General Invoice Rules (3 Jenis Tagihan) berhasil diperbarui!';
        } elseif ($action === 'update_customer') {
            $custId = (string)$request->input('customer_id');
            $ruleType = $request->input('rule_type', 'custom');

            if (!isset($allRules['customers'][$custId])) {
                $custData = \Illuminate\Support\Facades\DB::table('customer')->where('customer_id', $custId)->first();
                $allRules['customers'][$custId] = [
                    'customer_id' => (int)$custId,
                    'customer_name' => $custData ? $custData->name : 'Customer ' . $custId,
                    'customer_code' => $custData ? ($custData->customer_code ?? $custData->short_name ?? 'CUST') : 'CUST',
                ];
            }

            $allRules['customers'][$custId]['rule_type'] = $ruleType;
            $allRules['customers'][$custId]['billing_cycle'] = $request->input('customer_billing_cycle', 'biweekly');
            $allRules['customers'][$custId]['due_days'] = (int)$request->input('customer_due_days', 14);
            $allRules['customers'][$custId]['period_1'] = $request->input('customer_period_1', '01 - 15');
            $allRules['customers'][$custId]['period_2'] = $request->input('customer_period_2', '16 - 30/31');
            
            $inputCats = (array)$request->input('customer_categories', ['lolo_storage_container']);
            $finalCats = [];
            foreach ($inputCats as $cat) {
                if ($cat === 'lolo_storage_container') {
                    $finalCats[] = 'lolo_storage_container';
                    $finalCats[] = 'storage_container';
                    $finalCats[] = 'lolo_container';
                } elseif ($cat === 'storage_indoor' || $cat === 'storage_gudang') {
                    $finalCats[] = 'storage_indoor';
                    $finalCats[] = 'storage_gudang';
                } else {
                    $finalCats[] = $cat;
                }
            }
            $allRules['customers'][$custId]['active_categories'] = array_values(array_unique($finalCats));
            
            // Custom rates
            $allRules['customers'][$custId]['storage_container'] = [
                'rate_20' => (float)$request->input('cust_storage_20', 25000),
                'rate_40' => (float)$request->input('cust_storage_40', 50000),
                'free_days' => (int)$request->input('cust_free_days', 7),
                'unit' => 'Box/Hari',
            ];
            $allRules['customers'][$custId]['lolo_container'] = [
                'rate_20' => (float)$request->input('cust_lolo_20', 200000),
                'rate_40' => (float)$request->input('cust_lolo_40', 325000),
                'unit' => 'Lift/Gerakan',
            ];
            $allRules['customers'][$custId]['notes'] = $request->input('customer_notes', '');

            $custName = $allRules['customers'][$custId]['customer_name'];
            $msg = "Pengaturan Rules Khusus untuk customer {$custName} berhasil disimpan!";
        }

        // Simpan ke database
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('financial_settings')) {
            try {
                FinancialSetting::updateOrCreate(
                    ['setting_key' => 'invoice_billing_rules'],
                    [
                        'setting_value' => json_encode($allRules, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                        'setting_group' => 'finance',
                        'description' => 'Konfigurasi General & Custom Invoice Billing Rules',
                    ]
                );
            } catch (\Throwable $e) {}
        }

        return redirect()->route('super.finance.invoices')->with('success', $msg);
    }

    // =========================================================================
    // 9. INVOICE ACTIONS: CREATE, STORE, EDIT, UPDATE, PAY, DESTROY, PRINT
    // =========================================================================

    /**
     * Halaman Khusus Pembuatan Invoice Baru (Invoice Builder Page)
     */
    public function invoice_create(Request $request)
    {
        $settings = $this->getFinanceSettings();
        $customers = $this->getCustomersData();
        $defaultType = $request->query('type', 'warehouse_storage');
        $nextInvoiceNumber = $this->generateInvoiceNumber($defaultType);

        $selectedCustomerId = $request->query('customer_id');
        $selectedCustomer = null;
        if ($selectedCustomerId) {
            $selectedCustomer = collect($customers)->firstWhere('id', (int)$selectedCustomerId);
        }

        $tariffs = Tariff::where('is_active', true)->orderBy('category')->orderBy('service_name')->get();

        $data = [
            'title' => 'Buat Faktur Tagihan Baru (Invoice Builder) | Keuangan Super Admin',
            'settings' => $settings,
            'customers' => $customers,
            'tariffs' => $tariffs,
            'nextInvoiceNumber' => $nextInvoiceNumber,
            'defaultType' => $defaultType,
            'selectedCustomer' => $selectedCustomer,
            'currentDate' => date('Y-m-d'),
            'dueDate' => date('Y-m-d', strtotime('+30 days')),
        ];

        return inertia_view('super.finance.invoice_create', $data);
    }

    public function invoice_store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'invoice_type' => 'required|string',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'item_description' => 'required|array|min:1',
            'item_price' => 'required|array|min:1',
        ]);

        $settings = $this->getFinanceSettings();
        $taxRate = $request->has('tax_rate') ? (float)$request->tax_rate : (float)($settings['ppn_rate'] ?? 11.00);
        $taxMode = $request->input('tax_mode', $settings['ppn_mode'] ?? 'exclude');

        // Kalkulasi Subtotal Items
        $subtotal = 0;
        $itemsData = [];
        $descriptions = $request->input('item_description', []);
        $prices = $request->input('item_price', []);
        $quantities = $request->input('item_quantity', []);
        $units = $request->input('item_unit', []);
        $sizes = $request->input('item_size', []);
        $refs = $request->input('item_reference', []);

        foreach ($descriptions as $idx => $desc) {
            if (empty(trim($desc))) continue;
            $qty = (float)($quantities[$idx] ?? 1);
            $price = (float)($prices[$idx] ?? 0);
            $lineTotal = $qty * $price;
            $subtotal += $lineTotal;

            $itemsData[] = [
                'item_type' => $request->invoice_type ?? 'other',
                'reference_no' => $refs[$idx] ?? '-',
                'description' => trim($desc),
                'size_type' => $sizes[$idx] ?? 'Standard',
                'quantity' => $qty,
                'unit' => $units[$idx] ?? 'Unit',
                'unit_price' => $price,
                'duration_days' => 0,
                'free_days' => 0,
                'billable_days' => 0,
                'total_price' => $lineTotal,
            ];
        }

        $discount = (float)$request->input('discount_amount', 0);
        $otherFees = (float)$request->input('other_fees', 0);
        $taxable = max(0, $subtotal - $discount);

        if ($taxMode === 'include') {
            $taxAmount = $taxable - ($taxable / (1 + ($taxRate / 100)));
            $grandTotal = $taxable + $otherFees;
        } else {
            $taxAmount = $taxable * ($taxRate / 100);
            $grandTotal = $taxable + $taxAmount + $otherFees;
        }

        $invNum = $request->input('invoice_number');
        if (empty($invNum)) {
            $invNum = $this->generateInvoiceNumber($request->invoice_type);
        }

        $dbInvoice = [
            'invoice_number' => $invNum,
            'customer_id' => $request->customer_id ? (int)$request->customer_id : null,
            'customer_name' => $request->customer_name,
            'customer_code' => $request->customer_code ?? 'CUST-00',
            'contract_id' => $request->contract_id ? (int)$request->contract_id : null,
            'invoice_type' => $request->invoice_type,
            'issue_date' => $request->issue_date,
            'due_date' => $request->due_date,
            'status' => $request->input('status', 'unpaid'),
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'tax_mode' => $taxMode,
            'discount_amount' => $discount,
            'grand_total' => $grandTotal,
            'paid_amount' => $request->input('status') === 'paid' ? $grandTotal : 0,
            'paid_at' => $request->input('status') === 'paid' ? Carbon::now() : null,
            'payment_method' => $request->input('payment_method', 'Bank BRI'),
            'payment_reference' => $request->input('bank_account', $settings['bank_bri_acc'] ?? '0328 - 01 - 001835 - 56 - 1'),
            'payment_terms' => $request->payment_terms ?? 'Net 30',
            'notes' => $request->notes ?? "Mohon transfer ke :\n1. Bank BRI\nNo. Rekening (IDR) : 0328 - 01 - 001835 - 56 - 1\nCIPTA SINERGI SEJAHTERA",
            'terms_and_conditions' => $request->terms_and_conditions ?? ($settings['invoice_terms'] ?? ''),
            'created_by' => auth()->user()?->name ?? 'Super Admin',
        ];

        $realInvoiceId = null;

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            try {
                DB::beginTransaction();
                $createdInv = Invoice::create($dbInvoice);
                $realInvoiceId = $createdInv->invoice_id;

                foreach ($itemsData as $it) {
                    $it['invoice_id'] = $realInvoiceId;
                    InvoiceItem::create($it);
                }
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan invoice ke database: ' . $e->getMessage());
            }
        }

        $targetId = $realInvoiceId ?? time();

        // Update session cache
        $customInvoices = session('invoices_custom_data', []);
        $sessionInvoice = array_merge($dbInvoice, [
            'id' => $targetId,
            'invoice_id' => $targetId,
            'items' => $itemsData,
        ]);
        array_unshift($customInvoices, $sessionInvoice);
        session(['invoices_custom_data' => $customInvoices]);

        if ($request->input('action_type') === 'save_and_print') {
            return redirect()->route('super.finance.invoice_print', $targetId)->with('success', "Invoice {$invNum} berhasil dibuat & tersimpan di database!");
        }

        return redirect()->route('super.finance.invoices')->with('success', "Invoice baru {$invNum} dengan total Rp " . number_format($grandTotal, 0, ',', '.') . " berhasil disimpan ke database!");
    }

    /**
     * Halaman Edit Invoice
     */
    public function invoice_edit(Request $request, $id)
    {
        $settings = $this->getFinanceSettings();
        $customers = $this->getCustomersData();
        $tariffs = Tariff::where('is_active', true)->orderBy('category')->orderBy('service_name')->get();

        $invoice = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            $dbInv = Invoice::with(['items', 'customer'])->where('invoice_id', $id)->orWhere('invoice_number', $id)->first();
            if ($dbInv) {
                $items = $dbInv->items->map(fn($it) => [
                    'id' => $it->id,
                    'item_type' => $it->item_type,
                    'reference_no' => $it->reference_no,
                    'description' => $it->description,
                    'size_type' => $it->size_type,
                    'quantity' => (float)$it->quantity,
                    'unit' => $it->unit,
                    'unit_price' => (float)$it->unit_price,
                    'duration_days' => (int)$it->duration_days,
                    'free_days' => (int)$it->free_days,
                    'billable_days' => (int)$it->billable_days,
                    'total_price' => (float)$it->total_price,
                ])->toArray();

                $invoice = [
                    'id' => $dbInv->invoice_id,
                    'invoice_id' => $dbInv->invoice_id,
                    'invoice_number' => $dbInv->invoice_number,
                    'customer_id' => $dbInv->customer_id,
                    'customer_name' => $dbInv->customer_name ?? ($dbInv->customer?->name ?? 'Customer Umum'),
                    'customer_code' => $dbInv->customer_code ?? ($dbInv->customer?->customer_code ?? 'CUST-00'),
                    'contract_id' => $dbInv->contract_id,
                    'invoice_type' => $dbInv->invoice_type,
                    'issue_date' => $dbInv->issue_date ? $dbInv->issue_date->format('Y-m-d') : date('Y-m-d'),
                    'due_date' => $dbInv->due_date ? $dbInv->due_date->format('Y-m-d') : date('Y-m-d', strtotime('+30 days')),
                    'status' => $dbInv->status,
                    'subtotal' => (float)$dbInv->subtotal,
                    'tax_rate' => (float)$dbInv->tax_rate,
                    'tax_amount' => (float)$dbInv->tax_amount,
                    'tax_mode' => $dbInv->tax_mode,
                    'discount_amount' => (float)$dbInv->discount_amount,
                    'grand_total' => (float)$dbInv->grand_total,
                    'paid_amount' => (float)$dbInv->paid_amount,
                    'paid_at' => $dbInv->paid_at ? $dbInv->paid_at->format('Y-m-d H:i') : null,
                    'payment_method' => $dbInv->payment_method,
                    'payment_reference' => $dbInv->payment_reference,
                    'payment_terms' => $dbInv->payment_terms ?? 'Net 30',
                    'notes' => $dbInv->notes,
                    'terms_and_conditions' => $dbInv->terms_and_conditions,
                    'created_by' => $dbInv->created_by ?? 'Super Admin',
                    'items' => $items,
                ];
            }
        }

        if (!$invoice) {
            $allInvoices = $this->getInvoicesData();
            $invoice = collect($allInvoices)->firstWhere('id', (int)$id) ?? collect($allInvoices)->firstWhere('invoice_number', $id);
        }

        if (!$invoice) {
            return redirect()->route('super.finance.invoices')->with('error', 'Invoice tidak ditemukan untuk diedit.');
        }

        $data = [
            'title' => 'Edit Faktur Tagihan ' . $invoice['invoice_number'] . ' | Keuangan Super Admin',
            'invoice' => $invoice,
            'settings' => $settings,
            'customers' => $customers,
            'tariffs' => $tariffs,
        ];

        return inertia_view('super.finance.invoice_edit', $data);
    }

    public function invoice_update(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'invoice_number' => 'required|string',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'item_description' => 'required|array|min:1',
            'item_price' => 'required|array|min:1',
        ]);

        $settings = $this->getFinanceSettings();
        $taxRate = $request->has('tax_rate') ? (float)$request->tax_rate : (float)($settings['ppn_rate'] ?? 11.00);
        $taxMode = $request->input('tax_mode', $settings['ppn_mode'] ?? 'exclude');

        $subtotal = 0;
        $itemsData = [];
        $descriptions = $request->input('item_description', []);
        $prices = $request->input('item_price', []);
        $quantities = $request->input('item_quantity', []);
        $units = $request->input('item_unit', []);
        $sizes = $request->input('item_size', []);
        $refs = $request->input('item_reference', []);

        foreach ($descriptions as $idx => $desc) {
            if (empty(trim($desc))) continue;
            $qty = (float)($quantities[$idx] ?? 1);
            $price = (float)($prices[$idx] ?? 0);
            $lineTotal = $qty * $price;
            $subtotal += $lineTotal;

            $itemsData[] = [
                'item_type' => $request->invoice_type ?? 'warehouse_storage',
                'reference_no' => $refs[$idx] ?? '-',
                'description' => trim($desc),
                'size_type' => $sizes[$idx] ?? 'Standard',
                'quantity' => $qty,
                'unit' => $units[$idx] ?? 'Unit',
                'unit_price' => $price,
                'duration_days' => 0,
                'free_days' => 0,
                'billable_days' => 0,
                'total_price' => $lineTotal,
            ];
        }

        $discount = (float)$request->input('discount_amount', 0);
        $otherFees = (float)$request->input('other_fees', 0);
        $taxable = max(0, $subtotal - $discount);

        if ($taxMode === 'include') {
            $taxAmount = $taxable - ($taxable / (1 + ($taxRate / 100)));
            $grandTotal = $taxable + $otherFees;
        } else {
            $taxAmount = $taxable * ($taxRate / 100);
            $grandTotal = $taxable + $taxAmount + $otherFees;
        }

        // Siapkan data khusus tabel invoices (HANYA kolom yang ada di database)
        $dbUpdate = [
            'invoice_number' => $request->invoice_number,
            'customer_name' => $request->customer_name,
            'customer_code' => $request->customer_code ?? 'CUST-00',
            'invoice_type' => $request->invoice_type ?? 'warehouse_storage',
            'issue_date' => $request->issue_date,
            'due_date' => $request->due_date,
            'status' => $request->input('status', 'unpaid'),
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'tax_mode' => $taxMode,
            'discount_amount' => $discount,
            'grand_total' => $grandTotal,
            'payment_method' => $request->input('payment_method', 'Bank BRI'),
            'payment_reference' => $request->input('bank_account', '0328 - 01 - 001835 - 56 - 1'),
            'payment_terms' => $request->payment_terms ?? 'Net 30',
            'notes' => $request->notes,
            'terms_and_conditions' => $request->terms_and_conditions,
        ];

        if ($request->input('status') === 'paid') {
            $dbUpdate['paid_amount'] = $grandTotal;
            $dbUpdate['paid_at'] = Carbon::now();
        }

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            try {
                DB::beginTransaction();
                Invoice::where('invoice_id', $id)->update($dbUpdate);
                InvoiceItem::where('invoice_id', $id)->delete();
                foreach ($itemsData as $it) {
                    $it['invoice_id'] = $id;
                    InvoiceItem::create($it);
                }
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()->back()->withInput()->with('error', 'Gagal memperbarui invoice di database: ' . $e->getMessage());
            }
        }

        $allInvoices = $this->getInvoicesData();
        $target = collect($allInvoices)->firstWhere('id', (int)$id) ?? [];
        $updatedInvoices = session('invoices_updated_data', []);
        $updatedInvoices[(string)$id] = array_merge($target, $dbUpdate, ['items' => $itemsData]);
        session(['invoices_updated_data' => $updatedInvoices]);

        if ($request->input('action_type') === 'save_and_print') {
            return redirect()->route('super.finance.invoice_print', $id)->with('success', "Invoice {$request->invoice_number} berhasil diperbarui & siap dicetak!");
        }

        return redirect()->route('super.finance.invoices')->with('success', "Faktur tagihan {$request->invoice_number} berhasil diperbarui di database!");
    }

    public function invoice_update_post(Request $request, $id)
    {
        return $this->invoice_update($request, $id);
    }

    public function invoice_pay(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'payment_reference' => 'nullable|string',
            'paid_at' => 'required|date',
        ]);

        $dbInv = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            $dbInv = Invoice::where('invoice_id', $id)->first();
        }

        $allInvoices = $this->getInvoicesData();
        $target = collect($allInvoices)->firstWhere('id', (int)$id);

        if (!$target && !$dbInv) {
            return redirect()->back()->with('error', 'Invoice tidak ditemukan.');
        }

        $grandTotal = $dbInv ? (float)$dbInv->grand_total : (float)($target['grand_total'] ?? 0);
        $invoiceNum = $dbInv ? $dbInv->invoice_number : ($target['invoice_number'] ?? '#');

        $updateData = [
            'status' => 'paid',
            'paid_amount' => $grandTotal,
            'paid_at' => Carbon::parse($request->paid_at)->format('Y-m-d H:i:s'),
            'payment_method' => $request->payment_method,
            'payment_reference' => $request->payment_reference ?? ('TRF-' . time()),
        ];

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            try {
                Invoice::where('invoice_id', $id)->update($updateData);
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal update status lunas: ' . $e->getMessage());
            }
        }

        $updatedInvoices = session('invoices_updated_data', []);
        $updatedInvoices[(string)$id] = array_merge($target ?? [], $updateData);
        session(['invoices_updated_data' => $updatedInvoices]);

        return redirect()->back()->with('success', "Invoice {$invoiceNum} berhasil ditandai LUNAS dan pembayaran tersimpan di database.");
    }

    public function invoice_destroy(Request $request, $id)
    {
        $deleted = session('invoices_deleted_ids', []);
        $deleted[] = (string)$id;
        session(['invoices_deleted_ids' => array_unique($deleted)]);

        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            try {
                DB::beginTransaction();
                $targetInv = Invoice::where('invoice_id', $id)->first();
                if ($targetInv && !empty($targetInv->payment_reference)) {
                    $deletedRefs = session('invoices_deleted_refs', []);
                    $deletedRefs[] = (string)$targetInv->payment_reference;
                    session(['invoices_deleted_refs' => array_unique($deletedRefs)]);
                }
                InvoiceItem::where('invoice_id', $id)->delete();
                Invoice::where('invoice_id', $id)->delete();
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()->route('super.finance.invoices')->with('error', 'Gagal menghapus invoice dari database: ' . $e->getMessage());
            }
        }

        return redirect()->route('super.finance.invoices')->with('success', 'Invoice berhasil dihapus secara permanen dari sistem.');
    }

    public function invoice_print(Request $request, $id)
    {
        $settings = $this->getFinanceSettings();

        // 1. Prioritaskan ambil dari Database langsung
        $invoice = null;
        if ($this->isDatabaseConnected() && \Illuminate\Support\Facades\Schema::hasTable('invoices')) {
            $dbInv = Invoice::with(['items', 'customer'])->where('invoice_id', $id)->orWhere('invoice_number', $id)->first();
            if ($dbInv) {
                $items = $dbInv->items->map(fn($it) => [
                    'id' => $it->id,
                    'item_type' => $it->item_type,
                    'reference_no' => $it->reference_no,
                    'description' => $it->description,
                    'size_type' => $it->size_type,
                    'quantity' => (float)$it->quantity,
                    'unit' => $it->unit,
                    'unit_price' => (float)$it->unit_price,
                    'duration_days' => (int)$it->duration_days,
                    'free_days' => (int)$it->free_days,
                    'billable_days' => (int)$it->billable_days,
                    'total_price' => (float)$it->total_price,
                ])->toArray();

                $invoice = [
                    'id' => $dbInv->invoice_id,
                    'invoice_id' => $dbInv->invoice_id,
                    'invoice_number' => $dbInv->invoice_number,
                    'customer_id' => $dbInv->customer_id,
                    'customer_name' => $dbInv->customer_name ?? ($dbInv->customer?->name ?? 'Customer Umum'),
                    'customer_code' => $dbInv->customer_code ?? ($dbInv->customer?->customer_code ?? 'CUST-00'),
                    'contract_id' => $dbInv->contract_id,
                    'invoice_type' => $dbInv->invoice_type,
                    'issue_date' => $dbInv->issue_date ? $dbInv->issue_date->format('Y-m-d') : date('Y-m-d'),
                    'due_date' => $dbInv->due_date ? $dbInv->due_date->format('Y-m-d') : date('Y-m-d', strtotime('+30 days')),
                    'status' => $dbInv->status,
                    'subtotal' => (float)$dbInv->subtotal,
                    'tax_rate' => (float)$dbInv->tax_rate,
                    'tax_amount' => (float)$dbInv->tax_amount,
                    'tax_mode' => $dbInv->tax_mode,
                    'discount_amount' => (float)$dbInv->discount_amount,
                    'grand_total' => (float)$dbInv->grand_total,
                    'paid_amount' => (float)$dbInv->paid_amount,
                    'paid_at' => $dbInv->paid_at ? $dbInv->paid_at->format('Y-m-d H:i') : null,
                    'payment_method' => $dbInv->payment_method,
                    'payment_reference' => $dbInv->payment_reference,
                    'payment_terms' => $dbInv->payment_terms ?? 'Net 30',
                    'notes' => $dbInv->notes,
                    'terms_and_conditions' => $dbInv->terms_and_conditions,
                    'created_by' => $dbInv->created_by ?? 'Super Admin',
                    'items' => $items,
                ];

                // Sertakan rincian harian container delivery (1 prefix receiving & delivery) jika tersedia
                $ref = (string)($dbInv->payment_reference ?? '');
                $notes = (string)($dbInv->notes ?? '');
                $pType = null;
                $ym = null;
                if (preg_match('#JOB/(\d{4})/(\d{2})/[A-Z0-9]+-(P1|P2)#i', $ref, $m)) {
                    $ym = $m[1] . '-' . $m[2];
                    $pType = strtoupper($m[3]) === 'P1' ? 'first_half' : 'second_half';
                } elseif (stripos($notes, 'Periode 01 - 15') !== false) {
                    $pType = 'first_half';
                    $ym = $dbInv->issue_date ? $dbInv->issue_date->format('Y-m') : date('Y-m');
                } elseif (stripos($notes, 'Periode 16 -') !== false) {
                    $pType = 'second_half';
                    $ym = $dbInv->issue_date ? $dbInv->issue_date->format('Y-m') : date('Y-m');
                }

                if ($pType && $ym) {
                    $allRules = $this->getInvoiceBillingRules();
                    $cId = (int)($dbInv->customer_id ?: 12);
                    $rates = $this->resolveContainerRatesForCustomer($cId, $allRules, 'custom');
                    $pairedData = $this->getPairedContainerCycles($cId, $dbInv->customer_name ?? 'ICON');
                    $invoice['daily_breakdown'] = $this->buildDailyDeliveryBreakdown(
                        $pairedData['paired'],
                        $ym,
                        $pType,
                        $rates,
                        ['lolo_container', 'storage_container']
                    );
                    $invoice['period_type'] = $pType;
                    $invoice['period_month'] = $ym;
                    $invoice['period_label'] = $invoice['daily_breakdown']['period_label'];
                }
            }
        }

        if (!$invoice) {
            $allInvoices = $this->getInvoicesData();
            $invoice = collect($allInvoices)->firstWhere('id', (int)$id) ?? collect($allInvoices)->firstWhere('invoice_number', $id);
        }

        if (!$invoice) {
            return redirect()->route('super.finance.invoices')->with('error', 'Invoice tidak ditemukan untuk dicetak.');
        }

        if (empty($invoice['job_number'])) {
            $invoice['job_number'] = $invoice['payment_reference'] ?? '';
        }
        if (empty($invoice['vessel_name'])) {
            $vessel = null;
            if ($this->isDatabaseConnected()) {
                $vesselTable = \Illuminate\Support\Facades\Schema::hasTable('container_lolo') 
                    ? 'container_lolo' 
                    : (\Illuminate\Support\Facades\Schema::hasTable('container_delivery') ? 'container_delivery' : null);
                if ($vesselTable) {
                    $vQuery = DB::table($vesselTable)
                        ->where('customer_id', $invoice['customer_id'] ?? 12)
                        ->whereNotNull('vessel')
                        ->where('vessel', '!=', '-');
                    if ($vesselTable === 'container_lolo') {
                        $vQuery->where('movement_type', 'Delivery');
                    }
                    $v = $vQuery->value('vessel');
                    if ($v) $vessel = $v;
                }
            }
            $invoice['vessel_name'] = $vessel ?? '';
        }
        if (empty($invoice['cargo_party'])) {
            $invoice['cargo_party'] = $invoice['customer_name'] ?? '';
        }

        $data = [
            'title' => 'Faktur Tagihan: ' . $invoice['invoice_number'] . ' | ' . $invoice['customer_name'],
            'invoice' => $invoice,
            'settings' => $settings,
        ];

        return inertia_view('super.finance.invoice_print', $data);
    }

    // =========================================================================
    // 10. MASTER TARIF & HARGA LAYANAN (CRUD)
    // =========================================================================

    /**
     * Halaman Master Tarif Layanan Depo (LoLo, Storage Container, Storage Gudang, Washing, Repair, dll)
     */
    public function tariffs(Request $request)
    {
        $categoryFilter = $request->query('category', 'all');
        $search = $request->query('q', '');

        $query = Tariff::with('customer')->orderBy('category')->orderBy('service_name');

        if ($categoryFilter !== 'all' && !empty($categoryFilter)) {
            $query->where('category', $categoryFilter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('tariff_code', 'like', "%{$search}%")
                  ->orWhere('service_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tariffs = $query->get();
        $allTariffs = Tariff::all();
        $customers = $this->getCustomersData();

        // Statistik KPI
        $stats = [
            'total' => $allTariffs->count(),
            'active' => $allTariffs->where('is_active', true)->count(),
            'lolo_count' => $allTariffs->where('category', 'lolo')->count(),
            'storage_container_count' => $allTariffs->where('category', 'storage_container')->count(),
            'storage_gudang_count' => $allTariffs->where('category', 'storage_gudang')->count(),
            'washing_count' => $allTariffs->where('category', 'washing')->count(),
            'repair_count' => $allTariffs->where('category', 'repair')->count(),
            'other_count' => $allTariffs->where('category', 'other')->count(),
            'avg_lolo' => (float)($allTariffs->where('category', 'lolo')->avg('rate') ?: 0),
            'avg_storage' => (float)($allTariffs->where('category', 'storage_container')->avg('rate') ?: 0),
        ];

        return inertia_view('super.finance.tariffs', [
            'title' => 'Master Tarif & Harga Layanan Depo | Keuangan Super Admin',
            'tariffs' => $tariffs,
            'stats' => $stats,
            'currentCategory' => $categoryFilter,
            'searchQuery' => $search,
            'customers' => $customers,
        ]);
    }

    /**
     * Tambah Master Tarif Baru ke Database
     */
    public function tariff_store(Request $request)
    {
        $request->validate([
            'tariff_code' => 'required|string|max:50|unique:tariffs,tariff_code',
            'service_name' => 'required|string|max:255',
            'category' => 'required|in:lolo,storage_container,storage_gudang,washing,repair,other',
            'unit' => 'required|string|max:50',
            'rate' => 'required|numeric|min:0',
            'free_days' => 'nullable|integer|min:0',
            'size_type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'customer_id' => 'nullable|integer',
        ]);

        $tariff = Tariff::create([
            'tariff_code' => strtoupper(trim($request->input('tariff_code'))),
            'service_name' => trim($request->input('service_name')),
            'category' => $request->input('category'),
            'size_type' => $request->input('size_type') ?: 'All',
            'unit' => $request->input('unit'),
            'rate' => (float)$request->input('rate', 0),
            'free_days' => (int)$request->input('free_days', 0),
            'currency' => $request->input('currency', 'IDR'),
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active', true),
            'customer_id' => $request->input('customer_id') ? (int)$request->input('customer_id') : null,
        ]);

        return redirect()->route('super.finance.tariffs')
            ->with('success', "Tarif [{$tariff->tariff_code}] {$tariff->service_name} berhasil ditambahkan ke database!");
    }

    /**
     * Ambil data single tarif untuk AJAX edit modal
     */
    public function tariff_show(Request $request, $id)
    {
        $tariff = Tariff::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $tariff,
        ]);
    }

    /**
     * Update Master Tarif di Database
     */
    public function tariff_update(Request $request, $id)
    {
        $tariff = Tariff::findOrFail($id);

        $request->validate([
            'tariff_code' => 'required|string|max:50|unique:tariffs,tariff_code,' . $tariff->id,
            'service_name' => 'required|string|max:255',
            'category' => 'required|in:lolo,storage_container,storage_gudang,washing,repair,other',
            'unit' => 'required|string|max:50',
            'rate' => 'required|numeric|min:0',
            'free_days' => 'nullable|integer|min:0',
            'size_type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'customer_id' => 'nullable|integer',
        ]);

        $tariff->update([
            'tariff_code' => strtoupper(trim($request->input('tariff_code'))),
            'service_name' => trim($request->input('service_name')),
            'category' => $request->input('category'),
            'size_type' => $request->input('size_type') ?: 'All',
            'unit' => $request->input('unit'),
            'rate' => (float)$request->input('rate', 0),
            'free_days' => (int)$request->input('free_days', 0),
            'currency' => $request->input('currency', 'IDR'),
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active', true),
            'customer_id' => $request->input('customer_id') ? (int)$request->input('customer_id') : null,
        ]);

        return redirect()->route('super.finance.tariffs')
            ->with('success', "Tarif [{$tariff->tariff_code}] {$tariff->service_name} berhasil diperbarui di database!");
    }

    /**
     * Hapus Tarif dari Database
     */
    public function tariff_destroy(Request $request, $id)
    {
        $tariff = Tariff::findOrFail($id);
        $code = $tariff->tariff_code;
        $name = $tariff->service_name;
        $tariff->delete();

        return redirect()->route('super.finance.tariffs')
            ->with('success', "Tarif [{$code}] {$name} berhasil dihapus dari database!");
    }

    /**
     * Toggle status aktif / non-aktif tarif
     */
    public function tariff_toggle_status(Request $request, $id)
    {
        $tariff = Tariff::findOrFail($id);
        $tariff->is_active = !$tariff->is_active;
        $tariff->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $tariff->is_active,
                'message' => "Status tarif {$tariff->tariff_code} diubah menjadi " . ($tariff->is_active ? 'Aktif' : 'Non-aktif'),
            ]);
        }

        return redirect()->back()
            ->with('success', "Status tarif [{$tariff->tariff_code}] diubah menjadi " . ($tariff->is_active ? 'Aktif' : 'Non-aktif'));
    }

    /**
     * API list tarif terkelompok untuk kebutuhan Invoice Builder & Auto-suggest
     */
    public function tariffs_api(Request $request)
    {
        $category = $request->query('category');
        $query = Tariff::where('is_active', true);

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        $list = $query->orderBy('category')->orderBy('service_name')->get();

        return response()->json([
            'success' => true,
            'data' => $list,
        ]);
    }

    /**
     * Export Excel Rekap Tagihan Invoices
     */
    public function export_excel(Request $request)
    {
        $invoices = $this->getInvoicesData();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Invoices');

        $sheet->setCellValue('A1', 'REKAPITULASI TAGIHAN & INVOICE DEPO PT CIPTA SINERGI SEJAHTERA');
        $sheet->setCellValue('A2', 'Diekspor pada: ' . date('d F Y H:i:s'));
        $sheet->mergeCells('A1:K1');
        $sheet->mergeCells('A2:K2');

        $headers = [
            'No', 'Nomor Invoice', 'Nama Customer', 'Kategori Layanan', 'Tgl Terbit',
            'Jatuh Tempo', 'Subtotal (IDR)', 'PPN (%)', 'Nominal PPN', 'Grand Total (IDR)', 'Status'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        $row = 5;
        $no = 1;
        foreach ($invoices as $inv) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $inv['invoice_number']);
            $sheet->setCellValue('C' . $row, $inv['customer_name']);
            $sheet->setCellValue('D' . $row, strtoupper(str_replace('_', ' ', $inv['invoice_type'])));
            $sheet->setCellValue('E' . $row, $inv['issue_date']);
            $sheet->setCellValue('F' . $row, $inv['due_date']);
            $sheet->setCellValue('G' . $row, $inv['subtotal']);
            $sheet->setCellValue('H' . $row, $inv['tax_rate'] . '%');
            $sheet->setCellValue('I' . $row, $inv['tax_amount']);
            $sheet->setCellValue('J' . $row, $inv['grand_total']);
            $sheet->setCellValue('K' . $row, strtoupper($inv['status']));
            $row++;
        }

        foreach (range('A', 'K') as $colLetter) {
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $fileName = 'Rekap_Invoices_Depo_' . date('Ymd_His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
