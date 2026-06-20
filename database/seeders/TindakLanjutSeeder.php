<?php

namespace Database\Seeders;

use App\Models\TindakLanjut;
use Illuminate\Database\Seeder;

class TindakLanjutSeeder extends Seeder
{
    public function run(): void
    {
        TindakLanjut::factory()->count(100)->create();
    }
}
