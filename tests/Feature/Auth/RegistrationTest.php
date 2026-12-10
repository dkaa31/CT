<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_with_a_username(): void
    {
        $response = $this->post('/register', $this->registrationPayload(['username' => 'Budi.Santoso']));

        $this->assertAuthenticated();
        $response->assertRedirect(route('beranda', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'username' => 'budi.santoso',
            'role' => 'mahasiswa',
        ]);
    }

    public function test_username_already_taken_is_rejected(): void
    {
        User::factory()->create(['username' => 'budi.santoso']);

        $response = $this->post('/register', $this->registrationPayload(['username' => 'budi.santoso']));

        $this->assertGuest();
        $response->assertSessionHasErrors(['username' => 'Username sudah dipakai akun lain.']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidUsernames(): array
    {
        return [
            'empty' => ['', 'Username wajib diisi.'],
            'too short' => ['ab', 'Username minimal 3 karakter.'],
            'too long' => [str_repeat('a', 31), 'Username maksimal 30 karakter.'],
            'contains at sign' => ['budi@kampus', 'Username hanya boleh berisi huruf kecil, angka, titik, dan garis bawah.'],
            'contains space' => ['budi santoso', 'Username hanya boleh berisi huruf kecil, angka, titik, dan garis bawah.'],
        ];
    }

    #[DataProvider('invalidUsernames')]
    public function test_invalid_username_is_rejected(string $username, string $message): void
    {
        $response = $this->post('/register', $this->registrationPayload(['username' => $username]));

        $this->assertGuest();
        $response->assertSessionHasErrors(['username' => $message]);
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function registrationPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test User',
            'username' => 'testuser',
            'nim' => '1267050065',
            'semester' => '1',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $overrides);
    }
}
