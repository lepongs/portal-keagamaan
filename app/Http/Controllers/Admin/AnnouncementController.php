<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use App\Support\ImageUploader;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $items = Announcement::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('content', "%{$q}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.announcements.index', compact('items', 'q'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->exists('is_active') ? $request->boolean('is_active') : true;
        $data['image'] = $request->hasFile('image')
            ? ImageUploader::store($request->file('image'), 'announcements')
            : null;

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->exists('is_active')
            ? $request->boolean('is_active')
            : $announcement->is_active;

        if ($request->hasFile('image')) {
            ImageUploader::delete($announcement->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'announcements');
        } else {
            unset($data['image']);
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        ImageUploader::delete($announcement->image);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil dihapus.');
    }
}
