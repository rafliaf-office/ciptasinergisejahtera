<?php

namespace App\Observers;

use App\Models\ContainerDetail;
use App\Services\ContainerLogService;

class ContainerDetailObserver
{
    /**
     * Handle the ContainerDetail "saved" event (created or updated).
     */
    public function saved(ContainerDetail $detail): void
    {
        $dirty = $detail->getDirty();
        unset($dirty['updated_at']);

        if (empty($dirty)) {
            return;
        }

        $container = $detail->container;
        if (!$container) {
            return;
        }

        // Check if yard or grade changed
        if (array_key_exists('yard', $dirty)) {
            $oldYard = $detail->getOriginal('yard') ?? 'Depo CSS';
            $newYard = $detail->yard ?? $oldYard;

            ContainerLogService::logRelocation($container, $oldYard, $newYard, null, null, $newYard);
        } elseif (array_key_exists('container_grade_id', $dirty)) {
            $oldGradeId = $detail->getOriginal('container_grade_id');
            $newGradeId = $detail->container_grade_id;
            $oldGradeModel = $oldGradeId ? \App\Models\ContainerGrade::find($oldGradeId) : null;
            $newGradeModel = $newGradeId ? \App\Models\ContainerGrade::find($newGradeId) : null;
            $oldGrade = $oldGradeModel ? $oldGradeModel->name : '-';
            $newGrade = $newGradeModel ? $newGradeModel->name : '-';
            ContainerLogService::record([
                'container_id' => $container->container_id,
                'container_number' => $container->container_number,
                'status' => 'Update Grade',
                'catatan' => "Pembaruan kondisi grade dari {$oldGrade} menjadi {$newGrade}.",
                'depot' => $detail->yard ?? 'Cipta Sinergi Sejahtera (CSS)',
                'activity_type' => 'grade_update',
            ]);
        }
    }
}
