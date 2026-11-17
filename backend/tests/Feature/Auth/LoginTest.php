<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_welcome_is_shown_once_after_login(): void
    {
        User::create([
            'name' => 'Bagus Karim',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('welcome', true);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang, Bagus Karim!')
            ->assertSee('Anda login sebagai hak akses');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Selamat datang, Bagus Karim!');
    }
}
