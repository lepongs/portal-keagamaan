<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_untuk_user_valid(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@uimadani.ac.id',
            'password' => 'password-rahasia',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-rahasia',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertOk()->assertSee($user->name);
    }

    public function test_login_gagal_untuk_kredensial_tidak_valid(): void
    {
        User::factory()->create([
            'email' => 'editor@uimadani.ac.id',
            'password' => 'password-rahasia',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'editor@uimadani.ac.id',
            'password' => 'salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi_pengguna(): void
    {
        $user = User::factory()->editor()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/login');
    }
}
