<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;
use App\Models\ContainerLog;
use App\Models\ContainerTracking;
use Carbon\Carbon;

class ContainerLogAndTrackingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dapatkan atau buat container ICCU2310599
        $targetNumber = 'ICCU2310599';
        $prefix = 'ICCU';
        $container = Container::where('container_number', $targetNumber)->first();
        $containerId = $container ? $container->container_id : null;

        // Pastikan container memiliki status yang sesuai dengan screenshot (Depot Out)
        if ($container) {
            $container->update([
                'status' => 'depot out',
                'cy' => 'inactive',
                'ownership' => 'ICON',
                'kepemilikan' => 'ICON',
            ]);

            if ($container->detail) {
                $container->detail->update([
                    'grade' => 'A',
                    'yard' => 'Cipta Sinergi Sejahtera (CSS)',
                ]);
            }
        }

        // Hapus data lama khusus untuk target ini agar idempotent
        ContainerLog::where('container_number', $targetNumber)->delete();
        ContainerTracking::where('container_number', $targetNumber)->delete();

        // 2. Tracking Milestones untuk ICCU2310599
        $trackings = [
            [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
                'status' => 'Masuk Pelabuhan',
                'description' => 'Kontainer masuk ke area lini 1 pelabuhan (Port In TPK Palaran).',
                'tracked_at' => Carbon::parse('2026-10-06 10:26:00'),
                'depot' => 'TPK PALARAN',
                'location' => 'Port Palaran Gate 2',
                'voyage' => 'IH VI 6 V.60/26',
                'user' => 'Pajar Hermanto',
                'is_current' => false,
                'step_order' => 1,
            ],
            [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
                'status' => 'On Ship',
                'description' => 'Kontainer dimuat ke kapal pelayaran menuju pelabuhan bongkar.',
                'tracked_at' => Carbon::parse('2026-10-07 10:47:00'),
                'depot' => 'TPK PALARAN',
                'location' => 'Vessel Bay 04 Tier 02',
                'voyage' => 'IH VI 6 V.60/26',
                'user' => 'Eduard Gerson',
                'is_current' => false,
                'step_order' => 2,
            ],
            [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
                'status' => 'Arrival POD',
                'description' => 'Kapal tiba di Port of Discharge (Pelabuhan Tujuan).',
                'tracked_at' => Carbon::parse('2026-10-09 11:53:00'),
                'depot' => 'TPK PALARAN',
                'location' => 'Dermaga Barat',
                'voyage' => 'IH VI 6 V.60/26',
                'user' => 'Allen Donouval',
                'is_current' => false,
                'step_order' => 3,
            ],
            [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
                'status' => 'Arrival Discharge',
                'description' => 'Kontainer dibongkar dari kapal dan ditumpuk di CY sementara.',
                'tracked_at' => Carbon::parse('2026-10-09 11:59:00'),
                'depot' => 'TPK PALARAN',
                'location' => 'CY TPK Palaran',
                'voyage' => 'IH VI 6 V.60/26',
                'user' => 'Allen Donouval',
                'is_current' => false,
                'step_order' => 4,
            ],
            [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
                'status' => 'Tersedia',
                'description' => 'Kontainer telah diterima di depo Cipta Sinergi Sejahtera (CSS) dan siap dioperasikan.',
                'tracked_at' => Carbon::parse('2026-10-09 22:42:00'),
                'depot' => 'Cipta Sinergi Sejahtera (CSS)',
                'location' => 'Blok A Row 01 Tier 1',
                'voyage' => '-',
                'user' => 'Oky',
                'is_current' => false,
                'step_order' => 5,
            ],
            [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
                'status' => 'Depot Out',
                'description' => 'Kontainer sudah diambil dari depo .',
                'tracked_at' => Carbon::parse('2026-10-16 01:05:00'),
                'depot' => 'Cipta Sinergi Sejahtera (CSS)',
                'location' => 'Gate Out CSS',
                'voyage' => 'INTAN DAYA 17 V.210A/26',
                'user' => 'Cipta Sinergi Sejahtera (CSS)',
                'is_current' => true,
                'step_order' => 6,
            ],
        ];

        foreach ($trackings as $tr) {
            ContainerTracking::create($tr);
        }

        // 3. Log Kontainer persis sesuai screenshot halaman 1
        $logsPage1 = [
            [
                'tanggal' => Carbon::parse('2026-10-16 01:05:00'),
                'status' => 'Depot Out',
                'user' => 'Cipta Sinergi Sejahtera (CSS)',
                'catatan' => '-',
                'depot' => 'Cipta Sinergi Sejahtera (CSS)',
                'vendor' => '-',
                'voyage' => 'INTAN DAYA 17 V.210A/26',
                'no_release' => 'RO5944123',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-09 22:42:00'),
                'status' => 'Tersedia',
                'user' => 'Oky',
                'catatan' => '-',
                'depot' => 'Cipta Sinergi Sejahtera (CSS)',
                'vendor' => '-',
                'voyage' => '-',
                'no_release' => '-',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-09 22:33:00'),
                'status' => 'On Relocated',
                'user' => 'Oky',
                'catatan' => '-',
                'depot' => 'DICL SURABAYA',
                'vendor' => '-',
                'voyage' => '-',
                'no_release' => '-',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-09 22:29:00'),
                'status' => 'Tersedia',
                'user' => 'Oky',
                'catatan' => '-',
                'depot' => 'DICL SURABAYA',
                'vendor' => '-',
                'voyage' => 'IH VI 6 V.60/26',
                'no_release' => 'RO5716450',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-09 11:59:00'),
                'status' => 'Arrival Discharge',
                'user' => 'Allen Donouval',
                'catatan' => 'ARRIVAL_DISCHARGE',
                'depot' => 'TPK PALARAN',
                'vendor' => '-',
                'voyage' => 'IH VI 6 V.60/26',
                'no_release' => 'RO5716450',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-09 11:53:00'),
                'status' => 'Arrival POD',
                'user' => 'Allen Donouval',
                'catatan' => 'ARRIVAL_POD',
                'depot' => 'TPK PALARAN',
                'vendor' => '-',
                'voyage' => 'IH VI 6 V.60/26',
                'no_release' => 'RO5716450',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-07 10:47:00'),
                'status' => 'On Ship',
                'user' => 'Eduard Gerson',
                'catatan' => 'ON_SHIP',
                'depot' => 'TPK PALARAN',
                'vendor' => '-',
                'voyage' => 'IH VI 6 V.60/26',
                'no_release' => 'RO5716450',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-07 10:47:00'),
                'status' => 'On Ship',
                'user' => 'Eduard Gerson',
                'catatan' => '-',
                'depot' => 'TPK PALARAN',
                'vendor' => '-',
                'voyage' => 'IH VI 6 V.60/26',
                'no_release' => 'RO5716450',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-06 10:26:00'),
                'status' => 'Masuk Pelabuhan',
                'user' => 'Pajar Hermanto',
                'catatan' => 'PORT IN',
                'depot' => 'TPK PALARAN',
                'vendor' => '-',
                'voyage' => 'IH VI 6 V.60/26',
                'no_release' => 'RO5716450',
            ],
            [
                'tanggal' => Carbon::parse('2026-10-06 10:22:00'),
                'status' => 'On Relocated',
                'user' => 'Pajar Hermanto',
                'catatan' => '-',
                'depot' => 'TPK PALARAN',
                'vendor' => '-',
                'voyage' => '-',
                'no_release' => '-',
            ],
        ];

        foreach ($logsPage1 as $log) {
            ContainerLog::create(array_merge($log, [
                'container_id' => $containerId,
                'container_number' => $targetNumber,
                'prefix' => $prefix,
            ]));
        }

        // 4. Tambahkan log riwayat untuk prefix ICCU agar total data prefix mencapai 209 (persis di screenshot!)
        $existingCount = ContainerLog::where('prefix', $prefix)->count();
        $targetTotal = 209;
        $needed = max(0, $targetTotal - $existingCount);

        if ($needed > 0) {
            $otherContainers = Container::where('container_number', 'like', $prefix . '%')
                ->where('container_number', '!=', $targetNumber)
                ->pluck('container_id', 'container_number')
                ->toArray();

            $statuses = ['Depot Out', 'Tersedia', 'On Relocated', 'Arrival Discharge', 'Arrival POD', 'On Ship', 'Masuk Pelabuhan'];
            $users = ['Cipta Sinergi Sejahtera (CSS)', 'Oky', 'Allen Donouval', 'Eduard Gerson', 'Pajar Hermanto', 'Bambang Irawan', 'Rian Depo Staff'];
            $depots = ['Cipta Sinergi Sejahtera (CSS)', 'DICL SURABAYA', 'TPK PALARAN', 'DEPO BELAWAN'];
            $voyages = ['INTAN DAYA 17 V.210A/26', 'IH VI 6 V.60/26', 'KM MERATUS MEDAN V.89', '-'];

            $currentDate = Carbon::parse('2026-10-06 09:15:00');

            for ($i = 0; $i < $needed; $i++) {
                $cNum = !empty($otherContainers) ? array_rand($otherContainers) : ($prefix . rand(2000000, 2999999));
                $cId = $otherContainers[$cNum] ?? null;
                $st = $statuses[array_rand($statuses)];
                $usr = $users[array_rand($users)];
                $dp = $depots[array_rand($depots)];
                $vy = $voyages[array_rand($voyages)];
                $ro = ($st === 'Depot Out' || $st === 'Arrival Discharge') ? ('RO' . rand(5700000, 5999999)) : '-';
                $note = match($st) {
                    'Arrival Discharge' => 'ARRIVAL_DISCHARGE',
                    'Arrival POD' => 'ARRIVAL_POD',
                    'On Ship' => 'ON_SHIP',
                    'Masuk Pelabuhan' => 'PORT IN',
                    default => '-',
                };

                $currentDate = $currentDate->copy()->subHours(rand(1, 14))->subMinutes(rand(5, 55));

                ContainerLog::create([
                    'container_id' => $cId,
                    'container_number' => $cNum,
                    'prefix' => $prefix,
                    'tanggal' => $currentDate,
                    'status' => $st,
                    'user' => $usr,
                    'catatan' => $note,
                    'depot' => $dp,
                    'vendor' => '-',
                    'voyage' => $vy,
                    'no_release' => $ro,
                ]);
            }
        }
    }
}
