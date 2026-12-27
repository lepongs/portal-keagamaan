<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_dapat_membuat_artikel_berita(): void
    {
        Storage::fake('public');

        $editor = User::factory()->editor()->create();
        $category = Category::factory()->create(['name' => 'Akademik']);

        $this->actingAs($editor)
            ->post(route('admin.news.store'), [
                'title' => 'Wisuda Sarjana Angkatan XXV',
                'content' => "Ringkasan wisuda angkatan XXV.\n\nUpacara wisuda dilaksanakan di Aula Utama Kampus.",
                'category_id' => $category->id,
                'image' => UploadedFile::fake()->image('wisuda.jpg'),
            ])
            ->assertRedirect(route('admin.news.index'));

        $news = News::firstWhere('slug', 'wisuda-sarjana-angkatan-xxv');

        $this->assertNotNull($news);
        $this->assertSame($editor->id, $news->user_id);
        $this->assertSame($category->id, $news->category_id);
        $this->assertNotNull($news->image);
        Storage::disk('public')->assertExists($news->image);

        $this->get('/berita/'.$news->slug)
            ->assertOk()
            ->assertSee('Wisuda Sarjana Angkatan XXV')
            ->assertSee('Ringkasan wisuda angkatan XXV.');
    }

    public function test_slug_berita_unik_untuk_judul_yang_sama(): void
    {
        $editor = User::factory()->editor()->create();
        $category = Category::factory()->create();

        $payload = [
            'title' => 'Laporan Kegiatan Kampus',
            'content' => 'Isi laporan kegiatan kampus semester ganjil yang lengkap.',
            'category_id' => $category->id,
        ];

        $this->actingAs($editor)->post(route('admin.news.store'), $payload)->assertRedirect();
        $this->actingAs($editor)->post(route('admin.news.store'), $payload)->assertRedirect();

        $this->assertDatabaseHas('news', ['slug' => 'laporan-kegiatan-kampus']);
        $this->assertDatabaseHas('news', ['slug' => 'laporan-kegiatan-kampus-2']);
    }
}
