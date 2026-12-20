<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\ContainerCategory;
use App\Models\ContainerDetail;
use App\Models\ContainerGrade;
use App\Models\ContainerLolo;
use App\Models\ContainerOwnership;
use App\Models\ContainerSize;
use App\Models\Customer;
use App\Models\CustomerContainerCategory;
use App\Models\CustomerContainerGrade;
use App\Models\Payment;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CustomerController extends Controller
{
    // 
    // Konstanta kapasitas total depo (Bisa dipindah ke config/env jika perlu)
    const TOTAL_CAPACITY = 1000; 

    // Daftar tarif flat depo untuk auto-billing
    const RATES = [
        'stacking'  => 150000, // Rp 150.000 / hari atau per aktivitas
        'stuffing'  => 250000, 
        'stripping' => 250000,
    ];

    /**
     * Halaman Utama Dashboard Customer
     */
    public function index()
    {
        $data = [
            'title' => 'Dashboard | Customer - Cipta Sinergi Sejahtera',
        ];

        $userId = Auth::id();
        $customer = \App\Models\Customer::where('user_id', $userId)->first();
        $targetCustId = $customer ? $customer->customer_id : $userId;

        // 1. Pengecekan Penataan/Posisi Box Kontainer Milik User
        $myContainers = Container::where('customer_id', $targetCustId)->get();

        // 2. Hitung Jumlah Box Berdasarkan Condition (Global/Depo secara keseluruhan)
        $statusCounts = Container::select('condition', DB::raw('count(*) as total'))
            ->groupBy('condition')
            ->pluck('total', 'condition')
            ->toArray();

        $stackingCount  = $statusCounts['available'] ?? 0;
        $stuffingCount  = $statusCounts['stuffing'] ?? 0;
        $strippingCount = $statusCounts['stripping'] ?? 0;
        
        $totalUsed = array_sum($statusCounts);

        // 3. Hitung Sisa Lahan/Kapasitas yang Bisa Ditempati
        $remainingCapacity = self::TOTAL_CAPACITY - $totalUsed;

        return inertia_view('customer.dashboard', compact(
            'myContainers',
            'stackingCount',
            'stuffingCount',
            'strippingCount',
            'totalUsed',
            'remainingCapacity'
        ), $data);
    }

    /**
     * Simulasi Update Status Box & Pembayaran Otomatis (Auto-Billing)
     * Biasanya ini dipicu oleh webhook dari sistem gate depo atau input petugas.
     */
    public function updateStatusAndBill(Request $request, $containerId)
    {
        $request->validate([
            'status' => 'required|in:stacking,stuffing,stripping,available,depot out'
        ]);

        $container = Container::findOrFail($containerId);
        $newStatus = $request->status;

        DB::transaction(function () use ($container, $newStatus) {
            // Update condition kontainer
            $container->update(['condition' => Container::normalizeCondition($newStatus)]);

            // Jika status berubah ke aktivitas berbayar, trigger pembayaran otomatis
            if (array_key_exists($newStatus, self::RATES)) {
                $amount = self::RATES[$newStatus];

                // Buat tagihan pembayaran
                $payment = Payment::create([
                    'container_id'  => $container->container_id,
                    'user_id'       => $container->customer?->user_id ?? Auth::id(),
                    'activity_type' => $newStatus,
                    'amount'        => $amount,
                    'status'        => 'pending'
                ]);

                // Eksekusi Fitur Pembayaran Otomatis (Auto-Debit / Potong Saldo)
                $this->processAutoPayment($payment);
            }
        });

        return redirect()->back()->with('success', 'Status kontainer diperbarui dan pembayaran diproses.');
    }

    /**
     * Fungsi Internal untuk Eksekusi Pembayaran Otomatis
     */
    private function processAutoPayment(Payment $payment)
    {
        // Di sini Anda bisa mengintegrasikan API Payment Gateway (Midtrans/Xendit) untuk auto-debit tokenized card,
        // atau memotong sistem Saldo/E-Wallet internal Customer di Depo Anda.
        
        $user = $payment->user;

        // Contoh simulasi: Jika user punya saldo cukup (asumsi ada kolom 'balance' di tabel users)
        // if ($user->balance >= $payment->amount) { ... }

        // Simulasi Pembayaran Berhasil:
        $payment->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);

        // Kirim notifikasi / email ke customer bahwa pembayaran sukses
    }

    /**
     * Master Data Container milik Customer yang sedang login
     */
    public function containers()
    {
        $userId = Auth::id();
        $customer = Customer::where('user_id', $userId)->first();

        $containerRecords = [];
        $sizesList = [];
        $gradesList = [];

        if ($customer) {
            $rows = Container::with([
                'detail.sizeRelation',
                'detail.gradeRelation',
                'detail.category',
                'detail.ownership',
            ])
                ->where('customer_id', $customer->customer_id)
                ->orderByDesc('container_id')
                ->get();

            foreach ($rows as $c) {
                $detail = $c->detail;
                $sizeModel = $detail?->sizeRelation;
                $gradeModel = $detail?->gradeRelation;
                $catModel = $detail?->category;
                $ownModel = $detail?->ownership;

                $sizeCode = $sizeModel?->code ?? ($c->size ?: '20_GP');
                $sizeName = $sizeModel?->name ?? $sizeCode;
                $teusVal = $sizeModel?->teus !== null
                    ? (float) $sizeModel->teus
                    : ((str_contains($sizeCode, '40') || str_contains($sizeCode, '45')) ? 2.0 : 1.0);

                $gradeName = $gradeModel?->container_grade_name ?? ($gradeModel?->name ?? 'Grade A Biasa');
                $gradeColor = $gradeModel?->badge_color ?? 'blue';
                $categoryName = $catModel?->name ?? ($catModel?->code ?? '-');
                $ownershipName = trim(($ownModel?->ownership_name ?? '') . (!empty($ownModel?->ownership_name_2) ? ' (' . $ownModel->ownership_name_2 . ')' : '')) ?: '-';

                $condition = strtolower(trim((string) ($c->condition ?? 'available')));
                $cyStatus = strtolower(trim((string) ($c->cy ?? 'active')));

                $block = trim((string) ($detail?->block ?? ''));
                $slot = trim((string) ($detail?->slot ?? ''));
                $row = trim((string) ($detail?->row ?? ''));
                $tier = trim((string) ($detail?->tier ?? ''));

                $locParts = array_filter([
                    $block !== '' && $block !== '-' ? "Blok {$block}" : null,
                    $slot !== '' && $slot !== '-' ? "Slot {$slot}" : null,
                    $row !== '' && $row !== '-' ? "Row {$row}" : null,
                    $tier !== '' && $tier !== '-' ? "Tier {$tier}" : null,
                ]);

                $containerRecords[] = [
                    'container_id' => $c->container_id,
                    'container_number' => $c->container_number,
                    'size_code' => $sizeCode,
                    'size_name' => $sizeName,
                    'teus' => $teusVal,
                    'grade' => $gradeName,
                    'grade_badge_color' => $gradeColor,
                    'category' => $categoryName,
                    'ownership' => $ownershipName,
                    'condition' => $condition,
                    'cy' => $cyStatus,
                    'yard' => $detail?->yard ?? 'Yard Depo CSS',
                    'location_display' => !empty($locParts) ? implode(' • ', $locParts) : '-',
                    'note' => $detail?->note ?? '-',
                    'updated_at' => $c->updated_at ? $c->updated_at->format('d/m/Y H:i') : '-',
                    'detail_url' => route('customer.container_show', $c->container_id),
                    'edit_url' => route('customer.container_edit', $c->container_id),
                    'delete_url' => route('customer.container_destroy_post', $c->container_id),
                ];
            }

            $sizesList = collect($containerRecords)->pluck('size_code')->filter()->unique()->sort()->values()->all();
            $gradesList = collect($containerRecords)->pluck('grade')->filter()->unique()->sort()->values()->all();
        }

        return inertia_view('customer.containers', [
            'title' => 'Master Data Container | Customer - Cipta Sinergi Sejahtera',
            'customer' => $customer,
            'containerRecords' => $containerRecords,
            'sizesList' => $sizesList,
            'gradesList' => $gradesList,
            'sizes' => ContainerSize::where('is_active', true)->orderBy('sort_order')->get(),
            'grades' => ContainerGrade::orderBy('container_grade_id')->get(),
            'categories' => ContainerCategory::orderBy('container_category_id')->get(),
            'ownerships' => $customer
                ? ContainerOwnership::where(fn ($q) => $q->where('customer_id', $customer->customer_id)->orWhereNull('customer_id'))->orderBy('container_ownership_id')->get()
                : collect(),
        ]);
    }

    /**
     * Detail Kontainer & Riwayat Gate (Receiving / Delivery) milik Customer
     */
    public function containerShow($id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $container = Container::with([
            'detail.sizeRelation',
            'detail.gradeRelation',
            'detail.category',
            'detail.ownership',
        ])
            ->where('customer_id', $customer->customer_id)
            ->findOrFail($id);

        $movements = ContainerLolo::where('container_id', $container->container_id)
            ->orderByDesc('tanggal_shift')
            ->orderByDesc('lolo_id')
            ->get();

        return inertia_view('customer.container_show', [
            'title' => "Detail Container {$container->container_number} | Customer",
            'customer' => $customer,
            'container' => $container,
            'movements' => $movements,
        ]);
    }

    /**
     * Form Tambah Container milik Customer
     */
    public function containerCreate()
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $sizes = ContainerSize::where('is_active', true)->orderBy('sort_order')->get();
        $grades = ContainerGrade::orderBy('container_grade_id')->get();
        $categories = ContainerCategory::orderBy('container_category_id')->get();
        $ownerships = ContainerOwnership::when($customer, fn ($q) => $q->where(fn ($sub) => $sub->where('customer_id', $customer->customer_id)->orWhereNull('customer_id')))
            ->orderBy('container_ownership_id')
            ->get();

        return inertia_view('customer.container_create', [
            'title' => 'Tambah Container | Customer - Cipta Sinergi Sejahtera',
            'customer' => $customer,
            'sizes' => $sizes,
            'grades' => $grades,
            'categories' => $categories,
            'ownerships' => $ownerships,
        ]);
    }

    /**
     * Simpan Container baru milik Customer
     */
    public function containerStore(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->first();
        if (!$customer) {
            return redirect()->route('customer.containers')
                ->with('error', 'Akun Anda belum terhubung dengan data Customer.');
        }

        $request->validate([
            'container_number' => 'required|string|max:30',
            'container_size_id' => 'required|integer',
            'container_grade_id' => 'required|integer',
            'container_category_id' => 'nullable|integer',
            'container_ownership_id' => 'nullable|integer',
            'condition' => 'required|in:available,stuffing,stripping,depot out',
            'note' => 'nullable|string|max:500',
        ], [
            'container_number.required' => 'Nomor kontainer wajib diisi.',
            'container_size_id.required' => 'Ukuran kontainer wajib dipilih.',
            'container_grade_id.required' => 'Grade kelayakan wajib dipilih.',
        ]);

        $containerNum = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', trim((string) $request->container_number)));
        if (strlen($containerNum) < 4) {
            return redirect()->back()->withInput()
                ->with('error', 'Nomor kontainer minimal 4 karakter alfanumerik.');
        }

        if (Container::where('container_number', $containerNum)->exists()) {
            return redirect()->back()->withInput()
                ->with('error', "Nomor kontainer {$containerNum} sudah terdaftar di sistem.");
        }

        $sizeModel = ContainerSize::find($request->container_size_id);
        $gradeModel = ContainerGrade::find($request->container_grade_id);
        $custShort = $customer->short_name ?: $customer->name;

        $condition = strtolower(trim((string) $request->condition));
        $cyStatus = ($condition === 'depot out') ? 'inactive' : 'active';

        DB::transaction(function () use ($request, $customer, $containerNum, $sizeModel, $gradeModel, $custShort, $condition, $cyStatus) {
            $container = Container::create([
                'container_slug' => Container::generateSlug($containerNum),
                'container_number' => $containerNum,
                'size' => $sizeModel?->code ?? '20_GP',
                'condition' => $condition,
                'cy' => $cyStatus,
                'customer_id' => $customer->customer_id,
            ]);

            ContainerDetail::create([
                'container_id' => $container->container_id,
                'container_size_id' => (int) $request->container_size_id,
                'container_grade_id' => (int) $request->container_grade_id,
                'container_category_id' => $request->filled('container_category_id')
                    ? (int) $request->container_category_id
                    : Container::resolveCategoryId($custShort, $custShort),
                'container_ownership_id' => $request->filled('container_ownership_id')
                    ? (int) $request->container_ownership_id
                    : Container::resolveOwnershipId($custShort, $customer->customer_id),
                'grade' => $gradeModel?->container_grade_name ?? ($gradeModel?->name ?? 'Grade A Biasa'),
                'yard' => 'Yard Depo CSS',
                'note' => trim((string) $request->note) ?: "Didaftarkan oleh customer {$customer->name}",
            ]);
        });

        return redirect()->route('customer.containers')
            ->with('success', "Kontainer {$containerNum} berhasil ditambahkan ke Master Data Container.");
    }

    /**
     * Form Edit Container milik Customer
     */
    public function containerEdit($id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $container = Container::with(['detail'])
            ->where('customer_id', $customer->customer_id)
            ->findOrFail($id);

        $sizes = ContainerSize::where('is_active', true)->orderBy('sort_order')->get();
        $grades = ContainerGrade::orderBy('container_grade_id')->get();
        $categories = ContainerCategory::orderBy('container_category_id')->get();
        $ownerships = ContainerOwnership::when($customer, fn ($q) => $q->where(fn ($sub) => $sub->where('customer_id', $customer->customer_id)->orWhereNull('customer_id')))
            ->orderBy('container_ownership_id')
            ->get();

        return inertia_view('customer.container_edit', [
            'title' => "Edit Container {$container->container_number} | Customer",
            'customer' => $customer,
            'container' => $container,
            'sizes' => $sizes,
            'grades' => $grades,
            'categories' => $categories,
            'ownerships' => $ownerships,
        ]);
    }

    /**
     * Simpan Perubahan Container milik Customer
     */
    public function containerUpdate(Request $request, $id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $container = Container::where('customer_id', $customer->customer_id)->findOrFail($id);

        $request->validate([
            'container_number' => 'required|string|max:30',
            'container_size_id' => 'required|integer',
            'container_grade_id' => 'required|integer',
            'container_category_id' => 'nullable|integer',
            'container_ownership_id' => 'nullable|integer',
            'condition' => 'required|in:available,stuffing,stripping,depot out',
            'note' => 'nullable|string|max:500',
        ], [
            'container_number.required' => 'Nomor kontainer wajib diisi.',
            'container_size_id.required' => 'Ukuran kontainer wajib dipilih.',
            'container_grade_id.required' => 'Grade kelayakan wajib dipilih.',
        ]);

        $containerNum = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', trim((string) $request->container_number)));
        if (strlen($containerNum) < 4) {
            return redirect()->back()->withInput()
                ->with('error', 'Nomor kontainer minimal 4 karakter alfanumerik.');
        }

        $duplicate = Container::where('container_number', $containerNum)
            ->where('container_id', '!=', $container->container_id)
            ->exists();
        if ($duplicate) {
            return redirect()->back()->withInput()
                ->with('error', "Nomor kontainer {$containerNum} sudah digunakan oleh kontainer lain.");
        }

        $sizeModel = ContainerSize::find($request->container_size_id);
        $gradeModel = ContainerGrade::find($request->container_grade_id);
        $custShort = $customer->short_name ?: $customer->name;

        $condition = strtolower(trim((string) $request->condition));
        $cyStatus = ($condition === 'depot out') ? 'inactive' : 'active';

        DB::transaction(function () use ($request, $container, $customer, $containerNum, $sizeModel, $gradeModel, $custShort, $condition, $cyStatus) {
            $container->update([
                'container_slug' => Container::generateSlug($containerNum),
                'container_number' => $containerNum,
                'size' => $sizeModel?->code ?? ($container->size ?: '20_GP'),
                'condition' => $condition,
                'cy' => $cyStatus,
            ]);

            $existingDetail = ContainerDetail::where('container_id', $container->container_id)->first();

            ContainerDetail::updateOrCreate(
                ['container_id' => $container->container_id],
                [
                    'container_size_id' => (int) $request->container_size_id,
                    'container_grade_id' => (int) $request->container_grade_id,
                    'container_category_id' => $request->filled('container_category_id')
                        ? (int) $request->container_category_id
                        : ($existingDetail?->container_category_id ?: Container::resolveCategoryId($custShort, $custShort)),
                    'container_ownership_id' => $request->filled('container_ownership_id')
                        ? (int) $request->container_ownership_id
                        : ($existingDetail?->container_ownership_id ?: Container::resolveOwnershipId($custShort, $customer->customer_id)),
                    'grade' => $gradeModel?->container_grade_name ?? ($gradeModel?->name ?? 'Grade A Biasa'),
                    'note' => trim((string) $request->note) ?: ($existingDetail?->note ?? ''),
                ]
            );
        });

        return redirect()->route('customer.containers')
            ->with('success', "Data kontainer {$containerNum} berhasil diperbarui.");
    }

    /**
     * Hapus Container milik Customer
     */
    public function containerDestroy($id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $container = Container::where('customer_id', $customer->customer_id)->findOrFail($id);
        $containerNum = $container->container_number;

        if (ContainerLolo::where('container_id', $container->container_id)->exists()) {
            return redirect()->route('customer.containers')
                ->with('error', "Kontainer {$containerNum} tidak dapat dihapus karena sudah memiliki riwayat transaksi Receiving / Delivery.");
        }

        try {
            DB::transaction(function () use ($container) {
                ContainerDetail::where('container_id', $container->container_id)->delete();
                $container->delete();
            });
        } catch (\Throwable $e) {
            return redirect()->route('customer.containers')
                ->with('error', "Kontainer {$containerNum} tidak dapat dihapus karena masih terhubung dengan data transaksi lain.");
        }

        return redirect()->route('customer.containers')
            ->with('success', "Kontainer {$containerNum} berhasil dihapus.");
    }

    /**
     * Edit Batch Container milik Customer
     */
    public function containerBatchUpdate(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $selectedIds = array_values(array_filter(array_map('intval', (array) $request->input('selected_ids', []))));
        if (empty($selectedIds)) {
            return redirect()->route('customer.containers')
                ->with('error', 'Silakan pilih minimal 1 kontainer untuk Edit Batch.');
        }

        $containerUpdates = [];
        $detailUpdates = [];

        if ($request->filled('container_size_id') && $request->input('container_size_id') !== 'keep') {
            $sizeId = (int) $request->input('container_size_id');
            $sizeModel = ContainerSize::find($sizeId);
            if ($sizeModel) {
                $containerUpdates['size'] = $sizeModel->code;
                $detailUpdates['container_size_id'] = $sizeId;
            }
        }

        if ($request->filled('container_grade_id') && $request->input('container_grade_id') !== 'keep') {
            $detailUpdates['container_grade_id'] = (int) $request->input('container_grade_id');
        }

        if ($request->filled('container_category_id') && $request->input('container_category_id') !== 'keep') {
            $detailUpdates['container_category_id'] = (int) $request->input('container_category_id');
        }

        if ($request->filled('container_ownership_id') && $request->input('container_ownership_id') !== 'keep') {
            $detailUpdates['container_ownership_id'] = (int) $request->input('container_ownership_id');
        }

        if ($request->filled('condition') && $request->input('condition') !== 'keep') {
            $cond = strtolower(trim((string) $request->input('condition')));
            if (in_array($cond, ['available', 'stuffing', 'stripping', 'depot out'], true)) {
                $containerUpdates['condition'] = $cond;
                $containerUpdates['cy'] = ($cond === 'depot out') ? 'inactive' : 'active';
            }
        }

        if ($request->filled('note')) {
            $detailUpdates['note'] = trim((string) $request->input('note'));
        }

        if (empty($containerUpdates) && empty($detailUpdates)) {
            return redirect()->route('customer.containers')
                ->with('error', 'Tidak ada perubahan yang dipilih pada Edit Batch.');
        }

        $updatedCount = 0;
        DB::transaction(function () use ($customer, $selectedIds, $containerUpdates, $detailUpdates, &$updatedCount) {
            $containers = Container::where('customer_id', $customer->customer_id)
                ->whereIn('container_id', $selectedIds)
                ->get();

            foreach ($containers as $c) {
                if (!empty($containerUpdates)) {
                    $c->update($containerUpdates);
                }
                if (!empty($detailUpdates)) {
                    ContainerDetail::updateOrCreate(
                        ['container_id' => $c->container_id],
                        $detailUpdates
                    );
                }
                $updatedCount++;
            }
        });

        return redirect()->route('customer.containers')
            ->with('success', "Edit Batch berhasil memperbarui {$updatedCount} kontainer.");
    }

    /**
     * Download Template Excel Import Container Customer (PT ICON / ICONLINE)
     */
    public function containerTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Import Container');

        $headers = [
            'No',
            'No Kontainer',
            'Kode Tipe Kontainer',
            'Ownership',
            'Nilai',
            'Depot',
            'Kepemilikan',
            'Deskripsi',
        ];

        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);

        $sampleRows = [
            [1, 'ICCU1234567', '20_GP', 'ICON', 'Grade A Biasa', 'Yard Depo CSS', 'Milik Sendiri', 'Kontainer kondisi baik'],
            [2, 'ICLU7654321', '40_HC', 'RENT', 'Grade A Foodgrade', 'Yard Depo CSS', 'Sewa', 'Ex-Cargo Bersih'],
        ];
        $sheet->fromArray($sampleRows, null, 'A2');

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'template_import_container_icon.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'tpl_cust_cont_');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempPath);

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Import Container dari Excel/CSV khusus user_id & customer_id PT ICON / ICONLINE
     */
    public function containerImport(Request $request)
    {
        $user = Auth::user();
        $customer = Customer::where('user_id', $user->user_id)->first();
        if (!$customer) {
            return redirect()->route('customer.containers')
                ->with('error', 'Akun Anda belum terhubung dengan data Customer di database.');
        }

        $isIconCustomer = str_contains(strtoupper((string) $customer->name), 'ICON')
            || str_contains(strtoupper((string) $customer->short_name), 'ICON');
        if (!$isIconCustomer) {
            return redirect()->route('customer.containers')
                ->with('error', 'Fitur import container ini khusus untuk customer PT ICON / ICONLINE.');
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'File Excel atau CSV wajib dipilih.',
            'file.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal adalah 10 MB.',
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        } catch (\Throwable $e) {
            return redirect()->route('customer.containers')
                ->with('error', 'Gagal membaca file Excel/CSV: ' . $e->getMessage());
        }

        if (empty($rows) || count($rows) < 2) {
            return redirect()->route('customer.containers')
                ->with('error', 'File Excel kosong atau tidak memiliki baris data.');
        }

        $headerRowIndex = null;
        $headerMap = [];
        foreach ($rows as $rowIndex => $row) {
            $nonEmpty = array_filter(array_map(fn ($v) => trim((string) $v), $row), fn ($v) => $v !== '');
            if (!empty($nonEmpty)) {
                $headerRowIndex = $rowIndex;
                foreach ($row as $colLetter => $cellVal) {
                    $clean = strtolower(trim((string) $cellVal));
                    $clean = preg_replace('/[^a-z0-9]+/', '_', $clean);
                    $headerMap[$colLetter] = trim($clean, '_');
                }
                break;
            }
        }

        if ($headerRowIndex === null) {
            return redirect()->route('customer.containers')
                ->with('error', 'Header kolom pada file tidak ditemukan.');
        }

        $colMap = [
            'no_kontainer' => null,
            'kode_tipe' => null,
            'ownership' => null,
            'nilai' => null,
            'depot' => null,
            'kepemilikan' => null,
            'deskripsi' => null,
            'status_kontainer' => null,
            'durasi' => null,
        ];

        foreach ($headerMap as $col => $h) {
            if ($h === 'no') continue;
            if (str_contains($h, 'no_kontainer') || str_contains($h, 'nomor_kontainer') || str_contains($h, 'container_number')) {
                $colMap['no_kontainer'] ??= $col;
            } elseif (str_contains($h, 'kode_tipe') || str_contains($h, 'type_code') || str_contains($h, 'size') || str_contains($h, 'ukuran')) {
                $colMap['kode_tipe'] ??= $col;
            } elseif ($h === 'ownership' || str_contains($h, 'owner')) {
                $colMap['ownership'] ??= $col;
            } elseif ($h === 'nilai' || str_contains($h, 'grade')) {
                $colMap['nilai'] ??= $col;
            } elseif ($h === 'depot' || str_contains($h, 'depo') || str_contains($h, 'yard')) {
                $colMap['depot'] ??= $col;
            } elseif (str_contains($h, 'kepemilikan')) {
                $colMap['kepemilikan'] ??= $col;
            } elseif (str_contains($h, 'deskripsi') || str_contains($h, 'keterangan') || str_contains($h, 'note')) {
                $colMap['deskripsi'] ??= $col;
            }
        }

        // Fallback posisi kolom standar: No(A), No Kontainer(B), Kode Tipe(C), Ownership(D), Nilai(E), Depot(F), Kepemilikan(G), Deskripsi(H)
        $letters = array_keys($headerMap);
        $colMap['no_kontainer'] ??= ($letters[1] ?? ($letters[0] ?? null));
        $colMap['kode_tipe'] ??= ($letters[2] ?? null);
        $colMap['ownership'] ??= ($letters[3] ?? null);
        $colMap['nilai'] ??= ($letters[4] ?? null);
        $colMap['depot'] ??= ($letters[5] ?? null);
        $colMap['kepemilikan'] ??= ($letters[6] ?? null);
        $colMap['deskripsi'] ??= ($letters[7] ?? null);

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $custShort = $customer->short_name ?: $customer->name;

        DB::transaction(function () use (
            $rows, $headerRowIndex, $colMap, $customer, $custShort,
            &$createdCount, &$updatedCount, &$skippedCount
        ) {
            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex <= $headerRowIndex) {
                    continue;
                }

                $rawNum = $colMap['no_kontainer'] ? trim((string) ($row[$colMap['no_kontainer']] ?? '')) : '';
                $containerNum = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $rawNum));
                if (strlen($containerNum) < 4) {
                    $skippedCount++;
                    continue;
                }

                $hasValue = fn ($v) => ($v !== '' && $v !== '-');

                $rawType = $colMap['kode_tipe'] ? trim((string) ($row[$colMap['kode_tipe']] ?? '')) : '';
                $rawOwnership = $colMap['ownership'] ? trim((string) ($row[$colMap['ownership']] ?? '')) : '';
                $rawKepemilikan = $colMap['kepemilikan'] ? trim((string) ($row[$colMap['kepemilikan']] ?? '')) : '';
                $rawNilai = $colMap['nilai'] ? trim((string) ($row[$colMap['nilai']] ?? '')) : '';
                $rawDepot = $colMap['depot'] ? trim((string) ($row[$colMap['depot']] ?? '')) : '';
                $rawDesk = $colMap['deskripsi'] ? trim((string) ($row[$colMap['deskripsi']] ?? '')) : '';
                $noteVal = $hasValue($rawDesk) ? $rawDesk : null;

                $existing = Container::where('container_number', $containerNum)->first();
                if ($existing) {
                    $containerUpdates = [
                        'container_slug' => $existing->container_slug ?: Container::generateSlug($containerNum),
                        'customer_id' => $customer->customer_id,
                    ];
                    $detailUpdates = [];

                    if ($hasValue($rawType)) {
                        $sizeId = Container::resolveSizeId($rawType);
                        $sizeModel = ContainerSize::find($sizeId);
                        $containerUpdates['size'] = $sizeModel?->code ?? $rawType;
                        $detailUpdates['container_size_id'] = $sizeId;
                    }

                    if ($hasValue($rawOwnership) || $hasValue($rawKepemilikan)) {
                        if ($hasValue($rawOwnership)) {
                            $detailUpdates['container_ownership_id'] = Container::resolveOwnershipId($rawOwnership, $customer->customer_id);
                        }
                        if ($hasValue($rawKepemilikan)) {
                            $detailUpdates['container_category_id'] = Container::resolveCategoryId($rawKepemilikan, $rawOwnership ?: $custShort);
                            if (!$hasValue($rawOwnership)) {
                                $detailUpdates['container_ownership_id'] = Container::resolveOwnershipId($rawKepemilikan, $customer->customer_id);
                            }
                        } elseif ($hasValue($rawOwnership)) {
                            $detailUpdates['container_category_id'] = Container::resolveCategoryId($rawOwnership, $rawOwnership);
                        }
                    }

                    if ($hasValue($rawNilai)) {
                        $detailUpdates['container_grade_id'] = Container::resolveGradeId($rawNilai);
                    }

                    if ($hasValue($rawDepot)) {
                        $detailUpdates['yard'] = $rawDepot;
                    }

                    if ($noteVal !== null) {
                        $detailUpdates['note'] = $noteVal;
                    }

                    $existing->update($containerUpdates);
                    if (!empty($detailUpdates)) {
                        ContainerDetail::updateOrCreate(
                            ['container_id' => $existing->container_id],
                            $detailUpdates
                        );
                    }
                    $updatedCount++;
                } else {
                    $sizeId = Container::resolveSizeId($hasValue($rawType) ? $rawType : '20_GP');
                    $sizeModel = ContainerSize::find($sizeId);
                    $sizeCode = $sizeModel?->code ?? ($hasValue($rawType) ? $rawType : '20_GP');

                    $ownershipId = Container::resolveOwnershipId(
                        $hasValue($rawOwnership) ? $rawOwnership : ($hasValue($rawKepemilikan) ? $rawKepemilikan : $custShort),
                        $customer->customer_id
                    );
                    $categoryId = Container::resolveCategoryId(
                        $hasValue($rawKepemilikan) ? $rawKepemilikan : ($hasValue($rawOwnership) ? $rawOwnership : $custShort),
                        $hasValue($rawOwnership) ? $rawOwnership : $custShort
                    );
                    $gradeId = Container::resolveGradeId($hasValue($rawNilai) ? $rawNilai : 'Grade A Biasa');
                    $yardVal = $hasValue($rawDepot) ? $rawDepot : 'Yard Depo CSS';

                    $container = Container::create([
                        'container_slug' => Container::generateSlug($containerNum),
                        'container_number' => $containerNum,
                        'size' => $sizeCode,
                        'condition' => 'available',
                        'cy' => 'active',
                        'customer_id' => $customer->customer_id,
                    ]);

                    ContainerDetail::create([
                        'container_id' => $container->container_id,
                        'container_size_id' => $sizeId,
                        'container_ownership_id' => $ownershipId,
                        'container_category_id' => $categoryId,
                        'container_grade_id' => $gradeId,
                        'yard' => $yardVal,
                        'note' => $noteVal,
                    ]);
                    $createdCount++;
                }
            }
        });

        return redirect()->route('customer.containers')->with(
            'success',
            "Import container PT ICON / ICONLINE selesai: {$createdCount} kontainer baru, {$updatedCount} diperbarui"
            . ($skippedCount > 0 ? ", {$skippedCount} baris dilewati." : '.')
        );
    }

    /**
     * Halaman Profil Customer untuk edit data user
     */
    public function profile()
    {
        $user = Auth::user();
        $customer = Customer::where('user_id', $user->user_id)->first();

        $currentPasswordValue = '';
        if ($customer && (int) session('auth_current_password_uid') === (int) $user->user_id && session()->has('auth_current_password_enc')) {
            try {
                $currentPasswordValue = Crypt::decryptString((string) session('auth_current_password_enc'));
            } catch (\Throwable $e) {
                $currentPasswordValue = '';
            }
        }

        return \Inertia\Inertia::render('Customer/Profile', [
            'title' => 'Profil Saya | Customer - Cipta Sinergi Sejahtera',
            'user' => $user,
            'customer' => $customer,
            'currentPasswordValue' => $currentPasswordValue,
            'profile' => $user->profile ?? (object)[
                'phone' => $customer?->phone ?? '',
                'address' => $customer?->address ?? '',
                'avatar_url' => null,
            ],
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->user_id . ',user_id',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'pic_name' => 'nullable|string|max:255',
        ]);

        $user->name = trim($request->name);
        $user->email = trim($request->email);
        $user->save();

        UserProfile::updateOrCreate(
            ['user_id' => $user->user_id],
            [
                'phone' => $request->phone,
                'address' => $request->address,
            ]
        );

        $customer = Customer::where('user_id', $user->user_id)->first();
        if ($customer) {
            $customer->update([
                'pic_name' => $request->filled('pic_name') ? trim($request->pic_name) : $customer->pic_name,
                'phone' => $request->phone ?? $customer->phone,
                'address' => $request->address ?? $customer->address,
            ]);
        }

        return redirect()->route('customer.profile')->with('success', 'Data profil akun Anda berhasil diperbarui.');
    }

    public function profileAvatarUpdate(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = Auth::user();
        if ($user && $request->hasFile('avatar')) {
            $oldAvatar = $user->profile?->avatar;
            $path = $request->file('avatar')->store('avatars', 'public');
            if (!empty($oldAvatar) && !str_starts_with($oldAvatar, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(ltrim($oldAvatar, '/'));
            }
            UserProfile::updateOrCreate(
                ['user_id' => $user->user_id],
                ['avatar' => $path]
            );
        }

        return redirect()->route('customer.profile')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function profileAvatarRemove()
    {
        $user = Auth::user();
        if ($user && $user->profile) {
            if (!empty($user->profile->avatar) && !str_starts_with($user->profile->avatar, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(ltrim($user->profile->avatar, '/'));
            }
            $user->profile->avatar = null;
            $user->profile->save();
        }

        return redirect()->route('customer.profile')->with('success', 'Foto profil berhasil dihapus.');
    }

    public function profilePassword()
    {
        $user = Auth::user();
        $userId = $user->user_id ?? $user->id;
        $currentPasswordValue = '';
        if ((int) session('auth_current_password_uid') === (int) $userId && session()->has('auth_current_password_enc')) {
            try {
                $currentPasswordValue = Crypt::decryptString((string) session('auth_current_password_enc'));
            } catch (\Throwable $e) {
                $currentPasswordValue = '';
            }
        }

        return \Inertia\Inertia::render('Customer/ChangePassword', [
            'title' => 'Ganti Password | Customer - Cipta Sinergi Sejahtera',
            'currentPasswordValue' => $currentPasswordValue,
            'user' => [
                'id' => $userId,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function profilePasswordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('customer.profile_password')->with('error', 'Password lama yang Anda masukkan tidak sesuai.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        session([
            'auth_current_password_enc' => Crypt::encryptString((string) $request->password),
            'auth_current_password_uid' => $user->user_id,
        ]);

        return redirect()->route('customer.profile_password')->with('success', 'Password akun Anda berhasil diperbarui.');
    }

    /**
     * Master Kategori Container per Customer (tabel container_categories)
     */
    public function containerCategories()
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $categories = $customer
            ? ContainerCategory::where('customer_id', $customer->customer_id)
                ->orderBy('sort_order')
                ->orderBy('container_category_id')
                ->get()
            : collect();

        return inertia_view('customer.container_categories', [
            'title' => 'Master Kategori Container | Customer - Cipta Sinergi Sejahtera',
            'customer' => $customer,
            'categories' => $categories,
        ]);
    }

    public function containerCategoryStore(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'container_category_code' => 'required|string|max:50',
            'container_category_name' => 'required|string|max:100',
            'container_category_type' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $codeUpper = strtoupper(trim((string) $request->container_category_code));
        $nameClean = trim((string) $request->container_category_name);

        ContainerCategory::create([
            'container_category_code' => $codeUpper,
            'container_category_name' => $nameClean,
            'container_category_type' => trim((string) ($request->container_category_type ?: 'general')),
            'color' => trim((string) ($request->color ?: 'blue')),
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 1,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
            'customer_id' => $customer->customer_id,
        ]);

        return redirect()->route('customer.container_categories')
            ->with('success', "Kategori {$nameClean} ({$codeUpper}) berhasil ditambahkan.");
    }

    public function containerCategoryUpdate(Request $request, $id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();
        $item = ContainerCategory::where('customer_id', $customer->customer_id)->findOrFail($id);

        $request->validate([
            'container_category_code' => 'required|string|max:50',
            'container_category_name' => 'required|string|max:100',
            'container_category_type' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $item->update([
            'container_category_code' => strtoupper(trim((string) $request->container_category_code)),
            'container_category_name' => trim((string) $request->container_category_name),
            'container_category_type' => trim((string) ($request->container_category_type ?: 'general')),
            'color' => trim((string) ($request->color ?: 'blue')),
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 1,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('customer.container_categories')
            ->with('success', "Kategori {$item->container_category_name} berhasil diperbarui.");
    }

    public function containerCategoryDestroy($id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();
        $item = ContainerCategory::where('customer_id', $customer->customer_id)->findOrFail($id);
        $name = $item->container_category_name;
        $item->delete();

        return redirect()->route('customer.container_categories')
            ->with('success', "Kategori {$name} berhasil dihapus.");
    }

    /**
     * Master Grade Container per Customer (tabel container_grade)
     */
    public function containerGrades()
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $grades = $customer
            ? ContainerGrade::where('customer_id', $customer->customer_id)
                ->orderBy('sort_order')
                ->orderBy('container_grade_id')
                ->get()
            : collect();

        $gradeContainerCounts = $customer
            ? ContainerDetail::whereHas('container', fn ($q) => $q->where('customer_id', $customer->customer_id))
                ->select('container_grade_id', DB::raw('COUNT(*) as total'))
                ->groupBy('container_grade_id')
                ->pluck('total', 'container_grade_id')
            : collect();

        return inertia_view('customer.container_grades', [
            'title' => 'Master Grade Container | Customer - Cipta Sinergi Sejahtera',
            'customer' => $customer,
            'grades' => $grades,
            'gradeContainerCounts' => $gradeContainerCounts,
        ]);
    }

    /**
     * Detail Grade Container & daftar Container yang terhubung via FK container_detail.container_grade_id
     */
    public function containerGradeShow($id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $grade = ContainerGrade::where('customer_id', $customer->customer_id)
            ->findOrFail($id);

        $containers = Container::with(['detail.sizeRelation', 'detail.category', 'detail.ownership'])
            ->where('customer_id', $customer->customer_id)
            ->whereHas('detail', fn ($q) => $q->where('container_grade_id', $grade->container_grade_id))
            ->orderByDesc('container_id')
            ->get();

        return inertia_view('customer.container_grade_show', [
            'title' => "Detail Grade {$grade->container_grade_name} | Customer",
            'customer' => $customer,
            'grade' => $grade,
            'containers' => $containers,
        ]);
    }

    public function containerGradeStore(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'container_grade_code' => 'required|string|max:50',
            'container_grade_name' => 'required|string|max:100',
            'badge_color' => 'nullable|string|max:50',
            'criteria' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $codeUpper = strtoupper(trim((string) $request->container_grade_code));
        $nameClean = trim((string) $request->container_grade_name);

        ContainerGrade::create([
            'container_grade_code' => $codeUpper,
            'container_grade_name' => $nameClean,
            'badge_color' => trim((string) ($request->badge_color ?: 'blue')),
            'criteria' => $request->criteria,
            'description' => $request->description,
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 1,
            'is_active' => $request->boolean('is_active', true),
            'customer_id' => $customer->customer_id,
        ]);

        return redirect()->route('customer.container_grades')
            ->with('success', "Grade {$nameClean} ({$codeUpper}) berhasil ditambahkan.");
    }

    public function containerGradeUpdate(Request $request, $id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();
        $item = ContainerGrade::where('customer_id', $customer->customer_id)->findOrFail($id);

        $request->validate([
            'container_grade_code' => 'required|string|max:50',
            'container_grade_name' => 'required|string|max:100',
            'badge_color' => 'nullable|string|max:50',
            'criteria' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $item->update([
            'container_grade_code' => strtoupper(trim((string) $request->container_grade_code)),
            'container_grade_name' => trim((string) $request->container_grade_name),
            'badge_color' => trim((string) ($request->badge_color ?: 'blue')),
            'criteria' => $request->criteria,
            'description' => $request->description,
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('customer.container_grades')
            ->with('success', "Grade {$item->container_grade_name} berhasil diperbarui.");
    }

    public function containerGradeDestroy($id)
    {
        $customer = Customer::where('user_id', Auth::id())->firstOrFail();
        $item = ContainerGrade::where('customer_id', $customer->customer_id)->findOrFail($id);
        $name = $item->container_grade_name;
        $item->delete();

        return redirect()->route('customer.container_grades')
            ->with('success', "Grade {$name} berhasil dihapus.");
    }
}
