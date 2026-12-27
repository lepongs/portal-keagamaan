<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\User;
use App\Support\PortalData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@uimadani.ac.id'],
            [
                'name' => 'Administrator UIM',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        User::firstOrCreate(
            ['email' => 'editor@uimadani.ac.id'],
            [
                'name' => 'Editor Konten UIM',
                'password' => 'password',
                'role' => 'editor',
                'email_verified_at' => now(),
            ],
        );

        foreach (['Akademik', 'Riset', 'Keagamaan', 'Pengabdian', 'Kemahasiswaan'] as $name) {
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        foreach (PortalData::news() as $item) {
            $news = News::firstOrNew(['slug' => $item['slug']]);
            $news->fill([
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => null,
                'category_id' => Category::where('name', $item['category'])->value('id') ?? Category::query()->value('id'),
                'user_id' => $admin->id,
            ]);

            if (! $news->exists) {
                $news->created_at = $item['date'];
            }

            $news->save();
        }

        foreach (PortalData::announcements() as $item) {
            $announcement = Announcement::firstOrNew(['slug' => $item['slug']]);
            $announcement->fill([
                'title' => $item['title'],
                'content' => $item['content'],
                'is_active' => $item['is_active'],
            ]);

            if (! $announcement->exists) {
                $announcement->created_at = $item['date'];
            }

            $announcement->save();
        }

        foreach (PortalData::events() as $item) {
            ReligiousEvent::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'speaker' => $item['speaker'],
                    'event_date' => $item['event_date'],
                    'location' => $item['location'],
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'status' => $item['status'],
                ],
            );
        }
    }
}
