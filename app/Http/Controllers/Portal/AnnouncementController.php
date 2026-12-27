<?php

namespace App\Http\Controllers\Portal;

use App\Support\PortalContent;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AnnouncementController extends PortalController
{
    public function index(): View
    {
        return view('public.announcements.index', [
            'items' => PortalContent::announcements(6),
            'site' => PortalData::site(),
        ]);
    }

    public function show(string $slug): View
    {
        $item = PortalContent::announcementBySlug($slug);

        if (! $item) {
            throw new NotFoundHttpException('Pengumuman tidak ditemukan.');
        }

        return view('public.announcements.show', [
            'item' => $item,
            'related' => PortalContent::relatedAnnouncements($slug, 3),
            'site' => PortalData::site(),
        ]);
    }
}
