<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warehouse;
use App\Models\WarehouseLocation;
use App\Models\WarehouseItem;
use App\Models\WarehouseLease;
use App\Models\WarehouseMovement;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class WarehouseController extends Controller
{
    /**
     * 1. Dashboard & Ringkasan Pergudangan
     */
    public function dashboard(Request $request)
    {
        $warehouses = Warehouse::withCount(['locations', 'items', 'leases'])->get();
        $customers = Customer::orderBy('name', 'asc')->get();

        // Summary KPIs
        $totalWarehouses = $warehouses->count();
        $totalItemsCount = WarehouseItem::count();
        $totalStockQty = WarehouseItem::sum('quantity');
        $totalStockValue = WarehouseItem::selectRaw('SUM(quantity * unit_price) as total_val')->value('total_val') ?? 0;
        
        $activeLeasesCount = WarehouseLease::where('status', 'Aktif')->count();
        $totalLeasedAreaM2 = WarehouseLease::where('status', 'Aktif')->sum('allocated_area_m2');
        $totalLeasedPallets = WarehouseLease::where('status', 'Aktif')->sum('allocated_pallet_count');
        $totalActiveLeaseRevenue = WarehouseLease::where('status', 'Aktif')->sum('total_rate');

        $totalLocations = WarehouseLocation::count();
        $occupiedLocations = WarehouseLocation::whereIn('current_occupancy', ['full', 'partial'])->count();
        $overallOccupancyRate = $totalLocations > 0 ? round(($occupiedLocations / $totalLocations) * 100, 1) : 0;

        // Alerts: Low Stock & Expiring Leases
        $lowStockItems = WarehouseItem::whereRaw('quantity <= min_stock')
            ->with(['customer', 'warehouse'])
            ->orderBy('quantity', 'asc')
            ->take(5)
            ->get();

        $expiringLeases = WarehouseLease::where('status', 'Aktif')
            ->where('end_date', '<=', Carbon::now()->addDays(30))
            ->with(['customer', 'warehouse'])
            ->orderBy('end_date', 'asc')
            ->take(5)
            ->get();

        // Recent Movements (Inbound / Outbound)
        $recentMovements = WarehouseMovement::with(['customer', 'item', 'warehouse'])
            ->orderBy('movement_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Items by Category Distribution
        $categoriesStats = WarehouseItem::select('category', DB::raw('count(*) as count'), DB::raw('sum(quantity) as total_qty'))
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get();

        return inertia_view('super.warehouse.dashboard', compact(
            'warehouses',
            'customers',
            'totalWarehouses',
            'totalItemsCount',
            'totalStockQty',
            'totalStockValue',
            'activeLeasesCount',
            'totalLeasedAreaM2',
            'totalLeasedPallets',
            'totalActiveLeaseRevenue',
            'totalLocations',
            'occupiedLocations',
            'overallOccupancyRate',
            'lowStockItems',
            'expiringLeases',
            'recentMovements',
            'categoriesStats'
        ));
    }

    /**
     * 2. Page List Barang (Warehouse Inventory / Items)
     */
    public function items(Request $request)
    {
        $query = WarehouseItem::with(['customer', 'warehouse', 'location']);

        // Filter: Search (SKU, Name, Location, Batch, Barcode)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('location_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        // Filter: Customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter: Warehouse
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // Filter: Category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter: Stock Status
        if ($request->filled('status')) {
            if ($request->status === 'Low Stock') {
                $query->whereRaw('quantity > 0 AND quantity <= min_stock');
            } elseif ($request->status === 'Out of Stock') {
                $query->where('quantity', '<=', 0);
            } elseif ($request->status === 'In Stock') {
                $query->whereRaw('quantity > min_stock');
            } else {
                $query->where('status', $request->status);
            }
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        if (in_array($sortBy, ['name', 'sku', 'quantity', 'unit_price', 'created_at', 'category'])) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $items = $query->paginate(15)->withQueryString();

        // Meta Statistics for Items Page
        $totalItems = WarehouseItem::count();
        $totalInStock = WarehouseItem::whereRaw('quantity > min_stock')->count();
        $totalLowStock = WarehouseItem::whereRaw('quantity > 0 AND quantity <= min_stock')->count();
        $totalOutOfStock = WarehouseItem::where('quantity', '<=', 0)->count();
        $totalInventoryValue = WarehouseItem::selectRaw('SUM(quantity * unit_price) as val')->value('val') ?? 0;

        $customers = Customer::orderBy('name', 'asc')->get();
        $warehouses = Warehouse::orderBy('name', 'asc')->get();
        $locations = WarehouseLocation::with('warehouse')->orderBy('zone_code')->orderBy('rack_code')->get();

        $categories = [
            'General Cargo',
            'Automotive & Spareparts',
            'Food & Agriculture',
            'Chemical & Hazardous',
            'Electronics & High Value',
            'Textile & Garment',
            'Construction Materials',
            'Other Cargo',
        ];

        return inertia_view('super.warehouse.items', compact(
            'items',
            'customers',
            'warehouses',
            'locations',
            'categories',
            'totalItems',
            'totalInStock',
            'totalLowStock',
            'totalOutOfStock',
            'totalInventoryValue'
        ));
    }

    /**
     * Store Item
     */
    public function item_store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:warehouse_items,sku',
            'name' => 'required|string|max:255',
            'customer_id' => 'nullable|exists:customer,customer_id',
            'category' => 'required|string|max:100',
            'unit' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'weight_per_unit_kg' => 'nullable|numeric|min:0',
            'volume_per_unit_cbm' => 'nullable|numeric|min:0',
            'warehouse_id' => 'nullable|exists:warehouses,warehouse_id',
            'warehouse_location_id' => 'nullable|exists:warehouse_locations,location_id',
            'location_name' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:100',
            'received_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'unit_price' => 'nullable|numeric|min:0',
            'barcode' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        // Auto fill customer name
        if (!empty($validated['customer_id'])) {
            $cust = Customer::find($validated['customer_id']);
            $validated['customer_name'] = $cust ? $cust->name : null;
        }

        // Auto determine status
        $qty = (float) $validated['quantity'];
        $min = isset($validated['min_stock']) ? (float) $validated['min_stock'] : 10;
        if ($qty <= 0) {
            $validated['status'] = 'Out of Stock';
        } elseif ($qty <= $min) {
            $validated['status'] = 'Low Stock';
        } else {
            $validated['status'] = 'In Stock';
        }

        // Auto location name if selected location ID
        if (!empty($validated['warehouse_location_id'])) {
            $loc = WarehouseLocation::with('warehouse')->find($validated['warehouse_location_id']);
            if ($loc) {
                $validated['location_name'] = $loc->full_location_name;
                $validated['warehouse_id'] = $loc->warehouse_id;
            }
        } elseif (!empty($validated['warehouse_id']) && empty($validated['location_name'])) {
            $wh = Warehouse::find($validated['warehouse_id']);
            if ($wh) {
                $validated['location_name'] = $wh->name;
            }
        }

        if (empty($validated['received_date'])) {
            $validated['received_date'] = Carbon::now()->toDateString();
        }

        if (empty($validated['barcode'])) {
            $validated['barcode'] = '899' . str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
        }

        WarehouseItem::create($validated);

        return redirect()->route('super.warehouse.items')
            ->with('success', "Barang '{$validated['name']}' ({$validated['sku']}) berhasil ditambahkan ke inventaris gudang.");
    }

    /**
     * Update Item
     */
    public function item_update(Request $request, $id)
    {
        $item = WarehouseItem::findOrFail($id);

        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:warehouse_items,sku,' . $item->item_id . ',item_id',
            'name' => 'required|string|max:255',
            'customer_id' => 'nullable|exists:customer,customer_id',
            'category' => 'required|string|max:100',
            'unit' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'weight_per_unit_kg' => 'nullable|numeric|min:0',
            'volume_per_unit_cbm' => 'nullable|numeric|min:0',
            'warehouse_id' => 'nullable|exists:warehouses,warehouse_id',
            'warehouse_location_id' => 'nullable|exists:warehouse_locations,location_id',
            'location_name' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:100',
            'received_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'unit_price' => 'nullable|numeric|min:0',
            'barcode' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if (!empty($validated['customer_id'])) {
            $cust = Customer::find($validated['customer_id']);
            $validated['customer_name'] = $cust ? $cust->name : null;
        } else {
            $validated['customer_name'] = null;
        }

        $qty = (float) $validated['quantity'];
        $min = isset($validated['min_stock']) ? (float) $validated['min_stock'] : 10;
        if ($qty <= 0) {
            $validated['status'] = 'Out of Stock';
        } elseif ($qty <= $min) {
            $validated['status'] = 'Low Stock';
        } else {
            $validated['status'] = 'In Stock';
        }

        if (!empty($validated['warehouse_location_id'])) {
            $loc = WarehouseLocation::with('warehouse')->find($validated['warehouse_location_id']);
            if ($loc) {
                $validated['location_name'] = $loc->full_location_name;
                $validated['warehouse_id'] = $loc->warehouse_id;
            }
        }

        $item->update($validated);

        return redirect()->back()
            ->with('success', "Data barang '{$item->name}' ({$item->sku}) berhasil diperbarui.");
    }

    /**
     * Delete Item
     */
    public function item_destroy(Request $request, $id)
    {
        $item = WarehouseItem::findOrFail($id);
        $sku = $item->sku;
        $name = $item->name;
        $item->delete();

        return redirect()->back()
            ->with('success', "Barang '{$name}' ({$sku}) berhasil dihapus dari inventaris gudang.");
    }

    /**
     * Export Items to Excel
     */
    public function item_export(Request $request)
    {
        $query = WarehouseItem::with(['customer', 'warehouse']);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $items = $query->orderBy('name', 'asc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang Gudang');

        // Headers
        $headers = [
            'No', 'SKU / Kode', 'Nama Barang', 'Customer Pemilik', 'Kategori',
            'Satuan', 'Stok Saat Ini', 'Min Stock', 'Lokasi Gudang', 'No Batch/Lot',
            'Tgl Masuk', 'Tgl Kadaluarsa', 'Estimasi Nilai Satuan (Rp)', 'Total Nilai (Rp)', 'Status'
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        $row = 2;
        $no = 1;
        foreach ($items as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item->sku);
            $sheet->setCellValue('C' . $row, $item->name);
            $sheet->setCellValue('D' . $row, $item->customer ? $item->customer->name : ($item->customer_name ?? '-'));
            $sheet->setCellValue('E' . $row, $item->category);
            $sheet->setCellValue('F' . $row, $item->unit);
            $sheet->setCellValue('G' . $row, $item->quantity);
            $sheet->setCellValue('H' . $row, $item->min_stock);
            $sheet->setCellValue('I' . $row, $item->location_name ?? ($item->warehouse ? $item->warehouse->name : '-'));
            $sheet->setCellValue('J' . $row, $item->batch_number ?? '-');
            $sheet->setCellValue('K' . $row, $item->received_date ? $item->received_date->format('d/m/Y') : '-');
            $sheet->setCellValue('L' . $row, $item->expiry_date ? $item->expiry_date->format('d/m/Y') : '-');
            $sheet->setCellValue('M' . $row, $item->unit_price);
            $sheet->setCellValue('N' . $row, $item->quantity * $item->unit_price);
            $sheet->setCellValue('O' . $row, $item->status);
            $row++;
        }

        foreach (range('A', 'O') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Data_Barang_Gudang_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $writer->save('php://output');
        exit;
    }

    /**
     * 3. Page Sewa Gudang (Warehouse Leases & Rentals)
     */
    public function leases(Request $request)
    {
        $query = WarehouseLease::with(['customer', 'warehouse']);

        // Filter: Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lease_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('zone_or_space_name', 'like', "%{$search}%")
                  ->orWhere('pic_name', 'like', "%{$search}%");
            });
        }

        // Filter: Customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter: Warehouse
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // Filter: Status
        if ($request->filled('status')) {
            if ($request->status === 'Hampir Berakhir') {
                $query->where('status', 'Aktif')
                      ->where('end_date', '<=', Carbon::now()->addDays(30))
                      ->where('end_date', '>=', Carbon::now());
            } else {
                $query->where('status', $request->status);
            }
        }

        // Filter: Lease Type
        if ($request->filled('lease_type')) {
            $query->where('lease_type', $request->lease_type);
        }

        $leases = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        // Summary Metrics for Leases Page
        $totalLeasesCount = WarehouseLease::count();
        $activeLeasesCount = WarehouseLease::where('status', 'Aktif')->count();
        $expiringLeasesCount = WarehouseLease::where('status', 'Aktif')
            ->where('end_date', '<=', Carbon::now()->addDays(30))
            ->where('end_date', '>=', Carbon::now())
            ->count();
        $totalActiveRevenue = WarehouseLease::where('status', 'Aktif')->sum('total_rate');
        $totalAreaLeasedM2 = WarehouseLease::where('status', 'Aktif')->sum('allocated_area_m2');

        $customers = Customer::orderBy('name', 'asc')->get();
        $warehouses = Warehouse::orderBy('name', 'asc')->get();

        $leaseTypes = [
            'Per Meter Persegi (m²)',
            'Per Pallet Slot',
            'Per Ruangan / Blok',
            'Per CBM / Kubikasi',
            'Full Warehouse',
        ];

        return inertia_view('super.warehouse.leases', compact(
            'leases',
            'customers',
            'warehouses',
            'leaseTypes',
            'totalLeasesCount',
            'activeLeasesCount',
            'expiringLeasesCount',
            'totalActiveRevenue',
            'totalAreaLeasedM2'
        ));
    }

    /**
     * Store Lease
     */
    public function lease_store(Request $request)
    {
        $validated = $request->validate([
            'lease_number' => 'required|string|max:50|unique:warehouse_leases,lease_number',
            'title' => 'required|string|max:255',
            'customer_id' => 'required|exists:customer,customer_id',
            'warehouse_id' => 'required|exists:warehouses,warehouse_id',
            'zone_or_space_name' => 'nullable|string|max:255',
            'lease_type' => 'required|string|max:100',
            'allocated_area_m2' => 'nullable|numeric|min:0',
            'allocated_pallet_count' => 'nullable|integer|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'billing_period' => 'required|string|max:50',
            'rate_per_unit' => 'required|numeric|min:0',
            'total_rate' => 'nullable|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:50',
            'payment_status' => 'required|string|max:50',
            'auto_renewal' => 'nullable|boolean',
            'pic_name' => 'nullable|string|max:150',
            'pic_phone' => 'nullable|string|max:50',
            'terms_and_conditions' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $cust = Customer::find($validated['customer_id']);
        $validated['customer_name'] = $cust ? $cust->name : null;

        $wh = Warehouse::find($validated['warehouse_id']);
        $validated['warehouse_name'] = $wh ? $wh->name : null;

        $validated['auto_renewal'] = $request->has('auto_renewal') ? true : false;

        // Auto calculate total_rate if 0 or empty
        if (empty($validated['total_rate']) || (float) $validated['total_rate'] <= 0) {
            $unitRate = (float) $validated['rate_per_unit'];
            $area = (float) ($validated['allocated_area_m2'] ?? 1);
            $pallets = (int) ($validated['allocated_pallet_count'] ?? 1);
            
            $multiplier = 1;
            if ($validated['lease_type'] === 'Per Meter Persegi (m²)') {
                $multiplier = $area > 0 ? $area : 1;
            } elseif ($validated['lease_type'] === 'Per Pallet Slot') {
                $multiplier = $pallets > 0 ? $pallets : 1;
            }

            // Estimate months between start & end
            $start = Carbon::parse($validated['start_date']);
            $end = Carbon::parse($validated['end_date']);
            $months = max(1, $start->diffInMonths($end));

            $validated['total_rate'] = $unitRate * $multiplier * $months;
        }

        WarehouseLease::create($validated);

        return redirect()->route('super.warehouse.leases')
            ->with('success', "Kontrak sewa gudang No. {$validated['lease_number']} untuk {$validated['customer_name']} berhasil dibuat.");
    }

    /**
     * Update Lease
     */
    public function lease_update(Request $request, $id)
    {
        $lease = WarehouseLease::findOrFail($id);

        $validated = $request->validate([
            'lease_number' => 'required|string|max:50|unique:warehouse_leases,lease_number,' . $lease->lease_id . ',lease_id',
            'title' => 'required|string|max:255',
            'customer_id' => 'required|exists:customer,customer_id',
            'warehouse_id' => 'required|exists:warehouses,warehouse_id',
            'zone_or_space_name' => 'nullable|string|max:255',
            'lease_type' => 'required|string|max:100',
            'allocated_area_m2' => 'nullable|numeric|min:0',
            'allocated_pallet_count' => 'nullable|integer|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'billing_period' => 'required|string|max:50',
            'rate_per_unit' => 'required|numeric|min:0',
            'total_rate' => 'nullable|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:50',
            'payment_status' => 'required|string|max:50',
            'auto_renewal' => 'nullable|boolean',
            'pic_name' => 'nullable|string|max:150',
            'pic_phone' => 'nullable|string|max:50',
            'terms_and_conditions' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $cust = Customer::find($validated['customer_id']);
        $validated['customer_name'] = $cust ? $cust->name : null;

        $wh = Warehouse::find($validated['warehouse_id']);
        $validated['warehouse_name'] = $wh ? $wh->name : null;

        $validated['auto_renewal'] = $request->has('auto_renewal') ? true : false;

        $lease->update($validated);

        return redirect()->back()
            ->with('success', "Kontrak sewa gudang No. {$lease->lease_number} berhasil diperbarui.");
    }

    /**
     * Renew Lease
     */
    public function lease_renew(Request $request, $id)
    {
        $lease = WarehouseLease::findOrFail($id);

        $months = (int) $request->input('months', 6);
        $currentEnd = Carbon::parse($lease->end_date);
        $newEnd = $currentEnd->copy()->addMonths($months);

        $lease->update([
            'end_date' => $newEnd->toDateString(),
            'status' => 'Aktif',
            'notes' => ($lease->notes ? $lease->notes . "\n" : '') . "Perpanjangan sewa {$months} bulan s/d " . $newEnd->format('d/m/Y') . " pada " . Carbon::now()->format('d/m/Y H:i'),
        ]);

        return redirect()->back()
            ->with('success', "Kontrak sewa {$lease->lease_number} berhasil diperpanjang {$months} bulan hingga {$newEnd->format('d M Y')}.");
    }

    /**
     * Terminate Lease
     */
    public function lease_terminate(Request $request, $id)
    {
        $lease = WarehouseLease::findOrFail($id);
        $reason = $request->input('reason', 'Diakhiri atas kesepakatan');

        $lease->update([
            'status' => 'Selesai',
            'notes' => ($lease->notes ? $lease->notes . "\n" : '') . "Kontrak diakhiri pada " . Carbon::now()->format('d/m/Y H:i') . ". Alasan: " . $reason,
        ]);

        return redirect()->back()
            ->with('success', "Kontrak sewa gudang No. {$lease->lease_number} berhasil diselesaikan / diakhiri.");
    }

    /**
     * Delete Lease
     */
    public function lease_destroy(Request $request, $id)
    {
        $lease = WarehouseLease::findOrFail($id);
        $no = $lease->lease_number;
        $lease->delete();

        return redirect()->back()
            ->with('success', "Kontrak sewa No. {$no} berhasil dihapus.");
    }

    /**
     * Print Lease Agreement Document
     */
    public function lease_print(Request $request, $id)
    {
        $lease = WarehouseLease::with(['customer', 'warehouse'])->findOrFail($id);
        return inertia_view('super.warehouse.lease_print', compact('lease'));
    }

    /**
     * 4. Page Storage Gudang & Visual Racking / Slot Map
     */
    public function storage(Request $request)
    {
        $warehouses = Warehouse::withCount('locations')->orderBy('code', 'asc')->get();
        
        // Selected Warehouse
        $selectedWhId = $request->get('warehouse_id', $warehouses->first()?->warehouse_id);
        $currentWarehouse = Warehouse::with(['locations.customer', 'leases'])->find($selectedWhId);

        if (!$currentWarehouse && $warehouses->isNotEmpty()) {
            $currentWarehouse = $warehouses->first();
        }

        // Locations of the current warehouse
        $locations = collect();
        $zonesGrouped = [];
        $totalSlots = 0;
        $availableSlots = 0;
        $occupiedSlots = 0;
        $maintenanceSlots = 0;

        if ($currentWarehouse) {
            $locations = WarehouseLocation::where('warehouse_id', $currentWarehouse->warehouse_id)
                ->with(['customer', 'items'])
                ->orderBy('zone_code')
                ->orderBy('rack_code')
                ->orderBy('level_code')
                ->get();

            $totalSlots = $locations->count();
            $availableSlots = $locations->where('current_occupancy', 'empty')->where('status', '!=', 'maintenance')->count();
            $occupiedSlots = $locations->whereIn('current_occupancy', ['full', 'partial'])->count();
            $maintenanceSlots = $locations->where('status', 'maintenance')->count();

            // Group by Zone -> Rack -> Levels
            foreach ($locations as $loc) {
                $z = $loc->zone_code ?: 'Zone A';
                $r = $loc->rack_code ?: 'R-01';
                $zonesGrouped[$z][$r][] = $loc;
            }
        }

        $customers = Customer::orderBy('name', 'asc')->get();

        return inertia_view('super.warehouse.storage', compact(
            'warehouses',
            'currentWarehouse',
            'locations',
            'zonesGrouped',
            'totalSlots',
            'availableSlots',
            'occupiedSlots',
            'maintenanceSlots',
            'customers'
        ));
    }

    /**
     * Store Warehouse Facility
     */
    public function warehouse_store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'total_area_m2' => 'required|numeric|min:1',
            'total_volume_cbm' => 'nullable|numeric|min:0',
            'max_pallet_capacity' => 'required|integer|min:1',
            'pic_name' => 'nullable|string|max:150',
            'pic_phone' => 'nullable|string|max:50',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        if (empty($validated['total_volume_cbm'])) {
            $validated['total_volume_cbm'] = $validated['total_area_m2'] * 4.0;
        }

        $wh = Warehouse::create($validated);

        return redirect()->route('super.warehouse.storage', ['warehouse_id' => $wh->warehouse_id])
            ->with('success', "Fasilitas gudang baru '{$wh->name}' ({$wh->code}) berhasil ditambahkan.");
    }

    /**
     * Update Warehouse Facility
     */
    public function warehouse_update(Request $request, $id)
    {
        $wh = Warehouse::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code,' . $wh->warehouse_id . ',warehouse_id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'total_area_m2' => 'required|numeric|min:1',
            'total_volume_cbm' => 'nullable|numeric|min:0',
            'max_pallet_capacity' => 'required|integer|min:1',
            'pic_name' => 'nullable|string|max:150',
            'pic_phone' => 'nullable|string|max:50',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        $wh->update($validated);

        return redirect()->back()
            ->with('success', "Data fasilitas gudang '{$wh->name}' berhasil diperbarui.");
    }

    /**
     * Delete Warehouse Facility
     */
    public function warehouse_destroy(Request $request, $id)
    {
        $wh = Warehouse::findOrFail($id);
        $name = $wh->name;
        $wh->delete();

        return redirect()->route('super.warehouse.storage')
            ->with('success', "Fasilitas gudang '{$name}' berhasil dihapus.");
    }

    /**
     * Store Location / Rack
     */
    public function location_store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,warehouse_id',
            'zone_code' => 'required|string|max:50',
            'rack_code' => 'required|string|max:50',
            'level_code' => 'required|string|max:50',
            'bin_code' => 'nullable|string|max:50',
            'slot_type' => 'required|string|max:50',
            'max_weight_kg' => 'nullable|numeric|min:0',
            'capacity_pallet' => 'required|integer|min:1',
            'current_occupancy' => 'required|string|max:50',
            'status' => 'required|string|max:50',
            'customer_id' => 'nullable|exists:customer,customer_id',
            'notes' => 'nullable|string',
        ]);

        if (empty($validated['bin_code'])) {
            $validated['bin_code'] = "{$validated['zone_code']}-{$validated['rack_code']}-{$validated['level_code']}";
        }

        WarehouseLocation::create($validated);

        return redirect()->back()
            ->with('success', "Slot / Rak {$validated['bin_code']} berhasil ditambahkan ke tata ruang gudang.");
    }

    /**
     * Update Location / Rack
     */
    public function location_update(Request $request, $id)
    {
        $loc = WarehouseLocation::findOrFail($id);

        $validated = $request->validate([
            'zone_code' => 'required|string|max:50',
            'rack_code' => 'required|string|max:50',
            'level_code' => 'required|string|max:50',
            'bin_code' => 'nullable|string|max:50',
            'slot_type' => 'required|string|max:50',
            'max_weight_kg' => 'nullable|numeric|min:0',
            'capacity_pallet' => 'required|integer|min:1',
            'current_occupancy' => 'required|string|max:50',
            'status' => 'required|string|max:50',
            'customer_id' => 'nullable|exists:customer,customer_id',
            'notes' => 'nullable|string',
        ]);

        $loc->update($validated);

        return redirect()->back()
            ->with('success', "Slot / Rak {$loc->bin_code} berhasil diperbarui.");
    }

    /**
     * Delete Location / Rack
     */
    public function location_destroy(Request $request, $id)
    {
        $loc = WarehouseLocation::findOrFail($id);
        $bin = $loc->bin_code;
        $loc->delete();

        return redirect()->back()
            ->with('success', "Slot / Rak {$bin} berhasil dihapus.");
    }

    /**
     * 5. Page Mutasi Barang Masuk & Keluar (Inbound & Outbound Movements)
     */
    public function movements(Request $request)
    {
        $query = WarehouseMovement::with(['customer', 'item', 'warehouse']);

        // Filter: Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('movement_number', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhere('item_name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('driver_name', 'like', "%{$search}%")
                  ->orWhere('truck_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        // Filter: Movement Type (inbound / outbound / transfer)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter: Customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter: Warehouse
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // Filter: Date Range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('movement_date', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $movements = $query->orderBy('movement_date', 'desc')->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // Statistics
        $totalMovements = WarehouseMovement::count();
        $totalInbound = WarehouseMovement::where('type', 'inbound')->count();
        $totalOutbound = WarehouseMovement::where('type', 'outbound')->count();
        $todayMovements = WarehouseMovement::whereDate('movement_date', Carbon::today())->count();

        $customers = Customer::orderBy('name', 'asc')->get();
        $warehouses = Warehouse::orderBy('name', 'asc')->get();
        $items = WarehouseItem::with(['customer', 'warehouse'])->orderBy('name', 'asc')->get();

        return inertia_view('super.warehouse.movements', compact(
            'movements',
            'customers',
            'warehouses',
            'items',
            'totalMovements',
            'totalInbound',
            'totalOutbound',
            'todayMovements'
        ));
    }

    /**
     * Store Movement (Inbound / Outbound) & Auto-Sync Stock!
     */
    public function movement_store(Request $request)
    {
        $validated = $request->validate([
            'movement_number' => 'required|string|max:50|unique:warehouse_movements,movement_number',
            'type' => 'required|in:inbound,outbound,transfer',
            'warehouse_item_id' => 'required|exists:warehouse_items,item_id',
            'customer_id' => 'nullable|exists:customer,customer_id',
            'warehouse_id' => 'nullable|exists:warehouses,warehouse_id',
            'location_from' => 'nullable|string|max:255',
            'location_to' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:50',
            'reference_no' => 'nullable|string|max:100',
            'driver_name' => 'nullable|string|max:150',
            'truck_number' => 'nullable|string|max:50',
            'movement_date' => 'required|date',
            'pic_operator' => 'nullable|string|max:150',
            'status' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $item = WarehouseItem::findOrFail($validated['warehouse_item_id']);
        $validated['sku'] = $item->sku;
        $validated['item_name'] = $item->name;

        // Auto get customer if empty
        if (empty($validated['customer_id']) && $item->customer_id) {
            $validated['customer_id'] = $item->customer_id;
        }
        if (!empty($validated['customer_id'])) {
            $cust = Customer::find($validated['customer_id']);
            $validated['customer_name'] = $cust ? $cust->name : null;
        }

        // Auto get warehouse if empty
        if (empty($validated['warehouse_id']) && $item->warehouse_id) {
            $validated['warehouse_id'] = $item->warehouse_id;
        }

        $qty = (float) $validated['quantity'];

        // REAL-TIME STOCK UPDATE
        if ($validated['status'] === 'Completed') {
            if ($validated['type'] === 'inbound') {
                $item->quantity += $qty;
            } elseif ($validated['type'] === 'outbound') {
                if ($item->quantity < $qty) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', "Gagal: Stok barang '{$item->name}' tidak mencukupi (Tersedia: {$item->quantity} {$item->unit}, diminta: {$qty} {$item->unit}).");
                }
                $item->quantity -= $qty;
            }

            // Update item stock status
            if ($item->quantity <= 0) {
                $item->status = 'Out of Stock';
            } elseif ($item->quantity <= $item->min_stock) {
                $item->status = 'Low Stock';
            } else {
                $item->status = 'In Stock';
            }
            $item->save();
        }

        WarehouseMovement::create($validated);

        $typeText = $validated['type'] === 'inbound' ? 'Penerimaan Barang Masuk (Inbound)' : ($validated['type'] === 'outbound' ? 'Pengeluaran Barang Keluar (Outbound)' : 'Mutasi Internal');

        return redirect()->route('super.warehouse.movements')
            ->with('success', "{$typeText} No. {$validated['movement_number']} berhasil dicatat dan stok barang diperbarui.");
    }

    /**
     * Delete Movement
     */
    public function movement_destroy(Request $request, $id)
    {
        $movement = WarehouseMovement::findOrFail($id);
        $no = $movement->movement_number;
        $movement->delete();

        return redirect()->back()
            ->with('success', "Catatan mutasi No. {$no} berhasil dihapus.");
    }

    /**
     * Print Movement Delivery Note / GRN
     */
    public function movement_print(Request $request, $id)
    {
        $movement = WarehouseMovement::with(['customer', 'item', 'warehouse'])->findOrFail($id);
        return inertia_view('super.warehouse.movement_print', compact('movement'));
    }
}
