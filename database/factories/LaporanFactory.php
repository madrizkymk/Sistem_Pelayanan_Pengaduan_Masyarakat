<?php

namespace Database\Factories;

use App\Models\Laporan;
use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Laporan>
 */
class LaporanFactory extends Factory
{
    protected $model = Laporan::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-6 months', '-1 month');
        $end = $this->faker->dateTimeBetween($start, 'now');
        $items = ['Bulanan', 'Mingguan', 'Ringkas', 'Evaluasi', 'Rutin'];

        return [
            'pengaduan_id' => Pengaduan::inRandomOrder()->value('id') ?? Pengaduan::factory()->create()->id,
            'judul' => $this->faker->sentence(5),
            'keterangan' => $this->faker->paragraph(3),
            'periode_awal' => $start->format('Y-m-d'),
            'periode_akhir' => $end->format('Y-m-d'),
            'jumlah_pengaduan' => $this->faker->numberBetween(1, 50),
            'jenis' => $this->faker->randomElement($items),
            'created_at' => $this->faker->dateTimeBetween($start, 'now'),
            'updated_at' => now(),
        ];
    }
}
