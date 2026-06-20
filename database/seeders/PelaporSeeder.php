<?php

namespace Database\Seeders;

use App\Models\Pelapor;
use Illuminate\Database\Seeder;

class PelaporSeeder extends Seeder
{
    public function run(): void
    {
        Pelapor::factory()->count(50)->create();
    }
}
