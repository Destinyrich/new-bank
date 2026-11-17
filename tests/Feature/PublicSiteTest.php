<?php

namespace Tests\Feature;

class PublicSiteTest extends BankTestCase
{
    public function test_public_pages_render(): void
    {
        foreach (['home', 'about', 'branches', 'contact', 'faq', 'login', 'register', 'password.request', 'admin.login'] as $name) {
            $this->get(route($name))->assertOk();
        }
        $this->get(route('page', 'privacy-policy'))->assertOk()->assertSee('Privacy Policy');
    }

    public function test_guests_are_redirected_from_private_areas(): void
    {
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_a_customer_cannot_use_the_admin_panel(): void
    {
        $this->actingAs($this->customer())->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_contact_form_and_newsletter_are_stored(): void
    {
        $this->post(route('contact.send'), ['name' => 'Z', 'email' => 'z@example.com', 'subject' => 'Hi', 'message' => 'Hello'])->assertSessionHas('success');
        $this->post(route('subscribe'), ['email' => 'n@example.com'])->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'z@example.com']);
        $this->assertDatabaseHas('subscribers', ['email' => 'n@example.com']);
    }
}
