<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            AdminSeeder::class,
            PlansSeeder::class,
            ContentSeeder::class,
            PaymentSeeder::class,
        ]);

        // A ready-made customer so you can click around straight away. Skipped outside local development.
        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
