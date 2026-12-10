<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_with_their_email(): void
    {
        $user = User::factory()->mahasiswa()->create();

        $response = $this->post('/login', [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('beranda', absolute: false));
    }

    public function test_users_can_authenticate_with_their_username(): void
    {
        $user = User::factory()->mahasiswa()->create(['username' => 'budi.santoso']);

        $response = $this->post('/login', [
            'login' => 'budi.santoso',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('beranda', absolute: false));
    }

    public function test_username_login_ignores_letter_case_and_surrounding_spaces(): void
    {
        $user = User::factory()->mahasiswa()->create(['username' => 'budi.santoso']);

        $this->post('/login', [
            'login' => '  Budi.Santoso ',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create(['username' => 'budi.santoso']);

        $response = $this->post('/login', [
            'login' => 'budi.santoso',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['login' => trans('auth.failed')]);
    }

    public function test_login_requires_an_email_or_username(): void
    {
        $response = $this->post('/login', [
            'login' => '',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['login' => 'Email atau username wajib diisi.']);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
