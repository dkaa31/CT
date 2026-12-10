<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilUsernameTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_set_a_username_from_the_profile_form(): void
    {
        $user = User::factory()->mahasiswa()->create(['username' => null]);

        $response = $this->actingAs($user)->postJson('/profil', $this->profilPayload($user, 'Budi.Santoso'));

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertSame('budi.santoso', $user->fresh()->username);
    }

    public function test_mahasiswa_can_keep_their_own_username(): void
    {
        $user = User::factory()->mahasiswa()->create(['username' => 'budi.santoso']);

        $response = $this->actingAs($user)->postJson('/profil', $this->profilPayload($user, 'budi.santoso'));

        $response->assertOk();
    }

    public function test_username_taken_by_another_account_is_rejected(): void
    {
        User::factory()->create(['username' => 'budi.santoso']);
        $user = User::factory()->mahasiswa()->create(['username' => null]);

        $response = $this->actingAs($user)->postJson('/profil', $this->profilPayload($user, 'budi.santoso'));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['username' => 'Username sudah dipakai akun lain.']);
        $this->assertNull($user->fresh()->username);
    }

    /**
     * @return array<string, mixed>
     */
    private function profilPayload(User $user, string $username): array
    {
        return [
            'name' => $user->name,
            'username' => $username,
            'beban_sks' => 20,
            'email' => $user->email,
        ];
    }
}
