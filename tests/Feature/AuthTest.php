<?php

namespace Tests\Feature;

use App\Models\User;

class AuthTest extends BankTestCase
{
    private function payload(array $o = []): array
    {
        return $o + ['firstname' => 'Ada', 'lastname' => 'Obi', 'username' => 'adaobi', 'email' => 'ada@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123',
            'pin' => '246810', 'pin_confirmation' => '246810', 'agree' => '1'];
    }

    public function test_registration_creates_account_and_requires_profile_completion(): void
    {
        $this->post(route('register.post'), $this->payload())->assertRedirect(route('user.dashboard'));
        $u = User::where('username', 'adaobi')->firstOrFail();

        $this->assertStringStartsWith('AC', $u->account_number);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('246810', $u->pin));
        $this->get(route('user.dashboard'))->assertRedirect(route('user.profile.complete'));

        $this->post(route('user.profile.complete.post'), ['country' => 'Nigeria', 'mobile' => '+2348012345678', 'dob' => '1990-01-01', 'national_id' => 'N1', 'address' => 'a', 'city' => 'c', 'zip' => '1'])
            ->assertRedirect(route('user.dashboard'));
        $this->get(route('user.dashboard'))->assertOk();
    }

    public function test_registration_validates_input(): void
    {
        $this->customer(['username' => 'adaobi', 'email' => 'ada@example.com']);
        $this->post(route('register.post'), $this->payload())->assertSessionHasErrors(['username', 'email']);
        $this->post(route('register.post'), $this->payload(['username' => 'newone', 'email' => 'n@example.com', 'password' => 'short', 'password_confirmation' => 'short', 'pin' => '12', 'pin_confirmation' => '12']))
            ->assertSessionHasErrors(['password', 'pin']);
    }

    public function test_login_by_email_username_or_account_number_and_banned_users_are_refused(): void
    {
        $u = $this->customer(['username' => 'loginuser', 'email' => 'login@example.com']);
        foreach (['login@example.com', 'loginuser', $u->account_number] as $id) {
            $this->post(route('login.post'), ['identifier' => $id, 'password' => 'password1'])->assertRedirect(route('user.dashboard'));
            $this->post(route('logout'));
        }
        $this->post(route('login.post'), ['identifier' => 'loginuser', 'password' => 'wrong'])->assertSessionHasErrors('identifier');

        $u->update(['status' => false]);
        $this->post(route('login.post'), ['identifier' => 'loginuser', 'password' => 'password1'])->assertSessionHasErrors('identifier');
        $this->assertGuest();
    }

    public function test_referral_is_recorded_from_the_link(): void
    {
        $ref = $this->customer(['username' => 'referrer']);
        $this->get(route('register', ['reference' => 'referrer']));
        $this->post(route('register.post'), $this->payload());

        $this->assertSame($ref->id, User::where('username', 'adaobi')->value('ref_by'));
    }
}
