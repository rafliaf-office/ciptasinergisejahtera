<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $customersData = [
            [
                'customer_code'   => 'CUST-MRTS01',
                'name'            => 'PT Meratus Line',
                'pic_name'        => 'Capt. Hendra Gunawan',
                'email'           => 'ops.surabaya@meratusline.com',
                'phone'           => '+62 31-3292288',
                'city'            => 'Surabaya',
                'address'         => 'Jl. Alun-alun Laut No. 12, Tanjung Perak, Surabaya',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2025/0081',
                'notes'           => 'VIP Partner Depo - Cold Storage & Dedicated Reefer Stacking Yard.',
            ],
            [
                'customer_code'   => 'CUST-SMDR02',
                'name'            => 'PT Samudera Indonesia',
                'pic_name'        => 'Ir. Rahmat Hidayat',
                'email'           => 'agency.jkt@samudera.id',
                'phone'           => '+62 21-56961122',
                'city'            => 'Jakarta',
                'address'         => 'Samudera Building, Jl. Letjen S. Parman Kav 35, Jakarta Barat',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2025/0104',
                'notes'           => 'Ocean Carrier & Feeder Operator - Priority slot handling.',
            ],
            [
                'customer_code'   => 'CUST-SPIL03',
                'name'            => 'PT Salam Pacific Indonesia Lines (SPIL)',
                'pic_name'        => 'Denny Prasetyo',
                'email'           => 'customer.care@spil.co.id',
                'phone'           => '+62 31-3557000',
                'city'            => 'Surabaya',
                'address'         => 'Jl. Karet No. 104, Bongkaran, Pabean Cantikan, Surabaya',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0019',
                'notes'           => 'Domestic Shipping Line - Daily feeder container movements.',
            ],
            [
                'customer_code'   => 'CUST-TNTO04',
                'name'            => 'PT Tanto Intim Line',
                'pic_name'        => 'Ronald Tanuwidjaja',
                'email'           => 'operations@tantointim.com',
                'phone'           => '+62 21-6901888',
                'city'            => 'Jakarta',
                'address'         => 'Jl. Danau Sunter Utara Blok G7 No. III, Jakarta Utara',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0045',
                'notes'           => 'Regular liner service Surabaya-Jakarta-Medan.',
            ],
            [
                'customer_code'   => 'CUST-TMAS05',
                'name'            => 'PT Temas Line',
                'pic_name'        => 'Surya Wijaya',
                'email'           => 'commercial@temasline.com',
                'phone'           => '+62 21-4302321',
                'city'            => 'Jakarta',
                'address'         => 'Jl. Yos Sudarso Kav 33, Tanjung Priok, Jakarta Utara',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0062',
                'notes'           => 'Direct discharge to yard block B & regular RO allocations.',
            ],
            [
                'customer_code'   => 'CUST-ONE06',
                'name'            => 'PT Ocean Network Express (ONE)',
                'pic_name'        => 'Jessica Tan',
                'email'           => 'id.ops@one-line.com',
                'phone'           => '+62 21-29968000',
                'city'            => 'Jakarta',
                'address'         => 'World Trade Center II Lt. 18, Jl. Jend. Sudirman, Jakarta',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0077',
                'notes'           => 'International Magenta Carrier - High Cube & ISO Tanks handling.',
            ],
            [
                'customer_code'   => 'CUST-MRSK07',
                'name'            => 'PT Maersk Indonesia',
                'pic_name'        => 'Andreas Jensen',
                'email'           => 'id.import@maersk.com',
                'phone'           => '+62 21-30065000',
                'city'            => 'Jakarta',
                'address'         => 'Menara Astra Lt. 32, Jl. Jend. Sudirman Kav 5-6, Jakarta',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0090',
                'notes'           => 'Global shipping line - Standard Reefer & Food Grade compliance.',
            ],
            [
                'customer_code'   => 'CUST-EVRG08',
                'name'            => 'PT Evergreen Shipping Agency',
                'pic_name'        => 'Kevin Lee',
                'email'           => 'ops@evergreen-marine.co.id',
                'phone'           => '+62 21-2525111',
                'city'            => 'Jakarta',
                'address'         => 'Plaza Chase Lt. 10, Jl. Jend. Sudirman Kav 21, Jakarta',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0112',
                'notes'           => 'Transshipment hub cargo partner.',
            ],
            [
                'customer_code'   => 'CUST-MSCU09',
                'name'            => 'PT Mediterranean Shipping Company (MSC)',
                'pic_name'        => 'David Simanjuntak',
                'email'           => 'msc.id@msc.com',
                'phone'           => '+62 21-52901234',
                'city'            => 'Jakarta',
                'address'         => 'Sampoerna Strategic Square South Tower, Jakarta Selatan',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0125',
                'notes'           => 'Direct discharge to yard block C & Reefer terminal allocations.',
            ],
            [
                'customer_code'   => 'CUST-CMAC10',
                'name'            => 'PT CMA CGM Indonesia',
                'pic_name'        => 'Laurent Fabre',
                'email'           => 'ops.cma@cma-cgm.com',
                'phone'           => '+62 21-29778899',
                'city'            => 'Jakarta',
                'address'         => 'Menara Mandiri I Lt. 21, Jl. Jend. Sudirman, Jakarta',
                'status'          => 'Aktif',
                'contract_number' => 'CTR/DEP/2026/0138',
                'notes'           => 'Layanan rute intra-Asia & Ocean Alliance hub.',
            ],
        ];

        foreach ($customersData as $data) {
            // Buat atau temukan user untuk customer
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'password' => Hash::make('password123'),
                    'status'   => 'active',
                ]
            );

            if ($customerRole && !$user->hasRole('customer')) {
                $user->assignRole($customerRole);
            }

            // Simpan / update data customer di tabel customers
            Customer::updateOrCreate(
                ['customer_code' => $data['customer_code']],
                [
                    'user_id'         => $user->id,
                    'name'            => $data['name'],
                    'pic_name'        => $data['pic_name'],
                    'email'           => $data['email'],
                    'phone'           => $data['phone'],
                    'city'            => $data['city'],
                    'address'         => $data['address'],
                    'status'          => $data['status'],
                    'contract_number' => $data['contract_number'],
                    'notes'           => $data['notes'],
                ]
            );
        }
    }
}
