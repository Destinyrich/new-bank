<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Default credentials: admin / password. CHANGE THEM after the first sign-in (Admin → Profile).
        Admin::firstOrCreate(['username' => 'admin'], [
            'name' => 'Administrator', 'email' => 'admin@example.com', 'password' => 'password', 'is_super' => true, 'status' => true,
        ]);
    }
}
