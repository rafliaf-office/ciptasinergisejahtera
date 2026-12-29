<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Tariff;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerRateController extends Controller
{
    public const VALID_CATEGORIES = [
        'lolo',
        'storage_container',
        'gudang',
        'storage_gudang',
        'washing',
        'repair',
        'other',
    ];

    private function resolveCustomer($id): ?Customer
    {
        $decoded = decrypt_id($id);
        if (is_numeric($decoded)) {
            $cust = Customer::find((int) $decoded);
            if ($cust) {
                return $cust;
            }
        }
        return Customer::where('customer_code', $decoded)->first();
    }

    private function generateTariffCode(string $category, int $customerId): string
    {
        $prefix = match ($category) {
            'lolo' => 'LOLO',
            'storage_container' => 'STRG',
            'gudang' => 'GDG',
            'storage_gudang' => 'STGD',
            'washing' => 'WASH',
            'repair' => 'REPR',
            default => 'OTH',
        };

        $seq = Tariff::where('customer_id', $customerId)
            ->where('category', $category)
            ->count() + 1;

        return sprintf('%s-C%d-%02d', $prefix, $customerId, $seq);
    }

    public function store(Request $request, $id)
    {
        $customer = $this->resolveCustomer($id);
        if (!$customer) {
            return redirect()->back()->with('error', 'Data Customer tidak ditemukan.');
        }

        $validated = $request->validate([
            'category' => 'required|string|in:' . implode(',', self::VALID_CATEGORIES),
            'tariff_code' => 'nullable|string|max:50',
            'service_name' => 'required|string|max:255',
            'size_type' => 'nullable|string|max:100',
            'unit' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0',
            'free_days' => 'nullable|integer|min:0|max:3650',
            'currency' => 'nullable|string|max:10',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ], [
            'category.required' => 'Kategori kegiatan wajib dipilih.',
            'category.in' => 'Kategori kegiatan tidak valid.',
            'service_name.required' => 'Nama layanan / tarif wajib diisi.',
            'unit.required' => 'Satuan tarif wajib diisi.',
            'rate.required' => 'Nominal tarif wajib diisi.',
            'rate.numeric' => 'Nominal tarif harus berupa angka.',
        ]);

        $code = trim((string) ($validated['tariff_code'] ?? ''));
        if ($code === '') {
            $code = $this->generateTariffCode($validated['category'], (int) $customer->customer_id);
        }

        Tariff::create([
            'customer_id' => $customer->customer_id,
            'tariff_code' => Str::upper($code),
            'service_name' => trim($validated['service_name']),
            'category' => $validated['category'],
            'size_type' => trim((string) ($validated['size_type'] ?? '')) ?: 'All',
            'unit' => trim($validated['unit']),
            'rate' => (float) $validated['rate'],
            'free_days' => (int) ($validated['free_days'] ?? 0),
            'currency' => Str::upper(trim((string) ($validated['currency'] ?? 'IDR'))) ?: 'IDR',
            'description' => trim((string) ($validated['description'] ?? '')) ?: null,
            'is_active' => $request->has('is_active') ? (bool) $validated['is_active'] : true,
        ]);

        return redirect()->back()->with('success', 'Master rate tarif kegiatan berhasil ditambahkan untuk ' . $customer->name . '.');
    }

    public function update(Request $request, $id, $rateId)
    {
        $customer = $this->resolveCustomer($id);
        if (!$customer) {
            return redirect()->back()->with('error', 'Data Customer tidak ditemukan.');
        }

        $tariff = Tariff::where('id', (int) $rateId)
            ->where('customer_id', $customer->customer_id)
            ->first();

        if (!$tariff) {
            return redirect()->back()->with('error', 'Data tarif customer tidak ditemukan.');
        }

        $validated = $request->validate([
            'category' => 'required|string|in:' . implode(',', self::VALID_CATEGORIES),
            'tariff_code' => 'nullable|string|max:50',
            'service_name' => 'required|string|max:255',
            'size_type' => 'nullable|string|max:100',
            'unit' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0',
            'free_days' => 'nullable|integer|min:0|max:3650',
            'currency' => 'nullable|string|max:10',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ], [
            'category.required' => 'Kategori kegiatan wajib dipilih.',
            'service_name.required' => 'Nama layanan / tarif wajib diisi.',
            'unit.required' => 'Satuan tarif wajib diisi.',
            'rate.required' => 'Nominal tarif wajib diisi.',
        ]);

        $code = trim((string) ($validated['tariff_code'] ?? ''));
        if ($code === '') {
            $code = $tariff->tariff_code ?: $this->generateTariffCode($validated['category'], (int) $customer->customer_id);
        }

        $tariff->update([
            'tariff_code' => Str::upper($code),
            'service_name' => trim($validated['service_name']),
            'category' => $validated['category'],
            'size_type' => trim((string) ($validated['size_type'] ?? '')) ?: 'All',
            'unit' => trim($validated['unit']),
            'rate' => (float) $validated['rate'],
            'free_days' => (int) ($validated['free_days'] ?? 0),
            'currency' => Str::upper(trim((string) ($validated['currency'] ?? 'IDR'))) ?: 'IDR',
            'description' => trim((string) ($validated['description'] ?? '')) ?: null,
            'is_active' => $request->has('is_active') ? (bool) $validated['is_active'] : $tariff->is_active,
        ]);

        return redirect()->back()->with('success', 'Tarif "' . $tariff->service_name . '" berhasil diperbarui.');
    }

    public function toggle(Request $request, $id, $rateId)
    {
        $customer = $this->resolveCustomer($id);
        if (!$customer) {
            return redirect()->back()->with('error', 'Data Customer tidak ditemukan.');
        }

        $tariff = Tariff::where('id', (int) $rateId)
            ->where('customer_id', $customer->customer_id)
            ->first();

        if (!$tariff) {
            return redirect()->back()->with('error', 'Data tarif customer tidak ditemukan.');
        }

        $tariff->is_active = !$tariff->is_active;
        $tariff->save();

        $statusLabel = $tariff->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('success', 'Tarif "' . $tariff->service_name . '" berhasil ' . $statusLabel . '.');
    }

    public function destroy(Request $request, $id, $rateId)
    {
        $customer = $this->resolveCustomer($id);
        if (!$customer) {
            return redirect()->back()->with('error', 'Data Customer tidak ditemukan.');
        }

        $tariff = Tariff::where('id', (int) $rateId)
            ->where('customer_id', $customer->customer_id)
            ->first();

        if (!$tariff) {
            return redirect()->back()->with('error', 'Data tarif customer tidak ditemukan.');
        }

        $name = $tariff->service_name;
        $tariff->delete();

        return redirect()->back()->with('success', 'Tarif "' . $name . '" berhasil dihapus.');
    }

    public function copyDefaults(Request $request, $id)
    {
        $customer = $this->resolveCustomer($id);
        if (!$customer) {
            return redirect()->back()->with('error', 'Data Customer tidak ditemukan.');
        }

        $existingCodes = Tariff::where('customer_id', $customer->customer_id)
            ->pluck('tariff_code')
            ->map(fn ($c) => strtoupper(trim((string) $c)))
            ->all();

        $globalTariffs = Tariff::whereNull('customer_id')
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('id')
            ->get();

        $created = 0;

        foreach ($globalTariffs as $gt) {
            $code = strtoupper(trim((string) $gt->tariff_code));
            if (in_array($code, $existingCodes, true)) {
                continue;
            }
            Tariff::create([
                'customer_id' => $customer->customer_id,
                'tariff_code' => $code,
                'service_name' => $gt->service_name,
                'category' => $gt->category,
                'size_type' => $gt->size_type ?: 'All',
                'unit' => $gt->unit,
                'rate' => $gt->rate,
                'free_days' => $gt->free_days ?? 0,
                'currency' => $gt->currency ?: 'IDR',
                'description' => $gt->description,
                'is_active' => true,
            ]);
            $existingCodes[] = $code;
            $created++;
        }

        // Pastikan kategori 'gudang' (Handling / Operasional Gudang) juga tersedia di template standar
        $defaultGudangRates = [
            [
                'tariff_code' => 'GDG-INOUT-TON',
                'service_name' => 'Handling Gudang Bongkar / Muat Kargo (In/Out)',
                'category' => 'gudang',
                'size_type' => 'Ton',
                'unit' => 'Ton',
                'rate' => 35000,
                'free_days' => 0,
                'description' => 'Biaya operasional bongkar/muat barang masuk dan keluar gudang per ton.',
            ],
            [
                'tariff_code' => 'GDG-INOUT-CBM',
                'service_name' => 'Handling Gudang Bongkar / Muat Kargo (CBM)',
                'category' => 'gudang',
                'size_type' => 'CBM',
                'unit' => 'm³',
                'rate' => 30000,
                'free_days' => 0,
                'description' => 'Biaya operasional bongkar/muat barang masuk dan keluar gudang per meter kubik.',
            ],
            [
                'tariff_code' => 'GDG-PALLET',
                'service_name' => 'Handling & Palletizing Gudang',
                'category' => 'gudang',
                'size_type' => 'Pallet',
                'unit' => 'Pallet',
                'rate' => 25000,
                'free_days' => 0,
                'description' => 'Biaya penataan, wrapping, dan pemindahan kargo per pallet di dalam gudang.',
            ],
        ];

        foreach ($defaultGudangRates as $item) {
            if (in_array($item['tariff_code'], $existingCodes, true)) {
                continue;
            }
            Tariff::create([
                'customer_id' => $customer->customer_id,
                'tariff_code' => $item['tariff_code'],
                'service_name' => $item['service_name'],
                'category' => $item['category'],
                'size_type' => $item['size_type'],
                'unit' => $item['unit'],
                'rate' => $item['rate'],
                'free_days' => $item['free_days'],
                'currency' => 'IDR',
                'description' => $item['description'],
                'is_active' => true,
            ]);
            $existingCodes[] = $item['tariff_code'];
            $created++;
        }

        if ($created === 0) {
            return redirect()->back()->with('success', 'Seluruh template tarif standar sudah tersedia untuk ' . $customer->name . '.');
        }

        return redirect()->back()->with('success', $created . ' item tarif standar kegiatan berhasil ditambahkan untuk ' . $customer->name . '.');
    }
}
