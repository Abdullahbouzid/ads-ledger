<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/brands')->assertRedirect('/login');
        $this->get('/payments')->assertRedirect('/login');
    }

    public function test_the_login_page_is_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('تسجيل الدخول');
    }

    public function test_a_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret-pass')]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret-pass',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_user_cannot_login_with_an_invalid_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret-pass')]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}
