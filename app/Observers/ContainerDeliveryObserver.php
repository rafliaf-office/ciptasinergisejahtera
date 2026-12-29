<?php

namespace App\Observers;

use App\Models\ContainerDelivery;
use App\Services\ContainerLogService;

class ContainerDeliveryObserver
{
    /**
     * Handle the ContainerDelivery "created" event.
     */
    public function created(ContainerDelivery $delivery): void
    {
        ContainerLogService::logDelivery($delivery);
    }

    /**
     * Handle the ContainerDelivery "updated" event.
     */
    public function updated(ContainerDelivery $delivery): void
    {
        $dirty = $delivery->getDirty();
        unset($dirty['updated_at']);

        if (empty($dirty)) {
            return;
        }

        ContainerLogService::record([
            'container_id' => $delivery->container_id,
            'container_number' => $delivery->container_number,
            'status' => 'Update Delivery',
            'catatan' => 'Pembaruan data transaksi delivery (Gate-Out).',
            'depot' => 'Depo CSS',
            'vendor' => $delivery->customer_name ?: '-',
            'voyage' => $delivery->vessel ?: '-',
            'no_release' => $delivery->do_number ?: ($delivery->ro_number ?: '-'),
            'activity_type' => 'delivery_update',
        ]);
    }

    /**
     * Handle the ContainerDelivery "deleted" event.
     */
    public function deleted(ContainerDelivery $delivery): void
    {
        ContainerLogService::record([
            'container_id' => $delivery->container_id,
            'container_number' => $delivery->container_number,
            'status' => 'Batal Delivery',
            'catatan' => 'Transaksi delivery (Gate-Out) dibatalkan / dihapus.',
            'activity_type' => 'delivery_delete',
        ]);
    }
}
