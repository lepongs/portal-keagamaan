<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_mendapatkan_http_403_saat_mengakses_admin_users(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertStatus(403);

        $this->actingAs($editor)
            ->get(route('admin.users.create'))
            ->assertStatus(403);

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'baru@uimadani.ac.id',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'editor',
            ])
            ->assertStatus(403);

        $this->assertDatabaseMissing('users', ['email' => 'baru@uimadani.ac.id']);
    }

    public function test_admin_dapat_mengakses_seluruh_modul_dashboard_termasuk_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.announcements.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.events.index'))->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Manajemen Pengguna');
    }

    public function test_editor_dapat_mengakses_crud_konten_tetapi_tidak_users(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get(route('admin.news.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.announcements.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.events.create'))->assertOk();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_halaman_login_saat_mengakses_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }
}
