<?php

namespace App\Http\Controllers\Portal;

use App\Support\PortalContent;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EventController extends PortalController
{
    public function index(): View
    {
        $kategori = (string) request()->query('kategori', '');
        $status = (string) request()->query('status', '');
        $q = trim((string) request()->query('q', ''));

        return view('public.events.index', [
            'items' => PortalContent::events(6, $kategori, $status, $q),
            'categories' => PortalData::eventCategories(),
            'statusMeta' => PortalData::statusMeta(),
            'kategori' => $kategori,
            'status' => $status,
            'q' => $q,
            'site' => PortalData::site(),
        ]);
    }

    public function show(string $slug): View
    {
        $event = PortalContent::eventBySlug($slug);

        if (! $event) {
            throw new NotFoundHttpException('Agenda kajian tidak ditemukan.');
        }

        return view('public.events.show', [
            'item' => $event,
            'related' => PortalContent::relatedEvents($slug, 3),
            'statusMeta' => PortalData::statusMeta(),
            'site' => PortalData::site(),
        ]);
    }
}
