<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class BankTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\SettingsSeeder::class);
        $this->seed(\Database\Seeders\AdminSeeder::class);
        $this->seed(\Database\Seeders\PlansSeeder::class);
        $this->seed(\Database\Seeders\ContentSeeder::class);
        $this->seed(\Database\Seeders\PaymentSeeder::class);
    }

    protected function customer(array $o = [], float $balance = 0): User
    {
        $u = User::register($o + [
            'firstname' => 'Test', 'lastname' => 'User', 'username' => 'user' . random_int(1000, 99999), 'email' => 'u' . random_int(1000, 99999) . '@example.com',
            'password' => 'password1', 'pin' => '123456', 'mobile' => '+2348000000000', 'country' => 'Nigeria', 'city' => 'Lagos', 'zip' => '1',
            'address' => 'x', 'national_id' => 'N1', 'dob' => '1990-01-01', 'ev' => true, 'sv' => true, 'profile_complete' => true,
        ]);
        if ($balance > 0) {
            \App\Services\Ledger::credit($u, $balance, 'Test funds', 'deposit');
        }

        return $u->fresh();
    }

    protected function admin(): Admin
    {
        return Admin::where('username', 'admin')->firstOrFail();
    }

    /** Submit a form that needs authorization, then confirm it with the user's PIN. */
    protected function authorizeWithPin(User $user, string $route, array $data, string $pin = '123456')
    {
        $this->actingAs($user)->post(route($route), $data + ['auth_mode' => 'pin'])->assertRedirect(route('user.authorize'));

        return $this->actingAs($user)->post(route('user.authorize.confirm'), ['code' => $pin]);
    }
}
