<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\Category;
use App\Models\News;
use App\Support\ImageUploader;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $items = News::with(['category', 'author'])
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('items', 'q'));
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['image'] = $request->hasFile('image')
            ? ImageUploader::store($request->file('image'), 'news')
            : null;

        News::create($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'news' => $news,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            ImageUploader::delete($news->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'news');
        } else {
            unset($data['image']);
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        ImageUploader::delete($news->image);
        $news->delete();

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }
}
