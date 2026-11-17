<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use App\Services\Ledger;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('username', 'demo')->exists()) {
            return;
        }
        // Demo customer: demo / password, PIN 123456
        $u = User::register([
            'firstname' => 'Demo', 'lastname' => 'Customer', 'username' => 'demo', 'email' => 'demo@example.com',
            'password' => 'password', 'pin' => '123456', 'mobile' => '+2348012345678', 'country' => 'Nigeria', 'state' => 'Rivers', 'city' => 'Port Harcourt',
            'zip' => '500001', 'address' => '12 Sample Street', 'national_id' => 'NIN-0000000000', 'dob' => '1990-05-12',
            'ev' => true, 'sv' => true, 'profile_complete' => true, 'kyc_verified' => true,
        ]);

        $friend = User::register([
            'firstname' => 'Amina', 'lastname' => 'Bello', 'username' => 'amina', 'email' => 'amina@example.com',
            'password' => 'password', 'pin' => '654321', 'mobile' => '+2348098765432', 'country' => 'Nigeria', 'city' => 'Abuja', 'zip' => '900001',
            'address' => '5 Garden Road', 'national_id' => 'NIN-1111111111', 'dob' => '1992-09-03', 'ev' => true, 'sv' => true, 'profile_complete' => true,
        ]);

        Ledger::credit($u, 5000, 'Opening deposit via Bank transfer', 'deposit');
        Ledger::debit($u, 120, 'Mobile top up to +2348011112222 (MTN)', 'top_up');
        Ledger::credit($u, 350, 'Received from Amina Bello', 'received_money');
        Ledger::credit($friend, 800, 'Opening deposit via Bank transfer', 'deposit');
        Setting::put('_demo', '1');
    }
}
