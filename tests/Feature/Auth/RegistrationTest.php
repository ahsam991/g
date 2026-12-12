<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_there_is_no_public_sign_up_screen_or_endpoint(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
        $this->assertGuest();
    }

    public function test_the_login_page_does_not_offer_account_creation(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('Create account');
    }

    public function test_password_reset_gives_the_same_reply_for_unknown_addresses(): void
    {
        User::factory()->create(['email' => 'known@example.com']);
        $message = 'If that email address is registered, a reset link is on its way.';

        $this->post('/forgot-password', ['email' => 'known@example.com'])
            ->assertSessionHas('status', $message)
            ->assertSessionHasNoErrors();

        $this->post('/forgot-password', ['email' => 'nobody@example.com'])
            ->assertSessionHas('status', $message)
            ->assertSessionHasNoErrors();
    }
}
