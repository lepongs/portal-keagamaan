<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\User;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'events' => ReligiousEvent::count(),
                'users' => User::count(),
            ],
            'events' => ReligiousEvent::orderBy('event_date')->paginate(5)->withQueryString(),
            'recentNews' => News::with(['category', 'author'])->latest()->take(5)->get(),
            'statusMeta' => PortalData::statusMeta(),
        ]);
    }
}
