<?php

namespace App\Http\Controllers;

use App\Models\ContainerGrade;
use App\Models\ContainerSize;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GateController extends SuperController
{
    protected string $loloRoutePrefix = 'gate';
    protected string $loloPagePrefix = 'Gate';

    public function dashboard()
    {
        $kpi = $this->getContainerKpi(null, null, null);
        $blocks = array_values($this->getYardBlocksMeta());

        $recentReceiving = $this->isDatabaseConnected()
            ? \App\Models\ContainerReceiving::with('customer')->orderBy('lolo_id', 'desc')->limit(6)->get()->map(fn ($r) => [
                'id' => $r->receiving_id,
                'container_number' => $r->container_number ?? '-',
                'customer' => $r->customer_name ?? ($r->customer->name ?? '-'),
                'tanggal' => $r->tanggal_shift ?? ($r->tanggal ?? '-'),
                'status' => $r->status ?? '-',
            ])->all()
            : array_slice($this->getReceivingRecords('all', null, '', '') ?? [], 0, 6);

        $recentDelivery = $this->isDatabaseConnected()
            ? \App\Models\ContainerDelivery::with('customer')->orderBy('lolo_id', 'desc')->limit(6)->get()->map(fn ($d) => [
                'id' => $d->receiving_id ?? $d->delivery_id,
                'container_number' => $d->container_number ?? '-',
                'customer' => $d->customer_name ?? ($d->customer->name ?? '-'),
                'tanggal' => $d->tanggal_shift ?? ($d->tanggal ?? '-'),
                'status' => $d->status ?? '-',
            ])->all()
            : array_slice($this->getDeliveryRecords('all', null, '', '') ?? [], 0, 6);

        return Inertia::render('Gate/Dashboard', [
            'title' => 'Dashboard Gate | PT. Cipta Sinergi Sejahtera',
            'kpi' => $kpi,
            'recentReceiving' => $recentReceiving,
            'recentDelivery' => $recentDelivery,
            'blocks' => $blocks,
        ]);
    }

    public function container()
    {
        $masterContainers = $this->getMasterContainers() ?? [];
        $kpi = $this->getContainerKpi($masterContainers, null, null);

        $slimContainers = array_map(static function ($c) {
            return [
                'id' => $c['id'] ?? null,
                'container_number' => $c['container_number'] ?? '-',
                'seal' => $c['seal'] ?? '-',
                'size' => $c['size'] ?? '-',
                'customer' => $c['customer'] ?? '-',
                'ownership' => $c['ownership_name'] ?? ($c['ownership'] ?? '-'),
                'grade' => $c['container_grade_name'] ?? ($c['grade_name'] ?? ($c['grade'] ?? '-')),
                'blok' => $c['blok'] ?? ($c['block'] ?? '-'),
                'slot' => $c['slot'] ?? '-',
                'row' => $c['row'] ?? '-',
                'tier' => $c['tier'] ?? '-',
                'status' => $c['status'] ?? '-',
                'cy' => $c['cy'] ?? 'active',
                'date_in' => $c['date_in'] ?? ($c['tanggal_in'] ?? '-'),
            ];
        }, $masterContainers);

        return Inertia::render('Gate/Container', [
            'title' => 'Master Container (Hanya Lihat) | Gate - Cipta Sinergi Sejahtera',
            'containers' => array_values($slimContainers),
            'kpi' => $kpi,
        ]);
    }

    public function receiving()
    {
        $receivingRecords = $this->getReceivingRecords('all', null, '', '') ?? [];
        $kpi = $this->getContainerKpi(null, $receivingRecords, null);

        return Inertia::render('Gate/Receiving', [
            'title' => 'Receiving (Gate-In) | Gate - Cipta Sinergi Sejahtera',
            'records' => array_values($receivingRecords),
            'kpi' => $kpi,
        ]);
    }

    public function receivingCreate()
    {
        $customersList = $this->getCustomersList() ?? [];
        $sizes = $this->isDatabaseConnected()
            ? ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_size_id', 'code', 'name'])->toArray()
            : [];
        $grades = $this->isDatabaseConnected()
            ? ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_grade_id', 'name'])->toArray()
            : [];

        return Inertia::render('Gate/ReceivingCreate', [
            'title' => 'Input Receiving (Gate-In) | Gate - Cipta Sinergi Sejahtera',
            'customersList' => $customersList,
            'sizes' => $sizes,
            'grades' => $grades,
        ]);
    }

    public function receivingStore(Request $request)
    {
        parent::container_receiving_store($request);

        return redirect()
            ->route('gate.container_receiving')
            ->with('success', 'Data Receiving (Gate-In) berhasil dicatat!');
    }

    public function delivery()
    {
        $deliveryRecords = $this->getDeliveryRecords('all', null, '', '') ?? [];
        $kpi = $this->getContainerKpi(null, null, $deliveryRecords);

        return Inertia::render('Gate/Delivery', [
            'title' => 'Delivery (Gate-Out) | Gate - Cipta Sinergi Sejahtera',
            'records' => array_values($deliveryRecords),
            'kpi' => $kpi,
        ]);
    }

    public function deliveryCreate()
    {
        $customersList = $this->getCustomersList() ?? [];
        $masterContainers = $this->getMasterContainers() ?? [];
        $activeContainers = array_values(array_filter($masterContainers, function ($c) {
            $cy = strtolower(trim((string) ($c['cy'] ?? '')));
            if ($cy === 'inactive') {
                return false;
            }
            if ($cy === 'active') {
                return true;
            }
            $status = strtolower(trim((string) ($c['status'] ?? $c['condition'] ?? '')));
            return !in_array($status, ['out', 'depot out', 'gate out', 'keluar', 'delivered', 'tidak aktif', 'inactive']);
        }));

        $sizes = $this->isDatabaseConnected()
            ? ContainerSize::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_size_id', 'code', 'name'])->toArray()
            : [];
        $grades = $this->isDatabaseConnected()
            ? ContainerGrade::where('is_active', true)->orderBy('sort_order', 'asc')->get(['container_grade_id', 'name'])->toArray()
            : [];

        return Inertia::render('Gate/DeliveryCreate', [
            'title' => 'Input Delivery (Gate-Out) | Gate - Cipta Sinergi Sejahtera',
            'customersList' => $customersList,
            'activeContainers' => $activeContainers,
            'sizes' => $sizes,
            'grades' => $grades,
        ]);
    }

    public function deliveryStore(Request $request)
    {
        parent::container_delivery_store($request);

        return redirect()
            ->route('gate.container_delivery')
            ->with('success', 'Data Delivery (Gate-Out) berhasil dicatat!');
    }

    public function yard()
    {
        $masterContainers = $this->getMasterContainers() ?? [];
        $receivingRecords = $this->getReceivingRecords('all', null, '', '') ?? [];
        $deliveryRecords = $this->getDeliveryRecords('all', null, '', '') ?? [];
        $allBlocksMeta = $this->getYardBlocksMeta();

        return Inertia::render('Gate/Yard', [
            'title' => 'Lihat Blok Yard | Gate - Cipta Sinergi Sejahtera',
            'blocks' => array_values($allBlocksMeta),
            'kpi' => $this->getContainerKpi($masterContainers, $receivingRecords, $deliveryRecords),
        ]);
    }

    public function yardBlock($block = 'A')
    {
        $allBlocksMeta = $this->getYardBlocksMeta();
        $blockKey = strtoupper(trim((string) $block));
        $blockMeta = $allBlocksMeta[$blockKey] ?? null;

        if (!$blockMeta) {
            foreach ($allBlocksMeta as $meta) {
                if (strtoupper((string) ($meta['name'] ?? '')) === $blockKey || strtoupper((string) ($meta['code'] ?? '')) === $blockKey) {
                    $blockMeta = $meta;
                    break;
                }
            }
        }

        $masterContainers = $this->getMasterContainers() ?? [];
        $blockContainers = array_values(array_filter($masterContainers, function ($c) use ($blockKey, $blockMeta) {
            $cy = strtolower(trim((string) ($c['cy'] ?? 'active')));
            if ($cy === 'inactive') {
                return false;
            }
            $cBlok = strtoupper(trim((string) ($c['blok'] ?? ($c['block'] ?? ''))));
            $targetName = strtoupper(trim((string) ($blockMeta['name'] ?? $blockKey)));
            $targetCode = strtoupper(trim((string) ($blockMeta['code'] ?? $blockKey)));
            return $cBlok !== '' && ($cBlok === $blockKey || $cBlok === $targetName || $cBlok === $targetCode);
        }));

        return Inertia::render('Gate/YardBlock', [
            'title' => 'Detail Blok ' . ($blockMeta['name'] ?? $blockKey) . ' | Gate - Cipta Sinergi Sejahtera',
            'blockName' => $blockMeta['name'] ?? $blockKey,
            'blockMeta' => $blockMeta,
            'containers' => $blockContainers,
        ]);
    }
}
