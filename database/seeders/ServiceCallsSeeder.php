<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Content\ServiceCalls;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ServiceCallsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceCalls = [
            [
                'nomor_service_call' => 'SC-2026-001',
                'tanggal_service' => '2026-06-01',
                'jenis_layanan' => 'Perbaikan',
                'jenis_garansi' => 'Resmi',
                'tipe_demand' => 'Walk-in',
                'nomor_seri' => 'SN123456789',
                'status_service_call' => 'Pending',
                'nama_pemilik' => 'Budi Santoso',
                'keterangan' => 'Mesin tidak menyala',
                'status_pengerjaan' => 'Proses',
                'nama_teknisi' => 'Ahmad',
                'dibuat_oleh' => 'admin',
                'usia_lso' => 12,
                'status' => 'active',
                'photos' => json_encode(['photo1.jpg', 'photo2.jpg']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nomor_service_call' => 'SC-2026-002',
                'tanggal_service' => '2026-05-30',
                'jenis_layanan' => 'Maintenance',
                'jenis_garansi' => 'Tidak Garansi',
                'tipe_demand' => 'Call Center',
                'nomor_seri' => 'SN987654321',
                'status_service_call' => 'Selesai',
                'nama_pemilik' => 'Siti Aminah',
                'keterangan' => 'Ganti oli dan filter',
                'status_pengerjaan' => 'Selesai',
                'nama_teknisi' => 'Bambang',
                'dibuat_oleh' => 'admin',
                'usia_lso' => 24,
                'status' => 'active',
                'photos' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nomor_service_call' => 'SC-2026-003',
                'tanggal_service' => '2026-05-28',
                'jenis_layanan' => 'Perbaikan',
                'jenis_garansi' => 'Resmi',
                'tipe_demand' => 'Online',
                'nomor_seri' => 'SN112233445',
                'status_service_call' => 'Pending',
                'nama_pemilik' => 'Agus Wijaya',
                'keterangan' => 'Kebocoran oli',
                'status_pengerjaan' => 'Menunggu Part',
                'nama_teknisi' => 'Dedi',
                'dibuat_oleh' => 'admin',
                'usia_lso' => 36,
                'status' => 'active',
                'photos' => json_encode(['leak.jpg']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        ServiceCalls::insert($serviceCalls);
    }
}
