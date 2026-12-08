<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    /**
     * Test admin dapat mengakses halaman manajemen pengguna.
     */
    public function test_admin_can_access_user_management_screen(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/users');
        $response->assertStatus(200);
        $response->assertSee('Kelola Akun Kader & Orang Tua');
    }

    /**
     * Test non-admin (kader & orang tua) dilarang mengakses halaman kelola pengguna.
     */
    public function test_non_admin_cannot_access_user_management(): void
    {
        $kader = User::factory()->create(['role' => 'kader', 'is_active' => true]);
        $orangTua = User::factory()->create(['role' => 'orang_tua', 'is_active' => true]);

        $this->actingAs($kader)->get('/users')->assertStatus(403);
        $this->actingAs($orangTua)->get('/users')->assertStatus(403);
    }

    /**
     * Test admin dapat membuat akun kader baru.
     */
    public function test_admin_can_create_new_kader(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $uniqueEmail = 'kader.baru.' . time() . '@posyandu.id';

        $response = $this->actingAs($admin)->post('/users/kader', [
            'name' => 'Kader Melati 01',
            'email' => $uniqueEmail,
            'no_hp' => '081234567899',
            'password' => 'password123',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
            'role' => 'kader',
            'is_active' => true,
        ]);
    }

    /**
     * Test admin dapat mengaktifkan / menonaktifkan akun pengguna.
     */
    public function test_admin_can_toggle_user_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $targetUser = User::factory()->create(['role' => 'kader', 'is_active' => true]);

        // Nonaktifkan
        $response = $this->actingAs($admin)->patch("/users/{$targetUser->id}/toggle-status");
        $response->assertSessionHasNoErrors();
        $this->assertFalse($targetUser->fresh()->is_active);

        // Aktifkan kembali
        $response2 = $this->actingAs($admin)->patch("/users/{$targetUser->id}/toggle-status");
        $response2->assertSessionHasNoErrors();
        $this->assertTrue($targetUser->fresh()->is_active);
    }

    /**
     * Test admin tidak dapat menonaktifkan akunnya sendiri.
     */
    public function test_admin_cannot_deactivate_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->patch("/users/{$admin->id}/toggle-status");
        $response->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);
    }

    /**
     * Test admin dapat mereset kata sandi pengguna.
     */
    public function test_admin_can_reset_user_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $targetUser = User::factory()->create(['role' => 'kader', 'is_active' => true]);

        $response = $this->actingAs($admin)->patch("/users/{$targetUser->id}/reset-password", [
            'new_password' => 'passwordBaru2026',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('passwordBaru2026', $targetUser->fresh()->password));
    }
}
