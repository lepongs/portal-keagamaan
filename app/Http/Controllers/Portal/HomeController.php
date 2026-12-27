<?php

namespace App\Http\Controllers\Portal;

use App\Support\PortalContent;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;

class HomeController extends PortalController
{
    public function index(): View
    {
        $tipe = in_array(request()->query('tipe'), ['berita', 'pengumuman'], true)
            ? request()->query('tipe')
            : 'semua';

        $events = PortalContent::homeEvents(4);

        return view('public.home', [
            'site' => PortalData::site(),
            'heroSlides' => PortalData::heroSlides(),
            'rector' => PortalData::rector(),
            'stats' => PortalData::stats(),
            'tipe' => $tipe,
            'info' => PortalContent::homeInfo($tipe, 6),
            'events' => $events,
            'eventCategoryCounts' => $events->groupBy('category_slug')->map->count()->toArray(),
            'eventCategories' => PortalData::eventCategories(),
            'statusMeta' => PortalData::statusMeta(),
            'profilePreview' => PortalData::profile(),
        ]);
    }
}
