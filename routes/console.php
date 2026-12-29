<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('trash:purge-expired', function () {
    $count = \App\Services\TrashService::purgeExpired();
    $this->info("Auto-purge selesai: {$count} data Sampah kedaluwarsa (> 30 hari) dihapus permanen.");
})->purpose('Hapus permanen data di Sampah SuperAdmin yang sudah melewati batas 30 hari');

Schedule::command('trash:purge-expired')->daily();
