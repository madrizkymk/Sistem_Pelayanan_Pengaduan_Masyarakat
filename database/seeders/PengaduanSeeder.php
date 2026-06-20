<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $statusDistribution = array_merge(
            array_fill(0, 10, Pengaduan::STATUS_DIKIRIM),
            array_fill(0, 12, Pengaduan::STATUS_DIVERIFIKASI),
            array_fill(0, 13, Pengaduan::STATUS_DIPROSES),
            array_fill(0, 9, Pengaduan::STATUS_SELESAI),
            array_fill(0, 6, Pengaduan::STATUS_DITOLAK),
        );

        shuffle($statusDistribution);

        foreach ($statusDistribution as $status) {
            Pengaduan::factory()->state(function () use ($status, $faker) {
                $attributes = ['status' => $status];

                if ($status !== Pengaduan::STATUS_DIKIRIM) {
                    $attributes['verified_at'] = now()->subDays(rand(1, 28));
                    $attributes['verified_by'] = \App\Models\User::where('role', 'admin')->inRandomOrder()->value('id');
                }

                if (in_array($status, [Pengaduan::STATUS_DIPROSES, Pengaduan::STATUS_SELESAI], true)) {
                    $attributes['bidang_id'] = \App\Models\User::where('role', 'bidang')->inRandomOrder()->value('id');
                }

                if ($status === Pengaduan::STATUS_DITOLAK) {
                    $attributes['catatan_admin'] = $faker->sentence();
                    $attributes['bidang_id'] = null;
                }

                return $attributes;
            })->create();
        }
    }
}
