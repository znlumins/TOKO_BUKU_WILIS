<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil AdminSeeder agar akun dibuat otomatis
        $this->call(AdminSeeder::class);
    }
}