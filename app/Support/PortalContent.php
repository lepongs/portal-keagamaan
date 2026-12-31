<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\News;
use App\Models\ReligiousEvent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Menyediakan konten publik dari database Eloquent.
 * Bila tabel belum dimigrasi atau masih kosong (mis. instalasi frontend murni),
 * data demo dari PortalData dipakai sebagai fallback agar tampilan tetap berfungsi.
 */
class PortalContent
{
    public static function news(int $perPage = 6, string $kategori = ''): LengthAwarePaginator
    {
        if (! self::hasData('news', News::class)) {
            $items = PortalData::news()
                ->when($kategori !== '', fn ($items) => $items->where('category', $kategori))
                ->sortByDesc('date')
                ->values()
                ->map(fn (array $item) => self::withRoute($item, 'berita.show'));

            return self::paginateCollection($items, $perPage);
        }

        return News::with(['category', 'author'])
            ->when($kategori !== '', fn ($query) => $query->whereHas('category', fn ($q) => $q->where('name', $kategori)))
            ->latest()
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (News $news) => self::formatNews($news));
    }

    public static function newsCategories(): Collection
    {
        if (! self::hasData('news', News::class)) {
            return PortalData::news()->pluck('category')->unique()->sort()->values();
        }

        return News::query()
            ->join('categories', 'categories.id', '=', 'news.category_id')
            ->distinct()
            ->orderBy('categories.name')
            ->pluck('categories.name');
    }

    public static function newsBySlug(string $slug): ?array
    {
        if (! self::hasData('news', News::class)) {
            $item = PortalData::news()->firstWhere('slug', $slug);

            return $item ? self::withRoute($item, 'berita.show') : null;
        }

        $news = News::with(['category', 'author'])->where('slug', $slug)->first();

        return $news ? self::formatNews($news) : null;
    }

    public static function relatedNews(string $slug, int $limit = 3): Collection
    {
        if (! self::hasData('news', News::class)) {
            return PortalData::news()->where('slug', '!=', $slug)->sortByDesc('date')->take($limit)->values();
        }

        return News::with(['category', 'author'])
            ->where('slug', '!=', $slug)
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn (News $news) => self::formatNews($news));
    }

    public static function announcements(int $perPage = 6): LengthAwarePaginator
    {
        if (! self::hasData('announcements', Announcement::class)) {
            $items = PortalData::announcements()
                ->where('is_active', true)
                ->sortByDesc('date')
                ->values()
                ->map(fn (array $item) => self::withRoute($item, 'pengumuman.show'));

            return self::paginateCollection($items, $perPage);
        }

        return Announcement::active()
            ->latest()
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Announcement $announcement) => self::formatAnnouncement($announcement));
    }

    public static function announcementBySlug(string $slug): ?array
    {
        if (! self::hasData('announcements', Announcement::class)) {
            $item = PortalData::announcements()->firstWhere('slug', $slug);

            return $item ? self::withRoute($item, 'pengumuman.show') : null;
        }

        $announcement = Announcement::where('slug', $slug)->first();

        return $announcement ? self::formatAnnouncement($announcement) : null;
    }

    public static function relatedAnnouncements(string $slug, int $limit = 3): Collection
    {
        if (! self::hasData('announcements', Announcement::class)) {
            return PortalData::announcements()->where('slug', '!=', $slug)->sortByDesc('date')->take($limit)->values();
        }

        return Announcement::active()
            ->where('slug', '!=', $slug)
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn (Announcement $announcement) => self::formatAnnouncement($announcement));
    }

    public static function events(
        int $perPage = 6,
        string $kategori = '',
        string $status = '',
        string $q = '',
    ): LengthAwarePaginator {
        if (! self::hasData('religious_events', ReligiousEvent::class)) {
            $items = PortalData::events()
                ->when($kategori !== '', fn ($items) => $items->where('category_slug', $kategori))
                ->when($status !== '', fn ($items) => $items->where('status', $status))
                ->when($q !== '', function ($items) use ($q) {
                    return $items->filter(fn (array $event) => str_contains(
                        strtolower($event['speaker'].' '.$event['title'].' '.$event['location']),
                        strtolower($q),
                    ));
                })
                ->sortBy('event_date')
                ->values();

            return self::paginateCollection($items, $perPage);
        }

        $categoryName = $kategori !== '' ? self::eventCategoryName($kategori) : null;

        return ReligiousEvent::query()
            ->when($kategori !== '', fn ($query) => $query->where('category', $categoryName ?? ''))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('speaker', "%{$q}%")
                    ->orWhereLike('title', "%{$q}%")
                    ->orWhereLike('location', "%{$q}%");
            }))
            ->orderBy('event_date')
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (ReligiousEvent $event) => self::formatEvent($event));
    }

    public static function eventBySlug(string $slug): ?array
    {
        if (! self::hasData('religious_events', ReligiousEvent::class)) {
            return PortalData::events()->firstWhere('slug', $slug);
        }

        $event = ReligiousEvent::where('slug', $slug)->first();

        return $event ? self::formatEvent($event) : null;
    }

    public static function relatedEvents(string $slug, int $limit = 3): Collection
    {
        if (! self::hasData('religious_events', ReligiousEvent::class)) {
            return PortalData::events()->where('slug', '!=', $slug)->sortBy('event_date')->take($limit)->values();
        }

        return ReligiousEvent::where('slug', '!=', $slug)
            ->orderBy('event_date')
            ->take($limit)
            ->get()
            ->map(fn (ReligiousEvent $event) => self::formatEvent($event));
    }

    public static function homeInfo(string $tipe, int $perPage = 6): LengthAwarePaginator
    {
        $useNews = self::hasData('news', News::class);
        $useAnnouncements = self::hasData('announcements', Announcement::class);

        if (! $useNews && ! $useAnnouncements) {
            $items = self::legacyInfo()->when($tipe !== 'semua', fn ($items) => $items->where('tipe', $tipe));

            return self::paginateCollection($items->sortByDesc('date')->values(), $perPage);
        }

        $items = collect();

        if ($useNews && $tipe !== 'pengumuman') {
            $items = $items->concat(
                News::with(['category', 'author'])->latest()->get()->map(function (News $news) {
                    return array_merge(self::formatNews($news), ['tipe' => 'berita']);
                }),
            );
        }

        if ($useAnnouncements && $tipe !== 'berita') {
            $items = $items->concat(
                Announcement::active()->latest()->get()->map(function (Announcement $announcement) {
                    return array_merge(self::formatAnnouncement($announcement), ['tipe' => 'pengumuman']);
                }),
            );
        }

        return self::paginateCollection($items->sortByDesc('date')->values(), $perPage);
    }

    public static function homeEvents(int $limit = 4): Collection
    {
        if (! self::hasData('religious_events', ReligiousEvent::class)) {
            $statusOrder = ['akan_datang' => 0, 'berlangsung' => 1, 'selesai' => 2];

            return PortalData::events()
                ->sort(function (array $a, array $b) use ($statusOrder) {
                    $rankA = $statusOrder[$a['status']] ?? 3;
                    $rankB = $statusOrder[$b['status']] ?? 3;

                    return $rankA <=> $rankB ?: strcmp($a['event_date'], $b['event_date']);
                })
                ->take($limit)
                ->values();
        }

        $statusOrder = ['akan_datang' => 0, 'berlangsung' => 1, 'selesai' => 2];
        $all = ReligiousEvent::orderBy('event_date')->get()
            ->map(fn (ReligiousEvent $event) => self::formatEvent($event))
            ->sort(function (array $a, array $b) use ($statusOrder) {
                $rankA = $statusOrder[$a['status']] ?? 3;
                $rankB = $statusOrder[$b['status']] ?? 3;

                return $rankA <=> $rankB ?: strcmp($a['event_date'], $b['event_date']);
            })
            ->values();

        return $all->take($limit);
    }

    public static function eventCategoryName(string $slug): ?string
    {
        return collect(PortalData::eventCategories())->firstWhere('slug', $slug)['name'] ?? null;
    }

    public static function excerpt(?string $content, int $limit = 160): string
    {
        $firstParagraph = Str::before((string) $content, "\n\n");
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($firstParagraph)) ?: '');

        return Str::limit($plain, $limit);
    }

    public static function formatNews(News $news): array
    {
        return [
            'id' => $news->id,
            'slug' => $news->slug,
            'title' => $news->title,
            'excerpt' => self::excerpt($news->content),
            'content' => $news->content,
            'image' => ImageUploader::url($news->image) ?: asset('images/hero_campus_1.jpg'),
            'category' => $news->category?->name ?? 'Umum',
            'date' => $news->created_at?->toDateTimeString(),
            'author' => $news->author?->name ?? 'Biro Humas UIM',
            'route' => route('berita.show', $news->slug),
        ];
    }

    public static function formatAnnouncement(Announcement $announcement): array
    {
        return [
            'id' => $announcement->id,
            'slug' => $announcement->slug,
            'title' => $announcement->title,
            'excerpt' => self::excerpt($announcement->content),
            'content' => $announcement->content,
            'image' => ImageUploader::url($announcement->image) ?: asset('images/hero_campus_2.jpg'),
            'category' => 'Pengumuman',
            'date' => $announcement->created_at?->toDateTimeString(),
            'is_active' => $announcement->is_active,
            'route' => route('pengumuman.show', $announcement->slug),
        ];
    }

    public static function formatEvent(ReligiousEvent $event): array
    {
        return [
            'id' => $event->id,
            'slug' => $event->slug,
            'title' => $event->title,
            'speaker' => $event->speaker,
            'event_date' => $event->event_date?->toDateTimeString(),
            'end_time' => null,
            'location' => $event->location,
            'image' => ImageUploader::url($event->image),
            'description' => $event->description,
            'category' => $event->category,
            'category_slug' => Str::slug($event->category),
            'status' => $event->status,
        ];
    }

    private static function hasData(string $table, string $model): bool
    {
        return Schema::hasTable($table) && $model::exists();
    }

    private static function withRoute(array $item, string $routeName): array
    {
        $item['route'] = route($routeName, $item['slug']);

        return $item;
    }

    private static function legacyInfo(): Collection
    {
        return PortalData::news()->map(function (array $item) {
            $item['tipe'] = 'berita';
            $item['route'] = route('berita.show', $item['slug']);

            return $item;
        })->concat(PortalData::announcements()->map(function (array $item) {
            $item['tipe'] = 'pengumuman';
            $item['route'] = route('pengumuman.show', $item['slug']);
            $item['category'] = $item['category'] ?? 'Pengumuman';

            return $item;
        }));
    }

    private static function paginateCollection(Collection $items, int $perPage): LengthAwarePaginator
    {
        $page = max(1, (int) request()->query('page', 1));
        $total = $items->count();
        $slice = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return (new Paginator($slice, $total, $perPage, $page, [
            'path' => request()->url(),
        ]))->appends(request()->query());
    }
}
