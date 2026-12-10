<?php

namespace Database\Seeders;

use App\Models\Collector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CollectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Collector
        Collector::updateOrCreate(
            ['username' => 'kolektor123'],
            [
                'password' => Hash::make('password'),
            ]
        );

        $this->command->info('Collector created with password: password');
    }
}