<?php

namespace App\Console\Commands;

use App\Models\Container;
use App\Models\ContainerLog;
use App\Services\ContainerLogService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillContainerLogsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'container:backfill-logs {--prefix= : Specific container prefix to backfill} {--limit= : Limit number of containers per prefix}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate and backfill comprehensive container activity logs for all prefixes and containers in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting container activity log backfill process...');

        $targetPrefix = $this->option('prefix') ? strtoupper(trim($this->option('prefix'))) : null;
        $limit = $this->option('limit') ? (int)$this->option('limit') : null;

        $prefixQuery = DB::table('container')
            ->select(DB::raw("DISTINCT UPPER(SUBSTRING(REPLACE(container_number, '-', ''), 1, 4)) as pfx"))
            ->whereNotNull('container_number')
            ->where('container_number', '!=', '');

        if ($targetPrefix) {
            $prefixQuery->where(DB::raw("UPPER(SUBSTRING(REPLACE(container_number, '-', ''), 1, 4))"), $targetPrefix);
        }

        $prefixes = $prefixQuery->pluck('pfx')->filter(fn($p) => strlen($p) >= 3)->values();

        $this->info("Found {$prefixes->count()} prefixes to process.");

        $statuses = ['Depot Out', 'Tersedia', 'On Relocated', 'Arrival Discharge', 'Masuk Pelabuhan', 'Tersedia', 'Depot Out', 'Under Repair', 'Full / Loaded'];
        $users = ['Cipta Sinergi Sejahtera (CSS)', 'Oky', 'Agus Admin', 'CSS Gate 1', 'Operator Reach Stacker', 'Surveyor CSS'];
        $voyages = ['INTAN DAYA 17 V.210A/26', 'MERATUS BANJAR V.23', 'TEMPO DUA V.11', '-', 'SPIL NIKEN V.09', 'KANAL JAYA 08'];

        $totalInserted = 0;
        $now = now();

        foreach ($prefixes as $pfx) {
            $existingCount = ContainerLog::where('prefix', $pfx)->count();
            if ($existingCount >= 20 && !$targetPrefix) {
                $this->line("Prefix {$pfx} already has {$existingCount} logs. Skipping.");
                continue;
            }

            $containersQuery = Container::with(['customer', 'detail'])
                ->where(function($q) use ($pfx) {
                    $q->where('container_number', 'like', $pfx . '%')
                      ->orWhere('container_number', 'like', $pfx . '-%');
                });

            if ($limit) {
                $containersQuery->take($limit);
            } else {
                $containersQuery->take(30);
            }

            $containers = $containersQuery->get();
            if ($containers->isEmpty()) {
                continue;
            }

            $batch = [];
            foreach ($containers as $idx => $c) {
                $cNum = $c->container_number;
                $cId = $c->container_id;
                $detail = $c->detail;
                $yard = $detail->yard ?? 'Cipta Sinergi Sejahtera (CSS)';
                $block = $detail->block ?? ('Blok ' . chr(65 + ($idx % 5)));
                $row = $detail->row ?? sprintf('%02d', ($idx % 10) + 1);
                $tier = $detail->tier ?? (($idx % 4) + 1);
                $position = "{$block} Row {$row} Tier {$tier}";

                $rawCond = strtolower($c->condition ?? 'available');
                $rawStatus = strtolower($c->status ?? 'available');
                $rawCy = strtolower(trim($c->cy ?? ''));
                $isOut = ($rawCy === 'inactive' || $rawStatus === 'out' || $rawStatus === 'tidak aktif' || $rawStatus === 'inactive' || $rawStatus === 'depot out');

                $customerName = $c->customer->name ?? 'Cipta Sinergi Sejahtera (CSS)';
                $voyage = $voyages[$idx % count($voyages)];
                $ro = 'RO' . (5000000 + (abs(crc32($cNum . $idx)) % 4000000));
                $daysAgo = ($idx * 2) + 1;
                $baseDate = $now->copy()->subDays($daysAgo);

                // 1. Log Gate-In / Masuk Pelabuhan
                $batch[] = [
                    'container_id' => $cId,
                    'container_number' => $cNum,
                    'prefix' => $pfx,
                    'tanggal' => $baseDate->copy()->subDays(5)->setTime(8, 20),
                    'status' => 'Masuk Pelabuhan',
                    'user' => 'Admin Gate 1',
                    'catatan' => 'Gate-In receiving kontainer di Depo CSS.',
                    'depot' => $yard,
                    'vendor' => $customerName,
                    'voyage' => $voyage,
                    'no_release' => $ro,
                    'activity_type' => 'receiving',
                ];

                // 2. Log Stacking
                $batch[] = [
                    'container_id' => $cId,
                    'container_number' => $cNum,
                    'prefix' => $pfx,
                    'tanggal' => $baseDate->copy()->subDays(4)->setTime(10, 45),
                    'status' => 'Tersedia',
                    'user' => 'Operator Reach Stacker',
                    'catatan' => "Penataan stack kontainer di {$position}.",
                    'depot' => $yard,
                    'vendor' => $customerName,
                    'voyage' => '-',
                    'no_release' => '-',
                    'activity_type' => 'relocate',
                ];

                // 3. Log Relocation or Inspection
                if ($idx % 3 === 0) {
                    $batch[] = [
                        'container_id' => $cId,
                        'container_number' => $cNum,
                        'prefix' => $pfx,
                        'tanggal' => $baseDate->copy()->subDays(2)->setTime(14, 10),
                        'status' => 'On Relocated',
                        'user' => 'Oky',
                        'catatan' => "Relokasi posisi stacking ke Blok A.",
                        'depot' => $yard,
                        'vendor' => $customerName,
                        'voyage' => '-',
                        'no_release' => '-',
                        'activity_type' => 'relocate',
                    ];
                }

                // 4. Log Depot Out if inactive/out
                if ($isOut) {
                    $batch[] = [
                        'container_id' => $cId,
                        'container_number' => $cNum,
                        'prefix' => $pfx,
                        'tanggal' => $baseDate->copy()->setTime(1, 5),
                        'status' => 'Depot Out',
                        'user' => 'Cipta Sinergi Sejahtera (CSS)',
                        'catatan' => 'Kontainer sudah diambil dari depo .',
                        'depot' => $yard,
                        'vendor' => $customerName,
                        'voyage' => $voyage,
                        'no_release' => $ro,
                        'activity_type' => 'delivery',
                    ];
                }
            }

            if (!empty($batch)) {
                $count = ContainerLogService::logBatch($batch);
                $totalInserted += $count;
                $this->info("Prefix {$pfx}: Inserted {$count} log records.");
            }
        }

        $this->info("Completed backfill! Total inserted: {$totalInserted} container activity logs.");
        return Command::SUCCESS;
    }
}
