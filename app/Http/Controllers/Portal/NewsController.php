<?php

namespace App\Http\Controllers\Portal;

use App\Support\PortalContent;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class NewsController extends PortalController
{
    public function index(): View
    {
        $kategori = (string) request()->query('kategori', '');

        return view('public.news.index', [
            'items' => PortalContent::news(6, $kategori),
            'categories' => PortalContent::newsCategories(),
            'kategori' => $kategori,
            'site' => PortalData::site(),
        ]);
    }

    public function show(string $slug): View
    {
        $news = PortalContent::newsBySlug($slug);

        if (! $news) {
            throw new NotFoundHttpException('Berita tidak ditemukan.');
        }

        return view('public.news.show', [
            'item' => $news,
            'related' => PortalContent::relatedNews($slug, 3),
            'site' => PortalData::site(),
        ]);
    }
}
