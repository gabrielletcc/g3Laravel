<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// php artisan db:seed
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StaffSeeder::class,
            DemoReservationSeeder::class,
        ]);
    }
}
