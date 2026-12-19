<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Vessel;

class VesselSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        foreach ($customers as $c) {
            $cName = strtolower($c->name);
            $cShort = strtolower($c->short_name ?? '');

            if (str_contains($cName, 'indo') || str_contains($cShort, 'icon')) {
                Vessel::firstOrCreate([
                    'customer_id' => $c->customer_id,
                    'vessel_name' => 'KM Icon Nusantara V.01'
                ], [
                    'call_sign' => 'PKIC1',
                    'imo_number' => 'IMO 9481901',
                    'flag' => 'Indonesia 🇮🇩',
                    'vessel_type' => 'Container Ship (Feeder)',
                    'capacity_teus' => '1,100 TEUs',
                    'grt' => '8,400 GT',
                    'dwt' => '12,500 DWT',
                    'loa' => '139.5 m',
                    'beam' => '22.0 m',
                    'draft' => '7.8 m',
                    'built_year' => '2019',
                    'route_service' => 'Surabaya - Balikpapan - Samarinda',
                    'shipping_agent' => $c->name . ' Agency',
                    'status' => 'Active / Sailing',
                    'notes' => 'Rute Tol Laut Kalimantan Timur.'
                ]);

                Vessel::firstOrCreate([
                    'customer_id' => $c->customer_id,
                    'vessel_name' => 'KM Icon Borneo V.08'
                ], [
                    'call_sign' => 'PKIC2',
                    'imo_number' => 'IMO 9512304',
                    'flag' => 'Indonesia 🇮🇩',
                    'vessel_type' => 'Container Ship',
                    'capacity_teus' => '850 TEUs',
                    'grt' => '6,900 GT',
                    'dwt' => '9,800 DWT',
                    'loa' => '125.0 m',
                    'beam' => '20.5 m',
                    'draft' => '7.0 m',
                    'built_year' => '2017',
                    'route_service' => 'Surabaya - Sampit - Kumai',
                    'shipping_agent' => $c->name . ' Agency',
                    'status' => 'Docked / Berthing',
                    'notes' => 'Sandar di Dermaga Mirah Surabaya.'
                ]);
            }

            if (str_contains($cName, 'samudera') || str_contains($cShort, 'si')) {
                Vessel::firstOrCreate([
                    'customer_id' => $c->customer_id,
                    'vessel_name' => 'MV Sinar Kudus V.90'
                ], [
                    'call_sign' => 'PKSD',
                    'imo_number' => 'IMO 9189201',
                    'flag' => 'Indonesia 🇮🇩',
                    'vessel_type' => 'Container Ship',
                    'capacity_teus' => '1,100 TEUs',
                    'grt' => '9,200 GT',
                    'dwt' => '13,800 DWT',
                    'loa' => '146.0 m',
                    'beam' => '22.8 m',
                    'draft' => '8.2 m',
                    'built_year' => '2018',
                    'route_service' => 'Jakarta - Belawan - Port Klang',
                    'shipping_agent' => $c->name . ' Agency',
                    'status' => 'Active / Sailing',
                    'notes' => 'Layanan rute Selat Malaka.'
                ]);

                Vessel::firstOrCreate([
                    'customer_id' => $c->customer_id,
                    'vessel_name' => 'MV Sinar Praya V.150'
                ], [
                    'call_sign' => 'PKSP',
                    'imo_number' => 'IMO 9420911',
                    'flag' => 'Indonesia 🇮🇩',
                    'vessel_type' => 'Container Ship',
                    'capacity_teus' => '1,500 TEUs',
                    'grt' => '12,100 GT',
                    'dwt' => '17,500 DWT',
                    'loa' => '162.0 m',
                    'beam' => '25.0 m',
                    'draft' => '9.0 m',
                    'built_year' => '2020',
                    'route_service' => 'Surabaya - Sorong - Jayapura',
                    'shipping_agent' => $c->name . ' Agency',
                    'status' => 'Active / Sailing',
                    'notes' => 'Rute ekspres Papua Barat.'
                ]);
            }
        }
    }
}
