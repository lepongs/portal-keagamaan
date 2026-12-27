<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_validasi_server_menolak_input_berita_kosong(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.news.store'), [])
            ->assertSessionHasErrors(['title', 'content', 'category_id']);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_validasi_server_menolak_input_pengumuman_tidak_valid(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), ['title' => '', 'content' => ''])
            ->assertSessionHasErrors(['title', 'content']);

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), ['title' => 'Pengumuman', 'content' => 'ab'])
            ->assertSessionHasErrors(['content']);

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_validasi_server_menolak_input_agenda_kajian_kosong_atau_tidak_valid(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.events.store'), [])
            ->assertSessionHasErrors(['title', 'speaker', 'event_date', 'location', 'description', 'category', 'status']);

        $this->actingAs($admin)
            ->post(route('admin.events.store'), [
                'title' => 'Kajian Invalid',
                'speaker' => 'Ust. A',
                'event_date' => 'bukan-tanggal',
                'location' => 'Aula',
                'description' => 'Deskripsi kajian yang cukup panjang.',
                'category' => 'Kategori Tidak Tersedia',
                'status' => 'tidak_ada',
            ])
            ->assertSessionHasErrors(['event_date', 'category', 'status']);

        $this->assertDatabaseCount('religious_events', 0);
    }
}
