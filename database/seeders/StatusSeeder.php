<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::create(['name' => 'baru']);
        Status::create(['name' => 'diproses']);
        Status::create(['name' => 'selesai']);
        Status::create(['name' => 'ditolak']);
    }
}
