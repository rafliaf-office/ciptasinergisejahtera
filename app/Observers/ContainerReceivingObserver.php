<?php

namespace App\Observers;

use App\Models\ContainerReceiving;
use App\Services\ContainerLogService;

class ContainerReceivingObserver
{
    /**
     * Handle the ContainerReceiving "created" event.
     */
    public function created(ContainerReceiving $receiving): void
    {
        ContainerLogService::logReceiving($receiving);
    }

    /**
     * Handle the ContainerReceiving "updated" event.
     */
    public function updated(ContainerReceiving $receiving): void
    {
        $dirty = $receiving->getDirty();
        unset($dirty['updated_at']);

        if (empty($dirty)) {
            return;
        }

        ContainerLogService::record([
            'container_id' => $receiving->container_id,
            'container_number' => $receiving->container_number,
            'status' => 'Update Receiving',
            'catatan' => 'Pembaruan data transaksi receiving (Gate-In).',
            'depot' => $receiving->block ? ("Depo CSS - Blok " . $receiving->block) : 'Depo CSS',
            'vendor' => $receiving->customer_name ?: '-',
            'voyage' => $receiving->vessel ?: '-',
            'no_release' => $receiving->ro_number ?: '-',
            'activity_type' => 'receiving_update',
        ]);
    }

    /**
     * Handle the ContainerReceiving "deleted" event.
     */
    public function deleted(ContainerReceiving $receiving): void
    {
        ContainerLogService::record([
            'container_id' => $receiving->container_id,
            'container_number' => $receiving->container_number,
            'status' => 'Batal Receiving',
            'catatan' => 'Transaksi receiving (Gate-In) dibatalkan / dihapus.',
            'activity_type' => 'receiving_delete',
        ]);
    }
}
