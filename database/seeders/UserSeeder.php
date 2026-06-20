<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@karangtaruna.test',
        ], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'email' => 'ketua@karangtaruna.test',
        ], [
            'name' => 'Ketua',
            'password' => Hash::make('password'),
            'role' => 'ketua',
        ]);

        User::updateOrCreate([
            'email' => 'soslingdup@karangtaruna.test',
        ], [
            'name' => 'Bidang Sosial dan Lingkungan Hidup',
            'password' => Hash::make('password'),
            'role' => 'bidang',
        ]);

        User::updateOrCreate([
            'email' => 'pendkre@karangtaruna.test',
        ], [
            'name' => 'Bidang Pendidikan dan Kreativitas',
            'password' => Hash::make('password'),
            'role' => 'bidang',
        ]);

        User::updateOrCreate([
            'email' => 'siagben@karangtaruna.test',
        ], [
            'name' => 'Bidang Siaga Bencana',
            'password' => Hash::make('password'),
            'role' => 'bidang',
        ]);

        User::updateOrCreate([
            'email' => 'senraga@karangtaruna.test',
        ], [
            'name' => 'Bidang Seni dan Olahraga',
            'password' => Hash::make('password'),
            'role' => 'bidang',
        ]);
    }
}
