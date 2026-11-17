<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilPhotoResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_reset_their_own_profile_photo(): void
    {
        $filename = 'reset-test-' . uniqid() . '.jpg';
        $directory = public_path('storage/profil');
        $photoPath = $directory . DIRECTORY_SEPARATOR . $filename;
        $createdDirectory = !is_dir($directory);

        if ($createdDirectory && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            $this->fail('Unable to create the profile photo test directory.');
        }

        $this->assertNotFalse(file_put_contents($photoPath, 'test image'));

        try {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => 'password',
                'role' => 'admin',
                'foto' => 'storage/profil/' . $filename,
            ]);
            $otherUser = User::create([
                'name' => 'Other User',
                'email' => 'other@example.com',
                'password' => 'password',
                'role' => 'peminjam',
                'foto' => 'storage/profil/other.jpg',
            ]);

            $this->actingAs($admin)
                ->delete(route('profil.foto.reset'))
                ->assertRedirect(route('profil.edit'))
                ->assertSessionHas('success', 'Foto profil berhasil direset.');

            $this->assertDatabaseHas('users', [
                'id' => $admin->id,
                'foto' => null,
            ]);
            $this->assertDatabaseHas('users', [
                'id' => $otherUser->id,
                'foto' => 'storage/profil/other.jpg',
            ]);
            $this->assertFileDoesNotExist($photoPath);
        } finally {
            if (is_file($photoPath)) {
                unlink($photoPath);
            }
            if ($createdDirectory && is_dir($directory) && count(scandir($directory)) === 2) {
                rmdir($directory);
            }
        }
    }
}
