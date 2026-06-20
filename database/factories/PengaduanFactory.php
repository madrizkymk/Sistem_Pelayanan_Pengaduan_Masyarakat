<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use App\Models\Pelapor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pengaduan>
 */
class PengaduanFactory extends Factory
{
    protected $model = Pengaduan::class;

    public function definition(): array
    {
        $pelaporId = Pelapor::inRandomOrder()->value('id') ?? Pelapor::factory()->create()->id;
        $status = $this->faker->randomElement(Pengaduan::$statuses);
        $createdAt = $this->faker->dateTimeBetween('-3 months', 'now');

        $verifiedById = null;
        $bidangId = null;
        $verifiedAt = null;
        $catatanAdmin = null;

        if ($status !== Pengaduan::STATUS_DIKIRIM) {
            $verifiedById = User::where('role', 'admin')->inRandomOrder()->value('id');
            $bidangId = $status === Pengaduan::STATUS_DITOLAK ? null : User::where('role', 'bidang')->inRandomOrder()->value('id');
            $verifiedAt = $this->faker->dateTimeBetween($createdAt, 'now');
        }

        if ($status === Pengaduan::STATUS_DITOLAK) {
            $catatanAdmin = $this->faker->sentence();
        }

        return [
            'pelapor_id' => $pelaporId,
            'no_pengaduan' => Str::upper('PGD-' . $this->faker->unique()->numerify('####')),
            'kategori' => $this->faker->randomElement(Pengaduan::$kategoris),
            'judul' => $this->faker->sentence(6),
            'deskripsi' => $this->faker->paragraphs(3, true),
            'foto' => null,
            'status' => $status,
            'bidang_id' => $bidangId,
            'verified_by' => $verifiedById,
            'verified_at' => $verifiedAt,
            'catatan_admin' => $catatanAdmin,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
