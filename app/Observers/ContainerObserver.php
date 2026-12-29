<?php

namespace App\Observers;

use App\Models\Container;
use App\Services\ContainerLogService;

class ContainerObserver
{
    /**
     * Handle the Container "created" event.
     */
    public function created(Container $container): void
    {
        // Pastikan container_detail terbuat dan tersinkronisasi container_category_id & container_grade_id
        if ($container->container_id) {
            $catId = $container->pendingCategoryGrade['container_category_id'] 
                ?? Container::resolveCategoryId($container->kepemilikan, $container->ownership);
            $gradeId = $container->pendingCategoryGrade['container_grade_id'] 
                ?? 2;

            \App\Models\ContainerDetail::firstOrCreate(
                ['container_id' => $container->container_id],
                [
                    'container_category_id' => $catId,
                    'container_grade_id' => $gradeId,
                    'yard' => null,
                    'note' => null,
                ]
            );
        }

        // Prevent duplicate if explicitly logged with same timestamp
        ContainerLogService::logContainerCreated($container);
    }

    /**
     * Handle the Container "updated" event.
     */
    public function updated(Container $container): void
    {
        $dirty = $container->getDirty();
        // Ignore updated_at alone
        unset($dirty['updated_at']);

        if (empty($dirty)) {
            return;
        }

        // Sinkronisasi container_category_id dan container_grade_id ke tabel container_detail
        if (isset($dirty['container_category_id']) || isset($dirty['container_grade_id'])) {
            $syncDetail = [];
            if (isset($dirty['container_category_id'])) {
                $syncDetail['container_category_id'] = $dirty['container_category_id'];
            }
            if (isset($dirty['container_grade_id'])) {
                $syncDetail['container_grade_id'] = $dirty['container_grade_id'];
            }
            \App\Models\ContainerDetail::where('container_id', $container->container_id)->update($syncDetail);
        }

        $changes = [];
        foreach ($dirty as $key => $newValue) {
            $oldValue = $container->getOriginal($key);
            $changes[] = ucfirst($key) . ": {$oldValue} -> {$newValue}";
        }

        // Determine specific status if relevant
        $status = 'Pembaruan Data Kontainer';
        if (isset($dirty['condition'])) {
            $cond = strtolower((string)$dirty['condition']);
            $status = match($cond) {
                'depot out', 'out' => 'Depot Out',
                'repair', 'under repair' => 'Under Repair',
                'stuffing', 'full' => 'Full / Loaded',
                'stripping', 'empty' => 'Empty',
                default => 'Tersedia',
            };
        } elseif (isset($dirty['cy'])) {
            $cy = strtolower((string)$dirty['cy']);
            if ($cy === 'inactive') {
                $status = 'Depot Out';
            }
        }

        ContainerLogService::record([
            'container_id' => $container->container_id,
            'container_number' => $container->container_number,
            'status' => $status,
            'catatan' => 'Perubahan atribut kontainer: ' . implode(', ', $changes),
            'activity_type' => 'update',
            'extra_data' => [
                'dirty' => $dirty,
                'original' => array_intersect_key($container->getOriginal(), $dirty),
            ],
        ]);
    }

    /**
     * Handle the Container "deleted" event.
     */
    public function deleted(Container $container): void
    {
        ContainerLogService::logContainerDeleted(
            $container->container_number,
            $container->container_id,
            'Kontainer dihapus dari master data sistem.'
        );
    }
}
