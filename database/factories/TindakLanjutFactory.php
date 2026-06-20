<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TindakLanjut>
 */
class TindakLanjutFactory extends Factory
{
    protected $model = TindakLanjut::class;

    public function definition(): array
    {
        $pengaduan = Pengaduan::inRandomOrder()->first() ?? Pengaduan::factory()->create();
        $status = $this->faker->randomElement(Pengaduan::$statuses);
        $userId = User::inRandomOrder()->value('id');

        return [
            'pengaduan_id' => $pengaduan->id,
            'user_id' => $userId,
            'catatan' => $this->faker->sentence(12),
            'status' => $status,
            'created_at' => $this->faker->dateTimeBetween($pengaduan->created_at, 'now'),
            'updated_at' => now(),
        ];
    }
}
